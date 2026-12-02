<?php

declare(strict_types=1);

namespace App\Http\Controllers\web\Home;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Services\Storefront\HomeService;
use App\Services\Storefront\ProductDetailService;
use Illuminate\View\View;

final class ProductController extends Controller
{
    public function __construct(
        private readonly HomeService $homeService,
        private readonly ProductDetailService $productDetailService,
    ) {}

    public function index(): View
    {
        return view('web.home.index', [
            'data' => $this->homeService->homePage(),
        ]);
    }

    public function show(Product $product): View
    {
        $product->loadMissing('category');
        $recommendations = $this->productDetailService->for($product);

        return view('web.product.index', [
            'data' => $product,
            'relatedProducts' => $recommendations['related'],
            'recommendedProducts' => $recommendations['recommended'],
        ]);
    }
}
