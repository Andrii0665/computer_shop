<table>
    <tr><th>Product</th><th>Price</th><th>Quantity</th><th>Total</th></tr>

    <?php foreach ($items as $item): ?>
        <tr>
            <td><?= htmlspecialchars($item['product_name']) ?></td>
            <td><?= Html::price((float) $item['unit_price']) ?></td>
            <td><?= (int) $item['quantity'] ?></td>
            <td><?= Html::price((float) $item['total']) ?></td>
        </tr>
    <?php endforeach; ?>

    <tr>
        <th colspan="3">Order total</th>
        <th><?= Html::price((float) $order['total']) ?></th>
    </tr>
</table>

<h2 class="order-heading">Delivery</h2>

<p>
    <?= htmlspecialchars($order['customer_name']) ?><br>
    <?= htmlspecialchars($order['address']) ?><br>
    <?= htmlspecialchars($order['postal_code'] . ' ' . $order['city']) ?><br>
    <?= htmlspecialchars($order['phone']) ?><br>
    <?= htmlspecialchars($order['email']) ?>
</p>

<?php if ($order['comment'] !== null): ?>
    <p>Comment: <?= nl2br(htmlspecialchars($order['comment'])) ?></p>
<?php endif; ?>
