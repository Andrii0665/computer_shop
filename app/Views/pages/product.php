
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

        <form method="post" action="<?= htmlspecialchars($base) ?>/product">
            <?= Csrf::field() ?>
            <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">
            <button type="submit">Add to gallery</button>
        </form>

        <a href="<?= htmlspecialchars($base) ?>/catalog">
            Back to catalog
        </a>

    </div>

</article>
