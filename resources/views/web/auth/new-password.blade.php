@extends('web.app')

@section('title', 'Choose a new password | Foodify')

@section('content')
    <x-auth-layout eyebrow="One last step" title="Choose a new password." description="Use a strong password you can remember. Your reset link is valid for a limited time.">
        <form action="{{ route('update-new-password.submit') }}" method="POST" class="auth-form">
            @csrf
            <div>
                <label for="password" class="field-label">New password</label>
                <input id="password" type="password" name="password" autocomplete="new-password" minlength="8" required>
                <small class="input-hint">At least 8 characters.</small>
            </div>
            <div>
                <label for="password_confirmation" class="field-label">Confirm new password</label>
                <input id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password" minlength="8" required>
            </div>
            <button type="submit" class="button button--primary auth-submit">Save new password <span aria-hidden="true">↗</span></button>
        </form>
    </x-auth-layout>
@endsection
