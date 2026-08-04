<?php

namespace App\Livewire\Admin\Product;

use App\Services\ProductService;
use App\Services\CategoryService;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;

class Index extends Component
{
    use WithPagination, WithFileUploads;

    public $search = '';
    public $filterCategory = '';
    
    public $showModal = false;
    public $showDeleteModal = false;
    public $isEditing = false;

    // Form fields
    public $productId;
    public $name = '';
    public $category_id = '';
    public $price = '';
    public $stock = '';
    public $weight = '';
    public $description = '';
    public $note_to_buyer = '';
    public $status = true;
    public $sort_order = 0;
    public $newImages = [];
    
    // Variants
    public $variants = [];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingFilterCategory()
    {
        $this->resetPage();
    }

    public function addVariant()
    {
        $this->variants[] = [
            'size' => '',
            'color' => '',
            'stock' => 0,
            'price_adjustment' => 0
        ];
    }

    public function removeVariant($index)
    {
        unset($this->variants[$index]);
        $this->variants = array_values($this->variants);
    }

    public function openCreate()
    {
        $this->reset(['productId', 'name', 'category_id', 'price', 'stock', 'weight', 'description', 'note_to_buyer', 'status', 'sort_order', 'newImages', 'isEditing', 'variants']);
        $this->status = true;
        $this->sort_order = 0;
        $this->showModal = true;
    }

    public function openEdit($id, ProductService $service)
    {
        $this->reset(['newImages', 'variants']);
        $product = \App\Models\Product::with('variants')->findOrFail($id);
        
        $this->productId = $product->id;
        $this->name = $product->name;
        $this->category_id = $product->category_id;
        $this->price = $product->price;
        $this->stock = $product->stock;
        $this->weight = $product->weight;
        $this->description = $product->description;
        $this->note_to_buyer = $product->note_to_buyer;
        $this->status = $product->status;
        $this->sort_order = $product->sort_order;
        
        foreach ($product->variants as $v) {
            $this->variants[] = [
                'size' => $v->size,
                'color' => $v->color,
                'stock' => $v->stock,
                'price_adjustment' => $v->price_adjustment,
            ];
        }
        
        $this->isEditing = true;
        $this->showModal = true;
    }

    public function save(ProductService $service)
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'weight' => 'required|numeric|min:1',
            'description' => 'nullable|string',
            'note_to_buyer' => 'nullable|string',
            'status' => 'boolean',
            'sort_order' => 'required|integer',
            'newImages.*' => 'nullable|image|max:5120',
            'variants.*.size' => 'nullable|string|max:50',
            'variants.*.color' => 'nullable|string|max:50',
            'variants.*.stock' => 'required|integer|min:0',
            'variants.*.price_adjustment' => 'required|numeric|min:0',
        ]);

        $data = [
            'name' => $this->name,
            'category_id' => $this->category_id,
            'price' => $this->price,
            'stock' => $this->stock,
            'weight' => $this->weight,
            'description' => $this->description,
            'note_to_buyer' => $this->note_to_buyer,
            'status' => $this->status,
            'sort_order' => $this->sort_order,
        ];

        if ($this->isEditing) {
            $product = \App\Models\Product::findOrFail($this->productId);
            $service->update($product, $data, $this->newImages, $this->variants);
            session()->flash('success', 'Product updated successfully.');
        } else {
            $service->create($data, $this->newImages, $this->variants);
            session()->flash('success', 'Product created successfully.');
        }

        $this->showModal = false;
    }

    public function confirmDelete($id)
    {
        $this->productId = $id;
        $this->showDeleteModal = true;
    }

    public function destroy(ProductService $service)
    {
        $product = \App\Models\Product::findOrFail($this->productId);
        $service->delete($product);
        
        $this->showDeleteModal = false;
        session()->flash('success', 'Product deleted successfully.');
    }

    public function render(ProductService $productService, CategoryService $categoryService)
    {
        $categoryId = $this->filterCategory === '' ? null : (int) $this->filterCategory;
        return view('components.admin.product.index.index', [
            'products' => $productService->getPaginated(10, $this->search, $categoryId),
            'categories' => $categoryService->getPaginated(100)->items(),
        ]);
    }
}
