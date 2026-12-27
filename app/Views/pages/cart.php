<h1>Cart</h1>

<?php if (empty($lines)): ?>

    <p>Your cart is empty. <a href="<?= htmlspecialchars($base) ?>/catalog">Go to catalog</a></p>

<?php else: ?>

    <?php // Отдельная форма для кнопок Remove: вложенные формы в HTML запрещены ?>
    <form id="cart-remove" method="post" action="<?= htmlspecialchars($base) ?>/cart/remove" hidden>
        <?= Csrf::field() ?>
    </form>

    <form class="cart-form" id="cart" method="post" action="<?= htmlspecialchars($base) ?>/cart/update">
        <?= Csrf::field() ?>

        <table>
            <tr><th>Product</th><th>Price</th><th>Quantity</th><th>Total</th><th></th></tr>

            <?php foreach ($lines as $line): ?>
                <tr data-price="<?= htmlspecialchars(number_format($line['price'], 2, '.', '')) ?>">
                    <td>
                        <a class="text-link" href="<?= htmlspecialchars($base) ?>/product?id=<?= $line['id'] ?>"><?= htmlspecialchars($line['name']) ?></a>
                    </td>
                    <td>
                        <?php if ($line['old_price'] !== null): ?>
                            <span class="product-price__old"><?= Html::price($line['old_price']) ?></span>
                        <?php endif; ?>
                        <?= Html::price($line['price']) ?>
                    </td>
                    <td>
                        <input class="quantity-input" type="number" name="quantity[<?= $line['id'] ?>]"
                               min="0" max="<?= $line['stock'] ?>" step="1" required
                               value="<?= $line['quantity'] ?>"
                               aria-label="Quantity of <?= htmlspecialchars($line['name']) ?>">
                        <?php if (!$line['available']): ?>
                            <span class="error">Only <?= $line['stock'] ?> in stock</span>
                        <?php endif; ?>
                    </td>
                    <td data-line-total><?= Html::price($line['total']) ?></td>
                    <td>
                        <button type="submit" form="cart-remove" name="id" value="<?= $line['id'] ?>">Remove</button>
                    </td>
                </tr>
            <?php endforeach; ?>

            <tr>
                <th colspan="3">Order total</th>
                <th colspan="2" data-cart-total><?= Html::price($total) ?></th>
            </tr>
        </table>

        <div class="cart-actions">
            <button type="submit">Update cart</button>
            <button type="submit" name="next" value="checkout">Checkout</button>
        </div>
    </form>

    <script src="<?= htmlspecialchars($base) ?>/js/cart.js" defer></script>

<?php endif; ?>
