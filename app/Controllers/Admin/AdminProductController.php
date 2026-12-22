<?php

class AdminProductController
{
    private const PER_PAGE = 20;

    public function index(): void
    {
        $filters = [
            'name'         => mb_substr(Request::get('name'), 0, 100),
            'category'     => (int) Request::get('category'),
            'manufacturer' => (int) Request::get('manufacturer'),
        ];
    
        $total = Product::count($filters, false);
        [$page, $pages, $offset] = Paginator::calc($total, Request::page(), self::PER_PAGE);
    
        View::render('admin/products/product', [
            'title'         => 'Products',
            'products'      => Product::search($filters, false, self::PER_PAGE, $offset),
            'categories'    => Category::all(),
            'manufacturers' => Manufacturer::all(),
            'filters'       => $filters,
            'total'         => $total,
            'page'          => $page,
            'pages'         => $pages,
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