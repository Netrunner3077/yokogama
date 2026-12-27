<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Models\Booking;
use App\Models\Order;
use PDO;

final class AccountController extends Controller
{
    private Order $orders;

    private Booking $bookings;

    public function __construct(PDO $pdo)
    {
        $this->orders = new Order($pdo);
        $this->bookings = new Booking($pdo);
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

        $this->render('account', [
            'title' => 'Личный кабинет — Йокогама',
            'description' => 'Личный кабинет покупателя суши-бара Йокогама.',
            'breadcrumbs' => [
                ['label' => 'Главная', 'url' => '/#hd'],
                ['label' => 'Личный кабинет'],
            ],
            'isHome' => false,
            'user' => Auth::user(),
            'orders' => $orders,
            'bookings' => $this->bookings->forUser($userId),
        ]);
    }
}
