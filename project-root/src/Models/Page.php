<?php

declare(strict_types=1);

namespace App\Models;

use InvalidArgumentException;

final class Page
{
    public const HOME_LINK = ['url' => '/', 'label' => 'Главная'];

    private const FOOTER_LINKS = [
        ['url' => '/', 'label' => 'Главная'],
        ['url' => '/catalog', 'label' => 'Каталог'],
        ['url' => '/pricelist', 'label' => 'Прайс-лист'],
        ['url' => '/order', 'label' => 'Заказ столика'],
        ['url' => '/takeaway', 'label' => 'Еда на вынос'],
    ];

    private const PAGES = [
        'home' => [
            'title' => 'Главная — Йокогама',
            'description' => 'Суши-бар Йокогама: сашими, суши, роллы, бронирование столиков и доставка.',
            'footerLinks' => self::FOOTER_LINKS,
            'isHome' => true,
            'bodyClass' => 'home-page',
        ],

        'catalog' => [
            'title' => 'Каталог — Йокогама',
            'description' => 'Каталог блюд суши-бара Йокогама: сашими, суши, роллы.',
            'breadcrumbs' => [self::HOME_LINK, ['label' => 'Каталог']],
            'footerLinks' => self::FOOTER_LINKS,
        ],

        'category' => [
            'title' => 'Категория — Йокогама',
            'description' => 'Категория блюд суши-бара Йокогама.',
            'breadcrumbs' => [
                self::HOME_LINK,
                ['url' => '/catalog', 'label' => 'Каталог'],
                ['label' => 'Категория'],
            ],
            'footerLinks' => self::FOOTER_LINKS,
        ],

        'pricelist' => [
            'title' => 'Прайс-лист — Йокогама',
            'description' => 'Прайс-лист суши-бара Йокогама.',
            'breadcrumbs' => [self::HOME_LINK, ['label' => 'Прайс-лист']],
            'footerLinks' => self::FOOTER_LINKS,
        ],

        'order' => [
            'title' => 'Заказ столика — Йокогама',
            'description' => 'Бронирование столика в суши-баре Йокогама.',
            'breadcrumbs' => [self::HOME_LINK, ['label' => 'Заказ столика']],
            'footerLinks' => self::FOOTER_LINKS,
        ],

        'takeaway' => [
            'title' => 'Заказ еды на вынос — Йокогама',
            'description' => 'Оформление заказа на вынос из суши-бара Йокогама.',
            'breadcrumbs' => [self::HOME_LINK, ['label' => 'Еда на вынос']],
            'footerLinks' => self::FOOTER_LINKS,
        ],

        'chat' => [
            'title' => 'Чат-бот поддержки — Йокогама',
            'description' => 'Чат-бот поддержки суши-бара Йокогама.',
            'footerLinks' => self::FOOTER_LINKS,
            'bodyClass' => 'chat-page',
            'bare' => true,
            'scripts' => ['/js/chat.js'],
        ],

        'cart' => [
            'title' => 'Корзина — Йокогама',
            'description' => 'Корзина покупателя суши-бара Йокогама.',
            'breadcrumbs' => [self::HOME_LINK, ['label' => 'Корзина']],
            'footerLinks' => self::FOOTER_LINKS,
        ],

        'auth' => [
            'title' => 'Вход и регистрация — Йокогама',
            'description' => 'Вход в личный кабинет и регистрация в суши-баре Йокогама.',
            'breadcrumbs' => [self::HOME_LINK, ['label' => 'Вход']],
            'footerLinks' => self::FOOTER_LINKS,
        ],

        'account' => [
            'title' => 'Личный кабинет — Йокогама',
            'description' => 'Личный кабинет покупателя суши-бара Йокогама.',
            'breadcrumbs' => [self::HOME_LINK, ['label' => 'Личный кабинет']],
            'footerLinks' => self::FOOTER_LINKS,
        ],

        'admin' => [
            'title' => 'Админка — Йокогама',
            'description' => 'Панель администратора суши-бара Йокогама.',
            'breadcrumbs' => [self::HOME_LINK, ['label' => 'Админка']],
            'footerLinks' => self::FOOTER_LINKS,
        ],

        'admin_product' => [
            'title' => 'Блюдо — Йокогама',
            'description' => 'Управление меню суши-бара Йокогама.',
            'breadcrumbs' => [
                self::HOME_LINK,
                ['url' => '/admin', 'label' => 'Админка'],
                ['label' => 'Блюдо'],
            ],
            'footerLinks' => self::FOOTER_LINKS,
        ],

        'payment' => [
            'title' => 'Оплата заказа — Йокогама',
            'description' => 'Онлайн-оплата заказа суши-бара Йокогама.',
            'breadcrumbs' => [self::HOME_LINK, ['label' => 'Оплата заказа']],
            'footerLinks' => self::FOOTER_LINKS,
        ],

        '404' => [
            'title' => 'Страница не найдена — Йокогама',
            'description' => 'Запрошенная страница не найдена.',
            'footerLinks' => self::FOOTER_LINKS,
        ],

        '500' => [
            'title' => 'Ошибка сервера — Йокогама',
            'description' => 'Внутренняя ошибка сервера.',
            'footerLinks' => self::FOOTER_LINKS,
        ],
    ];

    public static function getData(string $key): array
    {
        return self::PAGES[$key] ?? throw new InvalidArgumentException('Неизвестная страница: ' . $key);
    }
}
