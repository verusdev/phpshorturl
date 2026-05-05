# ShortURL — сервис коротких ссылок

Сервис для сокращения URL на Laravel 13 с REST API и веб-интерфейсом.

## Возможности

- **JWT-аутентификация** для API (регистрация, вход, выход, обновление токена)
- **CRUD коротких ссылок** через API и веб-интерфейс
- **Публичный редирект** по короткому коду (`/s/{code}`)
- **Пользовательские алиасы** — свой короткий код вместо случайного
- **Срок действия** ссылок (опционально)
- **Тарифные планы** (free / premium) с разными лимитами запросов
- **OpenAPI-документация** (Swagger UI) по адресу `/api/documentation`
- **Веб-интерфейс** с авторизацией, дашбордом и управлением ссылками

## Технологии

- **PHP 8.4+** / Laravel 13
- **SQLite** (легко переключить на MySQL/PostgreSQL)
- **tymon/jwt-auth** — JWT для API
- **darkaonline/l5-swagger** — OpenAPI-документация
- **Tailwind CSS 4** / Vite — стили и сборка фронтенда

## Быстрый старт

```bash
# 1. Клонировать репозиторий
git clone <repo-url> && cd phpshorturl

# 2. Установить зависимости
composer install
npm install

# 3. Настроить окружение
cp .env.example .env
php artisan key:generate
php artisan jwt:secret

# 4. Запустить миграции и сидер
php artisan migrate --seed

# 5. Запустить серверы
php artisan serve          # http://localhost:8000
npm run dev                # Vite dev-сервер для CSS/JS
```

После запуска:
- Веб-интерфейс: [http://localhost:8000](http://localhost:8000)
- Документация API: [http://localhost:8000/api/documentation](http://localhost:8000/api/documentation)
- Тестовый пользователь: `test@example.com` (без пароля — нужно создать через регистрацию)

## Структура проекта

```
app/
├── Http/
│   └── Controllers/
│       ├── Api/              # API-контроллеры (JWT-аутентификация)
│       │   ├── AuthController.php
│       │   ├── LinkController.php
│       │   └── RedirectController.php
│       └── Web/              # Веб-контроллеры (сессионная аутентификация)
│           ├── AuthController.php
│           ├── DashboardController.php
│           └── RedirectController.php
├── Models/
│   ├── User.php              # Пользователь (JWT-субъект, план, связи)
│   └── Link.php              # Короткая ссылка (url, код, срок действия)
└── Providers/
    └── AppServiceProvider.php # Rate limiting по тарифам

routes/
├── api.php                   # API-маршруты (JWT)
├── web.php                   # Веб-маршруты (сессии)
└── console.php               # Команды artisan

resources/views/
├── layouts/app.blade.php     # Главный макет
├── auth/                     # Страницы входа и регистрации
│   ├── login.blade.php
│   └── register.blade.php
└── dashboard/                # Управление ссылками
    ├── index.blade.php       # Список ссылок
    ├── create.blade.php      # Создание ссылки
    └── edit.blade.php        # Редактирование ссылки
```

## API

| Метод | Путь | Описание | Аутентификация |
|-------|------|----------|----------------|
| POST | `/api/auth/register` | Регистрация | Нет |
| POST | `/api/auth/login` | Вход | Нет |
| POST | `/api/auth/me` | Текущий пользователь | JWT |
| POST | `/api/auth/logout` | Выход | JWT |
| POST | `/api/auth/refresh` | Обновить токен | JWT |
| GET | `/api/links` | Список ссылок (пагинация) | JWT |
| POST | `/api/links` | Создать ссылку | JWT |
| GET | `/api/links/{id}` | Просмотр ссылки | JWT |
| PUT | `/api/links/{id}` | Обновить ссылку | JWT |
| DELETE | `/api/links/{id}` | Удалить ссылку | JWT |
| GET | `/api/s/{code}` | Редирект по коду | Нет |

## Веб-интерфейс

| Путь | Описание |
|------|----------|
| `/` | Редирект на дашборд |
| `/login` | Вход |
| `/register` | Регистрация |
| `/dashboard` | Дашборд со списком ссылок |
| `/links/create` | Создать новую ссылку |
| `/links/{id}/edit` | Редактировать ссылку |
| `/s/{code}` | Публичный редирект |

## Тарифные планы

| План | Лимит запросов | Описание |
|------|---------------|----------|
| `free` | 30 запросов/мин | Базовые возможности |
| `premium` | Без ограничений | Безлимитный доступ |

Ограничение настраивается в `AppServiceProvider::class`.

## Команды

```bash
php artisan route:list        # Показать все маршруты
php artisan migrate:fresh --seed  # Сбросить БД и заполнить заново
php artisan optimize:clear    # Очистить кеш
```
