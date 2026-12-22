<?php

class PageController
{
    private const PER_PAGE = 9;

    public function home(): void
    {
        View::render('pages/home', ['title' => 'Home']);
    }

    public function gallery(): void
    {
        View::render('pages/gallery', ['title' => 'Gallery']);
    }

    public function promotions(): void
    {
        View::render('pages/promotions', ['title' => 'Promotions']);
    }

    public function catalog(): void
    {
        $filters = [
            'name'         => mb_substr(Request::get('name'), 0, 100),
            'category'     => (int) Request::get('category'),
            'manufacturer' => (int) Request::get('manufacturer'),
            'price_min'    => Request::getNumber('price_min'),
            'price_max'    => Request::getNumber('price_max'),
            'sort'         => Request::get('sort'),
        ];

        $total = Product::count($filters);
        [$page, $pages, $offset] = Paginator::calc($total, Request::page(), self::PER_PAGE);

        View::render('pages/catalog', [
            'title'         => 'Catalog',
            'products'      => Product::search($filters, true, self::PER_PAGE, $offset),
            'categories'    => Category::all(),
            'manufacturers' => Manufacturer::all(),
            'filters'       => $filters,
            'total'         => $total,
            'page'          => $page,
            'pages'         => $pages,
        ]);
    }

    public function product(): void
    {
        $product = $this->findProduct();

        if ($product === null) {
            View::notFound();
            return;
        }

        View::render('pages/product', ['title' => $product['name'], 'product' => $product]);
    }

    public function productFragment(): void
    {
        $product = $this->findProduct();

        if ($product === null) {
            http_response_code(404);
            echo '<p>Product not found.</p>';
            return;
        }

        View::fragment('pages/product_fragment', ['product' => $product]);
    }

    public function productJson(): void
    {
        $product = $this->findProduct();

        if ($product === null) {
            View::json(['error' => 'Product not found'], 404);
            return;
        }

        View::json([
            'id'           => (int) $product['id'],
            'name'         => $product['name'],
            'category'     => $product['category'],
            'manufacturer' => $product['manufacturer'],
            'price'        => (float) $product['price'],
            'stock'        => (int) $product['stock'],
            'description'  => (string) $product['description'],
        ]);
    }

    private function findProduct(): ?array
    {
        $id = Request::getId();

        return $id ? Product::find($id) : null;
    }
}