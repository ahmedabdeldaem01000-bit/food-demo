@include('web.layout.head')
@include('web.layout.header')

<main id="main-content" class="site-main">
    @if ($errors->any())
        <div class="page-container flash-wrap" role="alert">
            <div class="flash flash--error">
                <strong>Something needs your attention.</strong>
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

<div id="app-toast" class="app-toast" role="status" aria-live="polite" aria-atomic="true" hidden></div>
@include('web.layout.footer')
