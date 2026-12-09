<?php

declare(strict_types=1);

namespace App\Services;

use App\Mail\OtpMail;
use App\Models\Otp;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;

final class AuthService
{
    private const OTP_LIFETIME_MINUTES = 10;
    private const MAX_OTP_ATTEMPTS = 5;

    /** @param array{name: string, email: string, phone: string, password: string} $data */
    public function sendOtp(array $data): void
    {
        $this->storeAndSendOtp(
            email: $data['email'],
            purpose: 'registration',
            attributes: [
                'name' => $data['name'],
                'phone' => $data['phone'],
                'password' => Hash::make($data['password']),
            ],
        );
    }

    /** @param array<int, string|int> $codeDigits */
    public function verifyOtp(array $codeDigits, string $email): User
    {
        $code = implode('', $codeDigits);

        $user = DB::transaction(function () use ($email, $code): ?User {
            $otp = $this->findOtpForVerification($email, 'registration');

            if ($otp === null || ! $this->codeMatches($otp, $code)) {
                if ($otp !== null) {
                    $this->recordFailedAttempt($otp);
                }

                return null;
            }

            $user = User::query()->create([
                'name' => $otp->name,
                'email' => $otp->email,
                'phone' => $otp->phone,
                'password' => $otp->password,
            ]);

            $user->assignRole('user');
            $otp->delete();

            return $user;
        });

        if ($user === null) {
            throw $this->invalidOtpException();
        }

        return $user;
    }

    public function sendOtpPassword(array $data): void
    {
        $user = User::query()->where('email', $data['email'])->first();

        // Keep the same response for known and unknown email addresses.
        if ($user === null) {
            return;
        }

        $this->storeAndSendOtp(
            email: $user->email,
            purpose: 'password_reset',
            attributes: [
                'name' => $user->name,
                'phone' => $user->phone,
                'password' => null,
            ],
        );
    }

    /** @param array<int, string|int> $codeDigits */
    public function verifyOtpPassword(array $codeDigits, string $email): User
    {
        $code = implode('', $codeDigits);

        $user = DB::transaction(function () use ($email, $code): ?User {
            $otp = $this->findOtpForVerification($email, 'password_reset');

            if ($otp === null || ! $this->codeMatches($otp, $code)) {
                if ($otp !== null) {
                    $this->recordFailedAttempt($otp);
                }

                return null;
            }

            $user = User::query()->where('email', $otp->email)->first();

            if ($user === null) {
                $otp->delete();

                return null;
            }

            $otp->delete();

            return $user;
        });

        if ($user === null) {
            throw $this->invalidOtpException();
        }

        return $user;
    }

    public function resendOtp(string $email, string $purpose): bool
    {
        $otp = Otp::query()
            ->where('email', $email)
            ->where('purpose', $purpose)
            ->latest('id')
            ->first();

        if ($otp === null) {
            return false;
        }

        $code = (string) random_int(1000, 9999);
        $otp->forceFill([
            'code' => Hash::make($code),
            'expires_at' => now()->addMinutes(self::OTP_LIFETIME_MINUTES),
            'attempts' => 0,
        ])->save();

        Mail::to($email)->queue(new OtpMail($code));

        return true;
    }

    /** @param array{name: ?string, phone: ?string, password: ?string} $attributes */
    private function storeAndSendOtp(string $email, string $purpose, array $attributes): void
    {
        $code = (string) random_int(1000, 9999);

        Otp::query()->updateOrCreate(
            ['email' => $email, 'purpose' => $purpose],
            [
                'name' => $attributes['name'],
                'phone' => $attributes['phone'],
                'password' => $attributes['password'],
                'code' => Hash::make($code),
                'expires_at' => now()->addMinutes(self::OTP_LIFETIME_MINUTES),
                'attempts' => 0,
            ],
        );

        Mail::to($email)->queue(new OtpMail($code));
    }

    private function findOtpForVerification(string $email, string $purpose): ?Otp
    {
        return Otp::query()
            ->where('email', $email)
            ->where('purpose', $purpose)
            ->where('expires_at', '>', now())
            ->lockForUpdate()
            ->first();
    }

    private function codeMatches(Otp $otp, string $code): bool
    {
        if ((int) $otp->attempts >= self::MAX_OTP_ATTEMPTS) {
            return false;
        }

        $storedCode = (string) $otp->code;
        $storedValueIsHash = $storedCode !== '' && password_get_info($storedCode)['algo'] !== null;

        return $storedValueIsHash
            ? Hash::check($code, $storedCode)
            : hash_equals($storedCode, $code); // Accept pre-upgrade OTP rows once.
    }

    private function recordFailedAttempt(Otp $otp): void
    {
        // Use an atomic increment so parallel verification attempts cannot overwrite
        // each other's counters with a stale Eloquent model value.
        Otp::query()
            ->whereKey($otp->getKey())
            ->increment('attempts');

        $otp->refresh();

        if ((int) $otp->attempts >= self::MAX_OTP_ATTEMPTS) {
            $otp->forceFill(['expires_at' => now()])->save();
        }
    }

    private function invalidOtpException(): ValidationException
    {
        return ValidationException::withMessages([
            'code' => 'The verification code is invalid, expired, or has reached its attempt limit.',
        ]);
    }
}
