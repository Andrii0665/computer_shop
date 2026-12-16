<h1>Categories</h1>

<p><a href="<?= htmlspecialchars($base) ?>/admin/categories/form">New category</a></p>

<?php if (empty($categories)): ?>
    <p>No categories yet.</p>
<?php else: ?>
    <table>
        <tr><th>ID</th><th>Name</th><th>Slug</th><th>Products</th><th>Actions</th></tr>

        <?php foreach ($categories as $c): ?>
            <tr>
                <td><?= (int) $c['id'] ?></td>
                <td><?= htmlspecialchars($c['name']) ?></td>
                <td><?= htmlspecialchars($c['slug']) ?></td>
                <td><?= (int) $c['products'] ?></td>
                <td>
                    <a href="<?= htmlspecialchars($base) ?>/admin/categories/form?id=<?= (int) $c['id'] ?>">Edit</a>

                    <?php if ((int) $c['products'] === 0): ?>
                        <form method="post" action="<?= htmlspecialchars($base) ?>/admin/categories/delete"
                              onsubmit="return confirm('Delete this category?')">
                            <?= Csrf::field() ?>
                            <input type="hidden" name="id" value="<?= (int) $c['id'] ?>">
                            <button type="submit">Delete</button>
                        </form>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>