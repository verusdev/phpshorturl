<?php

/**
 * Файл API-маршрутов.
 *
 * Все маршруты здесь автоматически получают префикс /api в URL.
 * Аутентификация через JWT (guard 'api').
 *
 * В отличие от веб-маршрутов (сессии + HTML), API возвращает JSON.
 */

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\LinkController;
use App\Http\Controllers\Api\RedirectController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/**
 * GET /api/user
 *
 * Возвращает данные текущего аутентифицированного пользователя.
 * Middleware 'auth:api' — требует JWT-токен в заголовке Authorization.
 */
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:api');

/**
 * Группа маршрутов аутентификации.
 *
 * Префикс /api/auth — все пути внутри начинаются с /api/auth.
 * Первые два маршрута (register, login) — публичные (без middleware).
 * Остальные (me, logout, refresh) — требуют JWT.
 */
Route::prefix('auth')->group(function () {

    // POST /api/auth/register — регистрация нового пользователя
    Route::post('register', [AuthController::class, 'register']);

    // POST /api/auth/login — вход, возвращает JWT-токен
    Route::post('login', [AuthController::class, 'login']);

    // Защищённая группа: только с валидным JWT-токеном
    Route::middleware('auth:api')->group(function () {

        // POST /api/auth/me — информация о текущем пользователе
        Route::post('me', [AuthController::class, 'me']);

        // POST /api/auth/logout — инвалидация токена (выход)
        Route::post('logout', [AuthController::class, 'logout']);

        // POST /api/auth/refresh — обновление токена без повторного входа
        Route::post('refresh', [AuthController::class, 'refresh']);
    });
});

/**
 * Группа маршрутов для работы с короткими ссылками.
 *
 * Middleware:
 *   'auth:api'    — доступ только с JWT-токеном
 *   'throttle:links' — rate limiting по тарифу (free: 30 req/min, premium: безлимит)
 *
 * ->name('api.') — все имена маршрутов внутри получат префикс 'api.',
 *   чтобы не конфликтовать с веб-маршрутами (например, api.links.store vs links.store).
 */
Route::middleware(['auth:api', 'throttle:links'])->name('api.')->group(function () {

    /**
     * Route::apiResource — генерирует стандартный набор CRUD-маршрутов:
     *   GET    /api/links          — index   (список)   -> api.links.index
     *   POST   /api/links          — store   (создать)  -> api.links.store
     *   PUT    /api/links/{link}   — update  (обновить) -> api.links.update
     *   DELETE /api/links/{link}   — destroy (удалить)  -> api.links.destroy
     *
     * ->except(['show']) — исключаем стандартный show (GET /api/links/{link}),
     *   потому что добавляем его ниже с кастомной обработкой.
     */
    Route::apiResource('links', LinkController::class)->except(['show']);

    // GET /api/links/{link} — просмотр одной ссылки (с проверкой владения)
    Route::get('links/{link}', [LinkController::class, 'show']);
});

/**
 * GET /api/s/{code}
 *
 * Публичный редирект по короткому коду.
 * Не требует аутентификации — доступен всем.
 * Возвращает 302 редирект на оригинальный URL,
 * или 404 если код не найден,
 * или 410 если срок действия истёк.
 */
Route::get('s/{code}', [RedirectController::class, 'redirect']);
