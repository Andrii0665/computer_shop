<?php
$sorts = [
    'name'       => 'Name A-Z',
    'price_asc'  => 'Price: low to high',
    'price_desc' => 'Price: high to low',
    'new'        => 'Newest',
];
?>

<h1>Catalog</h1>

<form method="get" action="<?= htmlspecialchars($base) ?>/catalog">
    <label for="name">Name</label>
    <input id="name" name="name" value="<?= htmlspecialchars($filters['name']) ?>">

    <label for="category">Category</label>
    <select id="category" name="category">
        <?= Html::options($categories, $filters['category'], 'All categories') ?>
    </select>

    <label for="manufacturer">Manufacturer</label>
    <select id="manufacturer" name="manufacturer">
        <?= Html::options($manufacturers, $filters['manufacturer'], 'All manufacturers') ?>
    </select>

    <label for="price_min">Price from</label>
    <input id="price_min" name="price_min" type="number" min="0" step="0.01"
           value="<?= htmlspecialchars((string) ($filters['price_min'] ?? '')) ?>">

    <label for="price_max">to</label>
    <input id="price_max" name="price_max" type="number" min="0" step="0.01"
           value="<?= htmlspecialchars((string) ($filters['price_max'] ?? '')) ?>">

    <label for="sort">Sort by</label>
    <select id="sort" name="sort">
        <?php foreach ($sorts as $value => $label): ?>
            <option value="<?= $value ?>" <?= $filters['sort'] === $value ? 'selected' : '' ?>><?= $label ?></option>
        <?php endforeach; ?>
    </select>

    <button type="submit">Filter</button>
    <a href="<?= htmlspecialchars($base) ?>/catalog">Reset</a>
</form>

<p><?= (int) $total ?> products found.</p>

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

                <a href="<?= htmlspecialchars($base) ?>/product?id=<?= (int) $p['id'] ?>"
                   data-fragment="<?= htmlspecialchars($base) ?>/product/fragment?id=<?= (int) $p['id'] ?>">
                    View product
                </a>
            </article>
        <?php endforeach; ?>
    </div>

    <?php require __DIR__ . '/../partials/pagination.php'; ?>

<?php endif; ?>