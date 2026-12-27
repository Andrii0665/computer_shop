<h1>Order #<?= (int) $order['id'] ?></h1>

<p>
    Placed: <?= htmlspecialchars($order['created_at']) ?><br>
    Status: <strong><?= Order::STATUSES[$order['status']] ?></strong>
</p>

<?php if ($order['status'] === 'cancelled'): ?>
    <p>The order is cancelled, its products are back in stock.</p>
<?php else: ?>
    <form method="post" action="<?= htmlspecialchars($base) ?>/admin/orders/status">
        <?= Csrf::field() ?>
        <input type="hidden" name="id" value="<?= (int) $order['id'] ?>">

        <label for="status">Change status</label>
        <select id="status" name="status">
            <?php foreach (Order::STATUSES as $value => $label): ?>
                <option value="<?= $value ?>" <?= $order['status'] === $value ? 'selected' : '' ?>><?= $label ?></option>
            <?php endforeach; ?>
        </select>
        <small>Cancelling returns the products to stock and cannot be undone.</small>

        <button type="submit">Save</button>
    </form>
<?php endif; ?>

<h2 class="order-heading">Products</h2>

<?php require __DIR__ . '/../../partials/order_details.php'; ?>

<p><a href="<?= htmlspecialchars($base) ?>/admin/orders">Back to orders</a></p>
