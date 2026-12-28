<?php

declare(strict_types=1);

namespace App\Core;

use App\Models\Cart;

abstract class Controller
{
    protected function render(string $template, array $data = [], bool $withLayout = true): void
    {
        $data['cartCount'] = $data['cartCount'] ?? Cart::totalQuantity();
        View::render($template, $data, $withLayout);
    }

    protected function redirect(string $url): never
    {
        header('Location: ' . $url);
        exit;
    }

    protected function json(array $payload, int $status = 200): never
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=UTF-8');
        echo json_encode($payload, JSON_UNESCAPED_UNICODE);
        exit;
    }
}
