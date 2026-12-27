<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Product;
use PDO;

final class PageController extends Controller
{
    private Product $products;

    public function __construct(PDO $pdo)
    {
        $this->products = new Product($pdo);
    }

    public function pricelist(): void
    {
        $groups = $this->products->groupedByCategory();
        $count = 0;
        foreach ($groups as $group) {
            $count += count($group['products']);
        }

        $this->render('pricelist', [
            'title' => 'Прайс-лист — Йокогама',
            'description' => 'Прайс-лист суши-бара Йокогама.',
            'breadcrumbs' => [
                ['label' => 'Главная', 'url' => '/#hd'],
                ['label' => 'Прайс-лист'],
            ],
            'isHome' => false,
            'groups' => $groups,
            'count' => $count,
        ]);
    }

    public function chat(): void
    {
        $this->render('chat', [
            'title' => 'Чат-бот поддержки — Йокогама',
        ], false);
    }
}
