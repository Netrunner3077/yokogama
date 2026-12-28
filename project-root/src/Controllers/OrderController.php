<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\View;
use App\Models\CartService;
use App\Models\OrderRepository;
use App\Models\Page;
use PDO;
use Throwable;

final class OrderController
{
    private OrderRepository $orders;

    private CartService $cart;

    public function __construct(PDO $pdo)
    {
        $this->orders = new OrderRepository($pdo);
        $this->cart = new CartService($pdo);
    }

    public function index(): void
    {
        $data = Page::getData('takeaway');
        $data['items'] = $this->cart->items();
        $data['total'] = $this->cart->total();
        $data['user'] = Auth::user();
        $data['cartCount'] = CartService::totalQuantity();
        View::render('takeaway', $data);
    }

    public function store(): void
    {
        if (!Auth::verifyCsrf()) {
            Auth::flash('error', 'Сессия устарела. Повторите оформление заказа.');
            header('Location: /takeaway');

            return;
        }

        $items = $this->cart->items();
        if ($items === []) {
            Auth::flash('error', 'Корзина пуста. Добавьте блюда перед оформлением заказа.');
            header('Location: /takeaway');

            return;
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
            header('Location: /takeaway');

            return;
        }

        try {
            $result = $this->orders->create($data, $items, Auth::id());
        } catch (Throwable $exception) {
            error_log('Order create: ' . $exception->getMessage());
            Auth::flash('error', 'Не удалось оформить заказ. Попробуйте позже.');
            header('Location: /takeaway');

            return;
        }

        $this->cart->clear();
        Auth::flash('success', 'Заказ успешно оформлен! Мы свяжемся с вами.');

        if ($data['payment_method'] === 'online' && is_string($result['payment_token'] ?? null)) {
            header('Location: /payment/' . rawurlencode($result['payment_token']));

            return;
        }

        header('Location: /');
    }

    public function payment(string $token): void
    {
        $order = $this->orders->findByToken($token);
        if ($order === null) {
            (new ErrorController())->notFound();

            return;
        }

        $data = Page::getData('payment');
        $data['order'] = $order;
        $data['items'] = $this->orders->items((int) $order['id']);
        $data['token'] = $token;
        $data['cartCount'] = CartService::totalQuantity();
        View::render('payment', $data);
    }

    public function pay(string $token): void
    {
        $order = $this->orders->findByToken($token);
        if ($order === null) {
            (new ErrorController())->notFound();

            return;
        }

        $location = '/payment/' . rawurlencode($token);

        if (!Auth::verifyCsrf()) {
            Auth::flash('error', 'Сессия устарела. Повторите оплату.');
            header('Location: ' . $location);

            return;
        }

        if ($order['payment_method'] !== 'online') {
            Auth::flash('error', 'Этот заказ не требует онлайн-оплаты.');
            header('Location: ' . $location);

            return;
        }

        if ($order['paid_at'] !== null) {
            Auth::flash('success', 'Заказ уже оплачен.');
            header('Location: ' . $location);

            return;
        }

        if ($this->orders->markPaid((int) $order['id'])) {
            Auth::flash('success', 'Оплата прошла успешно (демо-режим). Заказ принят в работу.');
        } else {
            Auth::flash('error', 'Не удалось провести оплату. Попробуйте позже.');
        }
        header('Location: ' . $location);
    }

    private function validate(array $data): ?string
    {
        $nameLength = mb_strlen((string) $data['name'], 'UTF-8');
        if ($nameLength < 2 || $nameLength > 100) {
            return 'Имя должно быть от 2 до 100 символов.';
        }

        $digits = preg_replace('~\D~', '', (string) $data['phone']) ?? '';
        if (strlen($digits) < 10 || strlen($digits) > 15 || preg_match('~\A\+?[\d\s\-\(\)]{10,25}\z~u', (string) $data['phone']) !== 1) {
            return 'Введите корректный телефон, например +7 (999) 123-45-67.';
        }

        $addressLength = mb_strlen((string) $data['address'], 'UTF-8');
        if ($addressLength < 5 || $addressLength > 255) {
            return 'Адрес доставки должен быть от 5 до 255 символов.';
        }

        if ($data['delivery_time'] !== '' && preg_match('~\A([01]\d|2[0-3]):[0-5]\d\z~', (string) $data['delivery_time']) !== 1) {
            return 'Укажите корректное время доставки.';
        }

        if (mb_strlen((string) $data['comment'], 'UTF-8') > 1000) {
            return 'Комментарий должен быть не длиннее 1000 символов.';
        }

        if (!in_array($data['payment_method'], OrderRepository::PAYMENT_METHODS, true)) {
            return 'Выберите корректный способ оплаты.';
        }

        return null;
    }
}
