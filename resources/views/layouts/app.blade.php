{{--
    Главный макет (layout) приложения.
    ====================================

    Все страницы наследуют этот шаблон через @extends('layouts.app').
    Дочерние шаблоны заполняют секции:
      @section('title')     — заголовок страницы (вкладка браузера)
      @section('content')   — основное содержимое страницы

    Директива @yield выводит содержимое соответствующей секции.
--}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Заголовок страницы. @yield('title') подставляет значение из дочернего шаблона --}}
    <title>@yield('title', 'ShortURL') — {{ config('app.name', 'ShortURL') }}</title>

    {{-- Подключение шрифта Instrument Sans через Bunny CDN --}}
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

    {{--
        @vite — директива Laravel для подключения ассетов через Vite.
        В dev-режиме (npm run dev) подключает HMR-клиент для горячей перезагрузки.
        В production (npm run build) подключает собранные CSS/JS из manifest.json.
    --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#FDFDFC] dark:bg-[#0a0a0a] text-[#1b1b18] dark:text-[#EDEDEC] min-h-screen">
    {{-- Шапка сайта --}}
    <header class="border-b border-[#e3e3e0] dark:border-[#3E3E3A]">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-14">
                {{-- Логотип / название приложения — ссылка на главную --}}
                <a href="{{ route('home') }}" class="text-lg font-semibold tracking-tight">
                    ShortURL
                </a>

                {{-- Навигация: разная для гостей и залогиненных --}}
                <nav class="flex items-center gap-4 text-sm">
                    {{--
                        @auth('web') — проверяет, залогинен ли пользователь через guard 'web'
                        Содержимое внутри показывается только залогиненным.
                    --}}
                    @auth('web')
                        {{-- Ссылка на дашборд --}}
                        <a href="{{ route('dashboard') }}" class="hover:text-[#f53003] dark:hover:text-[#FF4433] transition-colors">
                            Дашборд
                        </a>

                        {{-- Имя пользователя --}}
                        <span class="text-[#706f6c] dark:text-[#A1A09A]">{{ Auth::user()->name }}</span>

                        {{-- Бейдж с тарифным планом (Free / Premium) --}}
                        <span class="text-xs px-2 py-0.5 rounded-full border {{ Auth::user()->isFree()
                            ? 'border-[#e3e3e0] dark:border-[#3E3E3A]'
                            : 'border-amber-400 dark:border-amber-500 text-amber-600 dark:text-amber-400' }}">
                            {{ ucfirst(Auth::user()->plan) }}
                        </span>

                        {{--
                            Кнопка выхода.
                            Форма с POST, потому что logout должен быть POST-запросом (безопасность).
                            @csrf вставляет скрытое поле с CSRF-токеном — защита от подделки запросов.
                        --}}
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="hover:text-[#f53003] dark:hover:text-[#FF4433] transition-colors cursor-pointer">
                                Выйти
                            </button>
                        </form>
                    @else
                        {{--
                            @else — показывается гостям (незалогиненным)
                        --}}
                        <a href="{{ route('login') }}" class="hover:text-[#f53003] dark:hover:text-[#FF4433] transition-colors">
                            Войти
                        </a>
                        <a href="{{ route('register') }}" class="inline-block px-4 py-1.5 border border-[#19140035] dark:border-[#3E3E3A] hover:border-[#1915014a] dark:hover:border-[#62605b] rounded-sm text-sm transition-colors">
                            Регистрация
                        </a>
                    @endauth
                </nav>
            </div>
        </div>
    </header>

    {{-- Основной контент страницы --}}
    <main class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        {{--
            Flash-сообщение об успехе.
            session('success') — данные из сессии, установленные через ->with('success', ...)
            Показывается только один раз, затем удаляется из сессии.
        --}}
        @if (session('success'))
            <div class="mb-6 px-4 py-3 rounded-sm bg-green-50 dark:bg-green-950 border border-green-200 dark:border-green-800 text-green-800 dark:text-green-200 text-sm">
                {{ session('success') }}
            </div>
        @endif

        {{--
            Блок ошибок валидации.
            $errors — специальная переменная Laravel, доступна во всех шаблонах.
            ->any() — true, если есть хотя бы одна ошибка.
            ->all() — массив всех сообщений об ошибках.
        --}}
        @if ($errors->any())
            <div class="mb-6 px-4 py-3 rounded-sm bg-red-50 dark:bg-red-950 border border-red-200 dark:border-red-800 text-red-800 dark:text-red-200 text-sm">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Сюда вставляется содержимое из дочернего шаблона (@section('content')) --}}
        @yield('content')
    </main>
</body>
</html>
