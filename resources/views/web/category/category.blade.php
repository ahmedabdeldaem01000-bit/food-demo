@extends('web.app')

@section('title', 'Our menu | Foodify')

@section('content')
    <div class="page-container category-page">
        <div class="catalog-heading">
            <p class="eyebrow">Made fresh, picked by you</p>
            <h1 class="section-title">A menu for every mood<em>.</em></h1>
            <p>Start with what sounds good. We will take care of the rest.</p>
        </div>

        @if($categories->isNotEmpty())
            <div class="category-grid">
                @foreach($categories as $category)
                    <a href="{{ route('category.show', $category) }}" class="category-feature">
                        <div class="category-feature__image">
                            <img src="{{ $category->image_url }}" alt="" loading="lazy" decoding="async" width="700" height="540">
                            <span aria-hidden="true">↗</span>
                        </div>
                        <div class="category-feature__meta">
                            <div><h2>{{ $category->name }}</h2><p>{{ $category->products_count }} {{ \Illuminate\Support\Str::plural('dish', $category->products_count) }} to explore</p></div>
                            <span class="category-feature__arrow" aria-hidden="true">↗</span>
                        </div>
                    </a>
                @endforeach
            </div>
        @else
            <div class="empty-state"><h2>The menu is getting ready.</h2><p>Check back soon for fresh dishes.</p></div>
        @endif
    </div>
@endsection
