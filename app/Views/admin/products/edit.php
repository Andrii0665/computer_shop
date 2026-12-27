<h1>Edit product</h1>

<?php foreach ($errors as $error): ?>
    <p class="error"><?= htmlspecialchars($error) ?></p>
<?php endforeach; ?>

<form class="admin-form" method="post" action="<?= htmlspecialchars($base) ?>/admin/products/edit" enctype="multipart/form-data">
    <?= Csrf::field() ?>
    <input type="hidden" name="id" value="<?= (int) $product['id'] ?>">

    <label for="name">Product name</label>
    <input id="name" name="name" maxlength="200" required value="<?= htmlspecialchars($values['name']) ?>">

    <label for="description">Description</label>
    <textarea id="description" name="description" rows="5" required><?= htmlspecialchars($values['description']) ?></textarea>

    <label for="price">Price (PLN)</label>
    <input id="price" type="number" name="price" min="0" step="0.01" required value="<?= htmlspecialchars((string) $values['price']) ?>">

    <label for="stock">Quantity in stock</label>
    <input id="stock" type="number" name="stock" min="0" step="1" required value="<?= htmlspecialchars((string) $values['stock']) ?>">

    <label for="category_id">Category</label>
    <select id="category_id" name="category_id" required>
        <?= Html::options($categories, (int) $values['category_id'], 'Select a category') ?>
    </select>

    <label for="manufacturer_id">Manufacturer</label>
    <select id="manufacturer_id" name="manufacturer_id" required>
        <?= Html::options($manufacturers, (int) $values['manufacturer_id'], 'Select a manufacturer') ?>
    </select>

    <?php $image = (string) $product['image']; ?>
    <?php if ($image !== '' && !str_ends_with($image, '/')): ?>
        <img class="admin-preview" src="<?= htmlspecialchars($base . '/' . $image) ?>" alt="Current image">
    <?php endif; ?>

    <label for="image">New image (optional)</label>
    <input id="image" type="file" name="image" accept=".jpg,.jpeg,.png,.webp">
    <small>Leave empty to keep the current image. JPG, PNG, WEBP, up to 5 MB.</small>

    <div class="admin-form-actions">
        <button type="submit">Save</button>
        <a class="button" href="<?= htmlspecialchars($base) ?>/admin/products">Cancel</a>
    </div>
</form>
