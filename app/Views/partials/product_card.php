
<?php

$image = trim((string) ($p['image'] ?? ''));

$imageUrl = (
    $image !== '' &&
    !str_ends_with($image, '/')
)
    ? $base . '/' . ltrim($image, '/')
    : null;

$hasDiscount = (int) $p['discount_percent'] > 0;

?>

<article class="product-card">

    <a
        class="product-card__image"
        href="<?= htmlspecialchars($base) ?>/product?id=<?= (int) $p['id'] ?>"
    >

        <?php if ($imageUrl): ?>

            <img
                src="<?= htmlspecialchars($imageUrl) ?>"
                alt="<?= htmlspecialchars($p['name']) ?>"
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

    </a>

    <div class="product-card__body">

        <p class="product-card__category">
            <?= htmlspecialchars($p['category']) ?>
        </p>

        <h3>
            <a href="<?= htmlspecialchars($base) ?>/product?id=<?= (int) $p['id'] ?>">
                <?= htmlspecialchars($p['name']) ?>
            </a>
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

        </div>

    </div>

</article>
