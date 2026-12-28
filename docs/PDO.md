# PDO в проекте «Йокогама»

Документ объясняет, как в проекте устроена работа с MySQL через PDO.
Код подключения — [`project-root/src/Core/Database.php`](../project-root/src/Core/Database.php),
примеры запросов — [`project-root/src/Models/ProductRepository.php`](../project-root/src/Models/ProductRepository.php) и
[`project-root/src/Models/OrderRepository.php`](../project-root/src/Models/OrderRepository.php).

## Что такое PDO

**PDO (PHP Data Objects)** — слой доступа к базам данных в PHP. Он даёт
один набор классов и методов для разных СУБД: MySQL, PostgreSQL, SQLite
и других. Конкретную СУБД выбирает драйвер, например `pdo_mysql`.

PDO — это **не ORM**. Он не превращает таблицы в объекты и не строит
SQL за разработчика. PDO отвечает за:

- подключение к базе через DSN;
- подготовленные запросы;
- получение строк в нужном формате;
- транзакции;
- единый формат ошибок.

SQL-запросы по-прежнему пишет разработчик.

## DSN

DSN — строка, которая описывает подключение:

```text
mysql:host=db;port=3306;dbname=yokohama_db;charset=utf8mb4
```

- `mysql:` — драйвер;
- `host=db` — имя сервиса MySQL в Docker-сети;
- `port=3306` — порт;
- `dbname=yokohama_db` — база данных;
- `charset=utf8mb4` — кодировка соединения.

Параметры не должны попадать в DSN из пользовательского ввода: host,
port и имя базы задаются конфигурацией, а не формой на сайте.

## Подключение в проекте

`App\Core\Database` — ленивый Singleton:

```php
$pdo = App\Core\Database::connection();
```

Соединение создаётся при первом вызове и переиспользуется в рамках
одного HTTP-запроса. Параметры берутся из переменных окружения:

```text
DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME, DB_PASSWORD, DB_CHARSET
```

Основные опции:

| Опция | Зачем |
| --- | --- |
| `PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION` | ошибки SQL становятся исключениями, их нельзя случайно проигнорировать |
| `PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC` | строки возвращаются как ассоциативные массивы |
| `PDO::ATTR_EMULATE_PREPARES => false` | MySQL готовит запрос на своей стороне, а не подставляет значения в строку |
| `PDO::ATTR_STRINGIFY_FETCHES => false` | числа по возможности остаются числами, а не строками |
| `PDO::ATTR_TIMEOUT => 5` | подключение не висит бесконечно |
| `PDO::MYSQL_ATTR_INIT_COMMAND` | при подключении выставляет часовой пояс UTC |

Пароль не хранится в коде и не попадает в Git: он лежит в `.env`.

## Подготовленные запросы

Плохой вариант — склеивать SQL и данные:

```php
$sql = "SELECT * FROM products WHERE slug = '" . $_GET['slug'] . "'";
$pdo->query($sql);
```

Если передать `' OR '1'='1`, условие станет истинным для всех строк.
Это SQL-инъекция.

Правильный вариант — подготовленный запрос:

```php
$statement = $pdo->prepare(
    'SELECT p.*
     FROM products p
     JOIN categories c ON p.category_id = c.id
     WHERE c.slug = :slug AND p.unavailable_at IS NULL
     ORDER BY p.id'
);
$statement->execute(['slug' => $slug]);
$products = $statement->fetchAll();
```

Что происходит:

1. PHP отправляет в MySQL шаблон запроса с placeholder `:slug`.
2. MySQL разбирает и готовит план запроса.
3. Отдельным сообщением отправляется значение.
4. Значение не может изменить структуру SQL.

Именованные placeholder-ы удобнее positional (`?`), потому что видно,
что именно передаётся.

Важно: при `PDO::ATTR_EMULATE_PREPARES => false` не используй один и тот
же именованный placeholder дважды в одном запросе — задавай разные имена.

## Получение данных

```php
$row = $statement->fetch();
$rows = $statement->fetchAll();
$count = (int) $statement->fetchColumn();
```

Режимы выборки:

- `PDO::FETCH_ASSOC` — ассоциативный массив;
- `PDO::FETCH_OBJ` — объект `stdClass`;
- `PDO::FETCH_CLASS` — объект конкретного класса;
- `PDO::FETCH_COLUMN` — массив значений одного столбца.

В проекте по умолчанию используется `FETCH_ASSOC`: шаблонам удобно
работать с массивами, а типизацию можно добавить позже.

## Транзакции

Если несколько изменений должны примениться вместе, используется транзакция.
Пример из `OrderRepository::create()` — создание заказа и его позиций:

```php
$pdo->beginTransaction();

try {
    $statement = $pdo->prepare(
        'INSERT INTO orders (user_id, customer_name, phone, address, total_price)
         VALUES (:user_id, :customer_name, :phone, :address, 0)'
    );
    $statement->execute([
        'user_id' => $userId,
        'customer_name' => $name,
        'phone' => $phone,
        'address' => $address,
    ]);

    $orderId = (int) $pdo->lastInsertId();

    $item = $pdo->prepare(
        'INSERT INTO order_items (order_id, product_id, quantity, price_at_purchase)
         VALUES (:order_id, :product_id, :quantity, :price)'
    );
    $item->execute([
        'order_id' => $orderId,
        'product_id' => $productId,
        'quantity' => $quantity,
        'price' => $price,
    ]);

    $pdo->commit();
} catch (Throwable $exception) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    throw $exception;
}
```

`lastInsertId()` возвращает `AUTO_INCREMENT` последней вставки.
`rollBack()` отменяет всё, что успело выполниться внутри транзакции.

## Ошибки

В проекте включён `PDO::ERRMODE_EXCEPTION`. Это значит, что при ошибке
SQL выбрасывается `PDOException`.

Правило: **не показывать текст исключения пользователю**. В нём могут быть
имена таблиц, SQL и другие внутренние детали. Пользователю — понятное
сообщение, в лог — техническая причина:

```php
try {
    $pdo = Database::connection();
} catch (Throwable $exception) {
    error_log('DB error: ' . $exception->getMessage());
}
```

## Безопасность: короткий чек-лист

- [x] Все значения из `$_GET`, `$_POST`, cookie и БД проходят через подготовленные запросы.
- [x] SQL не собирается конкатенацией с пользовательским вводом.
- [x] Вывод экранируется через `htmlspecialchars()`.
- [x] Пароли хранятся только как `password_hash()`.
- [x] Приложение подключается отдельным пользователем, не `root`.
- [x] Текст `PDOException` не показывается посетителю.
- [x] `.env` не попадает в Git.

`PDO::quote()` не заменяет подготовленные запросы: он подходит только
для редких случаев, когда placeholder нельзя использовать, например
для имени таблицы, которое пришло из белого списка.

## Где это используется в проекте

| Файл | Роль |
| --- | --- |
| `src/Core/Database.php` | подключение и настройки PDO |
| `src/Models/ProductRepository.php` | категории, товары, доступность |
| `src/Models/CartService.php` | товары корзины и суммы |
| `src/Models/BookingRepository.php` | бронирования |
| `src/Models/OrderRepository.php` | заказы, позиции, оплата (транзакция) |
| `src/Models/UserRepository.php` | пользователи |
| `bin/check-db.php` | CLI-проверка подключения |

## Как проверить

```bash
docker compose up -d --build
docker compose exec php php bin/check-db.php
```

Ожидаемый вывод:

```text
Подключение к БД успешно: yokohama_db
```
