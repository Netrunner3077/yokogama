<?php

declare(strict_types=1);

namespace App\Core;

use RuntimeException;

final class View
{
    public static function render(string $template, array $data = []): void
    {
        echo self::capture($template, $data);
    }

    public static function capture(string $template, array $data = []): string
    {
        ob_start();
        try {
            self::includeTemplate('pages/' . $template, $data);
            $content = (string) ob_get_contents();
        } finally {
            ob_end_clean();
        }

        ob_start();
        try {
            self::includeTemplate('layout', ['content' => $content] + $data);
            $html = (string) ob_get_contents();
        } finally {
            ob_end_clean();
        }

        return $html;
    }

    public static function partial(string $template, array $data = []): void
    {
        self::includeTemplate('partials/' . $template, $data);
    }

    private static function includeTemplate(string $template, array $data): void
    {
        if (!preg_match('~^[a-z0-9_-]+(?:/[a-z0-9_-]+)*$~', $template)) {
            throw new RuntimeException('Некорректное имя шаблона.');
        }

        $file = dirname(__DIR__) . '/Views/' . $template . '.php';
        if (!is_file($file)) {
            throw new RuntimeException('Шаблон не найден: ' . $template);
        }

        extract($data, EXTR_SKIP);
        require $file;
    }
}
