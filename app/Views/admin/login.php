<h1>Admin login</h1>

<?php if (isset($errors['csrf'])): ?>
    <p class="error"><?= htmlspecialchars($errors['csrf']) ?></p>
<?php endif; ?>

<?php if (isset($errors['credentials'])): ?>
    <p class="error"><?= htmlspecialchars($errors['credentials']) ?></p>
<?php endif; ?>

<form method="post" action="<?= htmlspecialchars($base) ?>/admin/login">
    <?= Csrf::field() ?>

    <label for="email">Email</label>
    <input id="email" type="email" name="email" value="<?= htmlspecialchars($old['email'] ?? '') ?>">

    <label for="password">Password</label>
    <input id="password" type="password" name="password" autocomplete="current-password">

    <button type="submit">Login</button>
</form>