<?php

declare(strict_types=1);

namespace App\Core;

use RuntimeException;
use Throwable;

final class View
{
    public static function render(string $template, array $data = [], bool $withLayout = true): void
    {
        echo self::capture($template, $data, $withLayout);
    }

    public static function capture(string $template, array $data = [], bool $withLayout = true): string
    {
        $content = self::includeTemplate('pages/' . $template, $data);
        if (!$withLayout) {
            return $content;
        }

        return self::includeTemplate('layout', ['content' => $content] + $data);
    }

    public static function partial(string $template, array $data = []): void
    {
        echo self::includeTemplate('partials/' . $template, $data);
    }

    private static function includeTemplate(string $template, array $data): string
    {
        if (!preg_match('~^[a-z0-9_-]+(?:/[a-z0-9_-]+)*$~', $template)) {
            throw new RuntimeException('Некорректное имя шаблона.');
        }

        $file = dirname(__DIR__) . '/Views/' . $template . '.php';
        if (!is_file($file)) {
            throw new RuntimeException('Шаблон не найден: ' . $template);
        }

        ob_start();
        try {
            extract($data, EXTR_SKIP);
            require $file;
        } catch (Throwable $exception) {
            ob_end_clean();
            throw $exception;
        }

        return (string) ob_get_clean();
    }
}
