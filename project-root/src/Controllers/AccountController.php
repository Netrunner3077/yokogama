<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\View;
use App\Models\BookingRepository;
use App\Models\CartService;
use App\Models\OrderRepository;
use App\Models\Page;
use PDO;

final class AccountController
{
    private OrderRepository $orders;

    private BookingRepository $bookings;

    public function __construct(PDO $pdo)
    {
        $this->orders = new OrderRepository($pdo);
        $this->bookings = new BookingRepository($pdo);
    }

    public function index(): void
    {
        Auth::requireLogin();
        $userId = (int) Auth::id();

        $orders = $this->orders->forUser($userId);
        foreach ($orders as &$order) {
            $order['items'] = $this->orders->items((int) $order['id']);
        }
        unset($order);

        $data = Page::getData('account');
        $data['user'] = Auth::user();
        $data['orders'] = $orders;
        $data['bookings'] = $this->bookings->forUser($userId);
        $data['cartCount'] = CartService::totalQuantity();
        View::render('account', $data);
    }
}
