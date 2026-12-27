
<?php

$hasDiscount = (int) $product['discount_percent'] > 0;

$image = trim((string) ($product['image'] ?? ''));

$imageUrl = (
    $image !== '' &&
    !str_ends_with($image, '/')
)
    ? $base . '/' . ltrim($image, '/')
    : null;

?>

<article class="product-detail">

    <div class="product-detail__image">

        <?php if ($imageUrl): ?>

            <img
                src="<?= htmlspecialchars($imageUrl) ?>"
                alt="<?= htmlspecialchars($product['name']) ?>"
                decoding="sync"
            >

        <?php else: ?>

            <span class="product-card__no-image">
                No image
            </span>

        <?php endif; ?>

    </div>

    <div>

        <h1><?= htmlspecialchars($product['name']) ?></h1>

        <p>
            Category:
            <?= htmlspecialchars($product['category']) ?>
        </p>

        <p>
            Manufacturer:
            <?= htmlspecialchars($product['manufacturer']) ?>
        </p>

        <p>
            In stock:
            <?= (int) $product['stock'] ?>
        </p>

        <div class="product-price product-price--detail">

            <?php if ($hasDiscount): ?>

                <span class="discount-badge">
                    -<?= (int) $product['discount_percent'] ?>%
                </span>

                <span class="product-price__old">
                    <?= number_format((float) $product['price'], 2) ?> zł
                </span>

                <strong class="product-price__sale">
                    <?= number_format((float) $product['sale_price'], 2) ?> zł
                </strong>

            <?php else: ?>

                <strong>
                    <?= number_format((float) $product['price'], 2) ?> zł
                </strong>

            <?php endif; ?>

        </div>

        <p>
            <?= nl2br(htmlspecialchars((string) $product['description'])) ?>
        </p>

        <?php if ((int) $product['stock'] > 0): ?>
            <form class="add-to-cart" method="post" action="<?= htmlspecialchars($base) ?>/cart/add">
                <?= Csrf::field() ?>
                <input type="hidden" name="id" value="<?= (int) $product['id'] ?>">

                <label for="quantity">Quantity</label>
                <input class="quantity-input" id="quantity" type="number" name="quantity"
                       min="1" max="<?= (int) $product['stock'] ?>" step="1" value="1" required>

                <button type="submit">Add to cart</button>
            </form>
        <?php else: ?>
            <p>
                <button type="button" disabled>Add to cart</button>
                <strong class="out-of-stock">Out of stock</strong>
            </p>
        <?php endif; ?>

        <a class="text-link" href="<?= htmlspecialchars($base) ?>/catalog">
            Back to catalog
        </a>

    </div>

</article>

<?php if ((int) $product['stock'] <= 0): ?>
    <?php
    $user   = Auth::user();
    $errors = [];
    $old    = [
        'name'    => $user['username'] ?? '',
        'email'   => $user['email'] ?? '',
        'message' => 'When will this product be back in stock?',
    ];
    ?>

    <h2 class="order-heading">Ask about availability</h2>

    <?php require __DIR__ . '/../partials/contact_form.php'; ?>
<?php endif; ?>
