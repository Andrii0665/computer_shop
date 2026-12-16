<h1><?= $category ? 'Edit category' : 'New category' ?></h1>

<form method="post" action="<?= htmlspecialchars($base) ?>/admin/categories/save">
    <?= Csrf::field() ?>

    <?php if ($category): ?>
        <input type="hidden" name="id" value="<?= (int) $category['id'] ?>">
    <?php endif; ?>

    <label for="name">Name</label>
    <input id="name" name="name" value="<?= htmlspecialchars($values['name'] ?? '') ?>">
    <?php if (isset($errors['name'])): ?>
        <span class="error"><?= htmlspecialchars($errors['name']) ?></span>
    <?php endif; ?>

    <button type="submit">Save</button>
    <a href="<?= htmlspecialchars($base) ?>/admin/categories">Cancel</a>
</form>