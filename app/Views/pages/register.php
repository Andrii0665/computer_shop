<h1>Register</h1>

<?php if (isset($errors['csrf'])): ?>
    <p class="error"><?= htmlspecialchars($errors['csrf']) ?></p>
<?php endif; ?>

<form method="post" action="<?= htmlspecialchars($base) ?>/register">
    <?= Csrf::field() ?>

    <label for="username">Username</label>
    <input id="username" name="username" value="<?= htmlspecialchars($old['username'] ?? '') ?>">
    <?php if (isset($errors['username'])): ?>
        <span class="error"><?= htmlspecialchars($errors['username']) ?></span>
    <?php endif; ?>

    <label for="email">Email</label>
    <input id="email" type="email" name="email" value="<?= htmlspecialchars($old['email'] ?? '') ?>">
    <?php if (isset($errors['email'])): ?>
        <span class="error"><?= htmlspecialchars($errors['email']) ?></span>
    <?php endif; ?>
    
    <label for="password">Password</label>
    <input id="password" type="password" name="password" autocomplete="new-password">
    <?php if (isset($errors['password'])): ?>
        <span class="error"><?= htmlspecialchars($errors['password']) ?></span>
    <?php endif; ?>
    
    <label for="password_confirm">Confirm password</label>
    <input id="password_confirm" type="password" name="password_confirm" autocomplete="new-password">
    <?php if (isset($errors['password_confirm'])): ?>
        <span class="error"><?= htmlspecialchars($errors['password_confirm']) ?></span>
    <?php endif; ?>

    <button type="submit">Register</button>
</form>