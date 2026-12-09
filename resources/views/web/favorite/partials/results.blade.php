<div id="catalog-results" data-catalog-results data-favorites-results>
    @if($favorites->isNotEmpty())
        <div class="food-grid">
            @foreach($favorites as $product)
                <x-product-card :product="$product" />
            @endforeach
        </div>
        <div class="catalog-pagination" data-ajax-pagination>
            {{ $favorites->links() }}
        </div>
    @else
        <div class="empty-state">
            <span aria-hidden="true">♡</span>
            <h2>{{ __('ui.catalog.saved_empty') }}</h2>
            <p>{{ __('ui.catalog.saved_empty_copy') }}</p>
            <a href="{{ route('category.index') }}" class="button button--primary">{{ __('ui.common.explore_menu') }}</a>
        </div>
    @endif
</div>
