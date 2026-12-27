<?php $activeCategories = Request::getIds('category'); ?>

<aside class="shell__side" aria-label="Offers and categories">
    <div class="side-stack">

        <section class="side-card" aria-labelledby="side-offers-title">
            <h2 id="side-offers-title">Special offers</h2>
            <p>Discounts on selected hardware.</p>
            <a class="button" href="<?= htmlspecialchars($base) ?>/promotions">See offers</a>
        </section>

        <form class="side-panel" id="category-filter" method="get" action="<?= htmlspecialchars($base) ?>/catalog">
            <h2 id="side-categories-title">Categories</h2>

            <?php if (Request::get('name') !== ''): ?>
                <input type="hidden" name="name" value="<?= htmlspecialchars(Request::get('name')) ?>">
            <?php endif; ?>

            <ul role="group" aria-labelledby="side-categories-title">
                <?php foreach ($sideCategories as $c): ?>
                    <li>
                        <label>
                            <input type="checkbox" name="category[]" value="<?= (int) $c['id'] ?>"<?= in_array((int) $c['id'], $activeCategories, true) ? ' checked' : '' ?>>
                            <?= htmlspecialchars($c['name']) ?>
                        </label>
                    </li>
                <?php endforeach; ?>
            </ul>

            <noscript><button type="submit">Show</button></noscript>

            <a class="text-link" href="<?= htmlspecialchars($base) ?>/catalog">All products</a>
        </form>

    </div>
</aside>

<script src="<?= htmlspecialchars($base) ?>/js/filter.js" defer></script>
