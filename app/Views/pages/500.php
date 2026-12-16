<section>
    <h1>500 - Internal server error</h1>
    <p>Something went wrong. Please try again later.</p>

    <?php if (!empty($details)): ?>
        <pre><?= htmlspecialchars($details) ?></pre>
    <?php endif; ?>

    <a href="<?= htmlspecialchars($base) ?>/">Return Home</a>
</section>