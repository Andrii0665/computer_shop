<h1>My orders</h1>

<?php if (empty($orders)): ?>
    <p>You have no orders yet.</p>
<?php else: ?>
    <table>
        <tr><th>Order</th><th>Date</th><th>Status</th><th>Total</th></tr>

        <?php foreach ($orders as $o): ?>
            <tr>
                <td><a class="text-link" href="<?= htmlspecialchars($base) ?>/order?id=<?= (int) $o['id'] ?>">#<?= (int) $o['id'] ?></a></td>
                <td><?= htmlspecialchars($o['created_at']) ?></td>
                <td><?= Order::STATUSES[$o['status']] ?></td>
                <td><?= Html::price((float) $o['total']) ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>
