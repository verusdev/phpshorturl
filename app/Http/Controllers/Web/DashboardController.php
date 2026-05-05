<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Link;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\View\View;

/**
 * Контроллер для управления короткими ссылками через веб-интерфейс.
 *
 * Все методы требуют аутентификации (middleware 'auth:web').
 * CRUD = Create / Read / Update / Delete — полный набор операций над ссылками.
 */
class DashboardController extends Controller
{
    /**
     * Главная страница дашборда — список всех ссылок пользователя.
     *
     * GET /dashboard
     *
     * Использует пагинацию: по 20 ссылок на страницу, от новых к старым.
     * Auth::user() — текущий залогиненный пользователь.
     * ->links() — связь hasMany из модели User (у одного пользователя много ссылок).
     * ->latest() — сортировка от новых к старым (по created_at DESC).
     * ->paginate(20) — пагинация, 20 записей на страницу.
     */
    public function index(): View
    {
        $links = Auth::user()->links()->latest()->paginate(20);

        // compact('links') — то же что ['links' => $links], создаёт переменную $links для шаблона
        return view('dashboard.index', compact('links'));
    }

    /**
     * Форма создания новой ссылки.
     *
     * GET /links/create
     */
    public function create(): View
    {
        return view('dashboard.create');
    }

    /**
     * Сохранить новую ссылку в БД.
     *
     * POST /links
     *
     * Принимает original_url (обязательно), short_code и expires_at (опционально).
     * Автоматически генерирует короткий код, если не указан свой.
     */
    public function store(Request $request): RedirectResponse
    {
        // Валидация
        $data = $request->validate([
            'original_url' => 'required|url|max:2048',                             // обязательно, должен быть валидным URL, макс 2048 символов
            'short_code'   => 'nullable|string|max:100|alpha_dash|unique:links,short_code', // необязательно, только буквы-цифры-тире-подчёркивания, уникально
            'expires_at'   => 'nullable|date|after:now',                            // необязательно, дата должна быть в будущем
        ]);

        // Генерация случайного короткого кода, если пользователь не указал свой
        $shortCode = $data['short_code'] ?? $this->generateShortCode();

        // Создание записи в таблице links
        Link::create([
            'user_id'      => Auth::id(),                // ID текущего пользователя
            'original_url' => $data['original_url'],
            'short_code'   => $shortCode,
            'expires_at'   => $data['expires_at'] ?? null, // null = срок не ограничен
        ]);

        // flash-сообщение 'success' будет показано в layouts/app.blade.php
        return redirect()->route('dashboard')->with('success', 'Короткая ссылка создана.');
    }

    /**
     * Форма редактирования существующей ссылки.
     *
     * GET /links/{link}/edit
     *
     * @param  Link  $link  — Laravel автоматически найдёт запись по ID из URL (Route Model Binding)
     */
    public function edit(Link $link): View
    {
        // Проверяем, что ссылка принадлежит текущему пользователю
        $this->authorizeLink($link);

        return view('dashboard.edit', compact('link'));
    }

    /**
     * Обновить существующую ссылку.
     *
     * PUT /links/{link}
     */
    public function update(Request $request, Link $link): RedirectResponse
    {
        $this->authorizeLink($link);

        $data = $request->validate([
            'original_url' => 'required|url|max:2048',
            // unique:links,short_code,{$link->id} — исключаем текущую запись из проверки уникальности
            'short_code'   => "nullable|string|max:100|alpha_dash|unique:links,short_code,{$link->id}",
            'expires_at'   => 'nullable|date|after:now',
        ]);

        $link->update([
            'original_url' => $data['original_url'],
            'short_code'   => $data['short_code'] ?? $link->short_code, // если short_code не передан — оставляем старый
            'expires_at'   => $data['expires_at'] ?? null,
        ]);

        return redirect()->route('dashboard')->with('success', 'Ссылка обновлена.');
    }

    /**
     * Удалить ссылку.
     *
     * DELETE /links/{link}
     */
    public function destroy(Link $link): RedirectResponse
    {
        $this->authorizeLink($link);

        $link->delete();

        return redirect()->route('dashboard')->with('success', 'Ссылка удалена.');
    }

    /**
     * Проверка владения ссылкой.
     *
     * Если ссылка не принадлежит текущему пользователю — ошибка 403 Forbidden.
     * DRY-принцип: выносим повторяющуюся проверку в отдельный метод.
     */
    protected function authorizeLink(Link $link): void
    {
        if ($link->user_id !== Auth::id()) {
            abort(403); // HTTP 403 — доступ запрещён
        }
    }

    /**
     * Генерация случайного короткого кода.
     *
     * Генерирует 6-символьную строку из случайных букв/цифр.
     * Цикл do-while гарантирует уникальность: если такой код уже есть в БД — генерируем новый.
     *
     * @param  int    $length  — длина кода (по умолчанию 6)
     * @return string          — уникальный короткий код
     */
    protected function generateShortCode(int $length = 6): string
    {
        do {
            $code = Str::random($length);             // генерируем случайную строку
        } while (Link::where('short_code', $code)->exists()); // проверяем, нет ли уже такого кода в БД

        return $code;
    }
}
