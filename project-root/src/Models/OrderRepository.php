<?php

declare(strict_types=1);

namespace App\Models;

use PDO;
use RuntimeException;
use Throwable;

final class OrderRepository
{
    public const STATUSES = ['new', 'processing', 'delivering', 'completed', 'cancelled'];

    public const PAYMENT_METHODS = ['cash', 'card_on_delivery', 'online'];

    public function __construct(private readonly PDO $pdo)
    {
    }

    public function create(array $data, array $items, ?int $userId): array
    {
        if ($items === []) {
            throw new RuntimeException('Корзина пуста.');
        }

        $this->pdo->beginTransaction();

        try {
            $paymentMethod = (string) $data['payment_method'];
            $token = $paymentMethod === 'online' ? bin2hex(random_bytes(32)) : null;
            $options = $data['options'] ?? [];
            $optionsJson = $options === [] ? null : json_encode($options, JSON_UNESCAPED_UNICODE);

            $statement = $this->pdo->prepare(
                'INSERT INTO orders
                    (user_id, customer_name, phone, address, delivery_time, comment, options, status, payment_method, payment_token)
                 VALUES
                    (:user_id, :customer_name, :phone, :address, :delivery_time, :comment, :options, :status, :payment_method, :payment_token)'
            );
            $statement->execute([
                'user_id' => $userId,
                'customer_name' => (string) $data['name'],
                'phone' => (string) $data['phone'],
                'address' => (string) $data['address'],
                'delivery_time' => $data['delivery_time'] !== '' ? (string) $data['delivery_time'] : null,
                'comment' => $data['comment'] !== '' ? (string) $data['comment'] : null,
                'options' => $optionsJson,
                'status' => 'new',
                'payment_method' => $paymentMethod,
                'payment_token' => $token,
            ]);

            $orderId = (int) $this->pdo->lastInsertId();
            $priceStatement = $this->pdo->prepare('SELECT price FROM products WHERE id = :id AND unavailable_at IS NULL');
            $itemStatement = $this->pdo->prepare(
                'INSERT INTO order_items (order_id, product_id, quantity, price_at_purchase)
                 VALUES (:order_id, :product_id, :quantity, :price)'
            );

            $total = 0.0;
            foreach ($items as $item) {
                $productId = (int) $item['id'];
                $quantity = (int) $item['quantity'];
                if ($productId <= 0 || $quantity < 1) {
                    continue;
                }

                $priceStatement->execute(['id' => $productId]);
                $price = $priceStatement->fetchColumn();
                if ($price === false) {
                    throw new RuntimeException('Товар недоступен.');
                }

                $price = (float) $price;
                $itemStatement->execute([
                    'order_id' => $orderId,
                    'product_id' => $productId,
                    'quantity' => min(99, $quantity),
                    'price' => $price,
                ]);
                $total += $price * min(99, $quantity);
            }

            if ($total <= 0.0) {
                throw new RuntimeException('Не удалось рассчитать сумму заказа.');
            }

            $this->pdo->prepare('UPDATE orders SET total_price = :total WHERE id = :id')
                ->execute(['total' => $total, 'id' => $orderId]);

            $this->pdo->commit();

            return ['id' => $orderId, 'payment_token' => $token, 'total' => $total];
        } catch (Throwable $exception) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $exception;
        }
    }

    public function findById(int $id): ?array
    {
        $statement = $this->pdo->prepare('SELECT * FROM orders WHERE id = :id');
        $statement->execute(['id' => $id]);
        $order = $statement->fetch();

        return $order === false ? null : $order;
    }

    public function findByToken(string $token): ?array
    {
        if (preg_match('~\A[a-f0-9]{64}\z~', $token) !== 1) {
            return null;
        }

        $statement = $this->pdo->prepare('SELECT * FROM orders WHERE payment_token = :token');
        $statement->execute(['token' => $token]);
        $order = $statement->fetch();

        return $order === false ? null : $order;
    }

    public function items(int $orderId): array
    {
        $statement = $this->pdo->prepare(
            'SELECT oi.*, p.name, p.image_path
             FROM order_items oi
             JOIN products p ON oi.product_id = p.id
             WHERE oi.order_id = :order_id
             ORDER BY oi.id'
        );
        $statement->execute(['order_id' => $orderId]);

        return $statement->fetchAll();
    }

    public function markPaid(int $id): bool
    {
        $statement = $this->pdo->prepare(
            "UPDATE orders
             SET paid_at = UTC_TIMESTAMP(), status = 'processing'
             WHERE id = :id AND paid_at IS NULL AND payment_method = 'online'"
        );
        $statement->execute(['id' => $id]);

        return $statement->rowCount() > 0;
    }

    public function forUser(int $userId): array
    {
        $statement = $this->pdo->prepare(
            'SELECT * FROM orders WHERE user_id = :user_id ORDER BY created_at DESC, id DESC'
        );
        $statement->execute(['user_id' => $userId]);

        return $statement->fetchAll();
    }

    public function all(): array
    {
        return $this->pdo->query(
            'SELECT o.*, u.email AS user_email
             FROM orders o
             LEFT JOIN users u ON o.user_id = u.id
             ORDER BY o.created_at DESC, o.id DESC'
        )->fetchAll();
    }

    public function updateStatus(int $id, string $status): void
    {
        if (!in_array($status, self::STATUSES, true)) {
            return;
        }

        $statement = $this->pdo->prepare('UPDATE orders SET status = :status WHERE id = :id');
        $statement->execute(['status' => $status, 'id' => $id]);
    }

    public function count(): int
    {
        return (int) $this->pdo->query('SELECT COUNT(*) FROM orders')->fetchColumn();
    }
}
