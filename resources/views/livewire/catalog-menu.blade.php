<div>
    @if($variant === 'select')
        {{-- Мобильная версия: селект внутри бургер-меню --}}
        <select aria-label="Каталог"
                x-on:change="if ($event.target.value) window.location.href = $event.target.value"
                class="w-full bg-zinc-800 text-white font-semibold uppercase text-sm rounded-md border-zinc-700 focus:border-[#fe7c02] focus:ring-1 focus:ring-[#fe7c02] focus:outline-none">
            <option value="" class="bg-zinc-900 text-white">КАТАЛОГ</option>
            @foreach($categories as $category)
                <option value="{{ route('main') }}?category={{ $category->slug }}" class="bg-zinc-900 text-white">
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
    @else
        {{-- Десктопная версия: выпадающее меню --}}
        <div class="hidden sm:flex items-center relative" x-data="{ catalogOpen: false }" @click.outside="catalogOpen = false">
            <button @click="catalogOpen = !catalogOpen" type="button" class="flex items-center gap-1.5 text-white hover:text-[#fe7c02] font-semibold uppercase tracking-wider text-base py-1.5 px-2 focus:outline-none transition">
                <span>КАТАЛОГ</span>
                <svg class="w-4 h-4 transition-transform duration-200" :class="{ 'rotate-180': catalogOpen }" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                </svg>
            </button>
            <div x-show="catalogOpen"
                x-transition
                style="display: none;"
                class="absolute left-0 top-full mt-2 w-56 rounded-md bg-zinc-900 border border-zinc-700 shadow-xl py-1 z-50">
                @forelse($categories as $category)
                    <a href="{{ route('main') }}?category={{ $category->slug }}" wire:navigate @click="catalogOpen = false" class="block px-4 py-2 text-sm text-zinc-200 hover:bg-zinc-800 hover:text-white transition">
                        {{ $category->name }}
                    </a>
                @empty
                    <span class="block px-4 py-2 text-sm text-zinc-500">
                        Категорий пока нет
                    </span>
                @endforelse
            </div>
        </div>
    @endif
</div>
