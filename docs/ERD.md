# ER-диаграмма и предметная область

Документ описывает модель данных веб-приложения **«Йокогама»**: сущности, связи и правила предметной области. Структура таблиц и поля — в [`DATABASE.md`](DATABASE.md), DDL — в [`docker/db/init.sql`](../docker/db/init.sql), тестовые данные — в [`docker/db/seed.sql`](../docker/db/seed.sql).

## Предметная область

Приложение объединяет четыре сценария:

1. **Меню и продажи.** Покупатель просматривает категории и блюда, добавляет их в корзину и оформляет заказ на вынос.
2. **Бронирование.** Клиент бронирует столик на дату и время с указанием количества гостей и пожеланий.
3. **Пользователи.** Гость может зарегистрироваться, войти в личный кабинет и видеть свои заказы и бронирования.
4. **Администрирование.** Администратор управляет меню, статусами заказов и бронирований.

Из этих сценариев выделяются группы сущностей:

| Группа | Таблицы | Назначение |
| --- | --- | --- |
| Каталог | `categories`, `products` | Категории меню и блюда с ценами |
| Пользователи | `users` | Аккаунты, роли и контактные данные |
| Бронирования | `bookings` | Брони столиков |
| Заказы | `orders`, `order_items` | Заказы на вынос и их состав |

### Почему сущности выделены именно так

- **`categories`** — справочник категорий меню (`Сашими`, `Суши`, `Роллы`); `slug` используется для фильтрации и чистых URL.
- **`products`** — блюда, привязанные к категории. Вместо boolean-флага доступности используется дата `unavailable_at`: `NULL` — блюдо доступно, дата — скрыто с указанного момента.
- **`users`** — единая точка идентификации. Роль хранится в таблице (`user`/`admin`); пароль хранится только в виде хеша.
- **`bookings`** — бронирования столиков. Могут быть связаны с пользователем (`user_id`, `NULL` для гостя) и имеют собственный статус (`new`, `confirmed`, `cancelled`). Флаги `with_children` и `special_occasion` описывают событие брони, а не состояние-переключатель.
- **`orders`** — заказы на вынос. Содержат контактные данные, адрес, время доставки, комментарий, опции в JSON, сумму, статус, способ оплаты (`cash`, `card_on_delivery`, `online`), дату оплаты `paid_at` и токен демо-оплаты `payment_token`.
- **`order_items`** — состав заказа. Хранит количество и цену на момент покупки (`price_at_purchase`), чтобы история заказов не зависела от будущих изменений цен.

## ER-диаграмма

```mermaid
erDiagram
    CATEGORIES ||--o{ PRODUCTS : contains
    USERS ||--o{ BOOKINGS : makes
    USERS ||--o{ ORDERS : places
    ORDERS ||--|{ ORDER_ITEMS : includes
    PRODUCTS ||--o{ ORDER_ITEMS : included_in

    CATEGORIES {
        INT id PK
        VARCHAR name
        VARCHAR slug UK
        TIMESTAMP created_at
    }

    PRODUCTS {
        INT id PK
        INT category_id FK
        VARCHAR name
        TEXT description
        DECIMAL price
        VARCHAR image_path
        DATETIME unavailable_at
        TIMESTAMP created_at
    }

    USERS {
        INT id PK
        VARCHAR name
        VARCHAR email UK
        VARCHAR phone
        VARCHAR password_hash
        ENUM role
        TIMESTAMP created_at
    }

    BOOKINGS {
        INT id PK
        INT user_id FK
        VARCHAR customer_name
        VARCHAR phone
        VARCHAR email
        DATE booking_date
        TIME booking_time
        INT guests_count
        TEXT comments
        BOOLEAN with_children
        BOOLEAN special_occasion
        ENUM status
        TIMESTAMP created_at
    }

    ORDERS {
        INT id PK
        INT user_id FK
        VARCHAR customer_name
        VARCHAR phone
        VARCHAR address
        TIME delivery_time
        TEXT comment
        JSON options
        DECIMAL total_price
        ENUM status
        ENUM payment_method
        DATETIME paid_at
        CHAR payment_token UK
        TIMESTAMP created_at
    }

    ORDER_ITEMS {
        INT id PK
        INT order_id FK
        INT product_id FK
        INT quantity
        DECIMAL price_at_purchase
    }
```

## Связи и кардинальности

- `categories` 1 : N `products` — одна категория содержит много блюд; при удалении категории блюда удаляются каскадно.
- `users` 1 : N `bookings` — пользователь может иметь много броней; при удалении пользователя `user_id` становится `NULL` (`ON DELETE SET NULL`), сама бронь сохраняется.
- `users` 1 : N `orders` — пользователь может иметь много заказов; при удалении пользователя `user_id` становится `NULL`, заказ сохраняется.
- `orders` 1 : N `order_items` — заказ состоит из позиций; при удалении заказа позиции удаляются каскадно.
- `products` 1 : N `order_items` — товар может входить во многие заказы; удаление товара, на который есть ссылки, запрещено (`ON DELETE RESTRICT`).
- Гостевые заказы и бронирования имеют `user_id = NULL` и хранятся по контактным данным.

## Ограничения целостности

- Все таблицы — InnoDB, `utf8mb4`, `utf8mb4_unicode_ci`.
- `categories.slug`, `users.email`, `orders.payment_token` — уникальные.
- Внешние ключи связывают `products.category_id`, `bookings.user_id`, `orders.user_id`, `order_items.order_id`, `order_items.product_id`.
- `order_items.price_at_purchase` и `orders.total_price` — `DECIMAL(10,2)`; сумма заказа рассчитывается на сервере по актуальным ценам БД.
- Даты и время в приложении приводятся к UTC.
