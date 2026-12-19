# Мои заметки

Веб-приложение для управления пользовательскими заметками с клиентской частью на Vue 3 и серверным REST API на Laravel.

## Стек
- **Клиент**: Vue 3 (Composition API, Vite), Bootstrap 5
- **Сервер**: Laravel 13 (PHP 8.5), база данных SQLite
- **Взаимодействие**: REST API (`/api/notes`) через `fetch` и прокси Vite

## Функционал
- Получение списка заметок с сервера (`GET /api/notes`).
- Создание, редактирование и удаление заметок с сохранением в БД (`POST`, `PUT`, `DELETE`).
- Закрепление заметок вверху списка и отметка о выполнении.
- Поиск по заголовку и тексту, фильтрация по категориям.

### Элементы управления формы и интерфейса
- **Текстовые поля** (`<input type="text">`, `<textarea>`) — заголовок, текст заметки и поиск.
- **Выпадающие списки** (`<select>`) — выбор категории при создании и в фильтре.
- **Радиобоксы** (`<input type="radio">`) — выбор приоритета (Низкий, Средний, Высокий).
- **Чекбоксы** (`<input type="checkbox">`) — отметка выполнения заметки.

## Скриншот

![Интерфейс приложения](docs/preview.png)

## Структура проекта
- `src/` — клиентская часть на Vue 3:
  - `src/models/Note.js` — класс модели заметки (`Note`).
  - `src/services/NoteApi.js` — сервис для HTTP-запросов к Laravel API.
  - `src/components/` — компоненты формы, фильтров и карточки.
  - `src/App.vue` — главный компонент.
- `server/` — серверная часть на Laravel:
  - `app/Models/Note.php` — модель Eloquent.
  - `app/Http/Controllers/Api/NoteController.php` — API-контроллер (CRUD).
  - `app/Http/Resources/NoteResource.php` — API Resource для JSON-ответа.
  - `routes/api.php` — маршруты `/api/notes`.

## Подробный запуск проекта

### 1. Запуск сервера (Laravel)
Откройте первый терминал в папке `server`:
```bash
cd server
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```
Сервер API запустится на `http://127.0.0.1:8000`.

### 2. Запуск клиента (Vue)
Откройте второй терминал в корневой папке проекта:
```bash
npm install
npm run dev
```
Откройте в браузере адрес, который покажет Vite (обычно `http://localhost:5173`).
Все запросы к `/api/...` автоматически проксируются на Laravel-сервер.
