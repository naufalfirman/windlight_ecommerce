<?php

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use App\Models\Product;
use App\Models\Category;
use App\Services\ProductService;

new class extends Component
{
    use WithPagination, WithFileUploads;

    public string $search = '';
    public string $filterCategory = '';

    // Modal state
    public bool $showModal = false;
    public bool $isEditing = false;
    public ?int $editingId = null;

    // Form fields
    public string $name = '';
    public string $description = '';
    public string|float $price = '';
    public int $stock = 0;
    public int $weight = 0;
    public string $category_id = '';
    public bool $status = true;
    public array $newImages = [];

    // Delete state
    public ?int $deletingId = null;
    public bool $showDeleteModal = false;

    protected function rules(): array
    {
        return [
            'name'        => 'required|string|min:2|max:255',
            'description' => 'nullable|string',
            'price'       => 'required|numeric|min:0',
            'stock'       => 'required|integer|min:0',
            'weight'      => 'required|integer|min:1',
            'category_id' => 'required|exists:categories,id',
            'status'      => 'boolean',
            'newImages.*' => 'nullable|image|max:2048',
        ];
    }

    protected function getProductService(): ProductService
    {
        return app(ProductService::class);
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedFilterCategory(): void
    {
        $this->resetPage();
    }

    public function openCreate(): void
    {
        $this->reset(['name', 'description', 'price', 'stock', 'weight', 'category_id', 'status', 'newImages', 'editingId', 'isEditing']);
        $this->status = true;
        $this->showModal = true;
    }

    public function openEdit(int $id): void
    {
        $product = Product::findOrFail($id);
        $this->editingId     = $id;
        $this->name          = $product->name;
        $this->description   = $product->description ?? '';
        $this->price         = $product->price;
        $this->stock         = $product->stock;
        $this->weight        = $product->weight;
        $this->category_id   = $product->category_id;
        $this->status        = $product->status;
        $this->isEditing     = true;
        $this->showModal     = true;
    }

    public function save(): void
    {
        $this->validate();

        $data = [
            'name'        => $this->name,
            'description' => $this->description,
            'price'       => $this->price,
            'stock'       => $this->stock,
            'weight'      => $this->weight,
            'category_id' => $this->category_id,
            'status'      => $this->status,
        ];

        $service = $this->getProductService();

        if ($this->isEditing && $this->editingId) {
            $product = Product::findOrFail($this->editingId);
            $service->update($product, $data, $this->newImages ?? []);
            session()->flash('success', 'Product updated successfully.');
        } else {
            $service->create($data, $this->newImages ?? []);
            session()->flash('success', 'Product created successfully.');
        }

        $this->showModal = false;
        $this->reset(['name', 'description', 'price', 'stock', 'weight', 'category_id', 'newImages', 'editingId', 'isEditing']);
    }

    public function confirmDelete(int $id): void
    {
        $this->deletingId = $id;
        $this->showDeleteModal = true;
    }

    public function destroy(): void
    {
        if ($this->deletingId) {
            $product = Product::findOrFail($this->deletingId);
            $this->getProductService()->delete($product);
            session()->flash('success', 'Product deleted.');
        }

        $this->showDeleteModal = false;
        $this->deletingId = null;
    }

    public function render(): \Illuminate\View\View
    {
        $products = $this->getProductService()->getPaginated(
            10,
            $this->search ?: null,
            $this->filterCategory ? (int) $this->filterCategory : null
        );
        $categories = Category::orderBy('name')->get();

        return view('components.admin.product.index.index', compact('products', 'categories'))
            ->layout('layouts.admin', ['title' => 'Products']);
    }
};