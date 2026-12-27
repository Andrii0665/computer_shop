<h1>Gallery</h1>

<?php if (empty($photos)): ?>

    <p>No photos in the gallery yet.</p>

<?php else: ?>

    <p>Photos of our hardware. Click a photo to open the product.</p>

    <div class="gallery">
        <?php foreach ($photos as $photo): ?>
            <a class="gallery__item" href="<?= htmlspecialchars($base) ?>/product?id=<?= (int) $photo['id'] ?>">
                <img src="<?= htmlspecialchars($base . '/' . $photo['img_path']) ?>" alt="" decoding="sync">
                <span><?= htmlspecialchars($photo['name']) ?></span>
            </a>
        <?php endforeach; ?>
    </div>

<?php endif; ?>
