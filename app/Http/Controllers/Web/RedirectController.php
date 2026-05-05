<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Link;
use Illuminate\Http\RedirectResponse;

/**
 * Контроллер для редиректа по короткой ссылке.
 *
 * Публичный доступ — аутентификация не требуется.
 * Маршрут: GET /s/{code}
 */
class RedirectController extends Controller
{
    /**
     * Перенаправить пользователя по короткому коду на оригинальный URL.
     *
     * @param  string  $code  — короткий код из URL (например, /s/abc123 → $code = 'abc123')
     * @return RedirectResponse
     */
    public function redirect(string $code): RedirectResponse
    {
        // Ищем ссылку по короткому коду в таблице links
        $link = Link::where('short_code', $code)->first();

        // Если ссылка не найдена — HTTP 404
        if (! $link) {
            abort(404);
        }

        // Если срок действия истёк — HTTP 410 Gone (ресурс был, но больше недоступен)
        if ($link->isExpired()) {
            abort(410);
        }

        // Перенаправляем на оригинальный URL
        // redirect()->away() — редирект на внешний URL (не внутри приложения)
        // 302 — временный редирект (HTTP-статус)
        return redirect()->away($link->original_url, 302);
    }
}
