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
            <h2>No dishes here just yet.</h2>
            <p>Try another category. There is always something good to find.</p>
            <a href="{{ route('category.index') }}" class="button button--primary">Explore all categories</a>
        </div>
    @endif
</div>
