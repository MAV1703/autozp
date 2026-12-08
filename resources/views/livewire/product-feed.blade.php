<div>
    @if($products->isEmpty())
        <div class="bg-zinc-900/60 border border-zinc-800 rounded-xl p-8 text-center text-zinc-400">
            Товаров пока нет.
        </div>
    @else
        <!-- Сетка карточек (на десктопе по 2 в ряд как на макете или по 4 компактных) -->
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-5">
            @foreach($products as $product)
                @php
                    $mainImage = !empty($product->images) ? asset('storage/' . $product->images[0]) : asset('images/no-photo.png');
                    $photosCount = is_array($product->images) ? count($product->images) : 0;
                @endphp

                <div wire:key="product-card-{{ $product->id }}" 
                     class="bg-zinc-900 border border-zinc-800 hover:border-[#fe7c02]/60 rounded-xl overflow-hidden shadow-lg flex flex-col justify-between transition duration-200 group">
                    
                    <div>
                        <!-- Превью первой картинки с единым фоном cardbg.jpeg -->
						<div wire:click="openPreview({{ $product->id }})" 
							class="relative aspect-[4/3] bg-zinc-950 p-3 flex items-center justify-center overflow-hidden cursor-pointer">
    
							<!-- Единая фоновая картинка для всех карточек -->
							<img src="{{ asset('images/cardbg.jpeg') }}" 
								alt="" 
								class="absolute inset-0 w-full h-full object-cover pointer-events-none select-none">

							<!-- Фото самой запчасти (вписывается целиком без обрезки и деформации) -->
							<img src="{{ $mainImage }}" 
								alt="" 
								style="filter: drop-shadow(0 8px 10px rgba(0,0,0,0.85));"
								class="relative z-10 max-w-full max-h-full object-contain">

							<!-- Бейдж модели авто -->
							@if($product->carModel)
								<span class="absolute top-2.5 left-2.5 z-20 px-2.5 py-1 rounded-md bg-black/80 backdrop-blur-xs border border-zinc-700 text-xs font-bold text-white uppercase">
									{{ $product->carModel->name }}
								</span>
							@endif

							<!-- Индикатор количества фото (если больше 1) -->
							@if($photosCount > 1)
								<span class="absolute bottom-2.5 right-2.5 z-20 px-2 py-0.5 rounded bg-black/80 text-zinc-200 text-xs flex items-center gap-1">
									<svg class="w-3.5 h-3.5 text-[#fe7c02]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
										<path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Zm10.5-11.25h.008v.008h-.008V8.25Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
									</svg>
									{{ $photosCount }}
								</span>
							@endif
						</div>


                        <!-- Текстовая часть -->
                        <div class="p-4 pb-2">
                            <!-- Название с ограничением в 2 строки, чтобы длинные названия не ломали сетку -->
                            <h3 wire:click="openPreview({{ $product->id }})" 
                                title="{{ $product->name }}"
                                class="text-white font-bold text-base leading-snug line-clamp-2 min-h-[2.75rem] hover:text-[#fe7c02] transition cursor-pointer">
                                {{ $product->name }}
                            </h3>

                            <!-- Цена -->
                            <div class="mt-3 text-2xl font-extrabold text-white tracking-tight">
                                {{ number_format($product->price, 0, ',', ' ') }} ₽
                            </div>
                        </div>
                    </div>

                    <!-- Нижняя панель с кнопками (разная для юзера и админа) -->
                    <div class="p-4 pt-2">
                        @if($isAdmin)
                            <div class="flex items-center gap-2">
                                <!-- Кнопка Изменить (#af6937) -->
                                <button type="button" 
                                        wire:click="$dispatch('editProduct', { id: {{ $product->id }} })"
                                        class="flex-1 inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded-lg bg-zinc-800 hover:bg-[#af6937]/20 text-[#af6937] border border-[#af6937]/50 hover:border-[#af6937] text-xs font-bold uppercase transition cursor-pointer">
                                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L6.832 19.82a4.5 4.5 0 0 1-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 0 1 1.13-1.897L16.863 4.487Zm0 0L19.5 7.125" />
                                    </svg>
                                    <span>Изменить</span>
                                </button>

                                <!-- Кнопка Удалить (red-400) -->
                                <button type="button" 
                                        wire:click="openDeleteModal({{ $product->id }})"
                                        class="flex-1 inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded-lg bg-zinc-800 hover:bg-red-400/20 text-red-400 border border-red-400/40 hover:border-red-400 text-xs font-bold uppercase transition cursor-pointer">
                                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                    </svg>
                                    <span>Удалить</span>
                                </button>
                            </div>
                        @else
                            <!-- Оранжевая кнопка В КОРЗИНУ как на макете -->
                            <button type="button" 
                                    wire:click="addToCart({{ $product->id }})"
                                    class="w-full py-2.5 px-4 rounded-lg bg-[#fe7c02] hover:bg-[#e06d00] text-black font-bold text-sm uppercase tracking-wider flex items-center justify-center gap-2 transition shadow-md cursor-pointer">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
                                </svg>
                                <span>В корзину</span>
                            </button>
                        @endif
                    </div>

                </div>
            @endforeach
        </div>

        <!-- Кнопка "Показать ещё" -->
        @if($hasMore)
            <div class="mt-8 flex justify-center">
                <button type="button" 
                        wire:click="loadMore" 
                        wire:loading.attr="disabled"
                        class="px-7 py-3 rounded-lg bg-zinc-900 hover:bg-zinc-800 text-white border border-zinc-700 hover:border-[#fe7c02] font-bold text-sm uppercase tracking-wider transition flex items-center gap-2 cursor-pointer">
                    <span wire:loading.remove wire:target="loadMore">Показать ещё</span>
                    <span wire:loading wire:target="loadMore" class="text-[#fe7c02]">Загрузка...</span>
                </button>
            </div>
        @endif
    @endif

    <!-- МОДАЛЬНОЕ ОКНО ПРЕДПРОСМОТРА ТОВАРА (с галереей фото) -->
    @if($previewProduct)
        @php
            $gallery = !empty($previewProduct->images) ? $previewProduct->images : [];
            $currentImage = isset($gallery[$activePhotoIndex]) ? asset('storage/' . $gallery[$activePhotoIndex]) : asset('images/no-photo.png');
        @endphp

        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/80 backdrop-blur-xs p-4 overflow-y-auto">
            <div class="bg-zinc-900 border border-zinc-700 rounded-2xl w-full max-w-3xl overflow-hidden shadow-2xl my-8">
                
                <!-- Верхняя шапка модалки -->
                <div class="flex items-center justify-between px-6 py-4 border-b border-zinc-800">
                    <span class="text-xs font-bold uppercase tracking-wider text-[#fe7c02]">
                        {{ $previewProduct->category?->name }} • {{ $previewProduct->carModel?->name }}
                    </span>
                    <button type="button" 
                            wire:click="closePreview" 
                            class="w-8 h-8 rounded-lg bg-zinc-800 hover:bg-zinc-700 text-zinc-300 hover:text-white flex items-center justify-center transition cursor-pointer">
							                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <!-- Тело модалки: галерея слева + описание справа -->
                <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                    
                    <!-- Левая колонка: большое фото + миниатюры -->
                    <div class="space-y-3">
                        <div class="aspect-square rounded-xl bg-zinc-950 border border-zinc-800 overflow-hidden">
                            <img src="{{ $currentImage }}" 
                                 alt="{{ $previewProduct->name }}" 
                                 class="w-full h-full object-contain">
                        </div>

                        @if(count($gallery) > 1)
                            <div class="grid grid-cols-5 gap-2">
                                @foreach($gallery as $idx => $img)
                                    <button type="button" 
                                            wire:click="setActivePhoto({{ $idx }})"
                                            class="aspect-square rounded-lg overflow-hidden border-2 transition cursor-pointer {{ $activePhotoIndex === $idx ? 'border-[#fe7c02]' : 'border-zinc-800 opacity-65 hover:opacity-100' }}">
                                        <img src="{{ asset('storage/' . $img) }}" alt="Фото {{ $idx + 1 }}" class="w-full h-full object-cover">
                                    </button>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <!-- Правая колонка: название, цена, характеристики и кнопки -->
                    <div class="flex flex-col justify-between space-y-5">
                        <div>
                            <h3 class="text-xl sm:text-2xl font-bold text-white leading-snug mb-3">
                                {{ $previewProduct->name }}
                            </h3>

                            <div class="text-3xl font-extrabold text-[#fe7c02] mb-4">
                                {{ number_format($previewProduct->price, 0, ',', ' ') }} ₽
                            </div>

                            <dl class="space-y-2 text-sm border-t border-b border-zinc-800 py-3">
                                @if($previewProduct->part_number)
                                    <div class="flex justify-between">
                                        <dt class="text-zinc-400">Артикул (OEM):</dt>
                                        <dd class="text-white font-medium">{{ $previewProduct->part_number }}</dd>
                                    </div>
                                @endif
                                @if($previewProduct->brand)
                                    <div class="flex justify-between">
                                        <dt class="text-zinc-400">Производитель:</dt>
                                        <dd class="text-white font-medium">{{ $previewProduct->brand }}</dd>
                                    </div>
                                @endif
                                <div class="flex justify-between">
                                    <dt class="text-zinc-400">Тип детали:</dt>
                                    <dd class="text-white font-medium">{{ $previewProduct->part_type === 'original' ? 'Оригинал' : 'Аналог' }}</dd>
                                </div>
                                <div class="flex justify-between">
                                    <dt class="text-zinc-400">Наличие:</dt>
                                    <dd class="text-emerald-400 font-medium">В наличии ({{ $previewProduct->quantity }} шт.)</dd>
                                </div>
                            </dl>

                            @if($previewProduct->description)
                                <p class="text-sm text-zinc-300 mt-3 line-clamp-4 leading-relaxed">
                                    {{ $previewProduct->description }}
                                </p>
                            @endif
                        </div>

                        <!-- Кнопки внизу модалки -->
                        <div class="space-y-2.5 pt-2">
                            @if(!$isAdmin)
                                <button type="button" 
                                        wire:click="addToCart({{ $previewProduct->id }})"
                                        class="w-full py-3 px-4 rounded-lg bg-[#fe7c02] hover:bg-[#e06d00] text-black font-bold text-sm uppercase tracking-wider flex items-center justify-center gap-2 transition cursor-pointer">
                                    <span>В корзину</span>
                                </button>
                            @endif

                            <a href="#" 
                               class="w-full py-2.5 px-4 rounded-lg bg-zinc-800 hover:bg-zinc-700 text-zinc-200 hover:text-white text-xs sm:text-sm font-semibold text-center block transition">
                                Перейти на страницу товара →
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- КАСТОМНАЯ МОДАЛКА УДАЛЕНИЯ ТОВАРА (для админа) -->
    @if($isDeleteModalOpen)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/75 backdrop-blur-xs p-4">
            <div class="bg-zinc-900 border border-zinc-700 rounded-xl w-full max-w-md p-6 shadow-2xl">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-10 h-10 rounded-full bg-red-400/15 border border-red-400/30 flex items-center justify-center text-red-400 shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-white">
                        Удаление товара
                    </h3>
                </div>

                <p class="text-sm text-zinc-300 leading-relaxed mb-6">
                    Вы действительно хотите удалить товар <span class="font-bold text-white">«{{ $deletingProductName }}»</span>? Все загруженные фотографии этой позиции также будут удалены.
                </p>

                <div class="flex items-center justify-end gap-3">
                    <button type="button" 
                            wire:click="closeDeleteModal" 
                            class="px-4 py-2 rounded-lg bg-zinc-800 hover:bg-zinc-700 text-zinc-300 text-sm font-medium transition cursor-pointer">
                        Отменить
                    </button>
                    <button type="button" 
                            wire:click="confirmDeleteProduct" 
                            class="px-4 py-2 rounded-lg bg-red-400/20 hover:bg-red-400/30 text-red-400 border border-red-400/50 text-sm font-bold transition cursor-pointer">
                        Удалить
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>

