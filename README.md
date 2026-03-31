# GameStore

<div align="center">

[![Laravel](https://img.shields.io/badge/Laravel-10-FF2D20?style=flat&logo=laravel&logoColor=white)](https://laravel.com/)
[![PHP](https://img.shields.io/badge/PHP-8.1%2B-777BB4?style=flat&logo=php&logoColor=white)](https://www.php.net/)
[![Blade](https://img.shields.io/badge/Blade-UI-F7523F?style=flat)](https://laravel.com/docs/blade)
[![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-3-06B6D4?style=flat&logo=tailwindcss&logoColor=white)](https://tailwindcss.com/)
[![SQLite](https://img.shields.io/badge/SQLite-default-003B57?style=flat&logo=sqlite&logoColor=white)](https://www.sqlite.org/)
[![Vite](https://img.shields.io/badge/Vite-4-646CFF?style=flat&logo=vite&logoColor=white)](https://vitejs.dev/)

Laravel-приложение для цифрового магазина игр с разделением ролей, корзиной, покупками, историей транзакций и административной панелью.

</div>

---

## О проекте

`GameStore` — это полноценный учебно-практический e-commerce проект на Laravel, в котором реализованы два основных контура:

- витрина магазина для гостей и покупателей;
- админская зона для управления каталогом и жанрами.

Проект уже включает:

- готовую базу данных SQLite;
- сидеры с демо-данными;
- адаптивный Blade/Tailwind интерфейс;
- тестовые аккаунты;
- покрытие ключевых сценариев feature-тестами;
- конфигурацию для локального запуска и заготовку под деплой через Vercel.

По структуре это не просто шаблон Laravel, а собранный storefront с завершёнными пользовательскими сценариями: просмотр каталога, поиск, карточка товара, корзина, покупка, история заказов, профиль, CRUD-операции администратора и статические footer-страницы.

---

## Скриншоты

### Лендинг

![Landing Page](docs/screenshots/landing-page.png)

### Галерея интерфейса

| Экран | Скриншот |
| --- | --- |
| Гостевой каталог | ![Guest Catalog](docs/screenshots/catalog-guest.png) |
| Карточка игры | ![Game Detail](docs/screenshots/game-detail.png) |
| Карточка игры для покупателя | ![Customer Detail](docs/screenshots/customer-detail.png) |
| Корзина | ![Customer Cart](docs/screenshots/customer-cart.png) |
| История покупок | ![Customer History](docs/screenshots/customer-history.png) |
| Управление играми | ![Admin Manage Games](docs/screenshots/admin-manage-games.png) |
| Управление жанрами | ![Admin Manage Genres](docs/screenshots/admin-manage-genres.png) |
| Инфо-страница из footer | ![Footer Page](docs/screenshots/footer-page-about.png) |

---

## Ключевые возможности

### Для гостя

- просмотр лендинга и каталога без авторизации;
- поиск игр по названию;
- просмотр детальной карточки игры;
- переход к регистрации и входу;
- доступ к информационным страницам из footer.

### Для покупателя

- вход в личный аккаунт;
- просмотр каталога в авторизованном режиме;
- переход в карточку товара;
- добавление игры в корзину с указанием количества;
- удаление товаров из корзины;
- оформление покупки;
- просмотр истории транзакций;
- редактирование собственного профиля.

### Для администратора

- вход в административный контур;
- просмотр каталога в админском режиме;
- поиск по каталогу;
- управление играми: добавление, редактирование, удаление;
- управление жанрами;
- редактирование собственного профиля;
- использование тех же витринных страниц с учётом роли.

### Сервисные возможности

- разграничение прав через middleware `role.admin` и `role.customer`;
- глобальный layout с динамическими footer-страницами из базы данных;
- fallback-обложки для товаров, если исходные изображения отсутствуют;
- готовые сидеры с играми, жанрами, пользователями и статическими страницами;
- feature-тесты на регистрацию, вход, поиск и покупку.

---

## Что реализовано в коде

### Контроллеры

| Контроллер | Назначение |
| --- | --- |
| `GameController` | главная витрина, каталог, поиск, карточка игры |
| `AuthenticationController` | вход, регистрация, выход |
| `TransactionsController` | корзина, покупка, история транзакций |
| `ProfilesController` | профиль пользователя и обновление данных |
| `AdminsController` | управление играми, жанрами и админский поиск |
| `GenreController` | просмотр и изменение конкретного жанра |

### Основные сущности

| Модель | Назначение |
| --- | --- |
| `User` | пользователи с ролями `admin` и `customer` |
| `Game` | каталог игр |
| `Genre` | жанры игр |
| `Cart` | позиции корзины |
| `Transaction` | завершённые покупки |
| `FooterPage` | статические страницы в footer |

### Сценарии приложения

1. Гость открывает `/`, переходит в каталог и ищет игры.
2. Пользователь регистрируется или входит в систему.
3. Покупатель открывает карточку товара, добавляет игру в корзину и завершает покупку.
4. Товары из корзины превращаются в записи `transactions`, а корзина очищается.
5. Администратор управляет каталогом и жанрами через отдельные экраны.
6. Footer-страницы подтягиваются глобально в layout через `AppServiceProvider`.

---

## Стек проекта

### Backend

- PHP 8.1+
- Laravel 10
- Eloquent ORM
- Laravel Middleware
- PHPUnit

### Frontend

- Blade templates
- Tailwind CSS
- Vite
- минимальный клиентский JavaScript через `resources/js/app.js`

### База данных

- SQLite по умолчанию для локального запуска
- структура таблиц через Laravel migrations
- сидеры для наполнения демо-данными

### Инфраструктура и деплой

- `php artisan serve` для локальной разработки
- `vercel.json` + `api/index.php` для serverless-обёртки на Vercel
- `vite.config.js` для сборки фронтенд-ассетов

---

## Данные по умолчанию

После `php artisan migrate:fresh --seed` проект наполняется демо-данными:

- 35 игр в каталоге;
- 5 жанров;
- 2 учётные записи;
- 3 footer-страницы.

### Тестовые аккаунты

#### Администратор

- Email: `admin@gamestore.com`
- Password: `admin`

#### Покупатель

- Email: `user@gamestore.com`
- Password: `user`

---

## Быстрый запуск

### 1. Клонирование

```bash
git clone https://github.com/glesskij277-del/Gamestore-project.git
cd Gamestore-project
```

### 2. Установка зависимостей

```bash
composer install
npm install
```

### 3. Подготовка окружения

```bash
cp .env.example .env
php artisan key:generate
```

По умолчанию проект использует SQLite и уже настроен на файл:

```env
DB_CONNECTION=sqlite
DB_DATABASE=database.sqlite
```

Фактический путь формируется внутри `config/database.php` как `database/database.sqlite`.

### 4. Миграции и сиды

```bash
php artisan migrate:fresh --seed
```

### 5. Символическая ссылка для пользовательских загрузок

```bash
php artisan storage:link
```

Это нужно, если вы будете загружать новые изображения через админскую форму. Для демонстрации проекта уже добавлен fallback-постер, поэтому интерфейс останется корректным даже без исходных картинок из архива.

### 6. Локальный запуск

```bash
php artisan serve
```

По умолчанию приложение будет доступно по адресу:

```text
http://127.0.0.1:8000
```

### 7. Работа с фронтендом

```bash
npm run dev
```

или production-сборка:

```bash
npm run build
```

---

## Важное замечание по архивам

Если проект был получен не через `git clone`, а через архив или мессенджер, не стоит полагаться на вложенные `node_modules` и `vendor` как на рабочие артефакты среды. На macOS после распаковки могут ломаться executable-биты у нативных модулей Node.js.

Правильный способ подготовки окружения:

```bash
composer install
npm install
```

То есть исходники проекта являются источником истины, а зависимости лучше ставить заново локально.

---

## Маршруты и роли

### Публичные маршруты

| Маршрут | Назначение |
| --- | --- |
| `/` | лендинг |
| `/home` / `/home/guest` | каталог для гостя |
| `/detail/guest/{id}` | карточка игры для гостя |
| `/search` | поиск по каталогу |
| `/login` | вход |
| `/register` | регистрация |
| `/page/{slug}` | статические страницы из footer |

### Маршруты покупателя

| Маршрут | Назначение |
| --- | --- |
| `/home/customer` | каталог покупателя |
| `/detail/customer/{id}` | карточка игры |
| `/cart` | корзина |
| `/purchase` | оформление покупки |
| `/history` | история транзакций |
| `/profile/customer/{id}` | профиль покупателя |
| `/search/customer` | поиск в авторизованном режиме |

### Маршруты администратора

| Маршрут | Назначение |
| --- | --- |
| `/home/admin` | административная витрина |
| `/managegame` | список игр |
| `/managegame/add` | добавление игры |
| `/managegame/{id}/edit` | редактирование игры |
| `/managegenre` | список жанров |
| `/managegenre/{id}` | изменение жанра |
| `/profile/admin/{id}` | профиль администратора |
| `/search/admin` | поиск в админском режиме |

---

## База данных

Основные таблицы:

- `users`
- `genres`
- `games`
- `carts`
- `transactions`
- `footer_pages`

Что важно:

- `games` связана с `genres` через `game_genre_id`;
- `carts` хранит товары, которые пользователь ещё не купил;
- `transactions` хранит факт покупки и группируется по `transaction_date_time`;
- `footer_pages` позволяет редактировать footer-навигацию без правок шаблонов.

---

## Тестирование

В проекте есть feature-тесты на критичные сценарии:

- регистрация;
- вход пользователя;
- поиск игр;
- оформление покупки.

Запуск:

```bash
php artisan test
```

Проверка, выполненная при подготовке этого репозитория:

- `php artisan test` — успешно, `6` тестов / `16` assertions;
- UI проверен вручную в браузере на локальном сервере;
- сделаны реальные скриншоты страниц из работающего приложения.

---

## Структура проекта

```text
gamestore/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   └── Middleware/
│   ├── Models/
│   └── Providers/
├── api/
│   └── index.php
├── database/
│   ├── migrations/
│   ├── seeders/
│   └── database.sqlite
├── docs/
│   └── screenshots/
├── public/
│   ├── build/
│   └── images/
├── resources/
│   ├── css/
│   ├── js/
│   └── views/
├── routes/
│   └── web.php
├── tests/
│   └── Feature/
├── composer.json
├── package.json
├── tailwind.config.js
├── vite.config.js
└── vercel.json
```

---

## Что стоит улучшить дальше

Если развивать проект дальше, логичными следующими шагами будут:

- хранение реальных обложек игр в `storage/app/public/images`;
- полноценная пагинация и фильтрация по жанрам/цене;
- подтверждение email и восстановление пароля;
- CRUD для footer-страниц через админку;
- переход с demo checkout на интеграцию с реальным платёжным провайдером;
- расширение тестов для административных сценариев и profile update.

---

## Итог

`GameStore` — хороший пример Laravel-приложения, в котором виден полный путь от маршрутов и middleware до реальных бизнес-сценариев магазина. Репозиторий подходит как:

- учебный проект по Laravel;
- портфолио-проект с ролями и e-commerce логикой;
- база для дальнейшего развития в полноценный digital storefront.
