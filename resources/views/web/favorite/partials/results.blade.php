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
            <h2>Your saved list is empty.</h2>
            <p>When a dish catches your eye, tap the heart and it will be waiting here.</p>
            <a href="{{ route('category.index') }}" class="button button--primary">Explore the menu</a>
        </div>
    @endif
</div>
