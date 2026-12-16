<?php

class PageController
{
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
        $products = Product::search([
            'category'     => (int) Request::get('category'),
            'manufacturer' => (int) Request::get('manufacturer'),
        ]);

        View::render('pages/catalog', ['title' => 'Catalog', 'products' => $products]);
    }

    public function product(): void
    {
        $id      = Request::getId();
        $product = $id ? Product::find($id) : null;

        if ($product === null) {
            View::notFound();
            return;
        }

        View::render('pages/product', ['title' => $product['name'], 'product' => $product]);
    }
}