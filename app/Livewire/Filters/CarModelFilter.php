<?php

namespace App\Livewire\Filters;

use App\Models\CarModel;
use Livewire\Attributes\Modelable;
use Livewire\Component;

class CarModelFilter extends Component
{
    #[Modelable]
    public string $value = '';

    public function render()
    {
        return view('livewire.filters.car-model-filter', [
            'carModels' => CarModel::orderBy('sort_order')->get(),
        ]);
    }
}
