<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\View;
use App\Models\CartService;
use App\Models\Page;
use App\Models\ProductRepository;
use PDO;

final class PageController
{
    private ProductRepository $products;

    public function __construct(PDO $pdo)
    {
        $this->products = new ProductRepository($pdo);
    }

    public function pricelist(): void
    {
        $groups = $this->products->groupedByCategory();
        $count = 0;
        foreach ($groups as $group) {
            $count += count($group['products']);
        }

        $data = Page::getData('pricelist');
        $data['groups'] = $groups;
        $data['count'] = $count;
        $data['cartCount'] = CartService::totalQuantity();
        View::render('pricelist', $data);
    }

    public function chat(): void
    {
        $data = Page::getData('chat');
        $data['cartCount'] = CartService::totalQuantity();
        View::render('chat', $data);
    }
}
