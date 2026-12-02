<?php

declare(strict_types=1);

namespace App\Services\Catalog;

use App\Models\Product;
use App\Services\Media\PublicImageStorage;
use Illuminate\Http\UploadedFile;
use Throwable;

class ProductService
{
    public function __construct(
        private readonly PublicImageStorage $imageStorage,
    ) {}

    public function destroy(Product $product): void
    {
        $imagePath = $product->image;

        $product->delete();

        $this->imageStorage->delete($imagePath);
    }

    /**
     * @param array<string, mixed> $data
     */
    public function updateProduct(
        array $data,
        Product $product,
        ?UploadedFile $image = null,
    ): Product {
        unset($data['image']);

        $previousImagePath = $product->image;
        $newImagePath = $image
            ? $this->imageStorage->store(
                $image,
                'images/products',
                (int) config('media.images.product.max_dimension', 1600),
            )
            : null;

        if ($newImagePath !== null) {
            $data['image'] = $newImagePath;
        }

        try {
            $product->update($data);
        } catch (Throwable $exception) {
            $this->imageStorage->delete($newImagePath);

            throw $exception;
        }

        if ($newImagePath !== null) {
            $this->imageStorage->delete($previousImagePath);
        }

        return $product->refresh();
    }

    /**
     * @param array<string, mixed> $data
     */
    public function createProduct(array $data, ?UploadedFile $image = null): Product
    {
        unset($data['image']);

        $imagePath = $image
            ? $this->imageStorage->store(
                $image,
                'images/products',
                (int) config('media.images.product.max_dimension', 1600),
            )
            : null;

        if ($imagePath !== null) {
            $data['image'] = $imagePath;
        }

        try {
            return Product::query()->create($data);
        } catch (Throwable $exception) {
            $this->imageStorage->delete($imagePath);

            throw $exception;
        }
    }
}
