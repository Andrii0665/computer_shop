<h1>Orders</h1>

<form method="get" action="<?= htmlspecialchars($base) ?>/admin/orders">
    <label for="status">Status</label>
    <select id="status" name="status">
        <option value="">All statuses</option>
        <?php foreach (Order::STATUSES as $value => $label): ?>
            <option value="<?= $value ?>" <?= $status === $value ? 'selected' : '' ?>><?= $label ?></option>
        <?php endforeach; ?>
    </select>

    <button type="submit">Filter</button>
</form>

<?php if (empty($orders)): ?>
    <p class="order-heading">No orders found.</p>
<?php else: ?>
    <div class="admin-table-wrap order-heading">
        <table>
            <tr><th>Order</th><th>Date</th><th>Customer</th><th>Email</th><th>Total</th><th>Status</th><th></th></tr>

            <?php foreach ($orders as $o): ?>
                <tr>
                    <td>#<?= (int) $o['id'] ?></td>
                    <td><?= htmlspecialchars($o['created_at']) ?></td>
                    <td><?= htmlspecialchars($o['customer_name']) ?></td>
                    <td><?= htmlspecialchars($o['email']) ?></td>
                    <td><?= Html::price((float) $o['total']) ?></td>
                    <td><?= Order::STATUSES[$o['status']] ?></td>
                    <td><a class="text-link" href="<?= htmlspecialchars($base) ?>/admin/orders/view?id=<?= (int) $o['id'] ?>">Open</a></td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>
<?php endif; ?>
