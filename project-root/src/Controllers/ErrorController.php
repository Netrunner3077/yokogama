<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\View;
use App\Models\CartService;
use App\Models\Page;
use Throwable;

final class ErrorController
{
    public function notFound(): void
    {
        http_response_code(404);
        $data = Page::getData('404');
        $data['cartCount'] = CartService::totalQuantity();
        View::render('404', $data);
    }

    public function serverError(Throwable $exception): void
    {
        error_log('Yokohama error: ' . $exception->getMessage());
        http_response_code(500);

        try {
            $data = Page::getData('500');
            $data['cartCount'] = CartService::totalQuantity();
            View::render('500', $data);
        } catch (Throwable $fallback) {
            error_log('Yokohama error page failed: ' . $fallback->getMessage());
            header('Content-Type: text/html; charset=UTF-8');
            echo '<!doctype html><html lang="ru"><head><meta charset="utf-8"><title>Ошибка сервера</title></head><body><h1>500 — Внутренняя ошибка сервера</h1></body></html>';
        }
    }
}
