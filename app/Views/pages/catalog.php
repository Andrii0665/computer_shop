<h1>Catalog</h1>

<?php if (empty($products)): ?>

    <p>No products found.</p>

<?php else: ?>

    <div class="products">
        <?php foreach ($products as $p): ?>
            <article class="product-card">
                <h2><?= htmlspecialchars($p['name']) ?></h2>
                <p>Category: <?= htmlspecialchars($p['category']) ?></p>
                <p>Manufacturer: <?= htmlspecialchars($p['manufacturer']) ?></p>
                <p>Price: <?= number_format((float) $p['price'], 2) ?> zł</p>

                <a href="<?= htmlspecialchars($base) ?>/product?id=<?= (int) $p['id'] ?>">
                    View product
                </a>
            </article>
        <?php endforeach; ?>
    </div>

<?php endif; ?>