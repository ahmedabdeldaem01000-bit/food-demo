@extends('web.app')

@section('title', __('ui.auth.reset_code_title'))

@section('content')
    <x-auth-layout :eyebrow="__('ui.auth.reset_code_eyebrow')" :title="__('ui.auth.reset_code_heading')" :description="__('ui.auth.reset_code_description')">
        <div class="otp-destination">{{ __('ui.auth.code_sent') }} <strong>{{ $email }}</strong></div>
        <form method="POST" action="{{ route('update-password.submit') }}" class="auth-form">
            @csrf
            <fieldset class="otp-fieldset">
                <legend class="field-label">{{ __('ui.auth.reset_code') }}</legend>
                <div class="otp-inputs" data-otp-input>
                    @for($i = 0; $i < 4; $i++)
                        <input type="text" name="code[]" maxlength="1" inputmode="numeric" pattern="[0-9]" autocomplete="{{ $i === 0 ? 'one-time-code' : 'off' }}" aria-label="{{ __('ui.auth.digit', ['number' => $i + 1]) }}" data-otp-digit required>
                    @endfor
                </div>
            </fieldset>
            <button type="submit" class="button button--primary auth-submit">{{ __('ui.auth.verify_code') }} <span aria-hidden="true">↗</span></button>
        </form>
        <div class="otp-resend" data-resend-timer>
            <form action="{{ route('password.otp.resend') }}" method="POST">@csrf<button type="submit">{{ __('ui.auth.resend') }}</button></form>
            <span data-resend-countdown></span>
        </div>
        <p class="auth-form__foot"><a href="{{ route('forget-password.show') }}">{{ __('ui.auth.another_email') }}</a></p>
    </x-auth-layout>
@endsection
