@extends('web.app')

@section('title', __('ui.catalog.saved_title') . ' | Foodify')

@section('content')
    <div class="page-container catalog-page">
        <div class="catalog-heading">
            <p class="eyebrow">{{ __('ui.catalog.saved_intro') }}</p>
            <h1 class="section-title">{{ __('ui.catalog.saved_title') }}<em>.</em></h1>
            <p>{{ __('ui.catalog.saved_copy') }}</p>
        </div>
        @include('web.favorite.partials.results', ['favorites' => $favorites])
    </div>
@endsection
