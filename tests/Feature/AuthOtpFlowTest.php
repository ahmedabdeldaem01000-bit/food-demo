<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Mail\OtpMail;
use App\Models\Otp;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

final class AuthOtpFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_verification_works_through_the_web_routes(): void
    {
        Mail::fake();
        Role::findOrCreate('user', 'web');

        $this->post(route('register.submit'), [
            'name' => 'Test Customer',
            'email' => 'customer@example.test',
            'phone' => '01000000000',
            'password' => 'customer-password',
        ])->assertRedirect(route('otp.showOtp'));

        $this->assertDatabaseHas('otps', [
            'email' => 'customer@example.test',
            'purpose' => 'registration',
        ]);
        $code = null;
        Mail::assertQueued(OtpMail::class, function (OtpMail $mail) use (&$code): bool {
            $code = $mail->code;

            return true;
        });
        $storedCode = Otp::query()->where('email', 'customer@example.test')->value('code');
        $this->assertTrue(Hash::check((string) $code, (string) $storedCode));

        $this->get(route('otp.showOtp'))
            ->assertOk()
            ->assertSee('customer@example.test');

        $this->post(route('otp.verify'), [
            'code' => str_split((string) $code),
        ])->assertRedirect(route('home.index'));

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', ['email' => 'customer@example.test']);
        $this->assertDatabaseMissing('otps', [
            'email' => 'customer@example.test',
            'purpose' => 'registration',
        ]);
    }

    public function test_password_reset_requires_a_verified_session_and_updates_the_password(): void
    {
        Mail::fake();
        $user = User::factory()->create([
            'email' => 'reset@example.test',
            'password' => 'old-password',
        ]);

        $this->post(route('otp-forget-password.submit'), [
            'email' => $user->email,
        ])->assertRedirect(route('otp-reset-password.show'));

        $code = null;
        Mail::assertQueued(OtpMail::class, function (OtpMail $mail) use (&$code): bool {
            $code = $mail->code;

            return true;
        });

        $this->get(route('otp-reset-password.show'))
            ->assertOk()
            ->assertSee($user->email);

        $this->post(route('update-password.submit'), [
            'code' => str_split((string) $code),
        ])->assertRedirect(route('new-password.show'));

        $this->get(route('new-password.show'))->assertOk();

        $this->post(route('update-new-password.submit'), [
            'password' => 'new-password-123',
            'password_confirmation' => 'new-password-123',
        ])->assertRedirect(route('login.show'));

        $this->assertGuest();
        $this->assertTrue(Hash::check('new-password-123', $user->fresh()->password));
        $this->assertDatabaseMissing('otps', [
            'email' => $user->email,
            'purpose' => 'password_reset',
        ]);
    }

    public function test_password_cannot_be_changed_without_a_verified_reset_session(): void
    {
        $user = User::factory()->create([
            'email' => 'protected@example.test',
            'password' => 'old-password',
        ]);

        $this->post(route('update-new-password.submit'), [
            'password' => 'new-password-123',
            'password_confirmation' => 'new-password-123',
        ])->assertRedirect(route('forget-password.show'));

        $this->assertTrue(Hash::check('old-password', $user->fresh()->password));
    }
}
