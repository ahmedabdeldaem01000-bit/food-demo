<?php

declare(strict_types=1);

namespace App\Http\Controllers\web\Category;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Services\Catalog\ProductQueryService;
use Illuminate\Http\Request;
use Illuminate\View\View;

final class CategoryController extends Controller
{
    public function __construct(private readonly ProductQueryService $productQueries) {}

    public function index(): View
    {
        return view('web.category.category', [
            'categories' => $this->productQueries->allCategories(),
        ]);
    }

    public function show(Category $category, Request $request): View
    {
        $products = $this->productQueries->storefrontProducts()
            ->where('products.category_id', $category->getKey())
            ->latest('products.created_at')
            ->paginate(12)
            ->withQueryString();

        if ($request->ajax()) {
            return view('web.shop.partials.product-results', compact('products'));
        }

        return view('web.shop.index', compact('category', 'products'));
    }
}
