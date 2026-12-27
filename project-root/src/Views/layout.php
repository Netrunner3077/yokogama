<?php

use App\Core\Auth;
use App\Core\View;

$flashes = Auth::flashes();
$pageTitle = $title ?? 'Йокогама — суши-бар';
$pageDescription = $description ?? 'Суши-бар Йокогама. Сашими, суши, роллы, доставка и бронирование.';
$bodyClass = !empty($isHome) ? 'home-page' : 'inner-page';
?>
<!doctype html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?= e(Auth::csrfToken()) ?>">
    <meta name="description" content="<?= e($pageDescription) ?>">
    <meta name="keywords" content="суши-бар, Йокогама, сашими, суши, роллы, доставка">
    <meta name="author" content="Токарев Виктор">
    <title><?= e($pageTitle) ?></title>
    <link href="/css/style.css" rel="stylesheet" type="text/css">
</head>

<body class="<?= e($bodyClass) ?>">
    <?php View::partial('header', ['cartCount' => $cartCount ?? 0, 'breadcrumbs' => $breadcrumbs ?? [], 'isHome' => $isHome ?? false]); ?>
    <?php View::partial('flashes', ['flashes' => $flashes]); ?>
    <?= $content ?>
    <?php View::partial('footer'); ?>
    <script src="/js/main.js"></script>
</body>

</html>
