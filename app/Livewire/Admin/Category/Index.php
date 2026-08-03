<?php

namespace App\Livewire\Admin\Category;

use App\Services\CategoryService;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public $search = '';
    public $showModal = false;
    public $showDeleteModal = false;
    public $isEditing = false;

    public $categoryId;
    public $name = '';

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function openCreate()
    {
        $this->reset(['name', 'categoryId', 'isEditing']);
        $this->showModal = true;
    }

    public function openEdit($id, CategoryService $service)
    {
        $category = \App\Models\Category::findOrFail($id);
        $this->categoryId = $category->id;
        $this->name = $category->name;
        $this->isEditing = true;
        $this->showModal = true;
    }

    public function save(CategoryService $service)
    {
        $this->validate([
            'name' => 'required|string|max:255',
        ]);

        if ($this->isEditing) {
            $category = \App\Models\Category::findOrFail($this->categoryId);
            $service->update($category, ['name' => $this->name]);
            session()->flash('success', 'Category updated successfully.');
        } else {
            $service->create(['name' => $this->name]);
            session()->flash('success', 'Category created successfully.');
        }

        $this->showModal = false;
    }

    public function confirmDelete($id)
    {
        $this->categoryId = $id;
        $this->showDeleteModal = true;
    }

    public function destroy(CategoryService $service)
    {
        $category = \App\Models\Category::findOrFail($this->categoryId);
        $service->delete($category);
        
        $this->showDeleteModal = false;
        session()->flash('success', 'Category deleted successfully.');
    }

    public function render(CategoryService $service)
    {
        return view('components.admin.category.index.index', [
            'categories' => $service->getPaginated(10, $this->search),
        ]);
    }
}
