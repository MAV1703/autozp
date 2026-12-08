<?php

namespace App\Livewire\Admin;

use App\Models\CarModel;
use Illuminate\Support\Str;
use Livewire\Component;
use Livewire\Attributes\On;

class ManageModels extends Component
{
    public string $name = '';

    // Поля для модалки редактирования
    public bool $isEditModalOpen = false;
    public ?int $editingModelId = null;
    public string $editingName = '';

    // Поля для модалки удаления
    public bool $isDeleteModalOpen = false;
    public ?int $deletingModelId = null;
    public string $deletingModelName = '';
    public int $deletingProductsCount = 0;

    public function addModel(): void
    {
        $this->validate([
            'name' => 'required|string|min:2|max:100|unique:car_models,name',
        ], [
            'name.required' => 'Введите название модели',
            'name.min' => 'Минимум 2 символа',
            'name.unique' => 'Такая модель уже существует',
        ]);

        CarModel::create([
            'name' => trim($this->name),
        ]);

        $this->reset('name');
        $this->dispatch('modelsUpdated');
    }

    public function openEditModal(int $id): void
    {
        $model = CarModel::findOrFail($id);
        $this->editingModelId = $model->id;
        $this->editingName = $model->name;
        $this->resetValidation();
        $this->isEditModalOpen = true;
    }

    public function closeEditModal(): void
    {
        $this->isEditModalOpen = false;
        $this->reset(['editingModelId', 'editingName']);
        $this->resetValidation();
    }

    public function updateModel(): void
    {
        $this->validate([
            'editingName' => 'required|string|min:2|max:100|unique:car_models,name,' . $this->editingModelId,
        ], [
            'editingName.required' => 'Введите название модели',
            'editingName.min' => 'Минимум 2 символа',
            'editingName.unique' => 'Такая модель уже существует',
        ]);

        $model = CarModel::findOrFail($this->editingModelId);
        $newName = trim($this->editingName);

        $baseSlug = Str::slug($newName);
        $slug = $baseSlug;
        $counter = 1;
        while (CarModel::where('slug', $slug)->where('id', '!=', $model->id)->exists()) {
            $slug = $baseSlug . '-' . $counter++;
        }

        $model->update([
            'name' => $newName,
            'slug' => $slug,
        ]);

        $this->closeEditModal();
        $this->dispatch('modelsUpdated');
    }

    public function openDeleteModal(int $id): void
    {
        $model = CarModel::withCount('products')->findOrFail($id);
        $this->deletingModelId = $model->id;
        $this->deletingModelName = $model->name;
        $this->deletingProductsCount = $model->products_count;
        $this->isDeleteModalOpen = true;
    }

    public function closeDeleteModal(): void
    {
        $this->isDeleteModalOpen = false;
        $this->reset(['deletingModelId', 'deletingModelName', 'deletingProductsCount']);
    }

    public function confirmDeleteModel(): void
    {
        if ($this->deletingModelId) {
            CarModel::findOrFail($this->deletingModelId)->delete();
            $this->dispatch('modelsUpdated');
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
        $models = CarModel::withCount('products')
            ->orderBy('name')
            ->get();

        return view('livewire.admin.manage-models', [
            'models' => $models,
        ]);
    }
}
