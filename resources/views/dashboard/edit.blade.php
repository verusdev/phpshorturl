{{--
    Форма редактирования короткой ссылки.
    ====================================
    PUT /links/{link} — обрабатывается DashboardController::update.
    Переменная $link содержит модель Link (передана из контроллера).
--}}
@extends('layouts.app')

@section('title', 'Редактирование ссылки')

@section('content')
<div class="max-w-lg mx-auto">
    <h1 class="text-2xl font-semibold mb-2">Редактирование ссылки</h1>
    <p class="text-sm text-[#706f6c] dark:text-[#A1A09A] mb-6">
        Короткая ссылка:
        <a href="{{ url('/s/' . $link->short_code) }}" target="_blank" class="text-[#f53003] dark:text-[#FF4433] underline underline-offset-4 font-medium">
            {{ url('/s/' . $link->short_code) }}
        </a>
    </p>

    <form method="POST" action="{{ route('links.update', $link) }}" class="space-y-4">
        @csrf
        {{--
            @method('PUT') — говорит Laravel, что это PUT-запрос.
            HTML-формы поддерживают только GET и POST, поэтому PUT/DELETE эмулируются
            через скрытое поле _method.
        --}}
        @method('PUT')

        <div>
            <label for="original_url" class="block text-sm font-medium mb-1">Оригинальный URL</label>
            {{--
                old('original_url', $link->original_url) — подставляет предыдущее значение,
                а если его нет — текущее значение из модели.
            --}}
            <input
                type="url"
                id="original_url"
                name="original_url"
                value="{{ old('original_url', $link->original_url) }}"
                required
                class="w-full px-3 py-2 border border-[#e3e3e0] dark:border-[#3E3E3A] bg-white dark:bg-[#161615] rounded-sm text-sm focus:outline-none focus:ring-2 focus:ring-[#f53003] dark:focus:ring-[#FF4433]"
            >
        </div>

        <div>
            <label for="short_code" class="block text-sm font-medium mb-1">Короткий код</label>
            <input
                type="text"
                id="short_code"
                name="short_code"
                value="{{ old('short_code', $link->short_code) }}"
                maxlength="100"
                class="w-full px-3 py-2 border border-[#e3e3e0] dark:border-[#3E3E3A] bg-white dark:bg-[#161615] rounded-sm text-sm focus:outline-none focus:ring-2 focus:ring-[#f53003] dark:focus:ring-[#FF4433]"
            >
        </div>

        <div>
            <label for="expires_at" class="block text-sm font-medium mb-1">Дата истечения</label>
            {{--
                $link->expires_at?->format('Y-m-d\TH:i') — форматирует дату для input type="datetime-local".
                ?-> — null-safe оператор: если expires_at = null, format() не вызывается,
                и value будет пустым (старый ввод или ничего).
            --}}
            <input
                type="datetime-local"
                id="expires_at"
                name="expires_at"
                value="{{ old('expires_at', $link->expires_at?->format('Y-m-d\TH:i')) }}"
                class="w-full px-3 py-2 border border-[#e3e3e0] dark:border-[#3E3E3A] bg-white dark:bg-[#161615] rounded-sm text-sm focus:outline-none focus:ring-2 focus:ring-[#f53003] dark:focus:ring-[#FF4433]"
            >
        </div>

        <div class="flex items-center gap-3">
            <button type="submit" class="px-4 py-2 bg-[#1b1b18] dark:bg-[#eeeeec] text-white dark:text-[#1C1C1A] rounded-sm text-sm font-medium hover:bg-black dark:hover:bg-white transition-colors cursor-pointer">
                Сохранить
            </button>
            <a href="{{ route('dashboard') }}" class="text-sm text-[#706f6c] hover:text-[#1b1b18] dark:hover:text-white transition-colors">
                Отмена
            </a>
        </div>
    </form>
</div>
@endsection
