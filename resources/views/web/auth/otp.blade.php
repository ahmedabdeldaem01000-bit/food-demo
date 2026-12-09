@extends('web.app')

@section('title', __('ui.auth.otp_title'))

@section('content')
    <x-auth-layout :eyebrow="__('ui.auth.otp_eyebrow')" :title="__('ui.auth.otp_heading')" :description="__('ui.auth.otp_description')">
        <div class="otp-destination">{{ __('ui.auth.code_sent') }} <strong>{{ $email }}</strong></div>
        <form method="POST" action="{{ route('otp.verify') }}" class="auth-form">
            @csrf
            <fieldset class="otp-fieldset">
                <legend class="field-label">{{ __('ui.auth.verification_code') }}</legend>
                <div class="otp-inputs" data-otp-input>
                    @for($i = 0; $i < 4; $i++)
                        <input type="text" name="code[]" maxlength="1" inputmode="numeric" pattern="[0-9]" autocomplete="{{ $i === 0 ? 'one-time-code' : 'off' }}" aria-label="{{ __('ui.auth.digit', ['number' => $i + 1]) }}" data-otp-digit required>
                    @endfor
                </div>
            </fieldset>
            <button type="submit" class="button button--primary auth-submit">{{ __('ui.auth.verify_email') }} <span aria-hidden="true">↗</span></button>
        </form>
        <div class="otp-resend" data-resend-timer>
            <form action="{{ route('otp.resend') }}" method="POST">@csrf<button type="submit">{{ __('ui.auth.resend') }}</button></form>
            <span data-resend-countdown></span>
        </div>
        <p class="auth-form__foot"><a href="{{ route('register.show') }}">{{ __('ui.auth.back_register') }}</a></p>
    </x-auth-layout>
@endsection
