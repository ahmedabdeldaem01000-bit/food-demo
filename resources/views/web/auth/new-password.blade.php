@extends('web.app')

@section('title', __('ui.auth.new_password_title'))

@section('content')
    <x-auth-layout :eyebrow="__('ui.auth.new_password_eyebrow')" :title="__('ui.auth.new_password_heading')" :description="__('ui.auth.new_password_description')">
        <form action="{{ route('update-new-password.submit') }}" method="POST" class="auth-form">
            @csrf
            <div>
                <label for="password" class="field-label">{{ __('ui.auth.new_password') }}</label>
                <input id="password" type="password" name="password" autocomplete="new-password" minlength="8" required>
                <small class="input-hint">{{ __('ui.auth.at_least_8') }}</small>
            </div>
            <div>
                <label for="password_confirmation" class="field-label">{{ __('ui.auth.confirm_password') }}</label>
                <input id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password" minlength="8" required>
            </div>
            <button type="submit" class="button button--primary auth-submit">{{ __('ui.auth.save_password') }} <span aria-hidden="true">↗</span></button>
        </form>
    </x-auth-layout>
@endsection
