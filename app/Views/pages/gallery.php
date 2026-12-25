
<h1>Gallery</h1>

<?php if (empty($products)): ?>

    <p>No user products yet.</p>

<?php else: ?>

    <div class="products">

        <?php foreach ($products as $product): ?>

            <article class="product-card">

                <?php if (!empty($product['img_path'])): ?>
                    <img
                        src="<?= htmlspecialchars($base . '/' . $product['img_path']) ?>"
                        alt="<?= htmlspecialchars($product['name']) ?>"
                        style="max-width: 250px;"
                    >
                <?php endif; ?>

                <h2><?= htmlspecialchars($product['name']) ?></h2>

                <p>
                    Category:
                    <?= htmlspecialchars($product['category']) ?>
                </p>

                <p>
                    Manufacturer:
                    <?= htmlspecialchars($product['manufacturer']) ?>
                </p>

                <p>
                    Price:
                    <?= number_format((float) $product['price'], 2) ?> zł
                </p>

                <a href="<?= htmlspecialchars($base) ?>/product?id=<?= (int) $product['id'] ?>">
                    View product
                </a>

            </article>

        <?php endforeach; ?>

    </div>

<?php endif; ?>
