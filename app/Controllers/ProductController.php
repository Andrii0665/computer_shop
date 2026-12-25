<?php

class ProductController
{
    public function showCreate(): void
    {
        if (!Auth::check()) {
            View::redirect('/login');
        }

        $this->renderCreate();
    }

    public function create(): void
    {
        if (!Auth::check()) {
            View::redirect('/login');
        }

        if (!Csrf::verify(Request::post('csrf_token'))) {
            http_response_code(403);

            $this->renderCreate([
                'csrf' => 'Invalid or expired form token.'
            ]);

            return;
        }

        $data = [
            'name'            => Request::post('name'),
            'description'     => Request::post('description'),
            'price'           => Request::post('price'),
            'stock'           => Request::post('stock'),
            'category_id'     => Request::post('category_id'),
            'manufacturer_id' => Request::post('manufacturer_id'),
        ];

        $errors = Validator::validate(
            $data,
            [
                'name'        => ['required', 'min:3', 'max:200'],
                'description' => ['required', 'min:10', 'max:5000'],
                'price'       => ['required'],
                'stock'       => ['required'],
                'category_id' => ['required'],
                'manufacturer_id' => ['required'],
            ]
        );

        if (!isset($errors['price'])) {
            if (!is_numeric($data['price']) || (float) $data['price'] <= 0) {
                $errors['price'] = 'Enter a valid price.';
            }
        }

        if (!isset($errors['stock'])) {
            if (filter_var($data['stock'], FILTER_VALIDATE_INT) === false
                || (int) $data['stock'] < 0) {
                $errors['stock'] = 'Enter a valid stock quantity.';
            }
        }

        if (!isset($errors['category_id'])
            && Category::find((int) $data['category_id']) === null) {
            $errors['category_id'] = 'Select a valid category.';
        }

        if (!isset($errors['manufacturer_id'])
            && Manufacturer::find((int) $data['manufacturer_id']) === null) {
            $errors['manufacturer_id'] = 'Select a valid manufacturer.';
        }

        if (!empty($errors)) {
            $this->renderCreate($errors, $data);
            return;
        }

        $imagePath = null;
        $uploadedFile = null;

        if (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {

            $file = $_FILES['image'];

            if ($file['error'] !== UPLOAD_ERR_OK) {
                $errors['image'] = 'Image upload failed.';
            } elseif ($file['size'] > 5 * 1024 * 1024) {
                $errors['image'] = 'Maximum image size is 5 MB.';
            } else {
                $finfo = new finfo(FILEINFO_MIME_TYPE);
                $mime = $finfo->file($file['tmp_name']);

                $allowed = [
                    'image/jpeg' => 'jpg',
                    'image/png'  => 'png',
                    'image/webp' => 'webp',
                ];

                if (!isset($allowed[$mime])) {
                    $errors['image'] = 'Only JPG, PNG and WEBP images are allowed.';
                } else {
                    $directory = __DIR__ . '/../../public/uploads/products';

                    if (!is_dir($directory)) {
                        mkdir($directory, 0755, true);
                    }

                    $filename = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];

                    if (!move_uploaded_file($file['tmp_name'], $directory . '/' . $filename)) {
                        $errors['image'] = 'Could not save image.';
                    } else {
                        $imagePath = 'uploads/products/' . $filename;
                        $uploadedFile = $directory . '/' . $filename;
                    }
                }
            }
        }

        if (!empty($errors)) {
            $this->renderCreate($errors, $data);
            return;
        }

        try {
            Product::createByUser(
                $data,
                (int) Auth::user()['id'],
                $imagePath
            );

        } catch (Throwable $e) {
            if ($uploadedFile !== null && file_exists($uploadedFile)) {
                unlink($uploadedFile);
            }

            throw $e;
        }

        Flash::redirect('/gallery', 'success', 'Product successfully added.');
    }

    private function renderCreate(array $errors = [], array $old = []): void
    {
        View::render('pages/product_create', [
            'title'        => 'Add product',
            'errors'       => $errors,
            'old'          => $old,
            'categories'   => Category::all(),
            'manufacturers' => Manufacturer::all(),
        ]);
    }
}
