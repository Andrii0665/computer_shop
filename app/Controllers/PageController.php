
<?php

class PageController
{
    public function home(): void
    {
        $sections = [

            [
                'title' => 'Latest products',
                'type' => 'grid',
                'columns' => 4,
                'source' => 'latest',
                'limit' => 8,
            ],

            // ROW: ноутбуки
            [
                'title' => 'Laptops',
                'type' => 'row',
                'category' => 'laptopy',
                'limit' => 8,
            ],

            [
                'title' => 'Graphics cards',
                'type' => 'row',
                'category' => 'karty-graficzne',
                'limit' => 8,
            ],

            [
                'title' => 'Special offers',
                'type' => 'grid',
                'columns' => 3,
                'source' => 'discounts',
                'limit' => 6,
            ],

            [
                'title' => 'Monitors',
                'type' => 'row',
                'category' => 'monitory',
                'limit' => 8,
            ],

        ];

        foreach ($sections as &$section) {

            $limit = (int) ($section['limit'] ?? 8);

            if ($section['type'] === 'row') {

                $section['products'] =
                    Product::byCategorySlug(
                        $section['category'],
                        $limit
                    );

            } elseif ($section['source'] === 'discounts') {

                $section['products'] =
                    Product::discounted($limit);

            } else {

                $section['products'] =
                    Product::latest($limit);

            }

            $section['columns'] = max(
                1,
                min(4, (int) ($section['columns'] ?? 4))
            );
        }

        unset($section);

        View::render('pages/home', [
            'title' => 'Home',
            'sections' => $sections
        ]);
    }

    public function gallery(): void
    {
        View::render('pages/gallery', [
            'title' => 'Gallery',
            'products' => Product::gallery()
        ]);
    }

    public function promotions(): void
    {
        View::render('pages/promotions', [
            'title' => 'Promotions',
            'products' => Product::discounted(50)
        ]);
    }

    public function catalog(): void
    {
        $products = Product::search([
            'category' => (int) Request::get('category'),
            'manufacturer' => (int) Request::get('manufacturer')
        ]);

        View::render('pages/catalog', [
            'title' => 'Catalog',
            'products' => $products
        ]);
    }

    public function product(): void
    {
        $id = Request::getId();

        $product = $id
            ? Product::find($id)
            : null;

        if ($product === null) {
            View::notFound();
            return;
        }

        View::render('pages/product', [
            'title' => $product['name'],
            'product' => $product
        ]);
    }

        public function addToGallery(): void
    {
        $id = (int) Request::post('product_id');

        if (!Auth::check()) {
            Flash::redirect('/login', 'error', 'Please log in first.');
            return;
        }

        Csrf::check('/product?id=' . $id);

        if ($id <= 0 || Product::find($id) === null) {
            View::notFound();
            return;
        }

        Product::addToGallery($id);

        Flash::redirect(
            '/product?id=' . $id,
            'success',
            'Product added to gallery.'
        );
    }
}
