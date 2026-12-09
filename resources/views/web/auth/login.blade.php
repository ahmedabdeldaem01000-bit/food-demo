@extends('web.app')

@section('title', __('ui.auth.login_title'))

@section('content')
    <x-auth-layout :eyebrow="__('ui.auth.login_eyebrow')" :title="__('ui.auth.login_heading')" :description="__('ui.auth.login_description')">
        <form action="{{ route('login.submit') }}" method="POST" class="auth-form">
            @csrf
            <div>
                <label for="email" class="field-label">{{ __('ui.auth.email') }}</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="{{ __('ui.auth.email_placeholder') }}" autocomplete="email" required autofocus>
            </div>
            <div>
                <label for="password" class="field-label">{{ __('ui.auth.password') }}</label>
                <input id="password" type="password" name="password" autocomplete="current-password" required>
            </div>
            <div class="auth-form__row">
                <label class="auth-check"><input type="checkbox" name="remember" value="1"><span>{{ __('ui.auth.remember') }}</span></label>
                <a href="{{ route('forget-password.show') }}">{{ __('ui.auth.forgot') }}</a>
            </div>
            <button type="submit" class="button button--primary auth-submit">{{ __('ui.auth.login') }} <span aria-hidden="true">↗</span></button>
            <p class="auth-form__foot">{{ __('ui.auth.new_here') }} <a href="{{ route('register.show') }}">{{ __('ui.auth.create_account') }}</a></p>
        </form>
    </x-auth-layout>
@endsection
