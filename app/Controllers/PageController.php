<?php

class PageController
{
    public function home(): void
    {
        $sections = [

            [
                'title'   => 'Latest products',
                'type'    => 'grid',
                'columns' => 4,
                'source'  => 'latest',
                'limit'   => 8,
            ],

            [
                'title'    => 'Laptops',
                'type'     => 'row',
                'category' => 'laptopy',
                'limit'    => 8,
            ],

            [
                'title'    => 'Graphics cards',
                'type'     => 'row',
                'category' => 'karty-graficzne',
                'limit'    => 8,
            ],

            [
                'title'   => 'Special offers',
                'type'    => 'grid',
                'columns' => 3,
                'source'  => 'discounts',
                'limit'   => 6,
            ],

            [
                'title'    => 'Monitors',
                'type'     => 'row',
                'category' => 'monitory',
                'limit'    => 8,
            ],

        ];

        foreach ($sections as &$section) {

            $limit = (int) ($section['limit'] ?? 8);

            if ($section['type'] === 'row') {
                $section['products'] = Product::byCategorySlug($section['category'], $limit);
            } elseif ($section['source'] === 'discounts') {
                $section['products'] = Product::discounted($limit);
            } else {
                $section['products'] = Product::latest($limit);
            }

            $section['columns'] = max(1, min(4, (int) ($section['columns'] ?? 4)));
        }

        unset($section);

        View::render('pages/home', $this->withSidebar([
            'title'    => 'Home',
            'sections' => $sections,
        ]));
    }

    public function gallery(): void
    {
        View::render('pages/gallery', $this->withSidebar([
            'title'  => 'Gallery',
            'photos' => Product::gallery(),
        ]));
    }

    public function promotions(): void
    {
        View::render('pages/promotions', $this->withSidebar([
            'title'    => 'Promotions',
            'products' => Product::discounted(50),
        ]));
    }

    public function catalog(): void
    {
        $products = Product::search([
            'name'         => mb_substr(Request::get('name'), 0, 100),
            'categories'   => Request::getIds('category'),
            'manufacturer' => (int) Request::get('manufacturer'),
        ]);

        View::render('pages/catalog', $this->withSidebar([
            'title'    => 'Catalog',
            'products' => $products,
        ]));
    }

    public function product(): void
    {
        $id      = Request::getId();
        $product = $id ? Product::find($id) : null;

        if ($product === null) {
            View::notFound();
            return;
        }

        $user = Auth::user();

        View::render('pages/product', [
            'title'    => $product['name'],
            'product'  => $product,
            'messages' => $user ? Message::forUser((int) $user['id'], (int) $product['id']) : [],
        ]);
    }

    public function productFragment(): void
    {
        $id      = Request::getId();
        $product = $id ? Product::find($id) : null;

        if ($product === null) {
            http_response_code(404);
            echo '<p>Product not found.</p>';
            return;
        }

        View::fragment('pages/product_fragment', ['product' => $product]);
    }

    public function productJson(): void
    {
        $id      = Request::getId();
        $product = $id ? Product::find($id) : null;

        if ($product === null) {
            View::json(['error' => 'Product not found'], 404);
            return;
        }

        View::json([
            'id'               => (int) $product['id'],
            'name'             => $product['name'],
            'category'         => $product['category'],
            'manufacturer'     => $product['manufacturer'],
            'price'            => (float) $product['price'],
            'discount_percent' => (int) $product['discount_percent'],
            'sale_price'       => (float) $product['sale_price'],
            'stock'            => (int) $product['stock'],
            'description'      => (string) $product['description'],
        ]);
    }

    private function withSidebar(array $data): array
    {
        $data['sideCategories'] = Category::all();

        return $data;
    }
}