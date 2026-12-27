
<?php

class AdminProductController
{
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

        $errors = [];

        if (mb_strlen($name) < 2 || mb_strlen($name) > 200) {
            $errors[] = 'The title must be between 2 and 200 characters long.';
        }

        if ($description === '') {
            $errors[] = 'Enter a product description.';
        }

        if (!is_numeric($priceRaw) || (float)$priceRaw < 0) {
            $errors[] = 'Please provide the correct price.';
        }

        if (!ctype_digit($stockRaw) || (int)$stockRaw < 0) {
            $errors[] = 'The quantity must be an integer greater than or equal to 0.';
        }

        if ($categoryId === null && $newCategory === '') {
            $errors[] = 'Select a category or create a new one.';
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

        if (!$image || $image['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'Загрузите изображение товара.';
        } elseif ($image['size'] > 5 * 1024 * 1024) {
            $errors[] = 'The image size must not exceed 5 MB.';
        } else {
            $info = @getimagesize($image['tmp_name']);
            $mime = $info['mime'] ?? '';

            if (!$info || !in_array($mime, [
                'image/jpeg',
                'image/png',
                'image/webp'
            ], true)) {
                $errors[] = 'Only JPG, PNG, and WEBP are allowed.';
            }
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

            $uploadDir = __DIR__ . '/../../../public/uploads/products';

            if (!is_dir($uploadDir)) {
                if (!mkdir($uploadDir, 0775, true) && !is_dir($uploadDir)) {
                    throw new RuntimeException(
                        'Не удалось создать папку: ' . $uploadDir
                    );
                }
            }
            
            if (!is_writable($uploadDir)) {
                throw new RuntimeException(
                    'Нет прав на запись в папку: ' . $uploadDir
                );
            }

            $info = getimagesize($image['tmp_name']);
            $extensions = [
                'image/jpeg' => 'jpg',
                'image/png' => 'png',
                'image/webp' => 'webp'
            ];

            $extension = $extensions[$info['mime']];
            $filename = bin2hex(random_bytes(16)) . '.' . $extension;

            $fullPath = $uploadDir . '/' . $filename;

            if (!move_uploaded_file($image['tmp_name'], $fullPath)) {
                throw new RuntimeException('Не удалось сохранить изображение.');
            }

            $savedFile = $fullPath;

            Database::insert(
                'INSERT INTO img_products
                (product_id, img_path, is_main)
                VALUES (:product_id, :img_path, 1)',
                [
                    'product_id' => $productId,
                    'img_path' => 'uploads/products/' . $filename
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
                'ОШИБКА: ' . $e->getMessage()
            );
        }
    }
}
