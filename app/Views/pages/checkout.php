<?php
$fields = [
    'customer_name' => ['Full name', 'text', 'name'],
    'email'         => ['Email', 'email', 'email'],
    'phone'         => ['Phone', 'tel', 'tel'],
    'address'       => ['Street and number', 'text', 'street-address'],
    'postal_code'   => ['Postal code (00-000)', 'text', 'postal-code'],
    'city'          => ['City', 'text', 'address-level2'],
];
?>
<h1>Checkout</h1>

<?php foreach (['csrf', 'order'] as $key): ?>
    <?php if (isset($errors[$key])): ?>
        <p class="error"><?= htmlspecialchars($errors[$key]) ?></p>
    <?php endif; ?>
<?php endforeach; ?>

<table>
    <tr><th>Product</th><th>Price</th><th>Quantity</th><th>Total</th></tr>

    <?php foreach ($lines as $line): ?>
        <tr>
            <td><?= htmlspecialchars($line['name']) ?></td>
            <td><?= Html::price($line['price']) ?></td>
            <td><?= $line['quantity'] ?></td>
            <td><?= Html::price($line['total']) ?></td>
        </tr>
    <?php endforeach; ?>

    <tr>
        <th colspan="3">Order total</th>
        <th><?= Html::price($total) ?></th>
    </tr>
</table>

<p class="order-heading"><a href="<?= htmlspecialchars($base) ?>/cart">Change cart</a></p>

<form method="post" action="<?= htmlspecialchars($base) ?>/checkout">
    <?= Csrf::field() ?>
    <input type="hidden" name="expected_total" value="<?= number_format($total, 2, '.', '') ?>">

    <?php foreach ($fields as $name => [$label, $type, $autocomplete]): ?>
        <label for="<?= $name ?>"><?= $label ?></label>
        <input id="<?= $name ?>" type="<?= $type ?>" name="<?= $name ?>" autocomplete="<?= $autocomplete ?>"
               value="<?= htmlspecialchars($old[$name] ?? '') ?>" required>
        <?php if (isset($errors[$name])): ?>
            <span class="error"><?= htmlspecialchars($errors[$name]) ?></span>
        <?php endif; ?>
    <?php endforeach; ?>

    <label for="comment">Comment (optional)</label>
    <textarea id="comment" name="comment" rows="3" maxlength="500"><?= htmlspecialchars($old['comment'] ?? '') ?></textarea>
    <?php if (isset($errors['comment'])): ?>
        <span class="error"><?= htmlspecialchars($errors['comment']) ?></span>
    <?php endif; ?>

    <p class="order-heading">Educational project: no real payment is taken.</p>

    <button type="submit">Place order</button>
</form>
