<?php

declare(strict_types=1);

use App\Core\Database;

require dirname(__DIR__) . '/src/autoload.php';

try {
    $statement = Database::connection()->query('SELECT DATABASE()');
    $database = $statement->fetchColumn();

    if (!is_string($database) || $database === '') {
        throw new RuntimeException('База данных не выбрана.');
    }

    fwrite(STDOUT, sprintf("Подключение к БД успешно: %s\n", $database));
} catch (Throwable $exception) {
    fwrite(STDERR, sprintf("Ошибка подключения к БД: %s\n", $exception->getMessage()));
    exit(1);
}
