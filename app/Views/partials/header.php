<header>
    <nav>
        <ul>
            <li><a href="<?= htmlspecialchars($base) ?>/">Home</a></li>
            <li><a href="<?= htmlspecialchars($base) ?>/catalog">Catalog</a></li>
            <li><a href="<?= htmlspecialchars($base) ?>/promotions">Promotions</a></li>
            <li><a href="<?= htmlspecialchars($base) ?>/gallery">Gallery</a></li>
            <li><a href="<?= htmlspecialchars($base) ?>/contact">Contact</a></li>

            <?php if (Auth::check()): ?>
                <li>Hello, <?= htmlspecialchars(Auth::user()['username']) ?></li>
                <li>
                    <form method="post" action="<?= htmlspecialchars($base) ?>/logout">
                        <?= Csrf::field() ?>
                        <button type="submit">Logout</button>
                    </form>
                </li>
            <?php else: ?>
                <li><a href="<?= htmlspecialchars($base) ?>/login">Login</a></li>
                <li><a href="<?= htmlspecialchars($base) ?>/register">Register</a></li>
            <?php endif; ?>

            <?php if (Auth::isAdmin()): ?>
                <li><a href="<?= htmlspecialchars($base) ?>/admin">Admin</a></li>
            <?php endif; ?>
        </ul>
    </nav>
</header>