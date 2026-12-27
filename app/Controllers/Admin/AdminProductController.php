<?php

class AdminProductController
{
    private const IMAGE_DIR = 'uploads/products/';

    private const IMAGE_TYPES = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];

    public function index(): void
    {
        View::render('admin/products/product', [
            'title' => 'Products',
            'products' => Product::search([], false)
        ], 'layout_admin');
    }

    public function toggle(): void
    {
        Csrf::check('/admin/products');

        $id = Request::postId();
        $active = Request::post('active');

        if (
            $id === null ||
            !in_array($active, ['0', '1'], true)
        ) {
            Flash::redirect(
                '/admin/products',
                'error',
                'Invalid request.'
            );
        }

        $product = Product::findAny($id);

        if ($product === null) {
            View::notFound();
            return;
        }

        Product::setActive($id, $active === '1');

        AdminLog::write(
            $active === '1' ? 'show' : 'hide',
            'product',
            $id,
            $product['name']
        );

        Flash::redirect(
            '/admin/products',
            'success',
            'Product updated.'
        );
    }

    public function discount(): void
    {
        Csrf::check('/admin/products');

        $id = Request::postId();

        $rawDiscount = Request::post('discount_percent');

        if (
            $id === null ||
            $rawDiscount === '' ||
            !ctype_digit($rawDiscount)
        ) {
            Flash::redirect(
                '/admin/products',
                'error',
                'Enter a discount from 0 to 99.'
            );
        }

        $discount = (int) $rawDiscount;

        if ($discount > 99) {
            Flash::redirect(
                '/admin/products',
                'error',
                'Discount must be between 0 and 99.'
            );
        }

        $product = Product::findAny($id);

        if ($product === null) {
            View::notFound();
            return;
        }

        Product::setDiscount($id, $discount);

        AdminLog::write(
            'discount',
            'product',
            $id,
            $product['name'] . ': ' . $discount . '%'
        );

        Flash::redirect(
            '/admin/products',
            'success',
            'Discount saved.'
        );
    }


    public function create(): void
    {
        View::render('admin/products/create', [
            'title' => 'Create product',
            'categories' => Category::all(),
            'manufacturers' => Manufacturer::all(),
        ], 'layout_admin');
    }

    public function store(): void
    {
        Csrf::check('/admin/products/create');

        $name = trim(Request::post('name'));
        $description = trim(Request::post('description'));
        $priceRaw = Request::post('price');
        $stockRaw = Request::post('stock');

        $categoryId = Request::postId('category_id');
        $manufacturerId = Request::postId('manufacturer_id');

        $newCategory = trim(Request::post('new_category'));
        $newManufacturer = trim(Request::post('new_manufacturer'));
        $newCountry = trim(Request::post('new_country'));

        $errors = $this->validateBasics($name, $description, $priceRaw, $stockRaw);

        if ($categoryId === null && $newCategory === '') {
            $errors[] = 'Select a category or create a new one.';
        }

        if ($newCategory !== '' && Slug::make($newCategory) === '') {
            $errors[] = 'Use latin letters or digits in the category name.';
        }

        if ($manufacturerId === null && $newManufacturer === '') {
            $errors[] = 'Select a manufacturer or create a new one.';
        }

        if ($categoryId !== null && !Category::find($categoryId)) {
            $errors[] = 'The selected category was not found.';
        }

        if ($manufacturerId !== null && !Manufacturer::find($manufacturerId)) {
            $errors[] = 'The selected manufacturer was not found.';
        }

        $image = $_FILES['image'] ?? null;

        $imageError = $this->imageError($image);

        if ($imageError !== null) {
            $errors[] = $imageError;
        }

        if (!empty($errors)) {
            Flash::set('error', implode(' ', $errors));
            View::redirect('/admin/products/create');
            return;
        }

        $pdo = Database::connection();
        $savedFile = null;

        try {
            $pdo->beginTransaction();

            if ($newCategory !== '') {
                $slug = Slug::make($newCategory);

                if ($slug === '') {
                    throw new RuntimeException('Incorrect category name.');
                }

                $existing = Database::one(
                    'SELECT id FROM categories
                     WHERE name = :name OR slug = :slug LIMIT 1',
                    [
                        'name' => $newCategory,
                        'slug' => $slug
                    ]
                );

                $categoryId = $existing
                    ? (int)$existing['id']
                    : Category::create($newCategory, $slug);
            }

            if ($newManufacturer !== '') {
                $existing = Database::one(
                    'SELECT id FROM manufacturers
                     WHERE name = :name LIMIT 1',
                    ['name' => $newManufacturer]
                );

                $manufacturerId = $existing
                    ? (int)$existing['id']
                    : Manufacturer::create(
                        $newManufacturer,
                        $newCountry !== '' ? $newCountry : null
                    );
            }

            $slug = Slug::make($name);

            if ($slug === '') {
                $slug = 'product';
            }

            $slug .= '-' . bin2hex(random_bytes(4));

            $productId = Database::insert(
                'INSERT INTO products
                (name, slug, description, price, stock,
                 category_id, manufacturer_id)
                VALUES
                (:name, :slug, :description, :price, :stock,
                 :category_id, :manufacturer_id)',
                [
                    'name' => $name,
                    'slug' => $slug,
                    'description' => $description,
                    'price' => (float)$priceRaw,
                    'stock' => (int)$stockRaw,
                    'category_id' => $categoryId,
                    'manufacturer_id' => $manufacturerId
                ]
            );

            $imagePath = $this->saveImage($image);
            $savedFile = $this->imageFile($imagePath);

            Database::insert(
                'INSERT INTO img_products
                (product_id, img_path, is_main)
                VALUES (:product_id, :img_path, 1)',
                [
                    'product_id' => $productId,
                    'img_path' => $imagePath
                ]
            );

            $pdo->commit();

            AdminLog::write(
                'create',
                'product',
                $productId,
                $name
            );

            Flash::redirect(
                '/admin/products',
                'success',
                'Product created successfully.'
            );

        } catch (Throwable $e) {

            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            if ($savedFile && is_file($savedFile)) {
                unlink($savedFile);
            }

            error_log(
                'PRODUCT CREATE ERROR: ' .
                $e->getMessage() .
                ' | FILE: ' . $e->getFile() .
                ' | LINE: ' . $e->getLine()
            );

            Flash::redirect(
                '/admin/products/create',
                'error',
                'Could not create the product. Please try again.'
            );
        }
    }

    public function edit(): void
    {
        $id      = Request::getId();
        $product = $id ? Product::findForEdit($id) : null;

        if ($product === null) {
            View::notFound();
            return;
        }

        $this->showEditForm($product, $product);
    }

    public function update(): void
    {
        Csrf::check('/admin/products');

        $id      = Request::postId();
        $product = $id ? Product::findForEdit($id) : null;

        if ($product === null) {
            View::notFound();
            return;
        }

        $values = [
            'name'            => Request::post('name'),
            'description'     => Request::post('description'),
            'price'           => Request::post('price'),
            'stock'           => Request::post('stock'),
            'category_id'     => Request::postId('category_id'),
            'manufacturer_id' => Request::postId('manufacturer_id'),
        ];

        $errors = $this->validateBasics($values['name'], $values['description'], $values['price'], $values['stock']);

        if ($values['category_id'] === null || !Category::find($values['category_id'])) {
            $errors[] = 'The selected category was not found.';
        }

        if ($values['manufacturer_id'] === null || !Manufacturer::find($values['manufacturer_id'])) {
            $errors[] = 'The selected manufacturer was not found.';
        }

        $image    = $_FILES['image'] ?? null;
        $newImage = $image !== null && $image['error'] !== UPLOAD_ERR_NO_FILE;

        if ($newImage && ($imageError = $this->imageError($image)) !== null) {
            $errors[] = $imageError;
        }

        if ($errors) {
            $this->showEditForm($product, $values, $errors);
            return;
        }

        $oldImages = [];
        $imagePath = null;
        $pdo       = Database::connection();
        $pdo->beginTransaction();

        try {
            Product::update($id, $values);

            if ($newImage) {
                $oldImages = Product::images($id);
                $imagePath = $this->saveImage($image);
                Product::replaceImage($id, $imagePath);
            }

            $pdo->commit();
        } catch (Throwable $e) {
            $pdo->rollBack();

            if ($imagePath !== null) {
                $this->deleteImages([$imagePath]);
            }

            throw $e;
        }

        $this->deleteImages($oldImages);

        AdminLog::write(
            'update',
            'product',
            $id,
            "{$values['name']}: price {$product['price']} -> {$values['price']}, stock {$product['stock']} -> {$values['stock']}"
        );

        Flash::redirect('/admin/products', 'success', 'Product saved.');
    }

    public function delete(): void
    {
        Csrf::check('/admin/products');

        $id      = Request::postId();
        $product = $id ? Product::findAny($id) : null;

        if ($product === null) {
            View::notFound();
            return;
        }

        $images = Product::images($id);

        Product::delete($id);
        $this->deleteImages($images);

        AdminLog::write('delete', 'product', $id, $product['name']);
        Flash::redirect('/admin/products', 'success', 'Product deleted.');
    }

    public function gallery(): void
    {
        Csrf::check('/admin/products');

        $id        = Request::postId();
        $inGallery = Request::post('in_gallery');

        if ($id === null || !in_array($inGallery, ['0', '1'], true)) {
            Flash::redirect('/admin/products', 'error', 'Invalid request.');
        }

        $product = Product::findAny($id);

        if ($product === null) {
            View::notFound();
            return;
        }

        Product::setGallery($id, $inGallery === '1');

        AdminLog::write($inGallery === '1' ? 'gallery_add' : 'gallery_remove', 'product', $id, $product['name']);
        Flash::redirect('/admin/products', 'success', 'Gallery updated.');
    }

    private function showEditForm(array $product, array $values, array $errors = []): void
    {
        View::render('admin/products/edit', [
            'title'         => 'Edit product',
            'product'       => $product,
            'values'        => $values,
            'errors'        => $errors,
            'categories'    => Category::all(),
            'manufacturers' => Manufacturer::all(),
        ], 'layout_admin');
    }

    private function validateBasics(string $name, string $description, string $price, string $stock): array
    {
        $errors = [];

        if (mb_strlen($name) < 2 || mb_strlen($name) > 200) {
            $errors[] = 'The title must be between 2 and 200 characters long.';
        }

        if ($description === '') {
            $errors[] = 'Enter a product description.';
        }

        if (!is_numeric($price) || (float) $price < 0 || (float) $price > 99999999.99) {
            $errors[] = 'Please provide the correct price.';
        }

        if (!ctype_digit($stock) || (float) $stock > 1000000) {
            $errors[] = 'The quantity must be an integer from 0 to 1000000.';
        }

        return $errors;
    }

    private function imageError(?array $image): ?string
    {
        if (!$image || $image['error'] !== UPLOAD_ERR_OK) {
            return 'Upload a product image.';
        }

        if ($image['size'] > 5 * 1024 * 1024) {
            return 'The image size must not exceed 5 MB.';
        }

        $info = @getimagesize($image['tmp_name']);

        if (!$info || !isset(self::IMAGE_TYPES[$info['mime']])) {
            return 'Only JPG, PNG, and WEBP are allowed.';
        }

        return null;
    }

    // Сохраняет загруженный файл и возвращает путь для img_products
    private function saveImage(array $image): string
    {
        $path = self::IMAGE_DIR . bin2hex(random_bytes(16)) . '.'
              . self::IMAGE_TYPES[getimagesize($image['tmp_name'])['mime']];
        $file = $this->imageFile($path);
        $dir  = dirname($file);

        if (!is_dir($dir) && !mkdir($dir, 0775, true) && !is_dir($dir)) {
            throw new RuntimeException('Could not create the folder: ' . $dir);
        }

        if (!is_writable($dir)) {
            throw new RuntimeException('The folder is not writable: ' . $dir);
        }

        if (!move_uploaded_file($image['tmp_name'], $file)) {
            throw new RuntimeException('Could not save the image.');
        }

        return $path;
    }

    private function imageFile(string $path): string
    {
        return __DIR__ . '/../../../public/' . $path;
    }

    private function deleteImages(array $paths): void
    {
        foreach ($paths as $path) {
            $file = $this->imageFile($path);

            if (str_starts_with($path, self::IMAGE_DIR) && is_file($file)) {
                unlink($file);
            }
        }
    }
}
