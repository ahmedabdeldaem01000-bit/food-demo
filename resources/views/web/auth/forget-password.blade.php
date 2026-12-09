@extends('web.app')

@section('title', __('ui.auth.recovery_title'))

@section('content')
    <x-auth-layout :eyebrow="__('ui.auth.recovery_eyebrow')" :title="__('ui.auth.recovery_heading')" :description="__('ui.auth.recovery_description')">
        <form action="{{ route('otp-forget-password.submit') }}" method="POST" class="auth-form">
            @csrf
            <div>
                <label for="email" class="field-label">{{ __('ui.auth.email') }}</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="email" placeholder="{{ __('ui.auth.email_placeholder') }}" required autofocus>
            </div>
            <button type="submit" class="button button--primary auth-submit">{{ __('ui.auth.send_reset') }} <span aria-hidden="true">↗</span></button>
            <p class="auth-form__foot"><a href="{{ route('login.show') }}">{{ __('ui.auth.back_login') }}</a></p>
        </form>
    </x-auth-layout>
@endsection
