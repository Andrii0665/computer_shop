
<h1>Computers and components</h1>

<?php foreach ($sections as $section): ?>

    <?php if (empty($section['products'])) continue; ?>

    <section class="home-section">

        <div class="home-section__heading">

            <h2>
                <?= htmlspecialchars($section['title']) ?>
            </h2>

            <a href="<?= htmlspecialchars($base) ?>/catalog">
                View catalog
            </a>

        </div>

        <?php if ($section['type'] === 'grid'): ?>

            <div class="product-grid columns-<?= (int) $section['columns'] ?>">

                <?php foreach ($section['products'] as $p): ?>

                    <?php require __DIR__ . '/../partials/product_card.php'; ?>

                <?php endforeach; ?>

            </div>

        <?php elseif ($section['type'] === 'row'): ?>

            <div class="product-row">

                <?php foreach ($section['products'] as $p): ?>

                    <?php require __DIR__ . '/../partials/product_card.php'; ?>

                <?php endforeach; ?>

            </div>

        <?php endif; ?>

    </section>

<?php endforeach; ?>
