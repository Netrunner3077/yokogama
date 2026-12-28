<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\View;
use App\Models\CartService;
use App\Models\Page;

final class HomeController
{
    public function index(): void
    {
        $data = Page::getData('home');
        $data['cartCount'] = CartService::totalQuantity();
        View::render('home', $data);
    }
}
