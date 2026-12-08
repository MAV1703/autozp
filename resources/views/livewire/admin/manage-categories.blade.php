<div class="bg-zinc-900 border border-zinc-800 rounded-xl p-5 sm:p-6 shadow-lg flex-1 min-w-0 lg:h-[420px] flex flex-col">
    
    <!-- Верхний флекс-бокс: заголовок + форма добавления -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
        <div class="flex items-center gap-3 shrink-0">
            <div class="w-10 h-10 rounded-lg bg-[#fe7c02]/15 border border-[#fe7c02]/30 flex items-center justify-center text-[#fe7c02]">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12.75V12A2.25 2.25 0 0 1 4.5 9.75h15A2.25 2.25 0 0 1 21.75 12v.75m-8.69-6.44-2.12-2.12a1.5 1.5 0 0 0-1.061-.44H4.5A2.25 2.25 0 0 0 2.25 6v12a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18V9a2.25 2.25 0 0 0-2.25-2.25h-5.379a1.5 1.5 0 0 1-1.06-.44Z" />
                </svg>
            </div>
            <h2 class="text-lg sm:text-xl font-bold uppercase tracking-wide text-white">
                Категории товаров
            </h2>
        </div>

        <!-- Форма добавления новой категории -->
        <form wire:submit="addCategory" class="flex flex-col sm:flex-row items-stretch sm:items-start gap-2.5 flex-1 md:max-w-lg">
            <div class="flex-1">
                <input type="text" 
                       wire:model="name" 
                       placeholder="Название новой категории" 
                       class="w-full px-3.5 py-2 rounded-lg bg-zinc-950 border border-zinc-700 text-white placeholder-zinc-500 text-sm focus:border-[#fe7c02] focus:ring-1 focus:ring-[#fe7c02]">
                @error('name')
                    <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" 
					class="px-4 py-2 rounded-lg bg-[#fe7c02] hover:bg-[#e06d00] text-black font-bold text-sm transition flex items-center justify-center gap-1.5 shrink-0 cursor-pointer">
				<svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
					<path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
				</svg>
				<span>Добавить категорию</span>
			</button>
        </form>
    </div>

    <!-- Полосатая таблица категорий -->
    <div class="overflow-auto rounded-lg border border-zinc-800 flex-1 max-h-[320px] lg:max-h-none">

        <table class="w-full text-left border-collapse">
            <thead class="sticky top-0 z-10">
                <tr class="bg-zinc-950 border-b border-zinc-800 text-xs uppercase tracking-wider text-zinc-400">
                    <th class="py-3 px-4 font-semibold">Название</th>
                    <th class="py-3 px-4 font-semibold text-center">Количество позиций</th>
                    <th class="py-3 px-4 font-semibold text-right">Действия</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-800/70 text-sm">
                @forelse($categories as $category)
                    <tr wire:key="category-{{ $category->id }}" class="odd:bg-zinc-900 even:bg-zinc-800/40 hover:bg-zinc-800/70 transition">
                        <!-- 1. Название -->
                        <td class="py-3 px-4 font-medium text-white">
                            {{ $category->name }}
                        </td>

                        <!-- 2. Количество позиций -->
                        <td class="py-3 px-4 text-center text-zinc-300">
                            <span class="inline-block px-2.5 py-0.5 rounded-full bg-zinc-950 border border-zinc-700 text-xs font-semibold">
                                {{ $category->products_count }}
                            </span>
                        </td>

                        <!-- 3. Действия -->
                        <td class="py-3 px-4">
                            <div class="flex items-center justify-end gap-2">
								<!-- Кнопка Изменить (#af6937) -->
								<button type="button" 
										wire:click="openEditModal({{ $category->id }})" 
										title="Изменить"
										class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-md bg-zinc-800 hover:bg-[#af6937]/20 text-[#af6937] border border-[#af6937]/50 hover:border-[#af6937] transition cursor-pointer">
									<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
										<path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L6.832 19.82a4.5 4.5 0 0 1-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 0 1 1.13-1.897L16.863 4.487Zm0 0L19.5 7.125" />
									</svg>
									<span class="hidden sm:inline text-xs font-medium">Изменить</span>
								</button>

								<!-- Кнопка Удалить с предупреждением о каскадном удалении -->
								<button type="button" 
										wire:click="openDeleteModal({{ $category->id }})" 
										title="Удалить"
										class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-md bg-zinc-800 hover:bg-red-500/20 text-red-400 border border-zinc-700 hover:border-red-500/50 transition cursor-pointer">
									<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
										<path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
									</svg>
									<span class="hidden sm:inline text-xs font-medium">Удалить</span>
								</button>
							</div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="py-6 px-4 text-center text-zinc-500">
                            Категорий пока нет. Добавьте первую выше!
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Модальное окно редактирования категории -->
    @if($isEditModalOpen)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/75 backdrop-blur-xs p-4">
            <div class="bg-zinc-900 border border-zinc-700 rounded-xl w-full max-w-md p-6 shadow-2xl">
                <h3 class="text-lg font-bold text-white mb-4">
                    Редактировать категорию
                </h3>

                <form wire:submit="updateCategory" class="space-y-4">
                    <div>
                        <label class="block text-xs uppercase tracking-wider text-zinc-400 mb-1.5">
                            Название категории
                        </label>
                        <input type="text" 
                               wire:model="editingName" 
                               autofocus
                               class="w-full px-3.5 py-2.5 rounded-lg bg-zinc-950 border border-zinc-700 text-white text-sm focus:border-[#fe7c02] focus:ring-1 focus:ring-[#fe7c02]">
                        @error('editingName')
                            <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-2">
                        <button type="button" 
                                wire:click="closeEditModal" 
                                class="px-4 py-2 rounded-lg bg-zinc-800 hover:bg-zinc-700 text-zinc-300 text-sm font-medium transition cursor-pointer">
                            Отменить
                        </button>
                        <button type="submit" 
                                class="px-4 py-2 rounded-lg bg-[#fe7c02] hover:bg-[#e06d00] text-white text-sm font-semibold transition cursor-pointer">
                            Сохранить
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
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
                        Удаление категории
                    </h3>
                </div>

                <p class="text-sm text-zinc-300 leading-relaxed mb-6">
                    Вы действительно хотите удалить категорию <span class="font-bold text-white">«{{ $deletingCategoryName }}»</span>?
                    @if($deletingProductsCount > 0)
                        <span class="block mt-2 text-red-400 font-medium">
                            Вместе с ней будут безвозвратно удалены все товары в этой категории ({{ $deletingProductsCount }} шт.).
                        </span>
                    @endif
                </p>

                <div class="flex items-center justify-end gap-3">
                    <button type="button" 
                            wire:click="closeDeleteModal" 
                            class="px-4 py-2 rounded-lg bg-zinc-800 hover:bg-zinc-700 text-zinc-300 text-sm font-medium transition cursor-pointer">
                        Отменить
                    </button>
                    <button type="button" 
                            wire:click="confirmDeleteCategory" 
                            class="px-4 py-2 rounded-lg bg-red-400/20 hover:bg-red-400/30 text-red-400 border border-red-400/50 text-sm font-bold transition cursor-pointer">
                        Удалить
                    </button>
                </div>
            </div>
        </div>
    @endif

</div>
