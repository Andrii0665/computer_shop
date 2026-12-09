<?php if (!empty($flash)): ?>
    <p><?= htmlspecialchars($flash) ?></p>
<?php endif; ?>

<?php if (isset($errors['csrf'])): ?>
    <p class="error"><?= htmlspecialchars($errors['csrf']) ?></p>
<?php endif; ?>

<form method="post" action="<?= htmlspecialchars($base) ?>/contact">
    <?= Csrf::field() ?>

    <label for="name">Name</label>
    <input id="name" name="name" value="<?= htmlspecialchars($old['name'] ?? '') ?>">
    <?php if (isset($errors['name'])): ?>
        <span class="error"><?= htmlspecialchars($errors['name']) ?></span>
    <?php endif; ?>

    <label for="email">Email</label>
    <input id="email" name="email" type="email" value="<?= htmlspecialchars($old['email'] ?? '') ?>">
    <?php if (isset($errors['email'])): ?>
        <span class="error"><?= htmlspecialchars($errors['email']) ?></span>
    <?php endif; ?>

    <label for="message">Message</label>
    <textarea id="message" name="message" rows="6"><?= htmlspecialchars($old['message'] ?? '') ?></textarea>
    <?php if (isset($errors['message'])): ?>
        <span class="error"><?= htmlspecialchars($errors['message']) ?></span>
    <?php endif; ?>

    <button type="submit">Send</button>
</form>