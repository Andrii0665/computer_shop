<form method="post" action="<?= htmlspecialchars($base) ?>/contact">
    <?= Csrf::field() ?>

    <?php if ($product !== null): ?>
        <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">
    <?php endif; ?>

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
