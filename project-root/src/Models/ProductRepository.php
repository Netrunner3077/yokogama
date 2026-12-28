<?php

declare(strict_types=1);

namespace App\Models;

use PDO;

final class ProductRepository
{
    public function __construct(private readonly PDO $pdo)
    {
    }

    public function categories(): array
    {
        return $this->pdo->query('SELECT id, name, slug FROM categories ORDER BY id')->fetchAll();
    }

    public function findCategoryBySlug(string $slug): ?array
    {
        $statement = $this->pdo->prepare('SELECT id, name, slug FROM categories WHERE slug = :slug');
        $statement->execute(['slug' => $slug]);
        $category = $statement->fetch();

        return $category === false ? null : $category;
    }

    public function findCategoryById(int $id): ?array
    {
        $statement = $this->pdo->prepare('SELECT id, name, slug FROM categories WHERE id = :id');
        $statement->execute(['id' => $id]);
        $category = $statement->fetch();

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

        $statement = $this->pdo->prepare(
            'SELECT p.*, c.name AS category_name, c.slug AS category_slug
             FROM products p
             JOIN categories c ON p.category_id = c.id
             WHERE p.unavailable_at IS NULL AND p.category_id = :category_id
             ORDER BY p.id'
        );
        $statement->execute(['category_id' => $categoryId]);

        return $statement->fetchAll();
    }

    public function byCategorySlug(string $slug): array
    {
        $statement = $this->pdo->prepare(
            'SELECT p.*, c.name AS category_name, c.slug AS category_slug
             FROM products p
             JOIN categories c ON p.category_id = c.id
             WHERE c.slug = :slug AND p.unavailable_at IS NULL
             ORDER BY p.id'
        );
        $statement->execute(['slug' => $slug]);

        return $statement->fetchAll();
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

    public function findById(int $id): ?array
    {
        $statement = $this->pdo->prepare('SELECT * FROM products WHERE id = :id');
        $statement->execute(['id' => $id]);
        $product = $statement->fetch();

        return $product === false ? null : $product;
    }

    public function findAvailableById(int $id): ?array
    {
        $statement = $this->pdo->prepare('SELECT * FROM products WHERE id = :id AND unavailable_at IS NULL');
        $statement->execute(['id' => $id]);
        $product = $statement->fetch();

        return $product === false ? null : $product;
    }

    public function create(array $data): int
    {
        $statement = $this->pdo->prepare(
            'INSERT INTO products (category_id, name, description, price, image_path, unavailable_at)
             VALUES (:category_id, :name, :description, :price, :image_path, :unavailable_at)'
        );
        $statement->execute([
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
        $statement = $this->pdo->prepare(
            'UPDATE products
             SET category_id = :category_id,
                 name = :name,
                 description = :description,
                 price = :price,
                 image_path = :image_path,
                 unavailable_at = :unavailable_at
             WHERE id = :id'
        );
        $statement->execute([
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
            $statement = $this->pdo->prepare('UPDATE products SET unavailable_at = UTC_TIMESTAMP() WHERE id = :id');
            $statement->execute(['id' => $id]);

            return;
        }

        $statement = $this->pdo->prepare('UPDATE products SET unavailable_at = NULL WHERE id = :id');
        $statement->execute(['id' => $id]);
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
