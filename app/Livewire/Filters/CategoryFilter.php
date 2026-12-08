<?php

namespace App\Livewire\Filters;

use App\Models\Category;
use Livewire\Attributes\Modelable;
use Livewire\Component;

class CategoryFilter extends Component
{
    #[Modelable]
    public string $value = '';

    public function select(string $slug): void
    {
        $this->value = $slug;
    }

    public function render()
    {
        return view('livewire.filters.category-filter', [
            'categories' => Category::orderBy('sort_order')->get(),
        ]);
    }
}
