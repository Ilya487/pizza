<?php

namespace App\Service;

use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ProductImageService
{
    private const int IMAGES_PER_PRODUCT = 4;
    private const string IMAGES_PATH = 'product_images';

    public function getAvailableImagesCnt(Product $product): int
    {
        $currentCnt = $product->images()->count();
        return self::IMAGES_PER_PRODUCT - $currentCnt;
    }

    public function canUpload(Product $product, int $incomeCount): bool
    {
        $currentCnt = $product->images()->count();
        $availableCnt = self::IMAGES_PER_PRODUCT - $currentCnt;

        return $availableCnt >= $incomeCount;
    }

    public function getImagesLimit(): int
    {
        return self::IMAGES_PER_PRODUCT;
    }

    /**
     * @param array<int, \Illuminate\Http\UploadedFile> $files
     */
    public function attachImages(Product $product, array $files): void
    {
        $failedImages = [];

        foreach ($files as $file) {
            $path = false;
            try {
                $path = $file->store(self::IMAGES_PATH, 'public');

                if ($path === false) {
                    throw new \RuntimeException('Failed to store file on disk');
                }

                $product->images()->create(['path' => $path]);
            } catch (\Throwable $e) {
                if ($path !== false) {
                    Storage::disk('public')->delete($path);
                }

                $failedImages[] = $file->getClientOriginalName();
                report($e);
            }
        }

        if (! empty($failedImages)) {
            throw new \RuntimeException('не удалось сохранить изображения: ' . implode(', ', $failedImages));
        }
    }

    public function deleteImage(ProductImage $image)
    {
        $image->delete();
        Storage::disk('public')->delete($image->path);
    }

    public function setMainImage(ProductImage $image): ProductImage
    {
        if ($image->is_main) return $image;

        DB::transaction(function () use ($image) {
            ProductImage::mainImage()->update(['is_main' => false]);
            $image->update(['is_main' => true]);
        });

        return $image;
    }
}
