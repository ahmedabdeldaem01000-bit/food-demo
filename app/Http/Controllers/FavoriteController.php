<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Services\Favorites\FavoriteService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class FavoriteController extends Controller
{
    public function __construct(private readonly FavoriteService $favoriteService) {}

    public function index(Request $request): JsonResponse
    {
        return response()->json([
            'status' => 'success',
            'data' => $this->favoriteService->allFor($request->user()),
        ]);
    }

    public function toggle(int $productId, Request $request): JsonResponse
    {
        $isFavorite = $this->favoriteService->toggle($request->user(), $productId);

        return response()->json([
            'status' => $isFavorite ? 'added' : 'removed',
            'is_favorite' => $isFavorite,
        ]);
    }
}
