<meta charset="UTF-8">
<meta name="color-scheme" content="light">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars(isset($title) ? $title . ' | KompSklep' : 'KompSklep') ?></title>
<link rel="preload" href="<?= htmlspecialchars($base) ?>/fonts/russo-one.woff2" as="font" type="font/woff2" crossorigin>
<style>html { background: #eceff2; color-scheme: light; }</style>
<?php foreach (['base', 'components', 'layout', 'pages'] as $css): ?>
<link rel="stylesheet" href="<?= htmlspecialchars($base) ?>/css/<?= $css ?>.css?v=<?= filemtime(__DIR__ . "/../../../public/css/$css.css") ?>">
<?php endforeach; ?>