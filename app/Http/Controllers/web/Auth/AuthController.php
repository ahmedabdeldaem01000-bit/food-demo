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
            ->with('success', __('ui.flash.otp_sent'));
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
            return redirect()
                ->route('filament.admin.auth.login')
                ->withErrors([
                    'email' => __('ui.flash.admin_portal'),
                ]);
        }

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            return redirect()->intended(route('home.index'));
        }

        return back()->withErrors([
            'email' => __('ui.flash.login_invalid'),
        ])->onlyInput('email');
    }

    public function logout(Request $request): RedirectResponse
    {
        $locale = $request->session()->get('locale', config('app.locale', 'en'));

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        $request->session()->put('locale', $locale);

        return redirect()->route('login.show')->with('success', __('ui.flash.signed_out'));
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

        return redirect()->route('home.index')->with('success', __('ui.flash.account_ready'));
    }

    public function resendRegistrationOtp(Request $request): RedirectResponse
    {
        $email = $request->session()->get('pending_registration_email');

        if (is_string($email) && $email !== '') {
            $this->authService->resendOtp($email, 'registration');
        }

        return back()->with('success', __('ui.flash.registration_otp_resent'));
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
            ->with('success', __('ui.flash.password_otp_sent'));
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

        return back()->with('success', __('ui.flash.password_otp_resent'));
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
                ->with('error', __('ui.flash.reset_code_required'));
        }

        return view('web.auth.new-password');
    }

    public function updateNewPassword(Request $request): RedirectResponse
    {
        if (! $this->hasValidPasswordResetSession($request)) {
            return redirect()->route('forget-password.show')
                ->with('error', __('ui.flash.reset_session_expired'));
        }

        $validated = $request->validate([
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = User::query()->findOrFail(
            (int) $request->session()->get('password_reset_verified_user_id')
        );
        $user->forceFill([
            'password' => $validated['password'],
            'remember_token' => \Illuminate\Support\Str::random(60),
        ])->save();
        $user->tokens()->delete();

        $request->session()->forget([
            'password_reset_email',
            'password_reset_verified_user_id',
            'password_reset_verified_at',
        ]);

        return redirect()->route('login.show')
            ->with('success', __('ui.flash.password_updated'));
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
