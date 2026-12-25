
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

    // Скрытие / отображение товара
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

    // Изменение процентной скидки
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
}
