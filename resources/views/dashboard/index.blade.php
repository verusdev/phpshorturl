{{--
    Дашборд — список коротких ссылок пользователя.
    ==============================================
    Показывает таблицу всех ссылок с пагинацией.
    Из переменной $links (передана из DashboardController::index).
--}}
@extends('layouts.app')

@section('title', 'Мои ссылки')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-semibold">Мои ссылки</h1>
    {{-- Кнопка создания новой ссылки --}}
    <a href="{{ route('links.create') }}" class="inline-block px-4 py-2 bg-[#1b1b18] dark:bg-[#eeeeec] text-white dark:text-[#1C1C1A] rounded-sm text-sm font-medium hover:bg-black dark:hover:bg-white transition-colors">
        + Новая ссылка
    </a>
</div>

{{-- Если ссылок нет — показываем заглушку --}}
@if ($links->isEmpty())
    <div class="text-center py-16 text-[#706f6c] dark:text-[#A1A09A]">
        <p class="text-lg mb-2">Пока нет ссылок</p>
        <p class="text-sm">Создайте свою первую короткую ссылку.</p>
    </div>
@else
    {{-- Таблица со списком ссылок --}}
    <div class="border border-[#e3e3e0] dark:border-[#3E3E3A] rounded-sm overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-[#f5f5f3] dark:bg-[#161615]">
                <tr>
                    <th class="text-left px-4 py-3 font-medium">Короткая ссылка</th>
                    <th class="text-left px-4 py-3 font-medium hidden sm:table-cell">Оригинальный URL</th>
                    <th class="text-left px-4 py-3 font-medium hidden md:table-cell">Истекает</th>
                    <th class="text-left px-4 py-3 font-medium">Создана</th>
                    <th class="text-right px-4 py-3 font-medium">Действия</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#e3e3e0] dark:divide-[#3E3E3A]">
                {{--
                    @foreach ($links as $link) — перебираем все ссылки.
                    $links — это объект пагинации (LengthAwarePaginator), но в foreach он ведёт себя как коллекция.
                --}}
                @foreach ($links as $link)
                    <tr class="hover:bg-[#f9f9f8] dark:hover:bg-[#111110] transition-colors">
                        <td class="px-4 py-3">
                            {{--
                                url('/s/' . $link->short_code) — полный URL короткой ссылки
                                target="_blank" — открыть в новой вкладке
                            --}}
                            <a href="{{ url('/s/' . $link->short_code) }}" target="_blank" class="text-[#f53003] dark:text-[#FF4433] underline underline-offset-4 font-medium">
                                {{ url('/s/' . $link->short_code) }}
                            </a>
                        </td>
                        <td class="px-4 py-3 truncate max-w-[200px] text-[#706f6c] dark:text-[#A1A09A] hidden sm:table-cell">
                            {{-- truncate — обрезает текст с многоточием, если не помещается --}}
                            {{ $link->original_url }}
                        </td>
                        <td class="px-4 py-3 hidden md:table-cell">
                            @if ($link->expires_at)
                                {{--
                                    $link->isExpired() — метод модели Link.
                                    Если истекла — подсвечиваем красным.
                                    ->format('M d, Y') — формат даты: «Jan 01, 2026»
                                --}}
                                <span class="{{ $link->isExpired() ? 'text-red-500' : '' }}">
                                    {{ $link->expires_at->format('M d, Y') }}
                                </span>
                            @else
                                <span class="text-[#706f6c] dark:text-[#A1A09A]">Никогда</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-[#706f6c] dark:text-[#A1A09A]">
                            {{ $link->created_at->format('M d, Y') }}
                        </td>
                        <td class="px-4 py-3 text-right">
                            <div class="flex items-center justify-end gap-2">
                                {{-- Ссылка на редактирование --}}
                                <a href="{{ route('links.edit', $link) }}" class="text-sm text-[#706f6c] hover:text-[#1b1b18] dark:hover:text-white transition-colors">
                                    Изменить
                                </a>
                                {{--
                                    Форма удаления.
                                    @method('DELETE') — Laravel преобразует POST в DELETE,
                                    потому что HTML-формы не поддерживают DELETE напрямую.
                                    onsubmit="return confirm(...)" — подтверждение перед удалением.
                                --}}
                                <form method="POST" action="{{ route('links.destroy', $link) }}" class="inline" onsubmit="return confirm('Удалить эту ссылку?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-sm text-red-500 hover:text-red-600 transition-colors cursor-pointer">
                                        Удалить
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{--
        Пагинация.
        $links->links() — генерирует HTML с кнопками страниц.
        Использует стандартный шаблон пагинации Laravel (Tailwind).
    --}}
    <div class="mt-6">
        {{ $links->links() }}
    </div>
@endif
@endsection
