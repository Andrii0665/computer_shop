<header class="admin-header">
    <nav aria-label="Admin">
        <ul>
            <li><a href="<?= htmlspecialchars($base) ?>/admin">Dashboard</a></li>
            <li><a href="<?= htmlspecialchars($base) ?>/admin/products">Products</a></li>
            <li><a href="<?= htmlspecialchars($base) ?>/admin/orders">Orders</a></li>
            <li><a href="<?= htmlspecialchars($base) ?>/admin/categories">Categories</a></li>
            <li><a href="<?= htmlspecialchars($base) ?>/admin/manufacturers">Manufacturers</a></li>
            <li><a href="<?= htmlspecialchars($base) ?>/admin/messages">Messages</a></li>
            <li><a href="<?= htmlspecialchars($base) ?>/admin/users">Users</a></li>
            <li><a href="<?= htmlspecialchars($base) ?>/">View site</a></li>
            <li>
                <form method="post" action="<?= htmlspecialchars($base) ?>/admin/logout">
                    <?= Csrf::field() ?>
                    <button type="submit">Logout</button>
                </form>
            </li>
        </ul>
    </nav>
</header>