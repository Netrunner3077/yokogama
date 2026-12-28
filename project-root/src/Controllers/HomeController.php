<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;

final class HomeController extends Controller
{
    public function index(): void
    {
        $this->render('home', [
            'title' => 'Главная — Йокогама',
            'description' => 'Суши-бар Йокогама: сашими, суши, роллы, бронирование столиков и доставка.',
            'isHome' => true,
        ]);
    }
}
