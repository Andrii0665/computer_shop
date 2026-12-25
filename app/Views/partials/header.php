<header>
    <nav>
        <ul>
            <li><a href="<?= htmlspecialchars($base) ?>/">Home</a></li>
            <li><a href="<?= htmlspecialchars($base) ?>/catalog">Catalog</a></li>
            <li><a href="<?= htmlspecialchars($base) ?>/promotions">Promotions</a></li>
            <li><a href="<?= htmlspecialchars($base) ?>/gallery">Gallery</a></li>
            <li><a href="<?= htmlspecialchars($base) ?>/contact">Contact</a></li>
            
            <input type="text" id="search" name="search" placeholder="Search...">
            <label for="search">(*)</label>

            <?php if (Auth::check()): ?>
                <li>Hello, <?= htmlspecialchars(Auth::user()['username']) ?></li>
                <li>
                    <form method="post" action="<?= htmlspecialchars($base) ?>/logout">
                        <?= Csrf::field() ?>
                        <button type="submit">Logout</button>
                    </form>
                </li>
                <li>
                    <a href="<?= htmlspecialchars($base) ?>/products/create">
                        Add product
                    </a>
                </li>
            <?php else: ?>
                <li><a href="<?= htmlspecialchars($base) ?>/login">Login</a></li>
                <li><a href="<?= htmlspecialchars($base) ?>/register">Register</a></li>
            <?php endif; ?>
            <?php if (Auth::isAdmin()): ?>
                <li><a href="<?= htmlspecialchars($base) ?>/admin/login">Admin</a></li>
            <?php endif; ?>
        </ul>
    </nav>
</header>