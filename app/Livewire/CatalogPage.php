<?php

namespace App\Livewire;

use App\Models\CarModel;
use App\Models\Category;
use Livewire\Attributes\Url;
use Livewire\Component;

class CatalogPage extends Component
{
    public string $title = 'Каталог товаров';

    #[Url(except: '')]
    public string $category = '';

    #[Url(except: '')]
    public string $model = '';

    // Выбор категории из выпадающего списка
    public function selectCategory(string $slug): void
    {
        $this->category = $slug;
    }

    // Выбор модели по клику на плашку (повторный клик снимает выбор)
    public function selectModel(string $slug): void
    {
        $this->model = ($this->model === $slug) ? '' : $slug;
    }

    // Сброс всех фильтров
    public function resetFilters(): void
    {
        $this->category = '';
        $this->model = '';
    }

    public function render()
    {
        return view('livewire.catalog-page', [
            'categories' => Category::orderBy('sort_order')->get(),
            'carModels'  => CarModel::orderBy('sort_order')->get(),
        ])->layout('layouts.app')->title($this->title);
    }
}
