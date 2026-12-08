<?php

namespace App\Livewire\Admin;

use App\Models\CarModel;
use App\Models\Category;
use App\Models\Product;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithFileUploads;

class ManageProducts extends Component
{
    use WithFileUploads;

    public ?int $category_id = null;
    public ?int $car_model_id = null;
    public string $name = '';
    public string $part_number = '';
    public string $brand = '';
    public string $part_type = 'analog';
    public ?int $price = null;
    public int $quantity = 1;
    public string $description = '';
    public bool $is_active = true;
    public bool $show_on_main = true;

    // Массив выбранных фото и временный буфер для дозагрузки
    public array $photos = [];
    public array $newPhotos = [];

    public bool $showSuccessMessage = false;

    // Слушаем события от соседних компонентов, чтобы списки обновлялись без перезагрузки страницы
    #[On('categoriesUpdated')]
    #[On('modelsUpdated')]
    public function refreshLists(): void
    {
        // Livewire автоматически перерисует render() с актуальными списками из БД
    }

    public function updatedNewPhotos(): void
    {
        $this->validate([
            'newPhotos.*' => 'image|max:5120', // до 5 МБ на каждое фото
        ], [
            'newPhotos.*.image' => 'Файл должен быть изображением (JPG, PNG, WebP)',
            'newPhotos.*.max' => 'Максимальный размер одного фото — 5 МБ',
        ]);

        foreach ($this->newPhotos as $photo) {
            $this->photos[] = $photo;
        }

        $this->reset('newPhotos');
    }

    public function removePhoto(int $index): void
    {
        if (isset($this->photos[$index])) {
            unset($this->photos[$index]);
            $this->photos = array_values($this->photos);
        }
    }

    public function movePhotoFirst(int $index): void
    {
        if (isset($this->photos[$index]) && $index > 0) {
            $photo = $this->photos[$index];
            unset($this->photos[$index]);
            array_unshift($this->photos, $photo);
            $this->photos = array_values($this->photos);
        }
    }

    public function saveProduct(): void
    {
        $this->validate([
            'category_id' => 'required|exists:categories,id',
            'car_model_id' => 'required|exists:car_models,id',
            'name' => 'required|string|min:3|max:255',
            'part_number' => 'nullable|string|max:100',
            'brand' => 'nullable|string|max:100',
            'part_type' => 'required|in:original,analog',
            'price' => 'required|integer|min:1',
            'quantity' => 'required|integer|min:0',
            'description' => 'nullable|string|max:5000',
            'photos.*' => 'image|max:5120',
        ], [
            'category_id.required' => 'Выберите категорию',
            'car_model_id.required' => 'Выберите модель автомобиля',
            'name.required' => 'Введите название запчасти',
            'name.min' => 'Минимум 3 символа',
            'price.required' => 'Укажите цену',
            'price.min' => 'Цена должна быть больше 0',
            'quantity.required' => 'Укажите количество',
        ]);

        $storedPaths = [];
        foreach ($this->photos as $photo) {
            $storedPaths[] = $photo->store('products', 'public');
        }

        Product::create([
            'category_id' => $this->category_id,
            'car_model_id' => $this->car_model_id,
            'name' => trim($this->name),
            'part_number' => $this->part_number ? trim($this->part_number) : null,
            'brand' => $this->brand ? trim($this->brand) : null,
            'part_type' => $this->part_type,
            'price' => $this->price,
            'quantity' => $this->quantity,
            'description' => $this->description ? trim($this->description) : null,
            'images' => $storedPaths,
            'is_active' => $this->is_active,
            'show_on_main' => $this->show_on_main,
        ]);

        // Сбрасываем поля формы после сохранения
        $this->reset([
            'name',
            'category_id',
            'car_model_id',
            'part_number',
            'brand',
            'price',
            'description',
            'photos',
            'newPhotos',
        ]);
        $this->part_type = 'analog';
        $this->quantity = 1;
        $this->is_active = true;
        $this->show_on_main = true;

        $this->showSuccessMessage = true;

        // Уведомляем соседние компоненты (счётчики в категориях/моделях и ленту товаров)
        $this->dispatch('productAdded');
    }

    public function render()
    {
        return view('livewire.admin.manage-products', [
            'categories' => Category::orderBy('name')->get(),
            'carModels' => CarModel::orderBy('name')->get(),
        ]);
    }
}
