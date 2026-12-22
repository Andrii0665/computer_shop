<?php if ($pages > 1): ?>
    <?php $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH); ?>
    <nav class="pagination">
        <?php for ($i = 1; $i <= $pages; $i++): ?>
            <?php if ($i === $page): ?>
                <strong><?= $i ?></strong>
            <?php else: ?>
                <a href="<?= htmlspecialchars($path . '?' . http_build_query(array_merge($_GET, ['page' => $i]))) ?>"><?= $i ?></a>
            <?php endif; ?>
        <?php endfor; ?>
    </nav>
<?php endif; ?>