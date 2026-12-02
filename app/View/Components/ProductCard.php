<?php

declare(strict_types=1);

namespace App\View\Components;

use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

final class ProductCard extends Component
{
    public function __construct(
        public readonly Product $product,
        public readonly ?string $badge = null,
    ) {}

    public function render(): View
    {
        return view('components.product-card');
    }
}
