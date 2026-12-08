<?php

namespace App\Livewire\Admin;

use App\Models\Category;
use Illuminate\Support\Str;
use Livewire\Component;
use Livewire\Attributes\On;

class ManageCategories extends Component
{
    public string $name = '';

    // Поля для модалки редактирования
    public bool $isEditModalOpen = false;
    public ?int $editingCategoryId = null;
    public string $editingName = '';

    // Поля для модалки удаления
    public bool $isDeleteModalOpen = false;
    public ?int $deletingCategoryId = null;
    public string $deletingCategoryName = '';
    public int $deletingProductsCount = 0;

    public function addCategory(): void
    {
        $this->validate([
            'name' => 'required|string|min:2|max:100|unique:categories,name',
        ], [
            'name.required' => 'Введите название категории',
            'name.min' => 'Минимум 2 символа',
            'name.unique' => 'Такая категория уже существует',
        ]);

        Category::create([
            'name' => trim($this->name),
        ]);

        $this->reset('name');
        $this->dispatch('categoriesUpdated');
    }

    public function openEditModal(int $id): void
    {
        $category = Category::findOrFail($id);
        $this->editingCategoryId = $category->id;
        $this->editingName = $category->name;
        $this->resetValidation();
        $this->isEditModalOpen = true;
    }

    public function closeEditModal(): void
    {
        $this->isEditModalOpen = false;
        $this->reset(['editingCategoryId', 'editingName']);
        $this->resetValidation();
    }

    public function updateCategory(): void
    {
        $this->validate([
            'editingName' => 'required|string|min:2|max:100|unique:categories,name,' . $this->editingCategoryId,
        ], [
            'editingName.required' => 'Введите название категории',
            'editingName.min' => 'Минимум 2 символа',
            'editingName.unique' => 'Такая категория уже существует',
        ]);

        $category = Category::findOrFail($this->editingCategoryId);
        $newName = trim($this->editingName);

        $baseSlug = Str::slug($newName);
        $slug = $baseSlug;
        $counter = 1;
        while (Category::where('slug', $slug)->where('id', '!=', $category->id)->exists()) {
            $slug = $baseSlug . '-' . $counter++;
        }

        $category->update([
            'name' => $newName,
            'slug' => $slug,
        ]);

        $this->closeEditModal();
        $this->dispatch('categoriesUpdated');
    }

    public function openDeleteModal(int $id): void
    {
        $category = Category::withCount('products')->findOrFail($id);
        $this->deletingCategoryId = $category->id;
        $this->deletingCategoryName = $category->name;
        $this->deletingProductsCount = $category->products_count;
        $this->isDeleteModalOpen = true;
    }

    public function closeDeleteModal(): void
    {
        $this->isDeleteModalOpen = false;
        $this->reset(['deletingCategoryId', 'deletingCategoryName', 'deletingProductsCount']);
    }

    public function confirmDeleteCategory(): void
    {
        if ($this->deletingCategoryId) {
            Category::findOrFail($this->deletingCategoryId)->delete();
            $this->dispatch('categoriesUpdated');
        }

        $this->closeDeleteModal();
    }

    #[On('productAdded')]
    #[On('productDeleted')]
    public function refreshCounts(): void
    {
        // Livewire перерисует render() с актуальными products_count
    }

    public function render()
    {
        $categories = Category::withCount('products')
            ->orderBy('name')
            ->get();

        return view('livewire.admin.manage-categories', [
            'categories' => $categories,
        ]);
    }
}
