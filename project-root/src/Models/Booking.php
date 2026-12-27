<?php

declare(strict_types=1);

namespace App\Models;

use PDO;

final class Booking
{
    public const STATUSES = ['new', 'confirmed', 'cancelled'];

    public function __construct(private PDO $pdo)
    {
    }

    public function create(array $data, ?int $userId): int
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO bookings
                (user_id, customer_name, phone, email, booking_date, booking_time, guests_count, comments, with_children, special_occasion)
             VALUES
                (:user_id, :customer_name, :phone, :email, :booking_date, :booking_time, :guests_count, :comments, :with_children, :special_occasion)'
        );
        $stmt->execute([
            'user_id' => $userId,
            'customer_name' => (string) $data['name'],
            'phone' => (string) $data['phone'],
            'email' => $data['email'] !== '' ? (string) $data['email'] : null,
            'booking_date' => (string) $data['date'],
            'booking_time' => (string) $data['time'],
            'guests_count' => (int) $data['guests_count'],
            'comments' => $data['comments'] !== '' ? (string) $data['comments'] : null,
            'with_children' => !empty($data['with_children']) ? 1 : 0,
            'special_occasion' => !empty($data['special_occasion']) ? 1 : 0,
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    public function forUser(int $userId): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT * FROM bookings WHERE user_id = :user_id ORDER BY booking_date DESC, booking_time DESC, id DESC'
        );
        $stmt->execute(['user_id' => $userId]);

        return $stmt->fetchAll();
    }

    public function all(): array
    {
        return $this->pdo->query(
            'SELECT b.*, u.email AS user_email
             FROM bookings b
             LEFT JOIN users u ON b.user_id = u.id
             ORDER BY b.created_at DESC, b.id DESC'
        )->fetchAll();
    }

    public function updateStatus(int $id, string $status): void
    {
        if (!in_array($status, self::STATUSES, true)) {
            return;
        }

        $stmt = $this->pdo->prepare('UPDATE bookings SET status = :status WHERE id = :id');
        $stmt->execute(['status' => $status, 'id' => $id]);
    }

    public function count(): int
    {
        return (int) $this->pdo->query('SELECT COUNT(*) FROM bookings')->fetchColumn();
    }
}
