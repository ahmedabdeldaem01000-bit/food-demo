import './bootstrap';

// Load storefront behavior only on storefront/auth pages.
if (document.querySelector('[data-site-header], #app-toast, [data-async-form], [data-catalog-results]')) {
    import('./storefront');
}

// Swiper is a relatively heavy dependency; only pages with sliders need it.
if (document.querySelector('[data-swiper]')) {
    import('./storefront-swiper');
}

// OTP input behavior and its countdown are limited to the OTP screens.
if (document.querySelector('[data-otp-input], [data-resend-timer]')) {
    import('./otp-input');
}
