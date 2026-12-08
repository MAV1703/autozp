<x-app-layout>
	<x-slot:title>
	{{ $title }}
	</x-slot>
	<section class="relative bg-gray-900 text-white overflow-hidden flex items-center">
        <!-- Слой с фоновой картинкой и затемнением (absolute) -->
        <div class="absolute inset-0">
            <img src="{{ asset('images/herobg.jpeg') }}" 
                 alt="Магазин автозапчастей" 
                 class="w-full h-full object-cover object-center">   
        </div>
        <!-- Слой с контентом -->
        <div class="relative mx-auto px-4 sm:px-6 lg:px-8 pt-20 pb-8 w-full flex justify-between items-center">
            <div>
				<h1 class="mt-8 lg:mt-14 ml-4 sm:ml-8 lg:ml-12 text-5xl sm:text-6xl lg:text-7xl font-bold uppercase leading-none tracking-tight mb-6">
					<span class="block bg-gradient-to-b from-white via-gray-200 to-gray-500 bg-clip-text text-transparent pb-1">
						Автозапчасти
					</span>
					<span class="block bg-clip-text text-transparent pb-1"
						style="background-image: linear-gradient(to bottom, #ff9d3b 0%, #fe7c02 55%, #b85600 100%);">
						Для вашего авто
					</span>
				</h1>

				<!-- Значок с доставкой по всей России (машинка с полосками скорости + металлический градиент) -->
				<div class="ml-4 sm:ml-8 lg:ml-12 flex items-center gap-3.5 text-xl sm:text-2xl font-bold mb-8">
					<svg class="w-11 h-9 text-gray-200 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 32 24">
						<!-- Три горизонтальные полоски скорости слева -->
						<line x1="1" y1="8" x2="7" y2="8" stroke-linecap="round" />
						<line x1="3" y1="12" x2="7" y2="12" stroke-linecap="round" />
						<line x1="1" y1="16" x2="7" y2="16" stroke-linecap="round" />
						<!-- Кузов грузовика -->
						<path stroke-linecap="round" stroke-linejoin="round" d="M9 6h12v11H9z" />
						<!-- Кабина -->
						<path stroke-linecap="round" stroke-linejoin="round" d="M21 10h4.5l2.5 3.5V17h-7v-7z" />
						<!-- Колёса -->
						<circle cx="13.5" cy="18" r="2.2" fill="#18181b" />
						<circle cx="24.5" cy="18" r="2.2" fill="#18181b" />
					</svg>
					<span class="bg-gradient-to-b from-white via-gray-200 to-gray-500 bg-clip-text text-transparent">
						Доставка по всей России
					</span>
				</div>

				<!-- Ссылка на каталог -->
				<div class="ml-4 sm:ml-8 lg:ml-12">
					<a href="{{ route('catalog') }}" 
					class="inline-block px-9 py-3.5 rounded-md text-black font-bold text-base sm:text-lg transition duration-200 hover:brightness-110"
					style="background-color: #fc7b02; transform: skewX(-20deg);">
						<span class="inline-flex items-center gap-2" style="transform: skewX(20deg);">
							<span>Перейти в каталог</span>
							<svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
								<path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
							</svg>
						</span>
					</a>
				</div>
			</div>
			<img src="{{ asset('images/heroauto.png') }}"  alt="Автозапчасти" style="filter: drop-shadow(0 12px 10px rgba(0,0,0,0.95)) drop-shadow(0 22px 22px rgba(0,0,0,0.9)) drop-shadow(0 35px 35px rgba(0,0,0,0.85));"
				class="w-[40%] object-contain max-h-[320px] lg:max-h-[360px]">
		</div>
      
    </section>
	<!-- Секция выбора модели авто с каруселью на Alpine.js -->
	<!-- Секция выбора модели авто с каруселью на Alpine.js -->
	<section class="bg-zinc-900 border-t border-b border-zinc-800 py-6 text-white w-full">
		<div class="w-full px-4 sm:px-6 lg:px-8">
			<div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6 w-full">
            
				<!-- Левая часть: прижата к левому краю -->
				<div class="flex items-center gap-4 shrink-0">
					<!-- Контурная иконка авто -->
					<div class="text-[#fe7c02]">
						<svg class="w-14 h-10" viewBox="0 0 64 40" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
							<path d="M8 26H4C2.89543 26 2 25.1046 2 24V20C2 18.3431 3.34315 17 5 17H10L17 9C18.5 7.5 20.5 7 23 7H39C41.5 7 43.5 7.5 45 9L52 17H58C60.2091 17 62 18.7909 62 21V24C62 25.1046 61.1046 26 60 26H56" />
							<path d="M20 26H44" />
							<circle cx="14" cy="26" r="5.5" />
							<circle cx="50" cy="26" r="5.5" />
							<path d="M16 17H47" />
							<path d="M31 7V17" />
						</svg>
					</div>

					<div>
						<h2 class="text-lg sm:text-xl font-bold uppercase tracking-wide leading-tight text-white">
							Выберите<br class="hidden sm:inline"> модель
						</h2>
					</div>
				</div>

				<!-- Разделитель на десктопе -->
				<div class="hidden lg:block w-px h-10 bg-zinc-700 shrink-0"></div>

				<!-- Правая часть: растягивается на всю оставшуюся ширину до правого края -->
				<div x-data="{
						scrollLeft() {
							$refs.track.scrollBy({ left: -320, behavior: 'smooth' });
						},
						scrollRight() {
							$refs.track.scrollBy({ left: 320, behavior: 'smooth' });
						}
					}" 
					class="relative flex items-center flex-1 min-w-0 gap-3 w-full">

					<!-- Кнопка прокрутки влево -->
					<button type="button" 
							@click="scrollLeft()" 
							aria-label="Назад"
							class="shrink-0 w-10 h-11 rounded-lg bg-zinc-800 hover:bg-[#fe7c02] text-zinc-300 hover:text-white border border-zinc-700 hover:border-[#fe7c02] flex items-center justify-center transition cursor-pointer">
						<svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
							<path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
						</svg>
					</button>

					<!-- Лента с плашками моделей: растянута на всю доступную ширину (flex-1) -->
					<div x-ref="track" 
						class="flex-1 flex items-center gap-3.5 overflow-x-auto scroll-smooth py-1 no-scrollbar"
						style="scrollbar-width: none; -ms-overflow-style: none;">
                    
						@php
							$demoModels = ['ВАЗ 2101', 'ВАЗ 2107', 'ВАЗ 2110', 'ВАЗ 2114', 'Lada Granta', 'Lada Vesta', 'Lada Priora', 'Нива 4x4', 'Lada Kalina', 'ВАЗ 2109'];
						@endphp
	
						@foreach($demoModels as $modelName)
							<a href="#" 
							class="shrink-0 px-8 py-3 rounded-lg bg-zinc-950/80 border border-zinc-600 hover:border-[#fe7c02] hover:bg-[#fe7c02]/15 text-white hover:text-[#fe7c02] font-bold text-sm sm:text-base uppercase tracking-wider transition duration-200 whitespace-nowrap">
								{{ $modelName }}
							</a>
						@endforeach

				</div>

					<!-- Кнопка прокрутки вправо (прижата к правому краю) -->
					<button type="button" 
							@click="scrollRight()" 
							aria-label="Вперёд"
							class="shrink-0 w-10 h-11 rounded-lg bg-zinc-800 hover:bg-[#fe7c02] text-zinc-300 hover:text-white border border-zinc-700 hover:border-[#fe7c02] flex items-center justify-center transition cursor-pointer">
						<svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
							<path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
						</svg>
					</button>
				</div>
			</div>
		</div>
	</section>
	<section class="bg-zinc-950 py-12 text-white w-full">
    <div class="w-full px-4 sm:px-6 lg:px-8">
        <!-- Заголовок блока с оранжевым акцентом -->
        <div class="flex items-center gap-3 mb-8">
            <span class="w-1.5 h-7 bg-[#fe7c02] rounded-full"></span>
            <h2 class="text-2xl sm:text-3xl font-bold uppercase tracking-wide text-white">
                Свежие поступления
            </h2>
        </div>
        <livewire:product-feed />
    </div>
</section>

	<x-footer />

</x-app-layout>
