<!DOCTYPE html>
<html lang="en">
<head>
    <?php require __DIR__ . '/partials/head.php'; ?>
</head>
<body>
    <?php require __DIR__ . '/partials/header_admin.php'; ?>

    <div class="admin-wrap">
        <?php require __DIR__ . '/partials/flash.php'; ?>

        <main class="panel" id="main">
            <?= $content ?>
        </main>
    </div>
</body>
</html>