<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Product;
use PDO;

final class CatalogController extends Controller
{
    private Product $products;

    public function __construct(PDO $pdo)
    {
        $this->products = new Product($pdo);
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

        $this->render('catalog', [
            'title' => 'Каталог — Йокогама',
            'description' => 'Каталог блюд суши-бара Йокогама: сашими, суши, роллы.',
            'breadcrumbs' => [
                ['label' => 'Главная', 'url' => '/#hd'],
                ['label' => 'Каталог'],
            ],
            'isHome' => false,
            'categories' => $this->products->categories(),
            'products' => $products,
            'currentCategory' => $currentCategory,
        ]);
    }

    public function category(string $slug, string $title, string $japaneseTitle): void
    {
        $category = $this->products->findCategoryBySlug($slug);
        if ($category === null) {
            (new ErrorController())->notFound();

            return;
        }

        $this->render('category', [
            'title' => $title . ' — Йокогама',
            'description' => $title . ' в суши-баре Йокогама.',
            'breadcrumbs' => [
                ['label' => 'Главная', 'url' => '/#hd'],
                ['label' => 'Каталог', 'url' => '/catalog'],
                ['label' => $title],
            ],
            'isHome' => false,
            'category' => $category,
            'japaneseTitle' => $japaneseTitle,
            'products' => $this->products->byCategorySlug($slug),
        ]);
    }
}
