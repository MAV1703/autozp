<x-app-layout>
    <x-slot:title>
        Панель администратора
    </x-slot>

    <div class="min-h-screen bg-zinc-950 text-white pt-20 flex flex-col lg:flex-row">
        
        <!-- Левое меню админки -->
        <!-- Левое меню админки -->
		<aside class="w-full lg:w-64 bg-zinc-900 border-b lg:border-b-0 lg:border-r border-zinc-800 shrink-0">
			<div class="p-5 lg:sticky lg:top-20">
				<p class="text-xs font-bold uppercase tracking-wider text-zinc-400 mb-4">
					Панель управления
				</p>
		
				<nav class="flex lg:flex-col gap-2 overflow-x-auto lg:overflow-visible">
					<!-- 1. Главная -->
					<a href="{{ route('main') }}" wire:navigate
					class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium text-zinc-300 hover:bg-zinc-800 hover:text-white transition whitespace-nowrap">
						<svg class="w-5 h-5 text-[#fe7c02] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
							<path stroke-linecap="round" stroke-linejoin="round" d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
						</svg>
						<span>Главная</span>
					</a>

					<!-- 2. Товары и категории (активный пункт) -->
					<a href="{{ route('adminPanel') }}" wire:navigate
					class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-bold bg-[#fe7c02] text-black shadow-md whitespace-nowrap">
						<svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
							<path stroke-linecap="round" stroke-linejoin="round" d="m21 7.5-9-5.25L3 7.5m18 0-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9" />
						</svg>
						<span>Товары и категории</span>
					</a>

					<!-- 3. Заказы (пока заглушка) -->
					<a href="#"
					class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium text-zinc-300 hover:bg-zinc-800 hover:text-white transition whitespace-nowrap">
						<svg class="w-5 h-5 text-[#fe7c02] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
							<path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
						</svg>
						<span>Заказы</span>
					</a>

					<!-- 4. Каталог (пока заглушка) -->
					<a href="#"
					class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium text-zinc-300 hover:bg-zinc-800 hover:text-white transition whitespace-nowrap">
						<svg class="w-5 h-5 text-[#fe7c02] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
							<path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z" />
						</svg>
						<span>Каталог</span>
					</a>
				</nav>
			</div>
		</aside>


        <!-- Основная рабочая область -->
        <div class="flex-1 p-4 sm:p-6 lg:p-8 space-y-8">
            <div>
                <h1 class="text-2xl sm:text-3xl font-bold uppercase tracking-wide">
                    Панель <span class="text-[#fe7c02]">администратора</span>
                </h1>
                <p class="text-zinc-400 text-sm mt-1">Управляйте категориями, заказами и добавляйте новые запчасти</p>
            </div>

            <!-- Сетка для Категорий и Моделей авто -->
            <div class="grid grid-cols-1 xl:grid-cols-2 gap-6 items-start">
                <livewire:admin.manage-categories />
                <livewire:admin.manage-models />
            </div>
            <!-- Блок добавления / редактирования товара -->
            <livewire:admin.manage-products />
			<h2 class="text-lg sm:text-xl font-bold uppercase tracking-wide text-white">
                Недавно добавленные товары:
            </h2>
			<livewire:product-feed />
        </div>

    </div>
</x-app-layout>
