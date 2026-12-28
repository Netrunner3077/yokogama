<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\View;
use App\Models\CartService;
use App\Models\Page;
use PDO;

final class CartController
{
    private CartService $cart;

    public function __construct(PDO $pdo)
    {
        $this->cart = new CartService($pdo);
    }

    public function index(): void
    {
        $data = Page::getData('cart');
        $data['items'] = $this->cart->items();
        $data['total'] = $this->cart->total();
        $data['cartCount'] = $this->cart->items() === [] ? 0 : CartService::totalQuantity();
        View::render('cart', $data);
    }

    public function add(): void
    {
        if (!Auth::verifyCsrf()) {
            if ($this->isAjax()) {
                http_response_code(419);
                header('Content-Type: application/json; charset=UTF-8');
                echo json_encode(['status' => 'error', 'message' => 'Сессия устарела. Обновите страницу.'], JSON_UNESCAPED_UNICODE);

                return;
            }
            Auth::flash('error', 'Сессия устарела. Повторите добавление.');
            header('Location: /cart');

            return;
        }

        $productId = (int) ($_POST['product_id'] ?? 0);
        $quantity = (int) ($_POST['quantity'] ?? 1);
        if ($quantity < 1) {
            $quantity = 1;
        }

        $added = $this->cart->add($productId, $quantity);

        if ($this->isAjax()) {
            if (!$added) {
                http_response_code(422);
                header('Content-Type: application/json; charset=UTF-8');
                echo json_encode(['status' => 'error', 'message' => 'Товар недоступен или не найден.'], JSON_UNESCAPED_UNICODE);

                return;
            }
            header('Content-Type: application/json; charset=UTF-8');
            echo json_encode(['status' => 'success', 'count' => CartService::totalQuantity()], JSON_UNESCAPED_UNICODE);

            return;
        }

        if ($added) {
            Auth::flash('success', 'Блюдо добавлено в корзину.');
        } else {
            Auth::flash('error', 'Товар недоступен или не найден.');
        }
        header('Location: /cart');
    }

    public function remove(): void
    {
        if (!Auth::verifyCsrf()) {
            Auth::flash('error', 'Сессия устарела. Повторите действие.');
            header('Location: /cart');

            return;
        }

        $productId = (int) ($_POST['product_id'] ?? 0);
        if ($productId > 0) {
            $this->cart->remove($productId);
            Auth::flash('success', 'Блюдо удалено из корзины.');
        }
        header('Location: /cart');
    }

    public function update(): void
    {
        if (!Auth::verifyCsrf()) {
            Auth::flash('error', 'Сессия устарела. Повторите действие.');
            header('Location: /cart');

            return;
        }

        $productId = (int) ($_POST['product_id'] ?? 0);
        $quantity = (int) ($_POST['quantity'] ?? 0);
        if ($productId > 0) {
            $this->cart->setQuantity($productId, $quantity);
            Auth::flash('success', 'Количество обновлено.');
        }
        header('Location: /cart');
    }

    private function isAjax(): bool
    {
        return strtolower((string) ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '')) === 'xmlhttprequest';
    }
}
