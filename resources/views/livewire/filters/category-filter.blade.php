<div 
    x-data="{ open: false }" 
    @click.outside="open = false" 
    class="relative w-full"
>
    <!-- Инпут-триггер -->
    <button 
        type="button" 
        @click="open = !open"
        :class="open ? 'border-[#ff7a00] ring-1 ring-[#ff7a00]/30' : 'border-[#333333] hover:border-[#ff7a00]'"
        class="w-full bg-[#1e1e1e] border rounded-lg px-4 py-3.5 text-white text-sm sm:text-base font-semibold flex items-center gap-3 transition-colors duration-200 cursor-pointer"
    >
        <!-- Оранжевая иконка (шестерёнка / категории) -->
        <svg class="w-5 h-5 text-[#ff7a00] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
        </svg>

        <!-- Выбранное значение -->
        <span class="flex-1 text-left truncate">
            {{ $categories->firstWhere('slug', $value)?->name ?? 'Категория запчастей' }}
        </span>

        <!-- Стрелка -->
        <svg 
            class="w-4 h-4 text-[#a0a0a0] transition-transform duration-200 shrink-0" 
            :class="{ 'rotate-180 text-[#ff7a00]': open }"
            fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"
        >
            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
        </svg>
    </button>

    <!-- Выпадающий список -->
    <div 
        x-show="open" 
        x-transition:enter="transition ease-out duration-150"
        x-transition:enter-start="opacity-0 -translate-y-1"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-100"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-1"
        x-cloak
        class="absolute left-0 top-[calc(100%+6px)] w-full max-h-72 overflow-y-auto bg-[#1e1e1e] border border-[#333333] rounded-lg shadow-2xl shadow-black/70 z-50 p-1.5 flex flex-col gap-1"
    >
        <button 
            type="button" 
            wire:click="$set('value', '')" 
            @click="open = false"
            class="w-full text-left px-3 py-2.5 rounded-md text-sm transition-colors cursor-pointer {{ $value === '' ? 'bg-[#ff7a00] text-[#121212] font-bold' : 'text-neutral-300 hover:bg-[#2a2a2a] hover:text-white' }}"
        >
            Все категории
        </button>

        @foreach($categories as $category)
            <button 
                type="button" 
                wire:key="cat-opt-{{ $category->id }}"
                wire:click="$set('value', '{{ $category->slug }}')" 
                @click="open = false"
                class="w-full text-left px-3 py-2.5 rounded-md text-sm transition-colors cursor-pointer {{ $value === $category->slug ? 'bg-[#ff7a00] text-[#121212] font-bold' : 'text-neutral-300 hover:bg-[#2a2a2a] hover:text-white' }}"
            >
                {{ $category->name }}
            </button>
        @endforeach
    </div>
</div>
