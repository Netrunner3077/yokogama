# База данных «Йокогама»

DDL-скрипт: [`docker/db/init.sql`](../docker/db/init.sql). Демонстрационные данные: [`docker/db/seed.sql`](../docker/db/seed.sql). ER-диаграмма и описание домена: [`ERD.md`](ERD.md).

СУБД — MySQL 8.0, движок InnoDB, кодировка `utf8mb4`, collation `utf8mb4_unicode_ci`, даты хранятся в UTC.

## Таблицы

### `categories` — категории меню

| Поле | Тип | Ограничения | Назначение |
| --- | --- | --- | --- |
| `id` | INT | PK, AUTO_INCREMENT | Идентификатор категории |
| `name` | VARCHAR(100) | NOT NULL | Название категории |
| `slug` | VARCHAR(100) | NOT NULL, UNIQUE | Латинский идентификатор для URL и фильтра |
| `created_at` | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | Дата создания |

### `products` — блюда

| Поле | Тип | Ограничения | Назначение |
| --- | --- | --- | --- |
| `id` | INT | PK, AUTO_INCREMENT | Идентификатор блюда |
| `category_id` | INT | NOT NULL, FK → `categories.id` ON DELETE CASCADE | Категория блюда |
| `name` | VARCHAR(150) | NOT NULL | Название блюда |
| `description` | TEXT | NULL | Описание |
| `price` | DECIMAL(10,2) | NOT NULL | Цена в рублях |
| `image_path` | VARCHAR(255) | NULL | Путь к изображению относительно сайта |
| `unavailable_at` | DATETIME | NULL | `NULL` — блюдо доступно; дата — скрыто с указанного момента |
| `created_at` | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | Дата создания |

Индексы: `idx_products_category (category_id)`, `idx_products_unavailable (unavailable_at)`.

### `users` — пользователи

| Поле | Тип | Ограничения | Назначение |
| --- | --- | --- | --- |
| `id` | INT | PK, AUTO_INCREMENT | Идентификатор пользователя |
| `name` | VARCHAR(100) | NOT NULL | Имя |
| `email` | VARCHAR(150) | NOT NULL, UNIQUE | Email (логин) |
| `phone` | VARCHAR(30) | NULL | Телефон |
| `password_hash` | VARCHAR(255) | NOT NULL | Хеш пароля (`password_hash`) |
| `role` | ENUM('user','admin') | NOT NULL, DEFAULT 'user' | Роль |
| `created_at` | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | Дата регистрации |

### `bookings` — бронирования столиков

| Поле | Тип | Ограничения | Назначение |
| --- | --- | --- | --- |
| `id` | INT | PK, AUTO_INCREMENT | Идентификатор брони |
| `user_id` | INT | NULL, FK → `users.id` ON DELETE SET NULL | Пользователь (NULL для гостя) |
| `customer_name` | VARCHAR(100) | NOT NULL | Имя клиента |
| `phone` | VARCHAR(30) | NOT NULL | Телефон |
| `email` | VARCHAR(100) | NULL | Email |
| `booking_date` | DATE | NOT NULL | Дата бронирования |
| `booking_time` | TIME | NOT NULL | Время бронирования |
| `guests_count` | INT | NOT NULL | Количество гостей |
| `comments` | TEXT | NULL | Пожелания |
| `with_children` | BOOLEAN | NOT NULL, DEFAULT FALSE | Будут дети |
| `special_occasion` | BOOLEAN | NOT NULL, DEFAULT FALSE | Особый повод |
| `status` | ENUM('new','confirmed','cancelled') | NOT NULL, DEFAULT 'new' | Статус брони |
| `created_at` | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | Дата создания |

Индексы: `idx_bookings_user (user_id)`, `idx_bookings_date (booking_date)`.

### `orders` — заказы на вынос

| Поле | Тип | Ограничения | Назначение |
| --- | --- | --- | --- |
| `id` | INT | PK, AUTO_INCREMENT | Идентификатор заказа |
| `user_id` | INT | NULL, FK → `users.id` ON DELETE SET NULL | Пользователь (NULL для гостя) |
| `customer_name` | VARCHAR(100) | NOT NULL | Имя получателя |
| `phone` | VARCHAR(30) | NOT NULL | Телефон |
| `address` | VARCHAR(255) | NOT NULL | Адрес доставки |
| `delivery_time` | TIME | NULL | Желаемое время доставки |
| `comment` | TEXT | NULL | Комментарий к заказу |
| `options` | JSON | NULL | Выбранные опции (палочки, имбирь, приборы) |
| `total_price` | DECIMAL(10,2) | NOT NULL, DEFAULT 0.00 | Итоговая сумма |
| `status` | ENUM('new','processing','delivering','completed','cancelled') | NOT NULL, DEFAULT 'new' | Статус заказа |
| `payment_method` | ENUM('cash','card_on_delivery','online') | NOT NULL, DEFAULT 'cash' | Способ оплаты |
| `paid_at` | DATETIME | NULL | Дата оплаты (NULL — не оплачен) |
| `payment_token` | CHAR(64) | NULL, UNIQUE | Токен страницы демо-оплаты |
| `created_at` | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | Дата создания |

Индексы: `idx_orders_user (user_id)`, `idx_orders_status (status)`.

### `order_items` — состав заказа

| Поле | Тип | Ограничения | Назначение |
| --- | --- | --- | --- |
| `id` | INT | PK, AUTO_INCREMENT | Идентификатор позиции |
| `order_id` | INT | NOT NULL, FK → `orders.id` ON DELETE CASCADE | Заказ |
| `product_id` | INT | NOT NULL, FK → `products.id` ON DELETE RESTRICT | Блюдо |
| `quantity` | INT | NOT NULL, DEFAULT 1 | Количество |
| `price_at_purchase` | DECIMAL(10,2) | NOT NULL | Цена на момент покупки |

Индекс: `idx_order_items_order (order_id)`.

## Связи

- `products.category_id` → `categories.id` (`ON DELETE CASCADE`).
- `bookings.user_id` → `users.id` (`ON DELETE SET NULL`).
- `orders.user_id` → `users.id` (`ON DELETE SET NULL`).
- `order_items.order_id` → `orders.id` (`ON DELETE CASCADE`).
- `order_items.product_id` → `products.id` (`ON DELETE RESTRICT`).

## Демо-данные

`seed.sql` создаёт 3 категории (`sashimi`, `sushi`, `rolls`), 8 блюд, двух пользователей (`admin@yokohama.ru` / `Admin123!` — администратор, `user@yokohama.ru` / `User1234!` — пользователь), одно бронирование и один заказ с двумя позициями.

## Принятые соглашения

- Состояния-переключатели с датой именуются через `*_at`: `unavailable_at`, `paid_at`; `NULL` означает активное/неоплаченное состояние. Boolean-флаги `is_*` не используются.
- Автор/владелец связи с пользователем — `user_id` (внешний ключ); для контента с автором используется `author_id` (применимо к будущим сущностям).
- Дублирующие поля не хранятся; факт оплаты определяется по `paid_at IS NOT NULL`.
- Документация синхронизируется со схемой: при изменении `init.sql` обновляются этот файл, `ERD.md` и `docs/SPEC.md`.
