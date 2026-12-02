<?php

declare(strict_types=1);

namespace App\Http\Controllers\web\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegisterRequest;
use App\Http\Requests\VerifyOtpRequest;
use App\Models\User;
use App\Services\AuthService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

final class AuthController extends Controller
{
    public function __construct(private readonly AuthService $authService) {}

    public function register(RegisterRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $this->authService->sendOtp($validated);

        $request->session()->put('pending_registration_email', $validated['email']);

        return redirect()->route('otp.showOtp')
            ->with('success', 'A verification code has been sent to your email address.');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (Auth::check()) {
            return redirect()->route(
                Auth::user()->hasRole('admin') ? 'filament.admin.auth.login' : 'home.index'
            );
        }

        $user = User::query()->where('email', $credentials['email'])->first();

        if ($user !== null && Hash::check($credentials['password'], $user->password) && $user->hasRole('admin')) {
            return back()->withErrors([
                'email' => 'Administrator accounts must sign in through the admin portal.',
            ])->onlyInput('email');
        }

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            return redirect()->intended(route('home.index'));
        }

        return back()->withErrors([
            'email' => 'The email address or password is incorrect.',
        ])->onlyInput('email');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login.show')->with('success', 'You have been signed out.');
    }

    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route(
                Auth::user()->hasRole('admin') ? 'filament.admin.auth.login' : 'home.index'
            );
        }

        return view('web.auth.login');
    }

    public function showRegister(): View
    {
        return view('web.auth.register');
    }

    public function showOtp(Request $request): View|RedirectResponse
    {
        if (! $request->session()->has('pending_registration_email')) {
            return redirect()->route('register.show');
        }

        return view('web.auth.otp', [
            'email' => $request->session()->get('pending_registration_email'),
        ]);
    }

    public function verify(VerifyOtpRequest $request): RedirectResponse
    {
        $email = $request->session()->get('pending_registration_email');

        if (! is_string($email) || $email === '') {
            return redirect()->route('register.show');
        }

        $user = $this->authService->verifyOtp($request->validated('code'), $email);
        Auth::login($user);
        $request->session()->forget('pending_registration_email');
        $request->session()->regenerate();

        return redirect()->route('home.index')->with('success', 'Your account is ready. Welcome to Foodify.');
    }

    public function resendRegistrationOtp(Request $request): RedirectResponse
    {
        $email = $request->session()->get('pending_registration_email');

        if (is_string($email) && $email !== '') {
            $this->authService->resendOtp($email, 'registration');
        }

        return back()->with('success', 'A new code has been sent when a pending registration is available.');
    }

    public function showForgetPassword(): View
    {
        return view('web.auth.forget-password');
    }

    public function otpForgetPassword(Request $request): RedirectResponse
    {
        $validated = $request->validate(['email' => ['required', 'email']]);
        $this->authService->sendOtpPassword($validated);
        $request->session()->forget([
            'password_reset_verified_user_id',
            'password_reset_verified_at',
        ]);
        $request->session()->put('password_reset_email', $validated['email']);

        return redirect()->route('otp-reset-password.show')
            ->with('success', 'If an account exists for that email, a reset code has been sent.');
    }

    public function otpResetPassword(Request $request): View|RedirectResponse
    {
        if (! $request->session()->has('password_reset_email')) {
            return redirect()->route('forget-password.show');
        }

        return view('web.auth.otp-reset-password', [
            'email' => $request->session()->get('password_reset_email'),
        ]);
    }

    public function resendPasswordOtp(Request $request): RedirectResponse
    {
        $email = $request->session()->get('password_reset_email');

        if (is_string($email) && $email !== '') {
            $this->authService->resendOtp($email, 'password_reset');
        }

        return back()->with('success', 'A new code has been sent when a matching reset request is available.');
    }

    public function updatePassword(VerifyOtpRequest $request): RedirectResponse
    {
        $email = $request->session()->get('password_reset_email');

        if (! is_string($email) || $email === '') {
            return redirect()->route('forget-password.show');
        }

        $user = $this->authService->verifyOtpPassword($request->validated('code'), $email);

        $request->session()->regenerate();
        $request->session()->put([
            'password_reset_verified_user_id' => $user->getKey(),
            'password_reset_verified_at' => now()->timestamp,
        ]);

        return redirect()->route('new-password.show');
    }

    public function newPassword(Request $request): View|RedirectResponse
    {
        if (! $this->hasValidPasswordResetSession($request)) {
            return redirect()->route('forget-password.show')
                ->with('error', 'Please verify a new reset code before choosing a password.');
        }

        return view('web.auth.new-password');
    }

    public function updateNewPassword(Request $request): RedirectResponse
    {
        if (! $this->hasValidPasswordResetSession($request)) {
            return redirect()->route('forget-password.show')
                ->with('error', 'Your password reset session has expired. Request a new code.');
        }

        $validated = $request->validate([
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = User::query()->findOrFail(
            (int) $request->session()->get('password_reset_verified_user_id')
        );
        $user->forceFill(['password' => $validated['password']])->save();

        $request->session()->forget([
            'password_reset_email',
            'password_reset_verified_user_id',
            'password_reset_verified_at',
        ]);

        return redirect()->route('login.show')
            ->with('success', 'Your password has been updated. You can now sign in.');
    }

    private function hasValidPasswordResetSession(Request $request): bool
    {
        $userId = $request->session()->get('password_reset_verified_user_id');
        $verifiedAt = $request->session()->get('password_reset_verified_at');

        return is_numeric($userId)
            && is_numeric($verifiedAt)
            && (int) $verifiedAt >= now()->subMinutes(10)->timestamp;
    }
}
