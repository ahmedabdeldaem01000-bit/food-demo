@extends('web.app')

@section('title', $category->display_name . ' | Foodify')

@section('content')
    <div class="page-container catalog-page">
        <div class="catalog-heading">
            <a href="{{ route('category.index') }}" class="back-link">← {{ __('ui.catalog.all_categories') }}</a>
            <p class="eyebrow">{{ __('ui.catalog.good_start') }}</p>
            <h1 class="section-title">{{ $category->display_name }}<em>.</em></h1>
            <p>{{ __('ui.catalog.find_day') }}</p>
        </div>
        @include('web.shop.partials.product-results', ['products' => $products])
    </div>
@endsection
