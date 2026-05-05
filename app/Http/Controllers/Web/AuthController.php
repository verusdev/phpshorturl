<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * Контроллер аутентификации через веб-интерфейс.
 *
 * Использует сессионную аутентификацию (guard 'web') вместо JWT.
 * JWT используется только для API, а веб — через стандартные сессии Laravel.
 */
class AuthController extends Controller
{
    /**
     * Показать форму входа.
     *
     * GET /login
     * Возвращает Blade-шаблон auth.login с формой входа.
     */
    public function showLogin(): View
    {
        return view('auth.login');
    }

    /**
     * Обработать попытку входа.
     *
     * POST /login
     * Принимает email, password и опционально remember (галочка «запомнить меня»).
     *
     * @param  Request  $request  — объект запроса с полями email, password, remember
     * @return RedirectResponse    — при успехе: редирект на dashboard
     *                              при ошибке: назад на форму с ошибкой и старым email
     */
    public function login(Request $request): RedirectResponse
    {
        // 1. Валидация входных данных. Если не прошла — автоматически вернёт ошибки назад.
        //    Метод validate() сам делает редирект с ошибками и старым вводом (old input).
        $credentials = $request->validate([
            'email' => 'required|email',       // обязательно, формат email
            'password' => 'required',           // обязательно
        ]);

        // 2. Попытка аутентификации через guard 'web' (сессии).
        //    attempt() сверяет email/password с БД и, если совпадает, логинит пользователя.
        //    Второй аргумент — «запомнить меня» (remember me), продлевает сессию.
        if (Auth::guard('web')->attempt($credentials, $request->boolean('remember'))) {

            // 3. Обязательно регенерируем ID сессии после логина.
            //    Это защита от session fixation-атак.
            $request->session()->regenerate();

            // 4. Редирект на ту страницу, куда пользователь пытался попасть до логина,
            //    или на dashboard, если intended-урла нет.
            return redirect()->intended(route('dashboard'));
        }

        // 5. Если учётные данные неверны — возвращаемся назад с ошибкой.
        return back()
            ->withErrors([
                // Ключ 'email' привязывает ошибку к полю email в форме
                'email' => 'Неверный email или пароль.',
            ])
            // onlyInput('email') — сохраняем только email, пароль не сохраняется в old()
            ->onlyInput('email');
    }

    /**
     * Показать форму регистрации.
     *
     * GET /register
     */
    public function showRegister(): View
    {
        return view('auth.register');
    }

    /**
     * Обработать регистрацию нового пользователя.
     *
     * POST /register
     * Создаёт запись в таблице users и сразу логинит через сессию.
     *
     * @param  Request  $request
     * @return RedirectResponse    — при успехе редирект на dashboard
     */
    public function register(Request $request): RedirectResponse
    {
        // Валидация всех полей формы
        $data = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|max:255|unique:users', // unique:users = email не должен повторяться в БД
            'password' => 'required|string|min:6|confirmed',     // confirmed = поле password_confirmation должно совпадать
            'plan'     => 'sometimes|in:free,premium',            // sometimes = только если присутствует; in: = только free или premium
        ]);

        // Создание пользователя. Пароль НЕ хешируем явно,
        // потому что в модели User стоит cast 'password' => 'hashed' — Laravel сделает это сам.
        $user = User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => $data['password'],
            'plan'     => $data['plan'] ?? 'free',  // если план не указан — по умолчанию free
        ]);

        // Сразу логиним нового пользователя
        Auth::guard('web')->login($user);

        // Регенерируем ID сессии для безопасности
        $request->session()->regenerate();

        return redirect()->route('dashboard');
    }

    /**
     * Выйти из аккаунта.
     *
     * POST /logout
     * Разлогинивает через guard 'web', сбрасывает сессию, удаляет CSRF-токен.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        // Очищаем все данные сессии
        $request->session()->invalidate();

        // Генерируем новый CSRF-токен (защита от атак через подмену токена)
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
