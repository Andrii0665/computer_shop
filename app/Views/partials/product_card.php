
<?php

$image = trim((string) ($p['image'] ?? ''));

$imageUrl = (
    $image !== '' &&
    !str_ends_with($image, '/')
)
    ? $base . '/' . ltrim($image, '/')
    : null;

$hasDiscount = (int) $p['discount_percent'] > 0;
$outOfStock  = (int) $p['stock'] <= 0;

?>

<a
    class="product-card<?= $outOfStock ? ' product-card--out' : '' ?>"
    href="<?= htmlspecialchars($base) ?>/product?id=<?= (int) $p['id'] ?>"
>

    <div class="product-card__image">

        <?php if ($imageUrl): ?>

            <img
                src="<?= htmlspecialchars($imageUrl) ?>"
                alt="<?= htmlspecialchars($p['name']) ?>"
                decoding="sync"
            >

        <?php else: ?>

            <span class="product-card__no-image">
                No image
            </span>

        <?php endif; ?>

        <?php if ($hasDiscount): ?>

            <span class="discount-badge">
                -<?= (int) $p['discount_percent'] ?>%
            </span>

        <?php endif; ?>

    </div>

    <div class="product-card__body">

        <p class="product-card__category">
            <?= htmlspecialchars($p['category']) ?>
        </p>

        <h3>
            <?= htmlspecialchars($p['name']) ?>
        </h3>

        <p class="product-card__manufacturer">
            <?= htmlspecialchars($p['manufacturer']) ?>
        </p>

        <div class="product-price">

            <?php if ($hasDiscount): ?>

                <span class="product-price__old">
                    <?= number_format((float) $p['price'], 2) ?> zł
                </span>

                <strong class="product-price__sale">
                    <?= number_format((float) $p['sale_price'], 2) ?> zł
                </strong>

            <?php else: ?>

                <strong>
                    <?= number_format((float) $p['price'], 2) ?> zł
                </strong>

            <?php endif; ?>

            <?php if ($outOfStock): ?>

                <span class="out-of-stock">Out of stock</span>

            <?php endif; ?>

        </div>

    </div>

</a>
