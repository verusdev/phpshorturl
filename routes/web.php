<?php

/**
 * Файл веб-маршрутов (web routes).
 *
 * Web-маршруты используют сессионную аутентификацию и возвращают HTML-страницы.
 * API-маршруты описаны в routes/api.php и используют JWT-аутентификацию.
 *
 * Middleware:
 *   'guest:web'  — только для НЕзалогиненных (если залогинен — редирект на dashboard)
 *   'auth:web'   — только для залогиненных (если нет — редирект на login)
 *
 * Именованные маршруты (->name(...)) используются в шаблонах как route('имя')
 * и в контроллерах для редиректов.
 */

use App\Http\Controllers\Web\AuthController;
use App\Http\Controllers\Web\DashboardController;
use App\Http\Controllers\Web\RedirectController;
use Illuminate\Support\Facades\Route;

/**
 * GET / — корень сайта.
 *
 * Просто редиректит на дашборд.
 * Если пользователь не залогинен — его перехватит middleware 'auth:web'
 * на маршруте dashboard и отправит на /login.
 */
Route::get('/', fn () => redirect()->route('dashboard'))->name('home');

/**
 * Группа маршрутов для гостей (незалогиненных).
 *
 * Middleware 'guest:web' не пускает залогиненных пользователей —
 * они будут перенаправлены на dashboard.
 */
Route::middleware('guest:web')->group(function () {
    // GET  /login  — показать форму входа
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    // POST /login  — обработать вход
    Route::post('/login', [AuthController::class, 'login']);

    // GET  /register — показать форму регистрации
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    // POST /register — обработать регистрацию
    Route::post('/register', [AuthController::class, 'register']);
});

/**
 * Группа маршрутов для залогиненных пользователей.
 *
 * Middleware 'auth:web' требует сессионной аутентификации.
 * Незалогиненные будут перенаправлены на /login.
 */
Route::middleware('auth:web')->group(function () {
    // GET /dashboard — список ссылок пользователя
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // GET  /links/create — форма создания ссылки
    Route::get('/links/create', [DashboardController::class, 'create'])->name('links.create');
    // POST /links — обработать создание ссылки
    Route::post('/links', [DashboardController::class, 'store'])->name('links.store');

    // GET /links/{link}/edit — форма редактирования ссылки
    // {link} — Route Model Binding: Laravel автоматически найдёт Link по ID из URL
    Route::get('/links/{link}/edit', [DashboardController::class, 'edit'])->name('links.edit');
    // PUT /links/{link} — обработать обновление ссылки
    Route::put('/links/{link}', [DashboardController::class, 'update'])->name('links.update');

    // DELETE /links/{link} — удалить ссылку
    Route::delete('/links/{link}', [DashboardController::class, 'destroy'])->name('links.destroy');

    // POST /logout — выйти из аккаунта
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

/**
 * Публичный редирект по короткой ссылке.
 *
 * GET /s/{code} — например, /s/abc123
 * Не требует аутентификации, доступен всем.
 */
Route::get('/s/{code}', [RedirectController::class, 'redirect']);
