<?php

use App\Core\Auth;

$productId = (int) ($product['id'] ?? 0);
$categoryId = (int) ($product['category_id'] ?? 0);
$available = $product === null || $product['unavailable_at'] === null;
?>
<main class="container">
    <h2><?= $product === null ? 'Новое блюдо' : 'Редактирование блюда' ?></h2>
    <div class="japanese-title japanese-title--inline">メニュー編集</div>

    <form action="/admin/product/save" method="post" class="fade-in admin-product-form">
        <?= Auth::csrfField() ?>
        <input type="hidden" name="id" value="<?= $productId ?>">
        <p>
            <label for="category_id">Категория</label>
            <select name="category_id" id="category_id" required>
                <?php foreach ($categories as $category): ?>
                    <option value="<?= (int) $category['id'] ?>" <?= $categoryId === (int) $category['id'] ? 'selected' : '' ?>>
                        <?= e($category['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </p>
        <p>
            <label for="name">Название</label>
            <input type="text" name="name" id="name" required minlength="2" maxlength="150"
                value="<?= e($product['name'] ?? '') ?>">
        </p>
        <p>
            <label for="description">Описание</label>
            <textarea name="description" id="description" rows="4" maxlength="2000"><?= e($product['description'] ?? '') ?></textarea>
        </p>
        <p>
            <label for="price">Цена, руб.</label>
            <input type="number" name="price" id="price" required min="1" max="100000" step="0.01"
                value="<?= e($product['price'] ?? '') ?>">
        </p>
        <p>
            <label for="image_path">Путь к изображению</label>
            <input type="text" name="image_path" id="image_path" maxlength="255"
                value="<?= e($product['image_path'] ?? '/img/sushi.jpg') ?>" placeholder="/img/sushi.jpg">
        </p>
        <p>
            <label class="choice-label">
                <input type="checkbox" name="available" value="1" <?= $available ? 'checked' : '' ?>> Доступно для заказа
            </label>
        </p>
        <p><input type="submit" value="Сохранить блюдо"></p>
    </form>

    <p class="section-note"><a href="/admin">Назад в админку</a></p>
</main>
