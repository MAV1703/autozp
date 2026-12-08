<?php

namespace App\Models;

use App\Models\CarModel;
use App\Models\Category;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'car_model_id',
        'name',
        'slug',
        'part_number',
        'brand',
        'part_type',
        'price',
        'quantity',
        'description',
        'images',
        'is_active',
        'show_on_main',
    ];

    protected $casts = [
        'images' => 'array',
        'is_active' => 'boolean',
        'show_on_main' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::creating(function (Product $product) {
            if (empty($product->slug)) {
                $baseSlug = Str::slug($product->name);
                $slug = $baseSlug;
                $counter = 1;

                while (static::where('slug', $slug)->exists()) {
                    $slug = $baseSlug . '-' . $counter++;
                }

                $product->slug = $slug;
            }
        });
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function carModel()
    {
        return $this->belongsTo(CarModel::class);
    }
}
