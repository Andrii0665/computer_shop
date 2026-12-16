<h1><?= htmlspecialchars($product['name']) ?></h1>

<p>Category: <?= htmlspecialchars($product['category']) ?></p>
<p>Manufacturer: <?= htmlspecialchars($product['manufacturer']) ?></p>
<p>Price: <?= number_format((float) $product['price'], 2) ?> zł</p>
<p>In stock: <?= (int) $product['stock'] ?></p>
<p><?= htmlspecialchars((string) $product['description']) ?></p>

<a href="<?= htmlspecialchars($base) ?>/catalog">Back to catalog</a>