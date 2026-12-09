<h1><?= htmlspecialchars($product['name']) ?></h1>

<div class="product-details">
    <p>Description: <?= htmlspecialchars($product['description']) ?></p>
    <p>Price: <?= number_format((float) $product['price'], 2) ?> zł</p>
    <p>Stock: <?= (int) $product['stock'] ?></p>
    <p>Category: <?= htmlspecialchars($product['category']) ?></p>
    <p>Manufacturer: <?= htmlspecialchars($product['manufacturer']) ?></p>
</div>

<a href="<?= htmlspecialchars($base) ?>/catalog">Back to catalog</a>