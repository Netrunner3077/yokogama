<?php

declare(strict_types=1);

namespace App\Models;

use PDO;

final class Product
{
    public function __construct(private PDO $pdo)
    {
    }

    public function categories(): array
    {
        return $this->pdo->query('SELECT id, name, slug FROM categories ORDER BY id')->fetchAll();
    }

    public function findCategoryBySlug(string $slug): ?array
    {
        $stmt = $this->pdo->prepare('SELECT id, name, slug FROM categories WHERE slug = :slug');
        $stmt->execute(['slug' => $slug]);
        $category = $stmt->fetch();

        return $category === false ? null : $category;
    }

    public function findCategoryById(int $id): ?array
    {
        $stmt = $this->pdo->prepare('SELECT id, name, slug FROM categories WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $category = $stmt->fetch();

        return $category === false ? null : $category;
    }

    public function available(?int $categoryId = null): array
    {
        if ($categoryId === null) {
            return $this->pdo->query(
                'SELECT p.*, c.name AS category_name, c.slug AS category_slug
                 FROM products p
                 JOIN categories c ON p.category_id = c.id
                 WHERE p.unavailable_at IS NULL
                 ORDER BY c.id, p.id'
            )->fetchAll();
        }

        $stmt = $this->pdo->prepare(
            'SELECT p.*, c.name AS category_name, c.slug AS category_slug
             FROM products p
             JOIN categories c ON p.category_id = c.id
             WHERE p.unavailable_at IS NULL AND p.category_id = :category_id
             ORDER BY p.id'
        );
        $stmt->execute(['category_id' => $categoryId]);

        return $stmt->fetchAll();
    }

    public function byCategorySlug(string $slug): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT p.*, c.name AS category_name, c.slug AS category_slug
             FROM products p
             JOIN categories c ON p.category_id = c.id
             WHERE c.slug = :slug AND p.unavailable_at IS NULL
             ORDER BY p.id'
        );
        $stmt->execute(['slug' => $slug]);

        return $stmt->fetchAll();
    }

    public function all(): array
    {
        return $this->pdo->query(
            'SELECT p.*, c.name AS category_name, c.slug AS category_slug
             FROM products p
             JOIN categories c ON p.category_id = c.id
             ORDER BY c.id, p.id'
        )->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM products WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $product = $stmt->fetch();

        return $product === false ? null : $product;
    }

    public function findAvailable(int $id): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM products WHERE id = :id AND unavailable_at IS NULL');
        $stmt->execute(['id' => $id]);
        $product = $stmt->fetch();

        return $product === false ? null : $product;
    }

    public function create(array $data): int
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO products (category_id, name, description, price, image_path, unavailable_at)
             VALUES (:category_id, :name, :description, :price, :image_path, :unavailable_at)'
        );
        $stmt->execute([
            'category_id' => (int) $data['category_id'],
            'name' => (string) $data['name'],
            'description' => (string) $data['description'],
            'price' => (float) $data['price'],
            'image_path' => (string) $data['image_path'],
            'unavailable_at' => $data['unavailable_at'] ?? null,
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    public function update(int $id, array $data): void
    {
        $stmt = $this->pdo->prepare(
            'UPDATE products
             SET category_id = :category_id,
                 name = :name,
                 description = :description,
                 price = :price,
                 image_path = :image_path,
                 unavailable_at = :unavailable_at
             WHERE id = :id'
        );
        $stmt->execute([
            'id' => $id,
            'category_id' => (int) $data['category_id'],
            'name' => (string) $data['name'],
            'description' => (string) $data['description'],
            'price' => (float) $data['price'],
            'image_path' => (string) $data['image_path'],
            'unavailable_at' => $data['unavailable_at'] ?? null,
        ]);
    }

    public function setUnavailable(int $id, bool $unavailable): void
    {
        if ($unavailable) {
            $stmt = $this->pdo->prepare('UPDATE products SET unavailable_at = UTC_TIMESTAMP() WHERE id = :id');
            $stmt->execute(['id' => $id]);

            return;
        }

        $stmt = $this->pdo->prepare('UPDATE products SET unavailable_at = NULL WHERE id = :id');
        $stmt->execute(['id' => $id]);
    }

    public function groupedByCategory(): array
    {
        $grouped = [];
        foreach ($this->available() as $product) {
            $slug = (string) $product['category_slug'];
            if (!isset($grouped[$slug])) {
                $grouped[$slug] = [
                    'name' => (string) $product['category_name'],
                    'slug' => $slug,
                    'products' => [],
                ];
            }
            $grouped[$slug]['products'][] = $product;
        }

        return array_values($grouped);
    }
}
