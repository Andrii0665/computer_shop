
<h1>Create a product</h1>

<form
    method="POST"
    action="<?= htmlspecialchars($base) ?>/admin/products/create"
    enctype="multipart/form-data"
    class="admin-form"
>
    <?= Csrf::field() ?>

    <h2>Basic information</h2>

    <label for="name">Product name</label>
    <input
        type="text"
        id="name"
        name="name"
        maxlength="200"
        required
    >

    <label for="description">Description</label>
    <textarea
        id="description"
        name="description"
        rows="5"
        required
    ></textarea>

    <label for="price">Price (PLN)</label>
    <input
        type="number"
        id="price"
        name="price"
        min="0"
        step="0.01"
        required
    >

    <label for="stock">Quantity in stock</label>
    <input
        type="number"
        id="stock"
        name="stock"
        min="0"
        step="1"
        value="0"
        required
    >

    <hr>

    <h2>Category</h2>

    <label for="category_id">
        Select an existing category
    </label>

    <select id="category_id" name="category_id">
        <option value="">Select a category</option>

        <?php foreach ($categories as $category): ?>
            <option value="<?= (int)$category['id'] ?>">
                <?= htmlspecialchars($category['name']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <p>Or create a new category:</p>

    <input
        type="text"
        name="new_category"
        maxlength="100"
        placeholder="Название новой категории"
    >

    <hr>

    <h2>Manufacturer</h2>

    <label for="manufacturer_id">
        Select an existing manufacturer
    </label>

    <select id="manufacturer_id" name="manufacturer_id">
        <option value="">Select a manufacturer</option>

        <?php foreach ($manufacturers as $manufacturer): ?>
            <option value="<?= (int)$manufacturer['id'] ?>">
                <?= htmlspecialchars($manufacturer['name']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <p>Or add a new manufacturer:</p>

    <input
        type="text"
        name="new_manufacturer"
        maxlength="100"
        placeholder="Название производителя"
    >

    <label for="new_country">Country of origin</label>

    <input
        type="text"
        id="new_country"
        name="new_country"
        maxlength="60"
        placeholder="Например, Poland"
    >

    <hr>

    <h2>Product image</h2>

    <label for="image">Select an image</label>

    <input
        type="file"
        id="image"
        name="image"
        accept=".jpg,.jpeg,.png,.webp"
        required
    >

    <small>
        Accepted formats: JPG, PNG, WEBP. 
        Maximum size: 5 MB.
    </small>

    <div class="admin-form-actions">
        <button type="submit">
            Create a product
        </button>

        <a href="<?= htmlspecialchars($base) ?>/admin/products">
            Cancel
        </a>
    </div>

</form>
