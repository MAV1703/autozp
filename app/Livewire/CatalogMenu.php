<?php

namespace App\Livewire;

use App\Models\Category;
use Livewire\Attributes\On;
use Livewire\Component;

class CatalogMenu extends Component
{
    // 'dropdown' — выпадающее меню на десктопе, 'select' — селект в мобильном бургер-меню
    public string $variant = 'dropdown';

    // Обновляем список категорий при изменениях в ManageCategories
    #[On('categoriesUpdated')]
    public function refreshCategories(): void
    {
        // Livewire перерисует render() с актуальными категориями из БД
    }

    public function render()
    {
        return view('livewire.catalog-menu', [
            'categories' => Category::orderBy('name')->get(),
        ]);
    }
}
