<h1>Gallery</h1>

<?php if (empty($products)): ?>

    <p>No products in the gallery yet.</p>

<?php else: ?>

    <div class="product-grid columns-4">
        <?php foreach ($products as $p): ?>
            <?php require __DIR__ . '/../partials/product_card.php'; ?>
        <?php endforeach; ?>
    </div>

<?php endif; ?>