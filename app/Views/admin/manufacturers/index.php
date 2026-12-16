<h1>Manufacturers</h1>

<p><a href="<?= htmlspecialchars($base) ?>/admin/manufacturers/form">New manufacturer</a></p>

<?php if (empty($manufacturers)): ?>
    <p>No manufacturers yet.</p>
<?php else: ?>
    <table>
        <tr><th>ID</th><th>Name</th><th>Country</th><th>Products</th><th>Actions</th></tr>

        <?php foreach ($manufacturers as $m): ?>
            <tr>
                <td><?= (int) $m['id'] ?></td>
                <td><?= htmlspecialchars($m['name']) ?></td>
                <td><?= htmlspecialchars($m['country'] ?? '') ?></td>
                <td><?= (int) $m['products'] ?></td>
                <td>
                    <a href="<?= htmlspecialchars($base) ?>/admin/manufacturers/form?id=<?= (int) $m['id'] ?>">Edit</a>

                    <?php if ((int) $m['products'] === 0): ?>
                        <form method="post" action="<?= htmlspecialchars($base) ?>/admin/manufacturers/delete"
                              onsubmit="return confirm('Delete this manufacturer?')">
                            <?= Csrf::field() ?>
                            <input type="hidden" name="id" value="<?= (int) $m['id'] ?>">
                            <button type="submit">Delete</button>
                        </form>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>