<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Validator;
use App\Models\UserRepository;
use PDO;
use PDOException;
use Throwable;

final class AuthController extends Controller
{
    private UserRepository $users;

    public function __construct(PDO $pdo)
    {
        $this->users = new UserRepository($pdo);
    }

    public function index(): void
    {
        if (Auth::check()) {
            $this->redirect(Auth::isAdmin() ? '/admin' : '/account');
        }

        $this->render('auth', [
            'title' => 'Вход и регистрация — Йокогама',
            'description' => 'Вход в личный кабинет и регистрация в суши-баре Йокогама.',
            'breadcrumbs' => [
                ['label' => 'Главная', 'url' => '/#hd'],
                ['label' => 'Вход'],
            ],
            'isHome' => false,
        ]);
    }

    public function login(): void
    {
        if (!Auth::verifyCsrf()) {
            Auth::flash('error', 'Сессия устарела. Повторите вход.');
            $this->redirect('/auth#login');
        }

        $email = mb_strtolower(trim((string) ($_POST['email'] ?? '')), 'UTF-8');
        $password = (string) ($_POST['password'] ?? '');

        if ($email === '' || $password === '') {
            Auth::flash('error', 'Введите email и пароль.');
            $this->redirect('/auth#login');
        }

        try {
            $user = $this->users->findByEmail($email);
        } catch (Throwable $exception) {
            error_log('Login: ' . $exception->getMessage());
            Auth::flash('error', 'База данных временно недоступна.');
            $this->redirect('/auth#login');
        }

        if ($user === null || !password_verify($password, (string) $user['password_hash'])) {
            Auth::flash('error', 'Неверный email или пароль.');
            $this->redirect('/auth#login');
        }

        Auth::login($user);
        Auth::flash('success', 'Вы вошли в аккаунт.');
        $this->redirect(($user['role'] ?? '') === 'admin' ? '/admin' : '/account');
    }

    public function register(): void
    {
        if (!Auth::verifyCsrf()) {
            Auth::flash('error', 'Сессия устарела. Повторите регистрацию.');
            $this->redirect('/auth#register');
        }

        $name = trim((string) ($_POST['name'] ?? ''));
        $email = mb_strtolower(trim((string) ($_POST['email'] ?? '')), 'UTF-8');
        $phone = trim((string) ($_POST['phone'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');
        $passwordConfirm = (string) ($_POST['password_confirm'] ?? '');
        $agreed = isset($_POST['agree']);

        if (!$agreed) {
            Auth::flash('error', 'Подтвердите согласие с условиями использования.');
            $this->redirect('/auth#register');
        }
        if (!Validator::length($name, 2, 100)) {
            Auth::flash('error', 'Имя должно быть от 2 до 100 символов.');
            $this->redirect('/auth#register');
        }
        if (!Validator::email($email)) {
            Auth::flash('error', 'Введите корректный email.');
            $this->redirect('/auth#register');
        }
        if ($phone !== '' && !Validator::phone($phone)) {
            Auth::flash('error', 'Введите корректный телефон.');
            $this->redirect('/auth#register');
        }
        if (mb_strlen($password, 'UTF-8') < 8 || mb_strlen($password, 'UTF-8') > 72) {
            Auth::flash('error', 'Пароль должен быть от 8 до 72 символов.');
            $this->redirect('/auth#register');
        }
        if (!hash_equals($password, $passwordConfirm)) {
            Auth::flash('error', 'Пароли не совпадают.');
            $this->redirect('/auth#register');
        }

        try {
            if ($this->users->emailExists($email)) {
                Auth::flash('error', 'Этот email уже зарегистрирован.');
                $this->redirect('/auth#register');
            }

            $userId = $this->users->create($name, $email, $phone !== '' ? $phone : null, password_hash($password, PASSWORD_DEFAULT));
            $user = $this->users->findById($userId);
            if ($user === null) {
                throw new \RuntimeException('Не удалось прочитать созданного пользователя.');
            }

            Auth::login($user);
            Auth::flash('success', 'Аккаунт создан. Добро пожаловать!');
            $this->redirect('/account');
        } catch (PDOException $exception) {
            error_log('Register: ' . $exception->getMessage());
            Auth::flash('error', 'Не удалось создать аккаунт: email уже используется.');
            $this->redirect('/auth#register');
        } catch (Throwable $exception) {
            error_log('Register: ' . $exception->getMessage());
            Auth::flash('error', 'Не удалось создать аккаунт. Попробуйте позже.');
            $this->redirect('/auth#register');
        }
    }

    public function logout(): void
    {
        if (!Auth::verifyCsrf()) {
            Auth::flash('error', 'Не удалось завершить сеанс.');
            $this->redirect('/');
        }

        Auth::logout();
        Auth::flash('success', 'Вы вышли из аккаунта.');
        $this->redirect('/');
    }
}
