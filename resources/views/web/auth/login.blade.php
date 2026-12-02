@extends('web.app')

@section('title', 'Log in | Foodify')

@section('content')
    <x-auth-layout eyebrow="Welcome back" title="Good to see you again." description="Sign in to pick up where you left off and get back to the food you love.">
        <form action="{{ route('login.submit') }}" method="POST" class="auth-form">
            @csrf
            <div>
                <label for="email" class="field-label">Email address</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="you@example.com" autocomplete="email" required autofocus>
            </div>
            <div>
                <label for="password" class="field-label">Password</label>
                <input id="password" type="password" name="password" autocomplete="current-password" required>
            </div>
            <div class="auth-form__row">
                <label class="auth-check"><input type="checkbox" name="remember" value="1"><span>Remember me</span></label>
                <a href="{{ route('forget-password.show') }}">Forgot password?</a>
            </div>
            <button type="submit" class="button button--primary auth-submit">Log in <span aria-hidden="true">↗</span></button>
            <p class="auth-form__foot">New to Foodify? <a href="{{ route('register.show') }}">Create an account</a></p>
        </form>
    </x-auth-layout>
@endsection
