<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Services\ProductService;
use App\Models\Category;
use App\Models\Product;

class StorefrontController extends Controller
{
    public function __construct(protected ProductService $productService)
    {
    }

    public function index()
    {
        $featuredProducts = $this->productService->getFeatured(8);
        $categories = Category::has('products')->get();

        return view('welcome', compact('featuredProducts', 'categories'));
    }

    public function products(Request $request)
    {
        $search = $request->input('search');
        $categorySlug = $request->input('category');
        $sort = $request->input('sort', 'latest');

        $products = $this->productService->getActivePaginated(12, $search, $categorySlug, $sort);
        $categories = Category::has('products')->get();

        return view('storefront.products.index', compact('products', 'categories', 'search', 'categorySlug', 'sort'));
    }

    public function productDetail(string $slug)
    {
        $product = Product::with(['category', 'images', 'variants'])
            ->where('slug', $slug)
            ->where('status', true)
            ->firstOrFail();

        $relatedProducts = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->where('status', true)
            ->inRandomOrder()
            ->take(4)
            ->get();

        return view('storefront.products.show', compact('product', 'relatedProducts'));
    }
}
