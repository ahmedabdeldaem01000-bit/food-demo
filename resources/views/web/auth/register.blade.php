@extends('web.app')

@section('title', 'Create account | Foodify')

@section('content')
    <x-auth-layout eyebrow="Join the table" title="Your next favourite meal is closer." description="Create an account to save dishes, check out easily, and keep your orders in one place.">
        <form action="{{ route('register.submit') }}" method="POST" class="auth-form">
            @csrf
            <div>
                <label for="name" class="field-label">Full name</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" autocomplete="name" required>
            </div>
            <div class="auth-form__two-col">
                <div>
                    <label for="phone" class="field-label">Phone number</label>
                    <input id="phone" type="tel" name="phone" value="{{ old('phone') }}" autocomplete="tel" required>
                </div>
                <div>
                    <label for="email" class="field-label">Email address</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="email" required>
                </div>
            </div>
            <div>
                <label for="password" class="field-label">Password</label>
                <input id="password" type="password" name="password" autocomplete="new-password" minlength="8" required>
                <small class="input-hint">Use at least 8 characters.</small>
            </div>
            <button type="submit" class="button button--primary auth-submit">Continue <span aria-hidden="true">↗</span></button>
            <p class="auth-form__foot">Already have an account? <a href="{{ route('login.show') }}">Log in</a></p>
        </form>
    </x-auth-layout>
@endsection
