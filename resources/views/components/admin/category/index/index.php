<?php

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Category;
use App\Services\CategoryService;

new class extends Component
{
    use WithPagination;

    public string $search = '';
    public bool $showModal = false;
    public bool $isEditing = false;
    public ?int $editingId = null;
    public string $name = '';
    public ?int $deletingId = null;
    public bool $showDeleteModal = false;

    protected function getCategoryService(): CategoryService
    {
        return app(CategoryService::class);
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function openCreate(): void
    {
        $this->reset(['name', 'editingId', 'isEditing']);
        $this->showModal = true;
    }

    public function openEdit(int $id): void
    {
        $category = Category::findOrFail($id);
        $this->editingId = $id;
        $this->name = $category->name;
        $this->isEditing = true;
        $this->showModal = true;
    }

    public function save(): void
    {
        $this->validate(['name' => 'required|string|min:2|max:255']);

        $service = $this->getCategoryService();

        if ($this->isEditing && $this->editingId) {
            $category = Category::findOrFail($this->editingId);
            $service->update($category, ['name' => $this->name]);
            session()->flash('success', 'Category updated successfully.');
        } else {
            $service->create(['name' => $this->name]);
            session()->flash('success', 'Category created successfully.');
        }

        $this->showModal = false;
        $this->reset(['name', 'editingId', 'isEditing']);
    }

    public function confirmDelete(int $id): void
    {
        $this->deletingId = $id;
        $this->showDeleteModal = true;
    }

    public function destroy(): void
    {
        if ($this->deletingId) {
            $category = Category::findOrFail($this->deletingId);
            $this->getCategoryService()->delete($category);
            session()->flash('success', 'Category deleted.');
        }

        $this->showDeleteModal = false;
        $this->deletingId = null;
    }

    public function render(): \Illuminate\View\View
    {
        $categories = $this->getCategoryService()->getPaginated(10, $this->search ?: null);

        return view('components.admin.category.index.index', compact('categories'))
            ->layout('layouts.admin', ['title' => 'Categories']);
    }
};