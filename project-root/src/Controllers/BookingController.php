<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Validator;
use App\Models\Booking;
use PDO;
use Throwable;

final class BookingController extends Controller
{
    private Booking $bookings;

    public function __construct(PDO $pdo)
    {
        $this->bookings = new Booking($pdo);
    }

    public function index(): void
    {
        $this->render('order', [
            'title' => 'Заказ столика — Йокогама',
            'description' => 'Бронирование столика в суши-баре Йокогама.',
            'breadcrumbs' => [
                ['label' => 'Главная', 'url' => '/#hd'],
                ['label' => 'Заказ столика'],
            ],
            'isHome' => false,
            'user' => Auth::user(),
        ]);
    }

    public function store(): void
    {
        if (!Auth::verifyCsrf()) {
            Auth::flash('error', 'Сессия устарела. Повторите отправку формы.');
            $this->redirect('/order');
        }

        $data = [
            'name' => trim((string) ($_POST['name'] ?? '')),
            'phone' => trim((string) ($_POST['phone'] ?? '')),
            'email' => trim((string) ($_POST['email'] ?? '')),
            'date' => trim((string) ($_POST['date'] ?? '')),
            'time' => trim((string) ($_POST['time'] ?? '')),
            'guests_count' => (int) ($_POST['cnt'] ?? 0),
            'comments' => trim((string) ($_POST['comments'] ?? '')),
            'with_children' => isset($_POST['children']),
            'special_occasion' => isset($_POST['special_occasion']),
        ];

        $error = $this->validate($data);
        if ($error !== null) {
            Auth::flash('error', $error);
            $this->redirect('/order');
        }

        try {
            $this->bookings->create($data, Auth::id());
        } catch (Throwable $exception) {
            error_log('Booking create: ' . $exception->getMessage());
            Auth::flash('error', 'Не удалось забронировать столик. Попробуйте позже.');
            $this->redirect('/order');
        }

        Auth::flash('success', 'Столик успешно забронирован! Мы ждем вас.');
        $this->redirect('/');
    }

    private function validate(array $data): ?string
    {
        if (!Validator::length((string) $data['name'], 2, 100)) {
            return 'Имя должно быть от 2 до 100 символов.';
        }
        if (!Validator::phone((string) $data['phone'])) {
            return 'Введите корректный телефон, например +7 (999) 123-45-67.';
        }
        if ($data['email'] !== '' && !Validator::email((string) $data['email'])) {
            return 'Введите корректный email.';
        }
        if (!Validator::date((string) $data['date'])) {
            return 'Укажите корректную дату бронирования.';
        }
        $today = gmdate('Y-m-d');
        $maxDate = gmdate('Y-m-d', strtotime('+1 year'));
        if ($data['date'] < $today || $data['date'] > $maxDate) {
            return 'Дата бронирования должна быть в пределах ближайшего года, начиная с сегодняшнего дня.';
        }
        if (!Validator::time((string) $data['time']) || $data['time'] < '12:00' || $data['time'] > '22:00') {
            return 'Время бронирования должно быть в интервале с 12:00 до 22:00.';
        }
        if ($data['guests_count'] < 1 || $data['guests_count'] > 20) {
            return 'Укажите количество гостей от 1 до 20.';
        }
        if (mb_strlen((string) $data['comments'], 'UTF-8') > 1000) {
            return 'Комментарий должен быть не длиннее 1000 символов.';
        }

        return null;
    }
}
