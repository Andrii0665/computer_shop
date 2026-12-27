<?php $activeCategory = (int) Request::get('category'); ?>

<aside class="shell__side" aria-label="Offers and categories">
    <div class="side-stack">

        <section class="side-card" aria-labelledby="side-offers-title">
            <h2 id="side-offers-title">Special offers</h2>
            <p>Discounts on selected hardware.</p>
            <a class="button" href="<?= htmlspecialchars($base) ?>/promotions">See offers</a>

            <span class="dots" aria-hidden="true"><span></span><span></span><span></span></span>
        </section>

        <nav class="side-panel" aria-labelledby="side-categories-title">
            <h2 id="side-categories-title">Categories</h2>

            <ul>
                <li><a href="<?= htmlspecialchars($base) ?>/catalog">All products</a></li>

                <?php foreach ($sideCategories as $c): ?>
                    <li>
                        <a href="<?= htmlspecialchars($base) ?>/catalog?category=<?= (int) $c['id'] ?>"<?= $activeCategory === (int) $c['id'] ? ' aria-current="page"' : '' ?>>
                            <?= htmlspecialchars($c['name']) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </nav>

    </div>
</aside>