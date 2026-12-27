<h1><?= $product !== null ? 'Ask about ' . htmlspecialchars($product['name']) : 'Contact' ?></h1>

<?php if (isset($errors['csrf'])): ?>
    <p class="error"><?= htmlspecialchars($errors['csrf']) ?></p>
<?php endif; ?>

<?php require __DIR__ . '/../partials/contact_form.php'; ?>
