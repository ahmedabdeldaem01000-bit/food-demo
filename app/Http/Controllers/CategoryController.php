<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\CategoryRequest;
use App\Models\Category;
use App\Services\Media\PublicImageStorage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\UploadedFile;
use Throwable;

class CategoryController extends Controller
{
    public function index(): JsonResponse
    {
        $categories = Category::query()
            ->orderBy('name')
            ->get();

        return response()->json(['success' => true, 'data' => $categories]);
    }

    public function store(CategoryRequest $request, PublicImageStorage $imageStorage): JsonResponse
    {
        $data = $request->validated();
        $image = $request->file('image');
        unset($data['image']);

        $imagePath = $image instanceof UploadedFile
            ? $imageStorage->store(
                $image,
                'images/categories',
                (int) config('media.images.category.max_dimension', 1200),
            )
            : null;

        if ($imagePath !== null) {
            $data['image'] = $imagePath;
        }

        try {
            $category = Category::query()->create($data);
        } catch (Throwable $exception) {
            $imageStorage->delete($imagePath);

            throw $exception;
        }

        return response()->json([
            'success' => true,
            'message' => 'تم إنشاء التصنيف بنجاح ✅',
            'data' => $category,
        ], 201);
    }

    public function update(
        CategoryRequest $request,
        Category $category,
        PublicImageStorage $imageStorage,
    ): JsonResponse {
        $data = $request->validated();
        $image = $request->file('image');
        unset($data['image']);

        $previousImagePath = $category->image;
        $newImagePath = $image instanceof UploadedFile
            ? $imageStorage->store(
                $image,
                'images/categories',
                (int) config('media.images.category.max_dimension', 1200),
            )
            : null;

        if ($newImagePath !== null) {
            $data['image'] = $newImagePath;
        }

        try {
            $category->update($data);
        } catch (Throwable $exception) {
            $imageStorage->delete($newImagePath);

            throw $exception;
        }

        if ($newImagePath !== null) {
            $imageStorage->delete($previousImagePath);
        }

        return response()->json([
            'success' => true,
            'message' => 'تم تحديث التصنيف بنجاح ✅',
            'data' => $category->refresh(),
        ]);
    }

    public function destroy(string $id, PublicImageStorage $imageStorage): JsonResponse
    {
        $category = Category::query()->findOrFail($id);
        $imagePath = $category->image;

        $category->delete();
        $imageStorage->delete($imagePath);

        return response()->json([
            'success' => true,
            'message' => 'تم حذف التصنيف بنجاح ✅',
        ]);
    }
}
