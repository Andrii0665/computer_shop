
<h1>Add product</h1>

<?php if (isset($errors['csrf'])): ?>
    <p class="error"><?= htmlspecialchars($errors['csrf']) ?></p>
<?php endif; ?>

<form method="post"
      action="<?= htmlspecialchars($base) ?>/products/create"
      enctype="multipart/form-data">

    <?= Csrf::field() ?>

    <label for="name">Product name</label>
    <input
        id="name"
        name="name"
        value="<?= htmlspecialchars($old['name'] ?? '') ?>"
        required
    >
    <?php if (isset($errors['name'])): ?>
        <p class="error"><?= htmlspecialchars($errors['name']) ?></p>
    <?php endif; ?>


    <label for="description">Description</label>
    <textarea id="description" name="description" required><?= htmlspecialchars($old['description'] ?? '') ?></textarea>
    <?php if (isset($errors['description'])): ?>
        <p class="error"><?= htmlspecialchars($errors['description']) ?></p>
    <?php endif; ?>


    <label for="price">Price (zł)</label>
    <input
        id="price"
        type="number"
        name="price"
        min="0.01"
        step="0.01"
        value="<?= htmlspecialchars($old['price'] ?? '') ?>"
        required
    >
    <?php if (isset($errors['price'])): ?>
        <p class="error"><?= htmlspecialchars($errors['price']) ?></p>
    <?php endif; ?>


    <label for="stock">Stock</label>
    <input
        id="stock"
        type="number"
        name="stock"
        min="0"
        value="<?= htmlspecialchars($old['stock'] ?? '1') ?>"
        required
    >
    <?php if (isset($errors['stock'])): ?>
        <p class="error"><?= htmlspecialchars($errors['stock']) ?></p>
    <?php endif; ?>


    <label for="category_id">Category</label>
    <select id="category_id" name="category_id" required>
        <option value="">Select category</option>

        <?php foreach ($categories as $category): ?>
            <option
                value="<?= (int) $category['id'] ?>"
                <?= (string) ($old['category_id'] ?? '') === (string) $category['id'] ? 'selected' : '' ?>
            >
                <?= htmlspecialchars($category['name']) ?>
            </option>
        <?php endforeach; ?>
    </select>
    <?php if (isset($errors['category_id'])): ?>
        <p class="error"><?= htmlspecialchars($errors['category_id']) ?></p>
    <?php endif; ?>


    <label for="manufacturer_id">Manufacturer</label>
    <select id="manufacturer_id" name="manufacturer_id" required>
        <option value="">Select manufacturer</option>

        <?php foreach ($manufacturers as $manufacturer): ?>
            <option
                value="<?= (int) $manufacturer['id'] ?>"
                <?= (string) ($old['manufacturer_id'] ?? '') === (string) $manufacturer['id'] ? 'selected' : '' ?>
            >
                <?= htmlspecialchars($manufacturer['name']) ?>
            </option>
        <?php endforeach; ?>
    </select>
    <?php if (isset($errors['manufacturer_id'])): ?>
        <p class="error"><?= htmlspecialchars($errors['manufacturer_id']) ?></p>
    <?php endif; ?>


    <label for="image">Product image</label>
    <input
        id="image"
        type="file"
        name="image"
        accept="image/jpeg,image/png,image/webp"
    >
    <?php if (isset($errors['image'])): ?>
        <p class="error"><?= htmlspecialchars($errors['image']) ?></p>
    <?php endif; ?>

    <button type="submit">Add product</button>

</form>
