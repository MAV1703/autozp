<?php

namespace App\Livewire;

use App\Models\Product;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\On;
use Livewire\Attributes\Reactive;
use Livewire\Component;

class ProductFeed extends Component
{
    public bool $isAdmin = false;
    public int $limit = 4;

    // Параметры для работы в режиме каталога
    public bool $isCatalog = false;

    #[Reactive]
    public string $category = '';

    #[Reactive]
    public string $model = '';

    // Модалка предпросмотра товара
    public ?Product $previewProduct = null;
    public int $activePhotoIndex = 0;

    // Кастомная модалка удаления для админа
    public bool $isDeleteModalOpen = false;
    public ?int $deletingProductId = null;
    public string $deletingProductName = '';

    #[On('productAdded')]
    #[On('productDeleted')]
    #[On('categoriesUpdated')]
    #[On('modelsUpdated')]
    public function refreshProducts(): void
    {
        // Перерисовка списка при добавлении товара или изменении справочников
    }

    public function loadMore(): void
    {
        $this->limit += 4;
    }

    public function openPreview(int $id): void
    {
        $this->previewProduct = Product::with(['category', 'carModel'])->findOrFail($id);
        $this->activePhotoIndex = 0;
    }

    public function closePreview(): void
    {
        $this->previewProduct = null;
        $this->activePhotoIndex = 0;
    }

    public function setActivePhoto(int $index): void
    {
        $this->activePhotoIndex = $index;
    }

    public function addToCart(int $id): void
    {
        // Заглушка под корзину (реализуем следующим этапом)
        $this->dispatch('cartUpdated', productId: $id);
    }

    public function openDeleteModal(int $id): void
    {
        $product = Product::findOrFail($id);
        $this->deletingProductId = $product->id;
        $this->deletingProductName = $product->name;
        $this->isDeleteModalOpen = true;
    }

    public function closeDeleteModal(): void
    {
        $this->isDeleteModalOpen = false;
        $this->reset(['deletingProductId', 'deletingProductName']);
    }

    public function confirmDeleteProduct(): void
    {
        if ($this->deletingProductId) {
            $product = Product::findOrFail($this->deletingProductId);

            if (!empty($product->images)) {
                foreach ($product->images as $imagePath) {
                    Storage::disk('public')->delete($imagePath);
                }
            }

            $product->delete();

            $this->dispatch('productDeleted');
        }

        $this->closeDeleteModal();
    }

    public function render()
    {
        $query = Product::with(['category', 'carModel'])->latest();

        if ($this->isCatalog) {
            // Режим каталога: выводим ВСЕ товары в наличии + фильтрация по слагам
            $query->where('quantity', '>=', 1)
                ->when($this->category !== '', function ($q) {
                    $q->whereHas('category', fn($sub) => $sub->where('slug', $this->category));
                })
                ->when($this->model !== '', function ($q) {
                    $q->whereHas('carModel', fn($sub) => $sub->where('slug', $this->model));
                });

            $products = $query->get();
            $hasMore = false; // Кнопка "Показать ещё" скрывается, так как вывели все
        } else {
            // Режим главной страницы и админки (работает без изменений)
            if (!$this->isAdmin) {
                $query->where('show_on_main', true)->where('quantity', '>=', 1);
            }

            $totalCount = $query->count();
            $products = $query->take($this->limit)->get();
            $hasMore = $totalCount > $this->limit;
        }

        return view('livewire.product-feed', [
            'products' => $products,
            'hasMore'  => $hasMore,
        ]);
    }
}
