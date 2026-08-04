<?php

namespace App\Services;

use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Pagination\LengthAwarePaginator;

class ProductService
{
    public function getPaginated(int $perPage = 10, ?string $search = null, ?int $categoryId = null): LengthAwarePaginator
    {
        return Product::query()
            ->with(['category', 'images'])
            ->when($search, fn ($q) => $q->where('name', 'like', "%{$search}%"))
            ->when($categoryId, fn ($q) => $q->where('category_id', $categoryId))
            ->orderBy('sort_order', 'asc')
            ->latest()
            ->paginate($perPage);
    }

    public function getActivePaginated(int $perPage = 12, ?string $search = null, ?string $categorySlug = null, string $sort = 'latest'): LengthAwarePaginator
    {
        return Product::query()
            ->where('status', true)
            ->with(['category', 'images'])
            ->when($search, fn ($q) => $q->where('name', 'like', "%{$search}%"))
            ->when($categorySlug, fn ($q) => $q->whereHas('category', fn ($c) => $c->where('slug', $categorySlug)))
            ->when($sort === 'latest', fn ($q) => $q->orderBy('sort_order', 'asc')->latest())
            ->when($sort === 'price_asc', fn ($q) => $q->orderBy('price', 'asc'))
            ->when($sort === 'price_desc', fn ($q) => $q->orderBy('price', 'desc'))
            ->paginate($perPage);
    }

    public function getFeatured(int $limit = 8)
    {
        return Product::query()
            ->where('status', true)
            ->with(['category', 'images'])
            ->orderBy('sort_order', 'asc')
            ->latest() // In a real app, maybe filter by a 'featured' boolean or top sales
            ->take($limit)
            ->get();
    }

    public function create(array $data, array $images = [], array $variants = []): Product
    {
        $data['slug'] = Str::slug($data['name']);

        $product = Product::create($data);

        foreach ($images as $image) {
            $path = $image->store('products', 'public');
            $product->images()->create(['image' => $path]);
        }

        if (!empty($variants)) {
            foreach ($variants as $variant) {
                $product->variants()->create($variant);
            }
        }

        return $product;
    }

    public function update(Product $product, array $data, array $images = [], array $variants = []): Product
    {
        $data['slug'] = Str::slug($data['name']);
        $product->update($data);

        if (!empty($images)) {
            // Delete old images first
            foreach ($product->images as $oldImage) {
                Storage::disk('public')->delete($oldImage->image);
                $oldImage->delete();
            }

            // Store new images
            foreach ($images as $image) {
                $path = $image->store('products', 'public');
                $product->images()->create(['image' => $path]);
            }
        }

        // Sync variants: simple way is to delete all and recreate, or update existing.
        // For simplicity, we recreate them all.
        $product->variants()->delete();
        if (!empty($variants)) {
            foreach ($variants as $variant) {
                $product->variants()->create($variant);
            }
        }

        return $product;
    }

    public function deleteImage(ProductImage $image): void
    {
        Storage::disk('public')->delete($image->image);
        $image->delete();
    }

    public function delete(Product $product): void
    {
        foreach ($product->images as $image) {
            Storage::disk('public')->delete($image->image);
        }
        $product->delete();
    }
}
