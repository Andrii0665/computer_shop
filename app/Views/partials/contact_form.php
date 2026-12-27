<?php if (Auth::check()): ?>

    <form method="post" action="<?= htmlspecialchars($base) ?>/contact">
        <?= Csrf::field() ?>

        <?php if ($product !== null): ?>
            <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">
        <?php endif; ?>

        <label for="message">Message</label>
        <textarea id="message" name="message" rows="6"><?= htmlspecialchars($old['message'] ?? '') ?></textarea>
        <?php if (isset($errors['message'])): ?>
            <span class="error"><?= htmlspecialchars($errors['message']) ?></span>
        <?php endif; ?>

        <button type="submit">Send</button>
    </form>

    <?php if ($messages): ?>
        <h2 class="order-heading">Your messages</h2>

        <ul class="my-messages">
            <?php foreach ($messages as $m): ?>
                <li>
                    <small>
                        <?= htmlspecialchars($m['created_at']) ?>
                        <?php if ($product === null && $m['product'] !== null): ?>
                            | <?= htmlspecialchars($m['product']) ?>
                        <?php endif; ?>
                    </small>
                    <p><?= nl2br(htmlspecialchars($m['message'])) ?></p>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

<?php else: ?>

    <?php $returnTo = $product !== null ? '/product?id=' . (int) $product['id'] : '/contact'; ?>

    <p>
        Please
        <a class="text-link" href="<?= htmlspecialchars($base) ?>/login?return=<?= urlencode($returnTo) ?>">log in</a>
        or
        <a class="text-link" href="<?= htmlspecialchars($base) ?>/register?return=<?= urlencode($returnTo) ?>">register</a>
        to send us a message.
    </p>

<?php endif; ?>
