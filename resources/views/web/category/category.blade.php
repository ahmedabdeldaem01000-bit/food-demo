@extends('web.app')

@section('title', __('ui.catalog.menu_title'))

@section('content')
    <div class="page-container category-page">
        <div class="catalog-heading">
            <p class="eyebrow">{{ __('ui.catalog.made_fresh') }}</p>
            <h1 class="section-title">{{ __('ui.catalog.menu_mood') }}<em>.</em></h1>
            <p>{{ __('ui.catalog.menu_copy') }}</p>
        </div>

        @if($categories->isNotEmpty())
            <div class="category-grid">
                @foreach($categories as $category)
                    <a href="{{ route('category.show', $category) }}" class="category-feature">
                        <div class="category-feature__image">
                            <img
                                src="{{ $category->image_url }}"
                                srcset="{{ $category->image_srcset }}"
                                sizes="(max-width: 640px) 92vw, (max-width: 1024px) 45vw, 360px"
                                alt="{{ $category->display_name }}"
                                loading="lazy"
                                decoding="async"
                                width="700"
                                height="540"
                            >
                            <span aria-hidden="true">↗</span>
                        </div>
                        <div class="category-feature__meta">
                            <div><h2>{{ $category->display_name }}</h2><p>{{ $category->products_count }} {{ \Illuminate\Support\Str::plural('dish', $category->products_count) }} to explore</p></div>
                            <span class="category-feature__arrow" aria-hidden="true">↗</span>
                        </div>
                    </a>
                @endforeach
            </div>
        @else
            <div class="empty-state"><h2>{{ __('ui.catalog.getting_ready') }}</h2><p>{{ __('ui.catalog.check_back') }}</p></div>
        @endif
    </div>
@endsection
