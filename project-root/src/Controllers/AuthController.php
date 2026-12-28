<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\View;
use App\Models\CartService;
use App\Models\Page;
use App\Models\UserRepository;
use PDO;
use PDOException;
use Throwable;

final class AuthController
{
    private UserRepository $users;

    public function __construct(PDO $pdo)
    {
        $this->users = new UserRepository($pdo);
    }

    public function index(): void
    {
        if (Auth::check()) {
            header('Location: ' . (Auth::isAdmin() ? '/admin' : '/account'));

            return;
        }

        $data = Page::getData('auth');
        $data['cartCount'] = CartService::totalQuantity();
        View::render('auth', $data);
    }

    public function login(): void
    {
        if (!Auth::verifyCsrf()) {
            Auth::flash('error', 'Сессия устарела. Повторите вход.');
            header('Location: /auth#login');

            return;
        }

        $email = mb_strtolower(trim((string) ($_POST['email'] ?? '')), 'UTF-8');
        $password = (string) ($_POST['password'] ?? '');

        if ($email === '' || $password === '') {
            Auth::flash('error', 'Введите email и пароль.');
            header('Location: /auth#login');

            return;
        }

        try {
            $user = $this->users->findByEmail($email);
        } catch (Throwable $exception) {
            error_log('Login: ' . $exception->getMessage());
            Auth::flash('error', 'База данных временно недоступна.');
            header('Location: /auth#login');

            return;
        }

        if ($user === null || !password_verify($password, (string) $user['password_hash'])) {
            Auth::flash('error', 'Неверный email или пароль.');
            header('Location: /auth#login');

            return;
        }

        Auth::login($user);
        Auth::flash('success', 'Вы вошли в аккаунт.');
        header('Location: ' . (($user['role'] ?? '') === 'admin' ? '/admin' : '/account'));
    }

    public function register(): void
    {
        if (!Auth::verifyCsrf()) {
            Auth::flash('error', 'Сессия устарела. Повторите регистрацию.');
            header('Location: /auth#register');

            return;
        }

        $name = trim((string) ($_POST['name'] ?? ''));
        $email = mb_strtolower(trim((string) ($_POST['email'] ?? '')), 'UTF-8');
        $phone = trim((string) ($_POST['phone'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');
        $passwordConfirm = (string) ($_POST['password_confirm'] ?? '');
        $agreed = isset($_POST['agree']);

        if (!$agreed) {
            Auth::flash('error', 'Подтвердите согласие с условиями использования.');
            header('Location: /auth#register');

            return;
        }

        $error = $this->validateRegistration($name, $email, $phone, $password, $passwordConfirm);
        if ($error !== null) {
            Auth::flash('error', $error);
            header('Location: /auth#register');

            return;
        }

        try {
            if ($this->users->emailExists($email)) {
                Auth::flash('error', 'Этот email уже зарегистрирован.');
                header('Location: /auth#register');

                return;
            }

            $userId = $this->users->create($name, $email, $phone !== '' ? $phone : null, password_hash($password, PASSWORD_DEFAULT));
            $user = $this->users->findById($userId);
            if ($user === null) {
                throw new \RuntimeException('Не удалось прочитать созданного пользователя.');
            }

            Auth::login($user);
            Auth::flash('success', 'Аккаунт создан. Добро пожаловать!');
            header('Location: /account');
        } catch (PDOException $exception) {
            error_log('Register: ' . $exception->getMessage());
            Auth::flash('error', 'Не удалось создать аккаунт: email уже используется.');
            header('Location: /auth#register');
        } catch (Throwable $exception) {
            error_log('Register: ' . $exception->getMessage());
            Auth::flash('error', 'Не удалось создать аккаунт. Попробуйте позже.');
            header('Location: /auth#register');
        }
    }

    public function logout(): void
    {
        if (!Auth::verifyCsrf()) {
            Auth::flash('error', 'Не удалось завершить сеанс.');
            header('Location: /');

            return;
        }

        Auth::logout();
        Auth::flash('success', 'Вы вышли из аккаунта.');
        header('Location: /');
    }

    private function validateRegistration(string $name, string $email, string $phone, string $password, string $passwordConfirm): ?string
    {
        $nameLength = mb_strlen($name, 'UTF-8');
        if ($nameLength < 2 || $nameLength > 100) {
            return 'Имя должно быть от 2 до 100 символов.';
        }

        if (filter_var($email, FILTER_VALIDATE_EMAIL) === false || mb_strlen($email, 'UTF-8') > 150) {
            return 'Введите корректный email.';
        }

        if ($phone !== '') {
            $digits = preg_replace('~\D~', '', $phone) ?? '';
            if (strlen($digits) < 10 || strlen($digits) > 15 || preg_match('~\A\+?[\d\s\-\(\)]{10,25}\z~u', $phone) !== 1) {
                return 'Введите корректный телефон.';
            }
        }

        $passwordLength = mb_strlen($password, 'UTF-8');
        if ($passwordLength < 8 || $passwordLength > 72) {
            return 'Пароль должен быть от 8 до 72 символов.';
        }

        if (!hash_equals($password, $passwordConfirm)) {
            return 'Пароли не совпадают.';
        }

        return null;
    }
}
