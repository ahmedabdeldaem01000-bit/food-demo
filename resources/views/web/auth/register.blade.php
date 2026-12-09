@extends('web.app')

@section('title', __('ui.auth.register_title'))

@section('content')
    <x-auth-layout :eyebrow="__('ui.auth.register_eyebrow')" :title="__('ui.auth.register_heading')" :description="__('ui.auth.register_description')">
        <form action="{{ route('register.submit') }}" method="POST" class="auth-form">
            @csrf
            <div>
                <label for="name" class="field-label">{{ __('ui.auth.name') }}</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" autocomplete="name" required>
            </div>
            <div class="auth-form__two-col">
                <div>
                    <label for="phone" class="field-label">{{ __('ui.auth.phone') }}</label>
                    <input id="phone" type="tel" name="phone" value="{{ old('phone') }}" autocomplete="tel" required>
                </div>
                <div>
                    <label for="email" class="field-label">{{ __('ui.auth.email') }}</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="email" required>
                </div>
            </div>
            <div>
                <label for="password" class="field-label">{{ __('ui.auth.password') }}</label>
                <input id="password" type="password" name="password" autocomplete="new-password" minlength="8" required>
                <small class="input-hint">{{ __('ui.auth.password_hint') }}</small>
            </div>
            <button type="submit" class="button button--primary auth-submit">{{ __('ui.auth.continue') }} <span aria-hidden="true">↗</span></button>
            <p class="auth-form__foot">{{ __('ui.auth.already_have') }} <a href="{{ route('login.show') }}">{{ __('ui.auth.login') }}</a></p>
        </form>
    </x-auth-layout>
@endsection
