<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\View;
use App\Models\BookingRepository;
use App\Models\CartService;
use App\Models\OrderRepository;
use App\Models\Page;
use App\Models\ProductRepository;
use App\Models\UserRepository;
use PDO;
use Throwable;

final class AdminController
{
    private ProductRepository $products;

    private OrderRepository $orders;

    private BookingRepository $bookings;

    private UserRepository $users;

    public function __construct(PDO $pdo)
    {
        $this->products = new ProductRepository($pdo);
        $this->orders = new OrderRepository($pdo);
        $this->bookings = new BookingRepository($pdo);
        $this->users = new UserRepository($pdo);
    }

    public function index(): void
    {
        Auth::requireAdmin();

        $data = Page::getData('admin');
        $data['stats'] = [
            'products' => count($this->products->all()),
            'orders' => $this->orders->count(),
            'bookings' => $this->bookings->count(),
            'users' => $this->users->count(),
        ];
        $data['products'] = $this->products->all();
        $data['orders'] = $this->orders->all();
        $data['bookings'] = $this->bookings->all();
        $data['orderStatuses'] = OrderRepository::STATUSES;
        $data['bookingStatuses'] = BookingRepository::STATUSES;
        $data['cartCount'] = CartService::totalQuantity();
        View::render('admin', $data);
    }

    public function newProduct(): void
    {
        Auth::requireAdmin();
        $this->renderProductForm(null);
    }

    public function editProduct(string $id): void
    {
        Auth::requireAdmin();
        $this->renderProductForm((int) $id);
    }

    public function saveProduct(): void
    {
        Auth::requireAdmin();
        if (!Auth::verifyCsrf()) {
            Auth::flash('error', 'Сессия устарела. Повторите сохранение.');
            header('Location: /admin');

            return;
        }

        $id = (int) ($_POST['id'] ?? 0);
        $categoryId = (int) ($_POST['category_id'] ?? 0);
        $name = trim((string) ($_POST['name'] ?? ''));
        $description = trim((string) ($_POST['description'] ?? ''));
        $priceRaw = trim((string) ($_POST['price'] ?? ''));
        $imagePath = trim((string) ($_POST['image_path'] ?? ''));
        $available = isset($_POST['available']);
        $formLocation = $id > 0 ? '/admin/product/' . $id : '/admin/product/new';

        if ($this->products->findCategoryById($categoryId) === null) {
            Auth::flash('error', 'Выберите корректную категорию.');
            header('Location: ' . $formLocation);

            return;
        }

        $nameLength = mb_strlen($name, 'UTF-8');
        if ($nameLength < 2 || $nameLength > 150) {
            Auth::flash('error', 'Название должно быть от 2 до 150 символов.');
            header('Location: ' . $formLocation);

            return;
        }

        if (mb_strlen($description, 'UTF-8') > 2000) {
            Auth::flash('error', 'Описание должно быть не длиннее 2000 символов.');
            header('Location: ' . $formLocation);

            return;
        }

        if (!is_numeric($priceRaw) || (float) $priceRaw <= 0 || (float) $priceRaw > 100000) {
            Auth::flash('error', 'Цена должна быть числом больше 0 и не больше 100000.');
            header('Location: ' . $formLocation);

            return;
        }

        if (mb_strlen($imagePath, 'UTF-8') > 255) {
            Auth::flash('error', 'Путь к изображению слишком длинный.');
            header('Location: ' . $formLocation);

            return;
        }

        $existing = $id > 0 ? $this->products->findById($id) : null;
        if ($id > 0 && $existing === null) {
            (new ErrorController())->notFound();

            return;
        }

        $unavailableAt = null;
        if (!$available) {
            $unavailableAt = $existing['unavailable_at'] ?? gmdate('Y-m-d H:i:s');
        }

        $productData = [
            'category_id' => $categoryId,
            'name' => $name,
            'description' => $description,
            'price' => (float) $priceRaw,
            'image_path' => $imagePath,
            'unavailable_at' => $unavailableAt,
        ];

        try {
            if ($id > 0) {
                $this->products->update($id, $productData);
                Auth::flash('success', 'Блюдо обновлено.');
            } else {
                $this->products->create($productData);
                Auth::flash('success', 'Блюдо добавлено.');
            }
        } catch (Throwable $exception) {
            error_log('Product save: ' . $exception->getMessage());
            Auth::flash('error', 'Не удалось сохранить блюдо.');
        }

        header('Location: /admin');
    }

    public function toggleAvailability(string $id): void
    {
        Auth::requireAdmin();
        if (!Auth::verifyCsrf()) {
            Auth::flash('error', 'Сессия устарела. Повторите действие.');
            header('Location: /admin');

            return;
        }

        $product = $this->products->findById((int) $id);
        if ($product === null) {
            (new ErrorController())->notFound();

            return;
        }

        $this->products->setUnavailable((int) $id, $product['unavailable_at'] === null);
        Auth::flash('success', $product['unavailable_at'] === null ? 'Блюдо скрыто из меню.' : 'Блюдо снова доступно.');
        header('Location: /admin');
    }

    public function updateOrderStatus(string $id): void
    {
        Auth::requireAdmin();
        if (!Auth::verifyCsrf()) {
            Auth::flash('error', 'Сессия устарела. Повторите действие.');
            header('Location: /admin');

            return;
        }

        $status = (string) ($_POST['status'] ?? '');
        if (!in_array($status, OrderRepository::STATUSES, true) || $this->orders->findById((int) $id) === null) {
            Auth::flash('error', 'Некорректный статус или заказ не найден.');
            header('Location: /admin');

            return;
        }

        $this->orders->updateStatus((int) $id, $status);
        Auth::flash('success', 'Статус заказа обновлён.');
        header('Location: /admin');
    }

    public function updateBookingStatus(string $id): void
    {
        Auth::requireAdmin();
        if (!Auth::verifyCsrf()) {
            Auth::flash('error', 'Сессия устарела. Повторите действие.');
            header('Location: /admin');

            return;
        }

        $status = (string) ($_POST['status'] ?? '');
        if (!in_array($status, BookingRepository::STATUSES, true)) {
            Auth::flash('error', 'Некорректный статус бронирования.');
            header('Location: /admin');

            return;
        }

        $this->bookings->updateStatus((int) $id, $status);
        Auth::flash('success', 'Статус бронирования обновлён.');
        header('Location: /admin');
    }

    private function renderProductForm(?int $id): void
    {
        $product = null;
        if ($id !== null) {
            $product = $this->products->findById($id);
            if ($product === null) {
                (new ErrorController())->notFound();

                return;
            }
        }

        $data = Page::getData('admin_product');
        $data['title'] = $product === null ? 'Новое блюдо — Йокогама' : 'Редактирование блюда — Йокогама';
        $data['breadcrumbs'] = [
            Page::HOME_LINK,
            ['url' => '/admin', 'label' => 'Админка'],
            ['label' => $product === null ? 'Новое блюдо' : 'Редактирование блюда'],
        ];
        $data['product'] = $product;
        $data['categories'] = $this->products->categories();
        $data['cartCount'] = CartService::totalQuantity();
        View::render('admin_product', $data);
    }
}
