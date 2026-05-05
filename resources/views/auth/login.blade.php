{{--
    Страница входа (Login).
    ========================
    Наследует макет layouts/app.blade.php.
    Заполняет секции 'title' и 'content'.
--}}
@extends('layouts.app')

{{-- Заголовок вкладки браузера --}}
@section('title', 'Вход')

@section('content')
<div class="max-w-md mx-auto mt-12">
    <h1 class="text-2xl font-semibold mb-6">Вход</h1>

    {{--
        Форма отправляет POST-запрос на route('login') — /login.
        @csrf генерирует скрытый input с CSRF-токеном.
        Без него Laravel отклонит запрос (419 ошибка).
    --}}
    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <div>
            <label for="email" class="block text-sm font-medium mb-1">Email</label>
            {{--
                old('email') — предыдущее значение поля после неудачной отправки формы.
                Позволяет не вводить заново email при ошибке.
                autofocus — автофокус при загрузке страницы.
            --}}
            <input
                type="email"
                id="email"
                name="email"
                value="{{ old('email') }}"
                required
                autofocus
                class="w-full px-3 py-2 border border-[#e3e3e0] dark:border-[#3E3E3A] bg-white dark:bg-[#161615] rounded-sm text-sm focus:outline-none focus:ring-2 focus:ring-[#f53003] dark:focus:ring-[#FF4433]"
            >
        </div>

        <div>
            <label for="password" class="block text-sm font-medium mb-1">Пароль</label>
            {{-- Пароль НЕ заполняется через old() из соображений безопасности --}}
            <input
                type="password"
                id="password"
                name="password"
                required
                class="w-full px-3 py-2 border border-[#e3e3e0] dark:border-[#3E3E3A] bg-white dark:bg-[#161615] rounded-sm text-sm focus:outline-none focus:ring-2 focus:ring-[#f53003] dark:focus:ring-[#FF4433]"
            >
        </div>

        {{-- Галочка «Запомнить меня» — продлевает сессию --}}
        <div class="flex items-center gap-2">
            <input type="checkbox" id="remember" name="remember" class="rounded-sm">
            <label for="remember" class="text-sm">Запомнить меня</label>
        </div>

        <button type="submit" class="w-full px-4 py-2 bg-[#1b1b18] dark:bg-[#eeeeec] text-white dark:text-[#1C1C1A] rounded-sm text-sm font-medium hover:bg-black dark:hover:bg-white transition-colors cursor-pointer">
            Войти
        </button>
    </form>

    {{-- Ссылка на страницу регистрации --}}
    <p class="mt-4 text-sm text-[#706f6c] dark:text-[#A1A09A] text-center">
        Нет аккаунта?
        <a href="{{ route('register') }}" class="text-[#f53003] dark:text-[#FF4433] underline underline-offset-4 font-medium">
            Зарегистрироваться
        </a>
    </p>
</div>
@endsection
