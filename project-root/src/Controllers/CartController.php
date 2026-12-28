<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Models\Cart;
use PDO;

final class CartController extends Controller
{
    private Cart $cart;

    public function __construct(PDO $pdo)
    {
        $this->cart = new Cart($pdo);
    }

    public function index(): void
    {
        $this->render('cart', [
            'title' => 'Корзина — Йокогама',
            'description' => 'Корзина покупателя суши-бара Йокогама.',
            'breadcrumbs' => [
                ['label' => 'Главная', 'url' => '/#hd'],
                ['label' => 'Корзина'],
            ],
            'isHome' => false,
            'items' => $this->cart->items(),
            'total' => $this->cart->total(),
        ]);
    }

    public function add(): void
    {
        if (!Auth::verifyCsrf()) {
            if ($this->isAjax()) {
                $this->json(['status' => 'error', 'message' => 'Сессия устарела. Обновите страницу.'], 419);
            }
            Auth::flash('error', 'Сессия устарела. Повторите добавление.');
            $this->redirect('/cart');
        }

        $productId = (int) ($_POST['product_id'] ?? 0);
        $quantity = (int) ($_POST['quantity'] ?? 1);
        if ($quantity < 1) {
            $quantity = 1;
        }

        $added = $this->cart->add($productId, $quantity);

        if ($this->isAjax()) {
            if (!$added) {
                $this->json(['status' => 'error', 'message' => 'Товар недоступен или не найден.'], 422);
            }
            $this->json(['status' => 'success', 'count' => Cart::totalQuantity()]);
        }

        if ($added) {
            Auth::flash('success', 'Блюдо добавлено в корзину.');
        } else {
            Auth::flash('error', 'Товар недоступен или не найден.');
        }
        $this->redirect('/cart');
    }

    public function remove(): void
    {
        if (!Auth::verifyCsrf()) {
            Auth::flash('error', 'Сессия устарела. Повторите действие.');
            $this->redirect('/cart');
        }

        $productId = (int) ($_POST['product_id'] ?? 0);
        if ($productId > 0) {
            $this->cart->remove($productId);
            Auth::flash('success', 'Блюдо удалено из корзины.');
        }
        $this->redirect('/cart');
    }

    public function update(): void
    {
        if (!Auth::verifyCsrf()) {
            Auth::flash('error', 'Сессия устарела. Повторите действие.');
            $this->redirect('/cart');
        }

        $productId = (int) ($_POST['product_id'] ?? 0);
        $quantity = (int) ($_POST['quantity'] ?? 0);
        if ($productId > 0) {
            $this->cart->setQuantity($productId, $quantity);
            Auth::flash('success', 'Количество обновлено.');
        }
        $this->redirect('/cart');
    }

    private function isAjax(): bool
    {
        return strtolower((string) ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '')) === 'xmlhttprequest';
    }
}
