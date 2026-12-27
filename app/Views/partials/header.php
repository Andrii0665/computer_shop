<?php
$current = '/' . trim(substr(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), strlen($base)), '/');

$links = [
    '/'           => 'Home',
    '/catalog'    => 'Catalog',
    '/promotions' => 'Promotions',
    '/gallery'    => 'Gallery',
    '/contact'    => 'Contact',
];
?>
<header class="topbar">

    <a class="topbar-logo" href="<?= htmlspecialchars($base) ?>/" aria-label="KompSklep, home">Komp<span>Sklep</span></a>

    <nav class="topbar__nav" aria-label="Main">
        <?php foreach ($links as $path => $label): ?>
            <a class="nav-btn" href="<?= htmlspecialchars($base . $path) ?>"<?= $current === $path ? ' aria-current="page"' : '' ?>><?= $label ?></a>
        <?php endforeach; ?>
    </nav>

    <?php if (Auth::isAdmin()): ?>
        <a class="nav-btn" href="<?= htmlspecialchars($base) ?>/admin">Admin</a>
    <?php endif; ?>

    <div class="topbar__tools">

        <form class="header-search" role="search" method="get" action="<?= htmlspecialchars($base) ?>/catalog">
            <label class="visually-hidden" for="header-search">Search products</label>
            <input id="header-search" type="search" name="name" maxlength="100" placeholder="Search...">
            <button class="icon-btn" type="submit" aria-label="Search">
                <svg viewBox="0 0 24 24" width="16" height="16" aria-hidden="true">
                    <circle cx="10" cy="10" r="6" fill="none" stroke="currentColor" stroke-width="2"/>
                    <path d="M15 15l5 5" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                </svg>
            </button>
        </form>

        <a class="square-btn" href="<?= htmlspecialchars($base) ?>/cart">Cart (<?= Cart::count() ?>)</a>

        <?php if (Auth::check()): ?>

            <a class="square-btn" href="<?= htmlspecialchars($base) ?>/orders">Orders</a>

            <span class="avatar" title="<?= htmlspecialchars(Auth::user()['username']) ?>"><?= htmlspecialchars(mb_strtoupper(mb_substr(Auth::user()['username'], 0, 1))) ?></span>

            <form method="post" action="<?= htmlspecialchars($base) ?>/logout">
                <?= Csrf::field() ?>
                <button class="square-btn" type="submit">Logout</button>
            </form>

        <?php else: ?>

            <a class="square-btn" href="<?= htmlspecialchars($base) ?>/login" aria-label="Login">Login</a>
            <a class="square-btn" href="<?= htmlspecialchars($base) ?>/register">Register</a>

        <?php endif; ?>

    </div>
</header>