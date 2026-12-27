
<h1>Products</h1>

<div class="admin-page-heading">
    <a
        class="button"
        href="<?= htmlspecialchars($base) ?>/admin/products/create"
    >
        + Add product
    </a>
</div>

<?php if (empty($products)): ?>

    <p>No products found.</p>

<?php else: ?>

    <div class="admin-table-wrap">

        <table>

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Manufacturer</th>
                    <th>Price</th>
                    <th>Discount</th>
                    <th>Stock</th>
                    <th>Active</th>
                    <th>Gallery</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach ($products as $p): ?>

                    <tr>

                        <td><?= (int) $p['id'] ?></td>

                        <td>
                            <?= htmlspecialchars($p['name']) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($p['category']) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($p['manufacturer']) ?>
                        </td>

                        <td class="nowrap">
                            <?= number_format((float) $p['price'], 2) ?> zł
                        </td>

                        <td>

                            <form
                                method="post"
                                action="<?= htmlspecialchars($base) ?>/admin/products/discount"
                                class="admin-inline-form"
                            >

                                <?= Csrf::field() ?>

                                <input
                                    type="hidden"
                                    name="id"
                                    value="<?= (int) $p['id'] ?>"
                                >

                                <input
                                    type="number"
                                    name="discount_percent"
                                    min="0"
                                    max="99"
                                    step="1"
                                    value="<?= (int) $p['discount_percent'] ?>"
                                    required
                                >

                                <span>%</span>

                                <button type="submit">
                                    Save
                                </button>

                            </form>

                        </td>

                        <td><?= (int) $p['stock'] ?></td>

                        <td>

                            <form
                                method="post"
                                action="<?= htmlspecialchars($base) ?>/admin/products/toggle"
                                class="admin-inline-form"
                            >

                                <?= Csrf::field() ?>

                                <input
                                    type="hidden"
                                    name="id"
                                    value="<?= (int) $p['id'] ?>"
                                >

                                <input
                                    type="hidden"
                                    name="active"
                                    value="<?= $p['is_active'] ? '0' : '1' ?>"
                                >

                                <button type="submit">
                                    <?= $p['is_active'] ? 'Hide' : 'Show' ?>
                                </button>

                            </form>

                        </td>

                        <td>
                            <form method="post" action="<?= htmlspecialchars($base) ?>/admin/products/gallery">
                                <?= Csrf::field() ?>
                                <input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
                                <input type="hidden" name="in_gallery" value="<?= $p['is_in_gallery'] ? '0' : '1' ?>">
                                <button type="submit"><?= $p['is_in_gallery'] ? 'Remove' : 'Add' ?></button>
                            </form>
                        </td>

                        <td>
                            <div class="admin-inline-form">
                                <a class="button" href="<?= htmlspecialchars($base) ?>/admin/products/edit?id=<?= (int) $p['id'] ?>">Edit</a>

                                <form method="post" action="<?= htmlspecialchars($base) ?>/admin/products/delete"
                                      onsubmit="return confirm('Delete this product?')">
                                    <?= Csrf::field() ?>
                                    <input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
                                    <button type="submit">Delete</button>
                                </form>
                            </div>
                        </td>

                    </tr>

                <?php endforeach; ?>

            </tbody>

        </table>

    </div>
<?php endif; ?>
