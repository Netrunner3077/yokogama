# Yokogama Sushi Bar

Веб-приложение сети суши-баров «Йокогама»: каталог блюд, корзина, оформление заказа на вынос, бронирование столиков, личный кабинет, админ-панель и чат-бот поддержки.

## Зачем это нужно?

Проект решает задачу цифровизации ресторанного бизнеса: клиенты могут посмотреть меню и цены, собрать заказ, оформить доставку или забронировать столик без звонка, а администратор — управлять меню, заказами и бронированиями. Приложение построено на собственной MVC-архитектуре без PHP-фреймворка и упаковано в Docker.

## Технологии

- **Backend:** PHP 8.3, `declare(strict_types=1)`, PDO MySQL, сессии, CSRF-защита, роли пользователей.
- **База данных:** MySQL 8.0, InnoDB, `utf8mb4`, UTC-даты.
- **Веб-сервер:** Nginx + PHP-FPM, security-заголовки и CSP.
- **Frontend:** HTML5, CSS3 (модульные файлы, адаптивность), нативный JavaScript (ES6+), SVG-иконки.
- **Инфраструктура:** Docker Compose (`nginx`, `php`, `db`), multi-stage сборка PHP-образа с Composer, named volume `db_data`, healthcheck MySQL, Makefile.
- **Качество:** Composer PSR-4 автозагрузка, unit-тесты (`project-root/tests/run.php`), GitHub Actions CI.

## Структура проекта

```text
yokohama
├── .github/workflows/ci.yml
├── docker
│   ├── db
│   │   ├── init.sql
│   │   └── seed.sql
│   ├── nginx
│   │   ├── Dockerfile
│   │   └── default.conf
│   └── php
│       └── Dockerfile
├── docs
│   ├── DATABASE.md
│   ├── ERD.md
│   ├── SPEC.md
│   ├── SESSION_NOTES.md
│   └── BRANCHES.md
├── project-root
│   ├── composer.json
│   ├── composer.lock
│   ├── public
│   │   ├── css
│   │   ├── fonts
│   │   ├── img
│   │   ├── js
│   │   └── index.php
│   ├── src
│   │   ├── Controllers
│   │   ├── Core
│   │   ├── Models
│   │   ├── Views
│   │   │   ├── layout.php
│   │   │   ├── pages
│   │   │   └── partials
│   │   └── autoload.php
│   └── tests
│       └── run.php
├── .dockerignore
├── .env.example
├── .gitignore
├── CHANGELOG.md
├── docker-compose.yml
├── LICENSE
├── Makefile
└── README.md
```

## Установка и запуск (Docker)

Понадобятся Docker и Docker Compose v2.

1. Клонируйте репозиторий и перейдите в каталог проекта:

   ```bash
   git clone https://github.com/Netrunner3077/yokogama.git
   cd yokohama
   ```

2. Создайте `.env` на основе `.env.example` и при необходимости измените пароли/порты:

   ```bash
   cp .env.example .env
   ```

   Переменные: `APP_URL`, `APP_PORT` (по умолчанию `8080`), `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`, `DB_ROOT_PASSWORD`, `DB_CHARSET`, `DB_HOST_PORT` (по умолчанию `3306`, публикуется только на `127.0.0.1`).

3. Соберите образы и запустите контейнеры:

   ```bash
   docker compose up -d --build
   ```

   Или через Make: `make build`.

4. Откройте приложение: `http://localhost:8080` (или порт из `APP_PORT`).

Исходный код копируется в Docker-образы на этапе сборки — bind-mount исходников в контейнеры не используется. После правок кода пересоберите образы: `docker compose up -d --build` (или `make build`).

Полезные команды Make:

```text
make help          список команд
make up / down     запуск / остановка
make build         пересборка и запуск
make logs          логи
make shell-php     вход в PHP-контейнер
make shell-db      вход в MySQL-контейнер
make db-reset      пересоздать БД с нуля (удаляет данные)
make test          запустить unit-тесты
make clean         остановить всё и удалить volume
```

## Демо-аккаунты

- Администратор: `admin@yokohama.ru` / `Admin123!`
- Пользователь: `user@yokohama.ru` / `User1234!`

## Как пользоваться

- **Главная** — приветствие, акции и кнопка бронирования.
- **Каталог** (`/catalog`) — все блюда с фильтром по категориям и кнопкой «В корзину». Страницы `/sashimi`, `/sushi`, `/rolls` используют тот же шаблон карточек.
- **Корзина** (`/cart`) — изменение количества, удаление позиций, итоговая сумма (хранится в сессии).
- **Еда на вынос** (`/takeaway`) — оформление заказа из корзины: адрес, телефон, время доставки, опции, комментарий и способ оплаты (наличные, карта курьеру или демо-онлайн-оплата). Заказ и позиции сохраняются в БД, корзина очищается.
- **Онлайн-оплата** — демо-режим: после выбора оплаты онлайн открывается страница `/payment/{token}` с кнопкой подтверждения; реальное списание средств не выполняется.
- **Бронирование столика** (`/order`) — форма с серверной валидацией и сохранением в `bookings`.
- **Прайс-лист** (`/pricelist`) — формируется из БД.
- **Чат-бот** (`/chat`) — интерактивный помощник с быстрыми вопросами и переходом в мессенджеры.
- **Личный кабинет** (`/account`) — доступен после входа/регистрации, показывает заказы, их статусы, оплату и бронирования.
- **Админка** (`/admin`) — только для роли `admin`: управление меню (создание/редактирование/скрытие блюд), смена статусов заказов и бронирований, сводная статистика.

## Тесты и проверки

```bash
docker compose config --quiet
docker compose exec nginx nginx -t
docker compose exec php php tests/run.php
node --check project-root/public/js/main.js
node --check project-root/public/js/chat.js
```

В GitHub Actions (`.github/workflows/ci.yml`) выполняются `composer validate`, `php -l`, unit-тесты, `node --check` и проверка `docker compose config`.

## Безопасность

- SQL только через PDO prepared statements, пароли — через `password_hash`.
- CSRF-токен на всех POST-формах, включая AJAX-запросы корзины.
- Серверная валидация всех форм, экранирование вывода через `htmlspecialchars`.
- Cookies сессии с `HttpOnly`, `SameSite=Lax`, strict mode; `display_errors` выключен.
- Nginx: CSP, `X-Content-Type-Options`, `X-Frame-Options`, `Referrer-Policy`, `Permissions-Policy`, `server_tokens off`.
- `.env`, `vendor/`, служебная документация и временные файлы не коммитятся.

## Как внести вклад

1. Создайте ветку от `develop` под задачу: `git checkout -b feature/PHP-XX-название`.
2. Внесите изменения и коммиты на английском: `[PHP-XX] English commit message`.
3. Откройте Pull Request в `develop` с описанием изменений и чек-листом проверок.
4. Релизы выпускаются через `release/x.y.z` с обновлением `CHANGELOG.md` и аннотированным тегом. Подробнее — `docs/BRANCHES.md`.

## Авторы и лицензия

- Автор: Токарев Виктор ([Netrunner3077](https://github.com/Netrunner3077))
- Лицензия: MIT (см. [LICENSE](LICENSE)). Все права защищены © 2024–2026.
