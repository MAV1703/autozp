<footer class="relative bg-zinc-950 text-zinc-300 overflow-hidden">
    <!-- 1. Фоновая текстура футера (footerbg.jpeg) + лёгкий градиент от black/20 до black/60 -->
    <div class="absolute inset-0">
        <img src="{{ asset('images/footerbg.jpeg') }}" 
             alt="Фон футера" 
             class="w-full h-full object-cover object-center">
        <div class="absolute inset-0 bg-gradient-to-r from-black/20 to-black/60"></div>
    </div>

    <!-- 2. Картинка машины справа -->
    <div class="hidden lg:block absolute right-0 bottom-4 w-[440px] xl:w-[520px] pointer-events-none select-none z-10">
        <img src="{{ asset('images/footerauto.png') }}" 
             alt="Автозапчасти" 
             style="filter: drop-shadow(0 12px 12px rgba(0,0,0,0.95));"
             class="w-full h-auto object-contain object-right-bottom">
    </div>

    <!-- 3. Основной контент футера (нижний отступ уменьшен до pb-4) -->
    <div class="relative z-20 w-full px-4 sm:px-6 lg:px-8 pt-10 pb-4">
        
        <!-- Верхняя часть: колонки Магазин и Контакты с тонким оранжевым разделителем -->
        <div class="flex flex-col sm:flex-row items-start gap-8 sm:gap-10">
            
            <!-- Колонка 1: МАГАЗИН -->
            <div>
                <h3 class="text-[#fe7c02] font-bold uppercase tracking-wider text-base mb-4">
                    Магазин
                </h3>
                <ul class="space-y-2.5 text-sm sm:text-base">
                    <li>
                        <a href="#" class="text-zinc-200 hover:text-[#fe7c02] transition">
                            О нас
                        </a>
                    </li>
                    <li>
                        <a href="#" class="text-zinc-200 hover:text-[#fe7c02] transition">
                            Оплата и доставка
                        </a>
                    </li>
                    <li>
                        <a href="#" class="text-zinc-200 hover:text-[#fe7c02] transition">
                            Политика конфиденциальности
                        </a>
                    </li>
                    <li>
                        <a href="#" class="text-zinc-200 hover:text-[#fe7c02] transition">
                            Публичная оферта
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Тонкая оранжевая вертикальная черта-разделитель (1px) -->
            <div class="hidden sm:block w-px self-stretch bg-[#fe7c02]/70"></div>

            <!-- Колонка 2: КОНТАКТЫ -->
            <div>
                <h3 class="text-[#fe7c02] font-bold uppercase tracking-wider text-base mb-4">
                    Контакты
                </h3>
                <ul class="space-y-3 text-sm sm:text-base text-zinc-200">
                    <!-- Адрес -->
                    <li class="flex items-start gap-2.5">
                        <svg class="w-5 h-5 text-[#fe7c02] shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5a2.5 2.5 0 010-5 2.5 2.5 0 010 5z"/>
                        </svg>
                        <span>г. Самара, Заводское шоссе, 17</span>
                    </li>

                    <!-- Телефон -->
                    <li class="flex items-center gap-2.5">
                        <svg class="w-5 h-5 text-[#fe7c02] shrink-0" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M6.62 10.79a15.053 15.053 0 006.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z"/>
                        </svg>
                        <span class="font-medium">8 (987) 161-51-81</span>
                    </li>

                    <!-- Email -->
                    <li class="flex items-center gap-2.5">
                        <svg class="w-5 h-5 text-[#fe7c02] shrink-0" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/>
                        </svg>
                        <span>info@avtozapchasti.ru</span>
                    </li>
                </ul>
            </div>

        </div>

        <!-- Ссылка разработчика строго по центру страницы с небольшим отступом снизу -->
        <div class="mt-6 flex justify-center">
            <a href="https://milova.website" 
               target="_blank" 
               rel="noopener noreferrer" 
               class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-md bg-black/65 border border-white/15 hover:border-[#fe7c02] text-zinc-200 hover:text-white transition text-xs sm:text-sm">
                <span class="text-zinc-400">Разработка сайта:</span>
                <span class="font-bold text-[#fe7c02] underline decoration-[#fe7c02]/50 underline-offset-4">milova.website</span>
            </a>
        </div>
    </div>
</footer>
