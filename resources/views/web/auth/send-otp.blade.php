<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->isLocale('ar') ? 'rtl' : 'ltr' }}">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>{{ __('ui.auth.otp_subject') }}</title></head>
<body style="margin:0;background:#f7f5ef;padding:32px 16px;font-family:Arial,Tahoma,sans-serif;color:#203b2c;text-align:start;">
    <main style="max-width:480px;margin:0 auto;background:#fff;border:1px solid #e8e4da;border-radius:20px;padding:32px 24px;text-align:center;">
        <h1 style="margin:0 0 12px;font-size:24px;">{{ __('ui.auth.otp_heading') }}</h1>
        <p style="margin:0 0 24px;color:#667266;line-height:1.7;">{{ __('ui.auth.otp_message') }}</p>
        <div dir="ltr" style="display:inline-block;border-radius:14px;background:#f0f2eb;padding:16px 28px;font-size:32px;font-weight:700;letter-spacing:10px;color:#203b2c;">{{ $code }}</div>
        <p style="margin:24px 0 0;color:#7b8279;font-size:13px;line-height:1.7;">{{ __('ui.auth.otp_ignore') }}</p>
        <p style="margin:28px 0 0;font-weight:700;">Foodify</p>
    </main>
</body>
</html>
