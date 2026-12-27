<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Validator;
use App\Models\Cart;
use App\Models\Order;
use PDO;
use Throwable;

final class OrderController extends Controller
{
    private Order $orders;

    private Cart $cart;

    public function __construct(PDO $pdo)
    {
        $this->orders = new Order($pdo);
        $this->cart = new Cart($pdo);
    }

    public function index(): void
    {
        $this->render('takeaway', [
            'title' => 'Заказ еды на вынос — Йокогама',
            'description' => 'Оформление заказа на вынос из суши-бара Йокогама.',
            'breadcrumbs' => [
                ['label' => 'Главная', 'url' => '/#hd'],
                ['label' => 'Еда на вынос'],
            ],
            'isHome' => false,
            'items' => $this->cart->items(),
            'total' => $this->cart->total(),
            'user' => Auth::user(),
        ]);
    }

    public function store(): void
    {
        if (!Auth::verifyCsrf()) {
            Auth::flash('error', 'Сессия устарела. Повторите оформление заказа.');
            $this->redirect('/takeaway');
        }

        $items = $this->cart->items();
        if ($items === []) {
            Auth::flash('error', 'Корзина пуста. Добавьте блюда перед оформлением заказа.');
            $this->redirect('/takeaway');
        }

        $paymentMethod = (string) ($_POST['payment_method'] ?? 'cash');
        $options = [];
        foreach (['chopsticks', 'ginger', 'utensils'] as $option) {
            if (isset($_POST[$option])) {
                $options[] = $option;
            }
        }

        $data = [
            'name' => trim((string) ($_POST['name'] ?? '')),
            'phone' => trim((string) ($_POST['phone'] ?? '')),
            'address' => trim((string) ($_POST['address'] ?? '')),
            'delivery_time' => trim((string) ($_POST['delivery_time'] ?? '')),
            'comment' => trim((string) ($_POST['comment'] ?? $_POST['notes'] ?? '')),
            'payment_method' => $paymentMethod,
            'options' => $options,
        ];

        $error = $this->validate($data);
        if ($error !== null) {
            Auth::flash('error', $error);
            $this->redirect('/takeaway');
        }

        try {
            $result = $this->orders->create($data, $items, Auth::id());
        } catch (Throwable $exception) {
            error_log('Order create: ' . $exception->getMessage());
            Auth::flash('error', 'Не удалось оформить заказ. Попробуйте позже.');
            $this->redirect('/takeaway');
        }

        $this->cart->clear();
        Auth::flash('success', 'Заказ успешно оформлен! Мы свяжемся с вами.');

        if ($data['payment_method'] === 'online' && is_string($result['payment_token'] ?? null)) {
            $this->redirect('/payment/' . rawurlencode($result['payment_token']));
        }

        $this->redirect('/');
    }

    public function payment(string $token): void
    {
        $order = $this->orders->findByToken($token);
        if ($order === null) {
            (new ErrorController())->notFound();

            return;
        }

        $this->render('payment', [
            'title' => 'Оплата заказа — Йокогама',
            'description' => 'Онлайн-оплата заказа суши-бара Йокогама.',
            'breadcrumbs' => [
                ['label' => 'Главная', 'url' => '/#hd'],
                ['label' => 'Оплата заказа'],
            ],
            'isHome' => false,
            'order' => $order,
            'items' => $this->orders->items((int) $order['id']),
            'token' => $token,
        ]);
    }

    public function pay(string $token): void
    {
        $order = $this->orders->findByToken($token);
        if ($order === null) {
            (new ErrorController())->notFound();

            return;
        }

        if (!Auth::verifyCsrf()) {
            Auth::flash('error', 'Сессия устарела. Повторите оплату.');
            $this->redirect('/payment/' . rawurlencode($token));
        }

        if ($order['payment_method'] !== 'online') {
            Auth::flash('error', 'Этот заказ не требует онлайн-оплаты.');
            $this->redirect('/payment/' . rawurlencode($token));
        }

        if ($order['paid_at'] !== null) {
            Auth::flash('success', 'Заказ уже оплачен.');
            $this->redirect('/payment/' . rawurlencode($token));
        }

        if ($this->orders->markPaid((int) $order['id'])) {
            Auth::flash('success', 'Оплата прошла успешно (демо-режим). Заказ принят в работу.');
        } else {
            Auth::flash('error', 'Не удалось провести оплату. Попробуйте позже.');
        }
        $this->redirect('/payment/' . rawurlencode($token));
    }

    private function validate(array $data): ?string
    {
        if (!Validator::length((string) $data['name'], 2, 100)) {
            return 'Имя должно быть от 2 до 100 символов.';
        }
        if (!Validator::phone((string) $data['phone'])) {
            return 'Введите корректный телефон, например +7 (999) 123-45-67.';
        }
        if (!Validator::length((string) $data['address'], 5, 255)) {
            return 'Адрес доставки должен быть от 5 до 255 символов.';
        }
        if ($data['delivery_time'] !== '' && !Validator::time((string) $data['delivery_time'])) {
            return 'Укажите корректное время доставки.';
        }
        if (mb_strlen((string) $data['comment'], 'UTF-8') > 1000) {
            return 'Комментарий должен быть не длиннее 1000 символов.';
        }
        if (!in_array($data['payment_method'], Order::PAYMENT_METHODS, true)) {
            return 'Выберите корректный способ оплаты.';
        }

        return null;
    }
}
