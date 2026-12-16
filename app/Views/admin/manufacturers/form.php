<h1><?= $manufacturer ? 'Edit manufacturer' : 'New manufacturer' ?></h1>

<form method="post" action="<?= htmlspecialchars($base) ?>/admin/manufacturers/save">
    <?= Csrf::field() ?>

    <?php if ($manufacturer): ?>
        <input type="hidden" name="id" value="<?= (int) $manufacturer['id'] ?>">
    <?php endif; ?>

    <label for="name">Name</label>
    <input id="name" name="name" value="<?= htmlspecialchars($values['name'] ?? '') ?>">
    <?php if (isset($errors['name'])): ?>
        <span class="error"><?= htmlspecialchars($errors['name']) ?></span>
    <?php endif; ?>

    <label for="country">Country</label>
    <input id="country" name="country" value="<?= htmlspecialchars($values['country'] ?? '') ?>">
    <?php if (isset($errors['country'])): ?>
        <span class="error"><?= htmlspecialchars($errors['country']) ?></span>
    <?php endif; ?>

    <button type="submit">Save</button>
    <a href="<?= htmlspecialchars($base) ?>/admin/manufacturers">Cancel</a>
</form>