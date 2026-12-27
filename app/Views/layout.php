<!DOCTYPE html>
<html lang="en">
<head>
    <?php require __DIR__ . '/partials/head.php'; ?>
</head>
<body>
    <a class="skip-link" href="#main">Skip to content</a>

    <?php require __DIR__ . '/partials/header.php'; ?>

    <div class="shell<?= isset($sideCategories) ? ' shell--with-side' : '' ?>">

        <div class="shell__main">
            <?php if (isset($sideCategories)): ?>
                <?php require __DIR__ . '/partials/searchbar.php'; ?>
            <?php endif; ?>

            <?php require __DIR__ . '/partials/flash.php'; ?>

            <main class="panel" id="main">
                <?= $content ?>
            </main>
        </div>

        <?php if (isset($sideCategories)): ?>
            <?php require __DIR__ . '/partials/sidebar.php'; ?>
        <?php endif; ?>

    </div>

    <?php require __DIR__ . '/partials/footer.php'; ?>
</body>
</html>