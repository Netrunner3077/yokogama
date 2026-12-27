<?php

use App\Core\Auth;

$user = Auth::user();
$isAdmin = Auth::isAdmin();
$count = (int) ($cartCount ?? 0);
$crumbs = $breadcrumbs ?? [];
?>
<nav id="mainNav">
    <a href="/#hd" class="nav-brand"><img src="/img/icons/torii-gate.svg" class="nav-icon" alt=""> Йокогама</a>

    <div class="nav-full">
        <a href="/#hd">Главная</a>
        <a href="/sashimi">Сашими</a>
        <a href="/sushi">Суши</a>
        <a href="/rolls">Роллы</a>
        <a href="/catalog">Каталог</a>
        <a href="/pricelist">Прайс-лист</a>
        <a href="/order">Заказ столика</a>
        <a href="/takeaway">Еда на вынос</a>
        <a href="/cart" class="nav-cart">
            <img src="/img/icons/empty-cart.svg" class="icon" alt=""> (<span class="cart-count" id="cart-count"><?= $count ?></span>)
        </a>
        <?php if ($user !== null): ?>
            <?php if ($isAdmin): ?>
                <a href="/admin">Админка</a>
            <?php endif; ?>
            <a href="/account">Кабинет</a>
            <form class="nav-logout-form" action="/auth/logout" method="post">
                <?= Auth::csrfField() ?>
                <button type="submit" class="nav-link-button">Выйти</button>
            </form>
        <?php else: ?>
            <a href="/auth">Вход</a>
        <?php endif; ?>
    </div>

    <div class="nav-dropdown">
        <button class="nav-toggle" id="navToggle" type="button" aria-label="Открыть меню">
            <span class="nav-icon">&equiv;</span>
            <span class="nav-close">&#65794;</span>
        </button>
        <div class="nav-menu" id="navMenu">
            <a href="/#hd" class="nav-link">Главная</a>
            <a href="/sashimi" class="nav-link">Сашими</a>
            <a href="/sushi" class="nav-link">Суши</a>
            <a href="/rolls" class="nav-link">Роллы</a>
            <a href="/catalog" class="nav-link">Каталог</a>
            <a href="/pricelist" class="nav-link">Прайс-лист</a>
            <a href="/order" class="nav-link">Заказ столика</a>
            <a href="/takeaway" class="nav-link">Еда на вынос</a>
            <a href="/cart" class="nav-link">Корзина (<span class="cart-count" id="cart-count-mobile"><?= $count ?></span>)</a>
            <?php if ($user !== null): ?>
                <?php if ($isAdmin): ?>
                    <a href="/admin" class="nav-link">Админка</a>
                <?php endif; ?>
                <a href="/account" class="nav-link">Кабинет</a>
                <form class="nav-logout-form nav-logout-mobile" action="/auth/logout" method="post">
                    <?= Auth::csrfField() ?>
                    <button type="submit" class="nav-link nav-link-button">Выйти</button>
                </form>
            <?php else: ?>
                <a href="/auth" class="nav-link">Вход</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<div class="nav-overlay" id="navOverlay"></div>

<?php if (empty($isHome)): ?>
    <header class="page-hero">
        <section class="container">
            <div class="pos1"><img src="/img/sushi.jpg" alt="Суши-бар Йокогама"></div>
            <div class="pos2">
                <h1>Йокогама</h1>
            </div>
            <div class="pos3">
                <h1>Суши-бар</h1>
            </div>
        </section>
    </header>
<?php endif; ?>

<?php if ($crumbs !== []): ?>
    <div class="breadcrumbs">
        <nav>
            <?php foreach ($crumbs as $crumb): ?>
                <?php if (!empty($crumb['url'])): ?>
                    <a href="<?= e($crumb['url']) ?>"><?= e($crumb['label']) ?></a>
                <?php else: ?>
                    <div><?= e($crumb['label']) ?></div>
                <?php endif; ?>
            <?php endforeach; ?>
        </nav>
    </div>
<?php endif; ?>
