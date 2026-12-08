<div class="bg-zinc-900 border border-zinc-800 rounded-xl p-5 sm:p-6 shadow-lg w-full">
    
    <!-- Заголовок секции с иконкой шестерёнки -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6 pb-4 border-b border-zinc-800">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-lg bg-[#fe7c02]/15 border border-[#fe7c02]/30 flex items-center justify-center text-[#fe7c02]">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.325.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 0 1 1.37.49l1.296 2.247a1.125 1.125 0 0 1-.26 1.431l-1.003.827c-.293.241-.438.613-.43.992a7.723 7.723 0 0 1 0 .255c-.008.378.137.75.43.991l1.004.827c.424.35.534.955.26 1.43l-1.298 2.247a1.125 1.125 0 0 1-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.47 6.47 0 0 1-.22.128c-.331.183-.581.495-.644.869l-.213 1.281c-.09.543-.56.94-1.11.94h-2.594c-.55 0-1.019-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 0 1-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 0 1-1.369-.49l-1.297-2.247a1.125 1.125 0 0 1 .26-1.431l1.004-.827c.292-.24.437-.613.43-.991a6.932 6.932 0 0 1 0-.255c.007-.38-.138-.751-.43-.992l-1.004-.827a1.125 1.125 0 0 1-.26-1.43l1.297-2.247a1.125 1.125 0 0 1 1.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.086.22-.128.332-.183.582-.495.644-.869l.214-1.28Z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                </svg>
            </div>
            <div>
                <h2 class="text-lg sm:text-xl font-bold uppercase tracking-wide text-white">
                    Добавить новую запчасть
                </h2>
                <p class="text-xs text-zinc-400">Заполните характеристики и загрузите фотографии детали</p>
            </div>
        </div>

        @if($showSuccessMessage)
            <div x-data="{ show: true }" 
                 x-show="show" 
                 x-init="setTimeout(() => { show = false; $wire.set('showSuccessMessage', false) }, 4000)"
                 class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-emerald-500/15 border border-emerald-500/40 text-emerald-400 text-sm font-medium">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                </svg>
                <span>Товар успешно добавлен в каталог!</span>
            </div>
        @endif
    </div>

    <form wire:submit="saveProduct" class="space-y-6">
        
        <!-- Сетка основных полей: равные по высоте левая и правая колонки -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            
            <!-- Левая колонка: основные характеристики (6 колонок) -->
            <div class="lg:col-span-6 space-y-5">
                
                <!-- Название товара -->
                <div>
                    <label class="block text-xs uppercase tracking-wider text-zinc-400 mb-1.5">
                        Название запчасти <span class="text-[#fe7c02]">*</span>
                    </label>
                    <input type="text" 
                           wire:model="name" 
                           placeholder="Например: Передние фары Лада Приора (Киржач)" 
                           class="w-full px-3.5 py-2.5 rounded-lg bg-zinc-950 border border-zinc-700 text-white placeholder-zinc-500 text-sm focus:border-[#fe7c02] focus:ring-1 focus:ring-[#fe7c02]">
                    @error('name') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- Категория и Модель авто -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs uppercase tracking-wider text-zinc-400 mb-1.5">
                            Категория <span class="text-[#fe7c02]">*</span>
                        </label>
                        <select wire:model="category_id" 
                                class="w-full px-3.5 py-2.5 rounded-lg bg-zinc-950 border border-zinc-700 text-white text-sm focus:border-[#fe7c02] focus:ring-1 focus:ring-[#fe7c02]">
                            <option value="">— Выберите категорию —</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                        @error('category_id') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-xs uppercase tracking-wider text-zinc-400 mb-1.5">
                            Модель автомобиля <span class="text-[#fe7c02]">*</span>
                        </label>
                        <select wire:model="car_model_id" 
                                class="w-full px-3.5 py-2.5 rounded-lg bg-zinc-950 border border-zinc-700 text-white text-sm focus:border-[#fe7c02] focus:ring-1 focus:ring-[#fe7c02]">
                            <option value="">— Выберите модель —</option>
                            @foreach($carModels as $model)
                                <option value="{{ $model->id }}">{{ $model->name }}</option>
                            @endforeach
                        </select>
                        @error('car_model_id') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <!-- Цена, Количество и Тип запчасти -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs uppercase tracking-wider text-zinc-400 mb-1.5">
                            Цена (₽) <span class="text-[#fe7c02]">*</span>
                        </label>
                        <input type="number" 
                               wire:model="price" 
                               min="1"
                               placeholder="3500" 
                               class="w-full px-3.5 py-2.5 rounded-lg bg-zinc-950 border border-zinc-700 text-white placeholder-zinc-500 text-sm focus:border-[#fe7c02] focus:ring-1 focus:ring-[#fe7c02]">
                        @error('price') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-xs uppercase tracking-wider text-zinc-400 mb-1.5">
                            Количество (шт.) <span class="text-[#fe7c02]">*</span>
                        </label>
                        <input type="number" 
                               wire:model="quantity" 
                               min="0"
                               class="w-full px-3.5 py-2.5 rounded-lg bg-zinc-950 border border-zinc-700 text-white text-sm focus:border-[#fe7c02] focus:ring-1 focus:ring-[#fe7c02]">
                        @error('quantity') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-xs uppercase tracking-wider text-zinc-400 mb-1.5">
                            Тип запчасти <span class="text-[#fe7c02]">*</span>
                        </label>
                        <select wire:model="part_type" 
                                class="w-full px-3.5 py-2.5 rounded-lg bg-zinc-950 border border-zinc-700 text-white text-sm focus:border-[#fe7c02] focus:ring-1 focus:ring-[#fe7c02]">
                            <option value="analog">Аналог</option>
                            <option value="original">Оригинал</option>
                        </select>
                        @error('part_type') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <!-- Производитель и Номер запчасти (артикул) -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs uppercase tracking-wider text-zinc-400 mb-1.5">
                            Производитель
                        </label>
                        <input type="text" 
                               wire:model="brand" 
                               placeholder="Например: АвтоВАЗ, Киржач" 
                               class="w-full px-3.5 py-2.5 rounded-lg bg-zinc-950 border border-zinc-700 text-white placeholder-zinc-500 text-sm focus:border-[#fe7c02] focus:ring-1 focus:ring-[#fe7c02]">
                        @error('brand') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-xs uppercase tracking-wider text-zinc-400 mb-1.5">
                            Номер запчасти (артикул OEM)
                        </label>
                        <input type="text" 
                               wire:model="part_number" 
                               placeholder="Например: 21700-3711010-00" 
                               class="w-full px-3.5 py-2.5 rounded-lg bg-zinc-950 border border-zinc-700 text-white placeholder-zinc-500 text-sm focus:border-[#fe7c02] focus:ring-1 focus:ring-[#fe7c02]">
                        @error('part_number') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>
				                <!-- Чек-бокс видимости на главной -->
                <div class="pt-1">
                    <label class="inline-flex items-center gap-2.5 cursor-pointer select-none">
                        <input type="checkbox" 
                               wire:model="show_on_main" 
                               class="w-4 h-4 rounded bg-zinc-950 border-zinc-600 text-[#fe7c02] focus:ring-[#fe7c02] focus:ring-offset-zinc-900">
                        <span class="text-sm text-zinc-200">Показывать на главной странице</span>
                    </label>
                </div>

            </div>

            <!-- Правая колонка: Описание товара и Дропзона загрузки фото (6 колонок) -->
            <div class="lg:col-span-6 space-y-5 flex flex-col">
                
                <!-- Описание товара -->
                <div>
                    <label class="block text-xs uppercase tracking-wider text-zinc-400 mb-1.5">
                        Описание товара
                    </label>
                    <textarea wire:model="description" 
                              rows="3" 
                              placeholder="Укажите комплектность, применяемость, особенности установки или доступные цвета..." 
                              class="w-full px-3.5 py-2.5 rounded-lg bg-zinc-950 border border-zinc-700 text-white placeholder-zinc-500 text-sm focus:border-[#fe7c02] focus:ring-1 focus:ring-[#fe7c02]"></textarea>
                    @error('description') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- Дропзона -->
                <div>
                    <label class="block text-xs uppercase tracking-wider text-zinc-400 mb-1.5">
                        Фотографии запчасти
                    </label>

                    <div x-data="{ isDropping: false }"
                         x-on:dragover.prevent="isDropping = true"
                         x-on:dragleave.prevent="isDropping = false"
                         x-on:drop.prevent="
                            isDropping = false;
                            $refs.fileInput.files = $event.dataTransfer.files;
                            $refs.fileInput.dispatchEvent(new Event('change'));
                         "
                         :class="isDropping ? 'border-[#fe7c02] bg-[#fe7c02]/10' : 'border-zinc-700 bg-zinc-950/80 hover:border-zinc-500'"
                         class="relative border-2 border-dashed rounded-xl p-5 text-center transition cursor-pointer flex flex-col items-center justify-center min-h-[160px]"
                         @click="$refs.fileInput.click()">
                        
                        <input type="file" 
                               x-ref="fileInput" 
                               wire:model="newPhotos" 
                               multiple 
                               accept="image/*" 
                               class="hidden">

                        <div class="w-11 h-11 rounded-full bg-zinc-900 border border-zinc-700 flex items-center justify-center text-[#fe7c02] mb-2.5">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5m-13.5-9L12 3m0 0 4.5 4.5M12 3v13.5" />
                            </svg>
                        </div>

                        <p class="text-sm font-medium text-white mb-1">
                            Перетащите фото сюда или <span class="text-[#fe7c02] underline">выберите файлы</span>
                        </p>
                        <p class="text-xs text-zinc-500">
                            PNG, JPG, WebP до 5 МБ (можно выбрать несколько сразу)
                        </p>

                        <div wire:loading wire:target="newPhotos" class="mt-2.5 text-xs font-semibold text-[#fe7c02]">
                            Загрузка фотографий...
                        </div>
                    </div>

                    @error('newPhotos.*') <p class="text-red-400 text-xs mt-1.5">{{ $message }}</p> @enderror

                    <!-- Сетка предпросмотра загруженных фото -->
                    @if(count($photos) > 0)
                        <div class="mt-4">
                            <p class="text-xs text-zinc-400 mb-2">
                                Загружено фото: <span class="text-white font-semibold">{{ count($photos) }}</span> (первое фото будет обложкой карточки)
                            </p>

                            <div class="grid grid-cols-3 sm:grid-cols-4 gap-3">
                                @foreach($photos as $index => $photo)
                                    <div wire:key="preview-{{ $index }}" class="relative group aspect-square rounded-lg overflow-hidden bg-zinc-950 border border-zinc-700">
                                        <img src="{{ $photo->temporaryUrl() }}" 
                                             alt="Превью" 
                                             class="w-full h-full object-cover">

                                        @if($index === 0)
                                            <span class="absolute top-1.5 left-1.5 px-2 py-0.5 rounded bg-[#fe7c02] text-black text-[10px] font-bold uppercase shadow">
                                                Главное
                                            </span>
                                        @else
                                            <button type="button" 
                                                    wire:click="movePhotoFirst({{ $index }})"
                                                    title="Сделать главным"
                                                    class="absolute top-1.5 left-1.5 px-1.5 py-0.5 rounded bg-black/75 hover:bg-[#fe7c02] text-white hover:text-black text-[10px] font-medium opacity-0 group-hover:opacity-100 transition cursor-pointer">
                                                На обложку
                                            </button>
                                        @endif

                                        <button type="button" 
                                                wire:click="removePhoto({{ $index }})"
                                                title="Удалить фото"
                                                class="absolute top-1.5 right-1.5 w-6 h-6 rounded-full bg-black/80 hover:bg-red-500 text-white flex items-center justify-center transition cursor-pointer">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                                            </svg>
                                        </button>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

            </div>

        </div>

        <!-- Кнопка сохранения -->
        <div class="pt-4 border-t border-zinc-800 flex items-center justify-end">
            <button type="submit" 
                    wire:loading.attr="disabled"
                    class="px-6 py-3 rounded-lg bg-[#fe7c02] hover:bg-[#e06d00] disabled:opacity-50 text-black font-bold text-sm sm:text-base transition flex items-center gap-2 shadow-lg cursor-pointer">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                </svg>
                <span>Сохранить товар в каталог</span>
            </button>
        </div>

    </form>
</div>


