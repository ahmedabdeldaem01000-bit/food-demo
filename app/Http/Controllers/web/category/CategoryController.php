<?php

declare(strict_types=1);

namespace App\Http\Controllers\web\Category;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        $categories = Category::query()
            ->orderBy('name')
            ->get();

        return view('web.category.category', compact('categories'));
    }

    public function show(Category $category): View
    {
        $products = $category->products()
            ->with('category')
            ->latest('created_at')
            ->paginate(12);

        return view('web.shop.index', compact('category', 'products'));
    }
}
