<h1>Order #<?= (int) $order['id'] ?></h1>

<p>
    Placed: <?= htmlspecialchars($order['created_at']) ?><br>
    Status: <strong><?= Order::STATUSES[$order['status']] ?></strong>
</p>

<?php require __DIR__ . '/../partials/order_details.php'; ?>

<p><a href="<?= htmlspecialchars($base) ?>/orders">My orders</a></p>
