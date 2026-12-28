<?php

declare(strict_types=1);

namespace App\Models;

use PDO;

final class CartService
{
    public function __construct(private readonly PDO $pdo)
    {
        self::ensureSession();
    }

    public static function totalQuantity(): int
    {
        $cart = $_SESSION['cart'] ?? [];
        if (!is_array($cart)) {
            return 0;
        }

        $total = 0;
        foreach ($cart as $quantity) {
            $total += max(0, (int) $quantity);
        }

        return $total;
    }

    public function add(int $productId, int $quantity = 1): bool
    {
        if ($productId <= 0 || $quantity < 1 || !$this->isAvailable($productId)) {
            return false;
        }

        self::ensureSession();
        $current = (int) ($_SESSION['cart'][$productId] ?? 0);
        $_SESSION['cart'][$productId] = min(99, $current + $quantity);

        return true;
    }

    public function remove(int $productId): void
    {
        self::ensureSession();
        unset($_SESSION['cart'][$productId]);
    }

    public function setQuantity(int $productId, int $quantity): void
    {
        self::ensureSession();
        if ($quantity <= 0) {
            unset($_SESSION['cart'][$productId]);

            return;
        }

        if (!$this->isAvailable($productId)) {
            unset($_SESSION['cart'][$productId]);

            return;
        }

        $_SESSION['cart'][$productId] = min(99, $quantity);
    }

    public function items(): array
    {
        self::ensureSession();
        $cart = $_SESSION['cart'];
        if ($cart === []) {
            return [];
        }

        $ids = array_map('intval', array_keys($cart));
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $statement = $this->pdo->prepare(
            "SELECT p.*, c.name AS category_name
             FROM products p
             JOIN categories c ON p.category_id = c.id
             WHERE p.unavailable_at IS NULL AND p.id IN ($placeholders)
             ORDER BY p.id"
        );
        $statement->execute($ids);
        $products = $statement->fetchAll();

        $items = [];
        foreach ($products as $product) {
            $id = (int) $product['id'];
            $quantity = (int) ($cart[$id] ?? $cart[(string) $id] ?? 0);
            if ($quantity < 1) {
                continue;
            }
            $product['quantity'] = min(99, $quantity);
            $product['total'] = (float) $product['price'] * $product['quantity'];
            $items[] = $product;
        }

        return $items;
    }

    public function total(): float
    {
        $total = 0.0;
        foreach ($this->items() as $item) {
            $total += (float) $item['total'];
        }

        return $total;
    }

    public function clear(): void
    {
        self::ensureSession();
        $_SESSION['cart'] = [];
    }

    public function isEmpty(): bool
    {
        return $this->items() === [];
    }

    private function isAvailable(int $productId): bool
    {
        $statement = $this->pdo->prepare('SELECT 1 FROM products WHERE id = :id AND unavailable_at IS NULL');
        $statement->execute(['id' => $productId]);

        return $statement->fetchColumn() !== false;
    }

    private static function ensureSession(): void
    {
        if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
    }
}
