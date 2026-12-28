<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Validator;
use App\Models\Booking;
use App\Models\Order;
use App\Models\Product;
use App\Models\UserRepository;
use PDO;
use Throwable;

final class AdminController extends Controller
{
    private Product $products;

    private Order $orders;

    private Booking $bookings;

    private UserRepository $users;

    public function __construct(PDO $pdo)
    {
        $this->products = new Product($pdo);
        $this->orders = new Order($pdo);
        $this->bookings = new Booking($pdo);
        $this->users = new UserRepository($pdo);
    }

    public function index(): void
    {
        Auth::requireAdmin();

        $this->render('admin', [
            'title' => 'Админка — Йокогама',
            'description' => 'Панель администратора суши-бара Йокогама.',
            'breadcrumbs' => [
                ['label' => 'Главная', 'url' => '/#hd'],
                ['label' => 'Админка'],
            ],
            'isHome' => false,
            'stats' => [
                'products' => count($this->products->all()),
                'orders' => $this->orders->count(),
                'bookings' => $this->bookings->count(),
                'users' => $this->users->count(),
            ],
            'products' => $this->products->all(),
            'orders' => $this->orders->all(),
            'bookings' => $this->bookings->all(),
            'orderStatuses' => Order::STATUSES,
            'bookingStatuses' => Booking::STATUSES,
        ]);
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
            $this->redirect('/admin');
        }

        $id = (int) ($_POST['id'] ?? 0);
        $categoryId = (int) ($_POST['category_id'] ?? 0);
        $name = trim((string) ($_POST['name'] ?? ''));
        $description = trim((string) ($_POST['description'] ?? ''));
        $priceRaw = trim((string) ($_POST['price'] ?? ''));
        $imagePath = trim((string) ($_POST['image_path'] ?? ''));
        $available = isset($_POST['available']);

        if ($this->products->findCategoryById($categoryId) === null) {
            Auth::flash('error', 'Выберите корректную категорию.');
            $this->redirect($id > 0 ? '/admin/product/' . $id : '/admin/product/new');
        }
        if (!Validator::length($name, 2, 150)) {
            Auth::flash('error', 'Название должно быть от 2 до 150 символов.');
            $this->redirect($id > 0 ? '/admin/product/' . $id : '/admin/product/new');
        }
        if (mb_strlen($description, 'UTF-8') > 2000) {
            Auth::flash('error', 'Описание должно быть не длиннее 2000 символов.');
            $this->redirect($id > 0 ? '/admin/product/' . $id : '/admin/product/new');
        }
        if (!is_numeric($priceRaw) || (float) $priceRaw <= 0 || (float) $priceRaw > 100000) {
            Auth::flash('error', 'Цена должна быть числом больше 0 и не больше 100000.');
            $this->redirect($id > 0 ? '/admin/product/' . $id : '/admin/product/new');
        }
        if (mb_strlen($imagePath, 'UTF-8') > 255) {
            Auth::flash('error', 'Путь к изображению слишком длинный.');
            $this->redirect($id > 0 ? '/admin/product/' . $id : '/admin/product/new');
        }

        $existing = $id > 0 ? $this->products->find($id) : null;
        if ($id > 0 && $existing === null) {
            (new ErrorController())->notFound();

            return;
        }

        $unavailableAt = null;
        if (!$available) {
            $unavailableAt = $existing['unavailable_at'] ?? gmdate('Y-m-d H:i:s');
        }

        $data = [
            'category_id' => $categoryId,
            'name' => $name,
            'description' => $description,
            'price' => (float) $priceRaw,
            'image_path' => $imagePath,
            'unavailable_at' => $unavailableAt,
        ];

        try {
            if ($id > 0) {
                $this->products->update($id, $data);
                Auth::flash('success', 'Блюдо обновлено.');
            } else {
                $this->products->create($data);
                Auth::flash('success', 'Блюдо добавлено.');
            }
        } catch (Throwable $exception) {
            error_log('Product save: ' . $exception->getMessage());
            Auth::flash('error', 'Не удалось сохранить блюдо.');
        }

        $this->redirect('/admin');
    }

    public function toggleAvailability(string $id): void
    {
        Auth::requireAdmin();
        if (!Auth::verifyCsrf()) {
            Auth::flash('error', 'Сессия устарела. Повторите действие.');
            $this->redirect('/admin');
        }

        $product = $this->products->find((int) $id);
        if ($product === null) {
            (new ErrorController())->notFound();

            return;
        }

        $this->products->setUnavailable((int) $id, $product['unavailable_at'] === null);
        Auth::flash('success', $product['unavailable_at'] === null ? 'Блюдо скрыто из меню.' : 'Блюдо снова доступно.');
        $this->redirect('/admin');
    }

    public function updateOrderStatus(string $id): void
    {
        Auth::requireAdmin();
        if (!Auth::verifyCsrf()) {
            Auth::flash('error', 'Сессия устарела. Повторите действие.');
            $this->redirect('/admin');
        }

        $status = (string) ($_POST['status'] ?? '');
        if (!in_array($status, Order::STATUSES, true) || $this->orders->find((int) $id) === null) {
            Auth::flash('error', 'Некорректный статус или заказ не найден.');
            $this->redirect('/admin');
        }

        $this->orders->updateStatus((int) $id, $status);
        Auth::flash('success', 'Статус заказа обновлён.');
        $this->redirect('/admin');
    }

    public function updateBookingStatus(string $id): void
    {
        Auth::requireAdmin();
        if (!Auth::verifyCsrf()) {
            Auth::flash('error', 'Сессия устарела. Повторите действие.');
            $this->redirect('/admin');
        }

        $status = (string) ($_POST['status'] ?? '');
        if (!in_array($status, Booking::STATUSES, true)) {
            Auth::flash('error', 'Некорректный статус бронирования.');
            $this->redirect('/admin');
        }

        $this->bookings->updateStatus((int) $id, $status);
        Auth::flash('success', 'Статус бронирования обновлён.');
        $this->redirect('/admin');
    }

    private function renderProductForm(?int $id): void
    {
        $product = null;
        if ($id !== null) {
            $product = $this->products->find($id);
            if ($product === null) {
                (new ErrorController())->notFound();

                return;
            }
        }

        $this->render('admin_product', [
            'title' => $product === null ? 'Новое блюдо — Йокогама' : 'Редактирование блюда — Йокогама',
            'description' => 'Управление меню суши-бара Йокогама.',
            'breadcrumbs' => [
                ['label' => 'Главная', 'url' => '/#hd'],
                ['label' => 'Админка', 'url' => '/admin'],
                ['label' => $product === null ? 'Новое блюдо' : 'Редактирование блюда'],
            ],
            'isHome' => false,
            'product' => $product,
            'categories' => $this->products->categories(),
        ]);
    }
}
