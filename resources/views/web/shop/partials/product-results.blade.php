<div id="catalog-results" data-catalog-results>
    @if($products->isNotEmpty())
        <div class="food-grid">
            @foreach($products as $product)
                <x-product-card :product="$product" />
            @endforeach
        </div>
        <div class="catalog-pagination" data-ajax-pagination>
            {{ $products->links() }}
        </div>
    @else
        <div class="empty-state">
            <span aria-hidden="true">✳</span>
            <h2>{{ __('ui.catalog.no_dishes') }}</h2>
            <p>{{ __('ui.catalog.try_category') }}</p>
            <a href="{{ route('category.index') }}" class="button button--primary">{{ __('ui.catalog.explore_categories') }}</a>
        </div>
    @endif
</div>
