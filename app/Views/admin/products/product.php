<h1>Products</h1>

<?php if (empty($products)): ?>
    <p>No products found.</p>
<?php else: ?>
    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Category</th>
            <th>Manufacturer</th>
            <th>Price</th>
            <th>Active</th>
            <th>Actions</th>
        </tr>

        <?php foreach ($products as $p): ?>
            <tr>
                <td><?= (int) $p['id'] ?></td>
                <td><?= htmlspecialchars($p['name']) ?></td>
                <td><?= htmlspecialchars($p['category']) ?></td>
                <td><?= htmlspecialchars($p['manufacturer']) ?></td>
                <td><?= number_format((float) $p['price'], 2) ?></td>
                <td><?= $p['is_active'] ? 'Yes' : 'No' ?></td>
                <td>
                    <form method="post" action="<?= htmlspecialchars($base) ?>/admin/products/toggle">
                        <?= Csrf::field() ?>
                        <input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
                        <input type="hidden" name="active" value="<?= $p['is_active'] ? '0' : '1' ?>">
                        <button type="submit"><?= $p['is_active'] ? 'Hide' : 'Show' ?></button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>