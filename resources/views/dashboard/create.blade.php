{{--
    Форма создания новой короткой ссылки.
    ====================================
    POST /links — обрабатывается DashboardController::store
--}}
@extends('layouts.app')

@section('title', 'Новая ссылка')

@section('content')
<div class="max-w-lg mx-auto">
    <h1 class="text-2xl font-semibold mb-6">Новая короткая ссылка</h1>

    <form method="POST" action="{{ route('links.store') }}" class="space-y-4">
        @csrf

        <div>
            <label for="original_url" class="block text-sm font-medium mb-1">Оригинальный URL</label>
            {{--
                type="url" — браузерная валидация URL
                placeholder — подсказка внутри поля
            --}}
            <input
                type="url"
                id="original_url"
                name="original_url"
                value="{{ old('original_url') }}"
                required
                placeholder="https://example.com/very-long-url"
                class="w-full px-3 py-2 border border-[#e3e3e0] dark:border-[#3E3E3A] bg-white dark:bg-[#161615] rounded-sm text-sm focus:outline-none focus:ring-2 focus:ring-[#f53003] dark:focus:ring-[#FF4433]"
            >
        </div>

        <div>
            <label for="short_code" class="block text-sm font-medium mb-1">Свой короткий код (необязательно)</label>
            <input
                type="text"
                id="short_code"
                name="short_code"
                value="{{ old('short_code') }}"
                maxlength="100"
                placeholder="мой-код"
                class="w-full px-3 py-2 border border-[#e3e3e0] dark:border-[#3E3E3A] bg-white dark:bg-[#161615] rounded-sm text-sm focus:outline-none focus:ring-2 focus:ring-[#f53003] dark:focus:ring-[#FF4433]"
            >
            <p class="mt-1 text-xs text-[#706f6c] dark:text-[#A1A09A]">Оставьте пустым — сгенерируется случайный код из 6 символов.</p>
        </div>

        <div>
            <label for="expires_at" class="block text-sm font-medium mb-1">Дата истечения (необязательно)</label>
            {{-- type="datetime-local" — встроенный в браузер выбор даты и времени --}}
            <input
                type="datetime-local"
                id="expires_at"
                name="expires_at"
                value="{{ old('expires_at') }}"
                class="w-full px-3 py-2 border border-[#e3e3e0] dark:border-[#3E3E3A] bg-white dark:bg-[#161615] rounded-sm text-sm focus:outline-none focus:ring-2 focus:ring-[#f53003] dark:focus:ring-[#FF4433]"
            >
        </div>

        <div class="flex items-center gap-3">
            <button type="submit" class="px-4 py-2 bg-[#1b1b18] dark:bg-[#eeeeec] text-white dark:text-[#1C1C1A] rounded-sm text-sm font-medium hover:bg-black dark:hover:bg-white transition-colors cursor-pointer">
                Создать ссылку
            </button>
            <a href="{{ route('dashboard') }}" class="text-sm text-[#706f6c] hover:text-[#1b1b18] dark:hover:text-white transition-colors">
                Отмена
            </a>
        </div>
    </form>
</div>
@endsection
