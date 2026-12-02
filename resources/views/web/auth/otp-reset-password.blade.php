@extends('web.app')

@section('title', 'Verify reset code | Foodify')

@section('content')
    <x-auth-layout eyebrow="Almost there" title="Check your inbox." description="Enter the four-digit reset code we sent to the email address linked to your account.">
        <div class="otp-destination">Code sent to <strong>{{ $email }}</strong></div>
        <form method="POST" action="{{ route('update-password.submit') }}" class="auth-form">
            @csrf
            <fieldset class="otp-fieldset">
                <legend class="field-label">Your reset code</legend>
                <div class="otp-inputs" data-otp-input>
                    @for($i = 0; $i < 4; $i++)
                        <input type="text" name="code[]" maxlength="1" inputmode="numeric" pattern="[0-9]" autocomplete="{{ $i === 0 ? 'one-time-code' : 'off' }}" aria-label="Digit {{ $i + 1 }}" data-otp-digit required>
                    @endfor
                </div>
            </fieldset>
            <button type="submit" class="button button--primary auth-submit">Verify code <span aria-hidden="true">↗</span></button>
        </form>
        <div class="otp-resend" data-resend-timer>
            <form action="{{ route('password.otp.resend') }}" method="POST">@csrf<button type="submit">Send a new code</button></form>
            <span data-resend-countdown></span>
        </div>
        <p class="auth-form__foot"><a href="{{ route('forget-password.show') }}">Use another email address</a></p>
    </x-auth-layout>
@endsection
