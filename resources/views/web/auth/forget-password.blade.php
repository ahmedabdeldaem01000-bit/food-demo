@extends('web.app')

@section('title', 'Reset password | Foodify')

@section('content')
    <x-auth-layout eyebrow="Account recovery" title="Let's get you back in." description="Enter the email address connected to your account. We'll send a code to help you reset your password.">
        <form action="{{ route('otp-forget-password.submit') }}" method="POST" class="auth-form">
            @csrf
            <div>
                <label for="email" class="field-label">Email address</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="email" placeholder="you@example.com" required autofocus>
            </div>
            <button type="submit" class="button button--primary auth-submit">Send reset code <span aria-hidden="true">↗</span></button>
            <p class="auth-form__foot"><a href="{{ route('login.show') }}">← Back to log in</a></p>
        </form>
    </x-auth-layout>
@endsection
