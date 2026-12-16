<?php

class AdminProductController
{
    public function index(): void
    {
        View::render('admin/products/product', [
            'title'    => 'Products',
            'products' => Product::search([], false),
        ], 'layout_admin');
    }

    public function toggle(): void
    {
        Csrf::check('/admin/products');

        $id     = Request::postId();
        $active = Request::post('active');

        if ($id === null || !in_array($active, ['0', '1'], true)) {
            Flash::redirect('/admin/products', 'error', 'Invalid request.');
        }

        $product = Product::findAny($id);

        if ($product === null) {
            View::notFound();
            return;
        }

        Product::setActive($id, $active === '1');

        AdminLog::write($active === '1' ? 'show' : 'hide', 'product', $id, $product['name']);
        Flash::redirect('/admin/products', 'success', 'Product "' . $product['name'] . '" updated.');
    }
}