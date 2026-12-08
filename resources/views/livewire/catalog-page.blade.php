<div>	
	<x-slot:title>
        {{ $title }}
    </x-slot>

    <!-- 1. HERO-БАННЕР -->
    <section class="relative bg-gray-900 text-white overflow-hidden flex items-center">
        <div class="absolute inset-0">
            <img src="{{ asset('images/herobg.jpeg') }}" 
                 alt="Магазин автозапчастей" 
                 class="w-full h-full object-cover object-center">   
        </div>
        <div class="relative mx-auto px-4 sm:px-6 lg:px-8 pt-20 pb-8 w-full flex justify-between items-center">
            <div>
                <h1 class="mt-8 lg:mt-14 ml-4 sm:ml-8 lg:ml-12 text-5xl sm:text-6xl lg:text-7xl font-bold uppercase leading-none tracking-tight mb-6">
                    <span class="block bg-gradient-to-b from-white via-gray-200 to-gray-500 bg-clip-text text-transparent pb-1">
                        Каталог
                    </span>
                    <span class="block bg-clip-text text-transparent pb-1"
                        style="background-image: linear-gradient(to bottom, #ff9d3b 0%, #fe7c02 55%, #b85600 100%);">
                        Автозапчастей
                    </span>
                </h1>

                <div class="ml-4 sm:ml-8 lg:ml-12 flex items-center gap-3.5 text-xl sm:text-2xl font-bold mb-8">
                    <span class="bg-gradient-to-b from-white via-gray-200 to-gray-500 bg-clip-text text-transparent">
                        Выберите категорию и модель и найдите нужные детали
                    </span>
                </div>   
            </div>
            <img src="{{ asset('images/heroauto.png') }}" alt="Автозапчасти" style="filter: drop-shadow(0 12px 10px rgba(0,0,0,0.95)) drop-shadow(0 22px 22px rgba(0,0,0,0.9)) drop-shadow(0 35px 35px rgba(0,0,0,0.85));"
                class="w-[40%] object-contain max-h-[320px] lg:max-h-[360px]">
        </div>
    </section>

    <!-- 2. ЕДИНЫЙ FLEX-КОНТЕЙНЕР ФИЛЬТРОВ В РЯД: [Категория] -> [Плашки моделей] -> [Сбросить] -->
    <section class="bg-zinc-900 border-t border-b border-zinc-800 py-5 text-white w-full">
        <div class="w-full px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col lg:flex-row lg:items-center gap-4 w-full">

                <!-- ЭЛЕМЕНТ 1: Выпадающий список категорий -->
                <div 
                    x-data="{ open: false }" 
                    @click.outside="open = false" 
                    class="relative w-full lg:w-64 shrink-0"
                >
                    <button 
                        type="button" 
                        @click="open = !open"
                        :class="open ? 'border-[#fe7c02] ring-1 ring-[#fe7c02]/30' : 'border-zinc-700 hover:border-[#fe7c02]'"
                        class="w-full h-12 bg-zinc-950/90 border rounded-lg px-4 text-white text-sm font-bold uppercase tracking-wider flex items-center gap-3 transition cursor-pointer"
                    >
                        <svg class="w-5 h-5 text-[#fe7c02] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                        </svg>

                        <span class="flex-1 text-left truncate">
                            {{ $categories->firstWhere('slug', $category)?->name ?? 'Все категории' }}
                        </span>

                        <svg 
                            class="w-4 h-4 text-zinc-400 transition-transform duration-200 shrink-0" 
                            :class="{ 'rotate-180 text-[#fe7c02]': open }"
                            fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"
                        >
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    <!-- Выпадающее меню категорий -->
                    <div 
                        x-show="open" 
                        x-transition.opacity.duration.150ms
                        x-cloak
                        class="absolute left-0 top-[calc(100%+6px)] w-full max-h-72 overflow-y-auto bg-zinc-900 border border-zinc-700 rounded-lg shadow-2xl shadow-black/80 z-50 p-1.5 flex flex-col gap-1"
                    >
                        <button 
                            type="button" 
                            wire:click="selectCategory('')" 
                            @click="open = false"
                            class="w-full text-left px-3 py-2.5 rounded-md text-sm transition cursor-pointer {{ $category === '' ? 'bg-[#fe7c02] text-black font-bold' : 'text-zinc-300 hover:bg-zinc-800 hover:text-white' }}"
                        >
                            Все категории
                        </button>

                        @foreach($categories as $cat)
                            <button 
                                type="button" 
                                wire:key="cat-opt-{{ $cat->id }}"
                                wire:click="selectCategory('{{ $cat->slug }}')" 
                                @click="open = false"
                                class="w-full text-left px-3 py-2.5 rounded-md text-sm transition cursor-pointer {{ $category === $cat->slug ? 'bg-[#fe7c02] text-black font-bold' : 'text-zinc-300 hover:bg-zinc-800 hover:text-white' }}"
                            >
                                {{ $cat->name }}
                            </button>
                        @endforeach
                    </div>
                </div>

                <!-- Разделитель на десктопе -->
                <div class="hidden lg:block w-px h-9 bg-zinc-700 shrink-0"></div>

                <!-- ЭЛЕМЕНТ 2: Лента с плашками моделей авто (занимает всё доступное пространство) -->
                <div x-data="{
                        scrollLeft() {
                            $refs.track.scrollBy({ left: -300, behavior: 'smooth' });
                        },
                        scrollRight() {
                            $refs.track.scrollBy({ left: 300, behavior: 'smooth' });
                        }
                    }" 
                    class="relative flex items-center flex-1 min-w-0 gap-2.5 w-full">

                    <!-- Стрелка влево -->
                    <button type="button" 
                            @click="scrollLeft()" 
                            aria-label="Назад"
                            class="shrink-0 w-9 h-12 rounded-lg bg-zinc-800 hover:bg-[#fe7c02] text-zinc-300 hover:text-white border border-zinc-700 hover:border-[#fe7c02] flex items-center justify-center transition cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
                        </svg>
                    </button>

                    <!-- Прокручиваемая лента плашек моделей -->
                    <div x-ref="track" 
                        class="flex-1 flex items-center gap-2.5 overflow-x-auto scroll-smooth no-scrollbar"
                        style="scrollbar-width: none; -ms-overflow-style: none;">
                    
                        @foreach($carModels as $carModel)
                            <button 
                                type="button"
                                wire:key="model-pill-{{ $carModel->id }}"
                                wire:click="selectModel('{{ $carModel->slug }}')"
                                class="shrink-0 h-12 px-6 rounded-lg font-bold text-sm uppercase tracking-wider transition duration-200 whitespace-nowrap cursor-pointer border
                                    {{ $model === $carModel->slug 
                                        ? 'bg-[#fe7c02] border-[#fe7c02] text-black shadow-lg shadow-[#fe7c02]/25' 
                                        : 'bg-zinc-950/80 border-zinc-700 hover:border-[#fe7c02] hover:bg-[#fe7c02]/15 text-white hover:text-[#fe7c02]' }}"
                            >
                                {{ $carModel->name }}
                            </button>
                        @endforeach

                    </div>

                    <!-- Стрелка вправо -->
                    <button type="button" 
                            @click="scrollRight()" 
                            aria-label="Вперёд"
                            class="shrink-0 w-9 h-12 rounded-lg bg-zinc-800 hover:bg-[#fe7c02] text-zinc-300 hover:text-white border border-zinc-700 hover:border-[#fe7c02] flex items-center justify-center transition cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                        </svg>
                    </button>
                </div>

                <!-- Разделитель на десктопе -->
                <div class="hidden lg:block w-px h-9 bg-zinc-700 shrink-0"></div>

                <!-- ЭЛЕМЕНТ 3: Кнопка сброса фильтров -->
                <button 
                    type="button" 
                    wire:click="resetFilters"
                    @disabled($category === '' && $model === '')
                    class="h-12 px-5 rounded-lg border text-sm font-bold uppercase tracking-wider inline-flex items-center justify-center gap-2 transition duration-200 shrink-0
                        {{ ($category !== '' || $model !== '') 
                            ? 'bg-zinc-800 border-zinc-600 text-white hover:border-[#fe7c02] hover:bg-[#fe7c02] hover:text-black cursor-pointer' 
                            : 'bg-zinc-950/40 border-zinc-800 text-zinc-600 cursor-not-allowed' }}"
                >
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                    <span>Сбросить</span>
                </button>

            </div>
        </div>
    </section>

        <!-- 3. ОСНОВНОЙ КОНТЕНТ: СЕТКА ТОВАРОВ -->
    <div class="bg-zinc-950 w-full px-4 sm:px-6 lg:px-8 pt-10 pb-16 text-white">
        <section>
            <livewire:product-feed 
                :isCatalog="true" 
                :category="$category" 
                :model="$model" 
            />
        </section>
    </div>
    <x-footer />
</div>

