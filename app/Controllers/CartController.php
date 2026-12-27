<?php

class CartController
{
    public function show(): void
    {
        $lines = Cart::lines();

        View::render('pages/cart', [
            'title' => 'Cart',
            'lines' => $lines,
            'total' => Cart::total($lines),
        ]);
    }

    public function add(): void
    {
        $id = Request::postId();

        Csrf::check($id ? '/product?id=' . $id : '/catalog');

        $product = $id ? Product::find($id) : null;

        if ($product === null) {
            View::notFound();
            return;
        }

        $quantity = Request::postId('quantity');
        $back     = '/product?id=' . $id;

        if ($quantity === null) {
            Flash::redirect($back, 'error', 'Enter a valid quantity.');
        }

        $stock = (int) $product['stock'];

        if ($quantity > $stock - Cart::quantity($id)) {
            Flash::redirect($back, 'error', "Only $stock in stock, " . Cart::quantity($id) . ' already in your cart.');
        }

        Cart::set($id, Cart::quantity($id) + $quantity);

        Flash::redirect('/cart', 'success', 'Product added to cart.');
    }

    public function update(): void
    {
        Csrf::check('/cart');

        $posted = is_array($_POST['quantity'] ?? null) ? $_POST['quantity'] : [];
        $errors = [];

        foreach (Cart::lines() as $line) {
            $quantity = filter_var(
                $posted[$line['id']] ?? null,
                FILTER_VALIDATE_INT,
                ['options' => ['min_range' => 0]]
            );

            if ($quantity === false) {
                $errors[] = "Enter a valid quantity for \"{$line['name']}\".";
                continue;
            }

            if ($quantity > $line['stock']) {
                $errors[] = "Only {$line['stock']} of \"{$line['name']}\" left in stock.";
                $quantity = $line['stock'];
            }

            Cart::set($line['id'], $quantity);
        }

        if ($errors) {
            Flash::redirect('/cart', 'error', implode(' ', $errors));
        }

        if (Request::post('next') === 'checkout') {
            View::redirect('/checkout');
        }

        Flash::redirect('/cart', 'success', 'Cart updated.');
    }

    public function remove(): void
    {
        Csrf::check('/cart');

        $id = Request::postId();

        if ($id !== null) {
            Cart::set($id, 0);
        }

        Flash::redirect('/cart', 'success', 'Product removed from cart.');
    }
}
