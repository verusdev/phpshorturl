{{--
    Страница регистрации (Register).
    ================================
    Форма регистрации нового пользователя.
    Все поля проходят валидацию на сервере (в AuthController::register).
--}}
@extends('layouts.app')

@section('title', 'Регистрация')

@section('content')
<div class="max-w-md mx-auto mt-12">
    <h1 class="text-2xl font-semibold mb-6">Регистрация</h1>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <div>
            <label for="name" class="block text-sm font-medium mb-1">Имя</label>
            <input
                type="text"
                id="name"
                name="name"
                value="{{ old('name') }}"
                required
                autofocus
                class="w-full px-3 py-2 border border-[#e3e3e0] dark:border-[#3E3E3A] bg-white dark:bg-[#161615] rounded-sm text-sm focus:outline-none focus:ring-2 focus:ring-[#f53003] dark:focus:ring-[#FF4433]"
            >
        </div>

        <div>
            <label for="email" class="block text-sm font-medium mb-1">Email</label>
            <input
                type="email"
                id="email"
                name="email"
                value="{{ old('email') }}"
                required
                class="w-full px-3 py-2 border border-[#e3e3e0] dark:border-[#3E3E3A] bg-white dark:bg-[#161615] rounded-sm text-sm focus:outline-none focus:ring-2 focus:ring-[#f53003] dark:focus:ring-[#FF4433]"
            >
        </div>

        <div>
            <label for="password" class="block text-sm font-medium mb-1">Пароль</label>
            <input
                type="password"
                id="password"
                name="password"
                required
                minlength="6"
                class="w-full px-3 py-2 border border-[#e3e3e0] dark:border-[#3E3E3A] bg-white dark:bg-[#161615] rounded-sm text-sm focus:outline-none focus:ring-2 focus:ring-[#f53003] dark:focus:ring-[#FF4433]"
            >
        </div>

        <div>
            <label for="password_confirmation" class="block text-sm font-medium mb-1">Подтверждение пароля</label>
            {{--
                password_confirmation — специальное имя поля для правила 'confirmed'.
                Laravel автоматически сравнивает password и password_confirmation.
            --}}
            <input
                type="password"
                id="password_confirmation"
                name="password_confirmation"
                required
                class="w-full px-3 py-2 border border-[#e3e3e0] dark:border-[#3E3E3A] bg-white dark:bg-[#161615] rounded-sm text-sm focus:outline-none focus:ring-2 focus:ring-[#f53003] dark:focus:ring-[#FF4433]"
            >
        </div>

        <div>
            <label for="plan" class="block text-sm font-medium mb-1">Тариф</label>
            <select
                id="plan"
                name="plan"
                class="w-full px-3 py-2 border border-[#e3e3e0] dark:border-[#3E3E3A] bg-white dark:bg-[#161615] rounded-sm text-sm focus:outline-none focus:ring-2 focus:ring-[#f53003] dark:focus:ring-[#FF4433]"
            >
                <option value="free">Free (30 запросов/мин)</option>
                <option value="premium">Premium (без ограничений)</option>
            </select>
        </div>

        <button type="submit" class="w-full px-4 py-2 bg-[#1b1b18] dark:bg-[#eeeeec] text-white dark:text-[#1C1C1A] rounded-sm text-sm font-medium hover:bg-black dark:hover:bg-white transition-colors cursor-pointer">
            Зарегистрироваться
        </button>
    </form>

    <p class="mt-4 text-sm text-[#706f6c] dark:text-[#A1A09A] text-center">
        Уже есть аккаунт?
        <a href="{{ route('login') }}" class="text-[#f53003] dark:text-[#FF4433] underline underline-offset-4 font-medium">
            Войти
        </a>
    </p>
</div>
@endsection
