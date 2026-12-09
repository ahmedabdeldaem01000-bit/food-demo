<?php

declare(strict_types=1);

namespace App\Http\Controllers\web\Favorite;

use App\Http\Controllers\Controller;
use App\Services\Favorites\FavoriteService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

final class FavoriteController extends Controller
{
    public function __construct(private readonly FavoriteService $favoriteService) {}

    public function showFavorite(Request $request): View
    {
        $favorites = $this->favoriteService->paginateFor($request->user(), 12);

        if ($request->ajax()) {
            return view('web.favorite.partials.results', compact('favorites'));
        }

        return view('web.favorite.index', compact('favorites'));
    }

    public function toggle(int $productId, Request $request): JsonResponse|RedirectResponse
    {
        $isFavorite = $this->favoriteService->toggle($request->user(), $productId);
        $message = $isFavorite
            ? __('ui.flash.favorite_saved')
            : __('ui.flash.favorite_removed');

        if ($request->expectsJson()) {
            return response()->json([
                'message' => $message,
                'product_id' => $productId,
                'is_favorite' => $isFavorite,
            ]);
        }

        return back()->with('success', $message);
    }
}
