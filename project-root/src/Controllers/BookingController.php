<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\View;
use App\Models\BookingRepository;
use App\Models\CartService;
use App\Models\Page;
use DateTimeImmutable;
use PDO;
use Throwable;

final class BookingController
{
    private BookingRepository $bookings;

    public function __construct(PDO $pdo)
    {
        $this->bookings = new BookingRepository($pdo);
    }

    public function index(): void
    {
        $data = Page::getData('order');
        $data['user'] = Auth::user();
        $data['cartCount'] = CartService::totalQuantity();
        View::render('order', $data);
    }

    public function store(): void
    {
        if (!Auth::verifyCsrf()) {
            Auth::flash('error', 'Сессия устарела. Повторите отправку формы.');
            header('Location: /order');

            return;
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
            header('Location: /order');

            return;
        }

        try {
            $this->bookings->create($data, Auth::id());
        } catch (Throwable $exception) {
            error_log('Booking create: ' . $exception->getMessage());
            Auth::flash('error', 'Не удалось забронировать столик. Попробуйте позже.');
            header('Location: /order');

            return;
        }

        Auth::flash('success', 'Столик успешно забронирован! Мы ждем вас.');
        header('Location: /');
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

        if ($data['email'] !== '' && (filter_var((string) $data['email'], FILTER_VALIDATE_EMAIL) === false || mb_strlen((string) $data['email'], 'UTF-8') > 150)) {
            return 'Введите корректный email.';
        }

        $date = DateTimeImmutable::createFromFormat('Y-m-d', (string) $data['date']);
        if ($date === false || $date->format('Y-m-d') !== $data['date']) {
            return 'Укажите корректную дату бронирования.';
        }

        $today = gmdate('Y-m-d');
        $maxDate = gmdate('Y-m-d', strtotime('+1 year'));
        if ($data['date'] < $today || $data['date'] > $maxDate) {
            return 'Дата бронирования должна быть в пределах ближайшего года, начиная с сегодняшнего дня.';
        }

        if (preg_match('~\A([01]\d|2[0-3]):[0-5]\d\z~', (string) $data['time']) !== 1 || $data['time'] < '12:00' || $data['time'] > '22:00') {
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
