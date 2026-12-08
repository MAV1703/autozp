<?php

use App\Livewire\Actions\Logout;

$logout = function (Logout $logout) {
    $logout();
    $this->redirect('/', navigate: true);
};
?>
<nav x-data="{ open: false }" class="absolute top-0 left-0 right-0 z-30 bg-gradient-to-r from-black/20 via-black via-70% to-black border-b-[3px] border-[#a56d41] text-white">
    <div class="w-full px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-20">
            <div class="flex items-center space-x-6 sm:space-x-10">
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('main') }}" wire:navigate>
                        <img src="{{ asset('images/logo.png') }}" alt="Логотип" class="block h-12 w-auto object-contain">
                    </a>
                </div>
                <livewire:catalog-menu />
            </div>
            <div class="hidden sm:flex sm:items-center sm:space-x-5">
                <div class="flex items-center gap-2 text-white font-semibold text-base select-all">
                    <svg class="w-4 h-4 fill-current text-white" viewBox="0 0 24 24">
                        <path d="M6.62 10.79a15.053 15.053 0 006.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z"/>
                    </svg>
                    <span>8 (987) 161-51-81</span>
                </div>
                <span class="h-6 w-px bg-zinc-700"></span>
                <x-dropdown align="right" width="48" contentClasses="py-1 bg-zinc-900 border border-zinc-700">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center p-2 text-white hover:text-[#fe7c02] focus:outline-none transition ease-in-out duration-150" title="Профиль">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                            </svg>
                        </button>
                    </x-slot>
                    <x-slot name="content">
                        @auth
                            <div class="px-4 py-2 text-xs text-zinc-400 border-b border-zinc-800">
                                {{ auth()->user()->name }}
                            </div>
                            <a href="{{ route('profile') }}" wire:navigate class="block w-full px-4 py-2 text-start text-sm leading-5 text-zinc-200 hover:bg-zinc-800 hover:text-white focus:outline-none focus:bg-zinc-800 transition duration-150 ease-in-out">
                                Профиль
                            </a>
                            <button wire:click="logout" class="block w-full px-4 py-2 text-start text-sm leading-5 text-zinc-200 hover:bg-zinc-800 hover:text-white focus:outline-none focus:bg-zinc-800 transition duration-150 ease-in-out">
                                Выйти
                            </button>
                        @else
                            <a href="{{ route('login') }}" wire:navigate class="block w-full px-4 py-2 text-start text-sm leading-5 text-zinc-200 hover:bg-zinc-800 hover:text-white focus:outline-none focus:bg-zinc-800 transition duration-150 ease-in-out">
                                Вход
                            </a>
                            <a href="{{ route('register') }}" wire:navigate class="block w-full px-4 py-2 text-start text-sm leading-5 text-zinc-200 hover:bg-zinc-800 hover:text-white focus:outline-none focus:bg-zinc-800 transition duration-150 ease-in-out">
                                Регистрация
                            </a>
                        @endauth
                    </x-slot>
                </x-dropdown>
                @auth
                    <span class="h-6 w-px bg-zinc-700"></span>
                    <a href="#cart" class="relative inline-flex items-center p-2 text-white hover:text-[#fe7c02] transition" title="Корзина">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
                        </svg>
                        <span class="absolute -top-0.5 -right-1 inline-flex items-center justify-center w-5 h-5 text-xs font-bold text-white rounded-full" style="background-color: #fe7c02;">
                            0
                        </span>
                    </a>
                @endauth
            </div>
            <div class="flex items-center space-x-2 sm:hidden">
                <a href="tel:+79871615181" class="inline-flex items-center justify-center p-2 rounded-md text-white active:text-[#fe7c02]" aria-label="Позвонить">
                    <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24">
                        <path d="M6.62 10.79a15.053 15.053 0 006.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z"/>
                    </svg>
                </a>
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-zinc-300 hover:text-white hover:bg-zinc-800 focus:outline-none transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-zinc-900 border-t border-zinc-800">
        <div class="pt-3 pb-3 px-4 space-y-3">
            <livewire:catalog-menu variant="select" />
            <a href="tel:+79871615181" class="flex items-center gap-2 py-2 text-white font-semibold">
                <svg class="w-4 h-4 fill-current text-[#fe7c02]" viewBox="0 0 24 24">
                    <path d="M6.62 10.79a15.053 15.053 0 006.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z"/>
                </svg>
                <span>Позвонить: 8 (987) 161-51-81</span>
            </a>
        </div>
        <div class="pt-3 pb-3 border-t border-zinc-800">
            @auth
                <div class="px-4 mb-2">
                    <div class="font-medium text-base text-white">{{ auth()->user()->name }}</div>
                    <div class="font-medium text-sm text-zinc-400">{{ auth()->user()->email }}</div>
                </div>
                <div class="space-y-1">
                    <a href="{{ route('profile') }}" wire:navigate class="block ps-3 pe-4 py-2 border-l-4 border-transparent text-base font-medium text-zinc-200 hover:text-white hover:bg-zinc-800">
                        Профиль
                    </a>
                    <a href="#cart" class="block ps-3 pe-4 py-2 border-l-4 border-transparent text-base font-medium text-zinc-200 hover:text-white hover:bg-zinc-800">
                        Корзина (0)
                    </a>
                    <button wire:click="logout" class="block w-full text-start ps-3 pe-4 py-2 border-l-4 border-transparent text-base font-medium text-zinc-200 hover:text-white hover:bg-zinc-800">
                        Выйти
                    </button>
                </div>
            @else
                <div class="space-y-1">
                    <a href="{{ route('login') }}" wire:navigate class="block ps-3 pe-4 py-2 border-l-4 border-transparent text-base font-medium text-zinc-200 hover:text-white hover:bg-zinc-800">
                        Вход
                    </a>
					<a href="{{ route('register') }}" wire:navigate class="block ps-3 pe-4 py-2 border-l-4 border-transparent text-base font-medium text-zinc-200 hover:text-white hover:bg-zinc-800">
                        Регистрация
                    </a>
                </div>
            @endauth
        </div>
    </div>
</nav>