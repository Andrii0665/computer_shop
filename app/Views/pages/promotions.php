<h1>Special offers</h1>

<?php if (empty($products)): ?>

    <p>There are no active promotions.</p>

<?php else: ?>

    <div class="product-grid columns-4">

        <?php foreach ($products as $p): ?>

            <?php require __DIR__ . '/../partials/product_card.php'; ?>

        <?php endforeach; ?>

    </div>

<?php endif; ?>
