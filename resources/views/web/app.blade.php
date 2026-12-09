@include('web.layout.head')
<div class="foodify-scroll-progress" data-scroll-progress role="progressbar" aria-label="{{ __('ui.common.scroll_progress') }}" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0"></div>
<div class="foodify-arrival" data-foodify-arrival aria-hidden="true"></div>
@include('web.layout.header')

<main id="main-content" class="site-main">
    @if ($errors->any())
        <div class="page-container flash-wrap" role="alert">
            <div class="flash flash--error">
                <strong>{{ __('ui.flash.validation_heading') }}</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif
    @if (session('success'))
        <div class="page-container flash-wrap" role="status" aria-live="polite">
            <div class="flash flash--success">{{ session('success') }}</div>
        </div>
    @endif
    @if (session('error'))
        <div class="page-container flash-wrap" role="alert">
            <div class="flash flash--error">{{ session('error') }}</div>
        </div>
    @endif
    @yield('content')
</main>

@php
    $storefrontUiMessages = [
        'somethingWrong' => __('ui.js.something_wrong'),
        'done' => __('ui.js.done'),
        'added' => __('ui.js.added'),
        'noSaved' => __('ui.js.no_saved'),
        'savedHint' => __('ui.js.saved_hint'),
        'couldNotLoad' => __('ui.js.could_not_load'),
        'resultsUnavailable' => __('ui.js.results_unavailable'),
        'copySuccess' => __('ui.js.copy_success'),
        'copyUnavailable' => __('ui.js.copy_unavailable'),
        'saveDish' => __('ui.js.save_dish'),
        'removeSaved' => __('ui.js.remove_saved'),
    ];
@endphp
<script type="application/json" id="storefront-ui-messages">@json($storefrontUiMessages)</script>
<div id="app-toast" class="app-toast" role="status" aria-live="polite" aria-atomic="true" hidden></div>
@include('web.layout.footer')
