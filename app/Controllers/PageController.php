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
        $categoryId     = (int) ($_GET['category'] ?? 0);
        $manufacturerId = (int) ($_GET['manufacturer'] ?? 0);

        if ($categoryId > 0) {
            $products = Product::byCategory($categoryId);
        } elseif ($manufacturerId > 0) {
            $products = Product::byManufacturer($manufacturerId);
        } else {
            $products = Product::all();
        }

        View::render('pages/catalog', ['title' => 'Catalog', 'products' => $products]);
    }

    public function product(): void
    {
        $id      = (int) ($_GET['id'] ?? 0);
        $product = Product::find($id);

        if ($product === null) {
            http_response_code(404);
            View::render('pages/404', ['title' => '404']);
            return;
        }

        View::render('pages/product', [
            'title'   => $product['name'],
            'product' => $product,
        ]);
    }
}