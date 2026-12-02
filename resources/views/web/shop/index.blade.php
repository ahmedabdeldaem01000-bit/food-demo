@extends('web.app')

@section('title', $category->name . ' | Foodify')

@section('content')
    <div class="page-container catalog-page">
        <div class="catalog-heading">
            <a href="{{ route('category.index') }}" class="back-link">← All categories</a>
            <p class="eyebrow">A good place to start</p>
            <h1 class="section-title">{{ $category->name }}<em>.</em></h1>
            <p>Find something made for your kind of day.</p>
        </div>
        @include('web.shop.partials.product-results', ['products' => $products])
    </div>
@endsection
