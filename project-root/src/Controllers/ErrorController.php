<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\View;
use Throwable;

final class ErrorController
{
    public function notFound(): void
    {
        http_response_code(404);
        View::render('404', [
            'title' => 'Страница не найдена — Йокогама',
            'description' => 'Запрошенная страница не найдена.',
            'breadcrumbs' => [
                ['label' => 'Главная', 'url' => '/'],
                ['label' => '404'],
            ],
            'isHome' => false,
        ]);
    }

    public function serverError(Throwable $exception): void
    {
        error_log('Yokohama error: ' . $exception->getMessage());
        http_response_code(500);

        try {
            View::render('500', [
                'title' => 'Ошибка сервера — Йокогама',
                'description' => 'Внутренняя ошибка сервера.',
                'breadcrumbs' => [
                    ['label' => 'Главная', 'url' => '/'],
                    ['label' => 'Ошибка'],
                ],
                'isHome' => false,
            ]);
        } catch (Throwable $fallback) {
            error_log('Yokohama error page failed: ' . $fallback->getMessage());
            header('Content-Type: text/html; charset=UTF-8');
            echo '<!doctype html><html lang="ru"><head><meta charset="utf-8"><title>Ошибка сервера</title></head><body><h1>500 — Внутренняя ошибка сервера</h1></body></html>';
        }
    }
}
