<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Otp;
use App\Models\User;
use App\Services\AuthService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Cache;
use Illuminate\Validation\ValidationException;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

final class AuthOtpHardeningTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_otp_is_consumed_after_successful_verification(): void
    {
        Role::findOrCreate('user', 'web');

        Otp::query()->create([
            'name' => 'Test Customer',
            'email' => 'customer@example.test',
            'phone' => '01000000000',
            'password' => Hash::make('customer-password'),
            'code' => Hash::make('1234'),
            'purpose' => 'registration',
            'attempts' => 0,
            'expires_at' => now()->addMinutes(10),
        ]);

        $user = app(AuthService::class)->verifyOtp(['1', '2', '3', '4'], 'customer@example.test');

        $this->assertSame('customer@example.test', $user->email);
        $this->assertTrue($user->hasRole('user'));
        $this->assertDatabaseMissing('otps', [
            'email' => 'customer@example.test',
            'purpose' => 'registration',
        ]);
    }

    public function test_registration_otp_expires_after_five_incorrect_attempts(): void
    {
        Otp::query()->create([
            'name' => 'Test Customer',
            'email' => 'customer@example.test',
            'phone' => '01000000000',
            'password' => Hash::make('customer-password'),
            'code' => Hash::make('1234'),
            'purpose' => 'registration',
            'attempts' => 0,
            'expires_at' => now()->addMinutes(10),
        ]);

        for ($attempt = 0; $attempt < 5; $attempt++) {
            try {
                app(AuthService::class)->verifyOtp(['9', '9', '9', '9'], 'customer@example.test');
                $this->fail('An incorrect OTP must not be accepted.');
            } catch (ValidationException) {
                $this->assertTrue(true);
            }
        }

        $this->assertDatabaseHas('otps', [
            'email' => 'customer@example.test',
            'purpose' => 'registration',
            'attempts' => 5,
        ]);

        $this->assertDatabaseMissing('users', [
            'email' => 'customer@example.test',
        ]);
    }

    public function test_api_password_reset_revokes_existing_sanctum_tokens(): void
    {
        $user = User::factory()->create();
        $user->createToken('existing-device');

        $plainResetToken = 'one-time-reset-token';
        Cache::put(
            'password-reset:'.hash('sha256', $plainResetToken),
            $user->getKey(),
            now()->addMinutes(10),
        );

        $this->postJson('/api/reset-password', [
            'token' => $plainResetToken,
            'password' => 'new-secure-password',
            'password_confirmation' => 'new-secure-password',
        ])->assertOk();

        $this->assertDatabaseCount('personal_access_tokens', 0);
        $this->assertTrue(Hash::check('new-secure-password', $user->fresh()->password));
    }

    public function test_password_reset_otp_is_separate_from_registration_otp(): void
    {
        $user = User::factory()->create([
            'email' => 'customer@example.test',
        ]);

        Otp::query()->create([
            'name' => $user->name,
            'email' => $user->email,
            'phone' => $user->phone ?? '01000000000',
            'password' => null,
            'code' => Hash::make('5678'),
            'purpose' => 'password_reset',
            'attempts' => 0,
            'expires_at' => now()->addMinutes(10),
        ]);

        $verifiedUser = app(AuthService::class)->verifyOtpPassword(
            ['5', '6', '7', '8'],
            'customer@example.test',
        );

        $this->assertSame($user->getKey(), $verifiedUser->getKey());
        $this->assertDatabaseMissing('otps', [
            'email' => 'customer@example.test',
            'purpose' => 'password_reset',
        ]);
    }
}
