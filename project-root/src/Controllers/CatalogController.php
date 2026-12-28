<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\View;
use App\Models\CartService;
use App\Models\Page;
use App\Models\ProductRepository;
use PDO;

final class CatalogController
{
    private ProductRepository $products;

    public function __construct(PDO $pdo)
    {
        $this->products = new ProductRepository($pdo);
    }

    public function index(): void
    {
        $categorySlug = is_string($_GET['category'] ?? null) ? trim($_GET['category']) : '';
        $currentCategory = null;

        if ($categorySlug !== '') {
            $currentCategory = $this->products->findCategoryBySlug($categorySlug);
            if ($currentCategory === null) {
                (new ErrorController())->notFound();

                return;
            }
            $products = $this->products->byCategorySlug($categorySlug);
        } else {
            $products = $this->products->available();
        }

        $data = Page::getData('catalog');
        $data['categories'] = $this->products->categories();
        $data['products'] = $products;
        $data['currentCategory'] = $currentCategory;
        $data['cartCount'] = CartService::totalQuantity();
        View::render('catalog', $data);
    }

    public function category(string $slug, string $title, string $japaneseTitle): void
    {
        $category = $this->products->findCategoryBySlug($slug);
        if ($category === null) {
            (new ErrorController())->notFound();

            return;
        }

        $data = Page::getData('category');
        $data['title'] = $title . ' — Йокогама';
        $data['description'] = $title . ' в суши-баре Йокогама.';
        $data['breadcrumbs'] = [
            Page::HOME_LINK,
            ['url' => '/catalog', 'label' => 'Каталог'],
            ['label' => $title],
        ];
        $data['category'] = $category;
        $data['japaneseTitle'] = $japaneseTitle;
        $data['products'] = $this->products->byCategorySlug($slug);
        $data['cartCount'] = CartService::totalQuantity();
        View::render('category', $data);
    }
}
