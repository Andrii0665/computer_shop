<?php

class OrderController
{
    public function showCheckout(): void
    {
        $this->requireLogin('/checkout');

        $user = Auth::user();

        $this->renderCheckout([], ['customer_name' => $user['username'], 'email' => $user['email']]);
    }

    public function checkout(): void
    {
        $this->requireLogin('/checkout');

        $data = [
            'customer_name' => Request::post('customer_name'),
            'email'         => mb_strtolower(Request::post('email')),
            'phone'         => Request::post('phone'),
            'address'       => Request::post('address'),
            'city'          => Request::post('city'),
            'postal_code'   => Request::post('postal_code'),
            'comment'       => Request::post('comment'),
        ];

        if (!Csrf::verify(Request::post('csrf_token'))) {
            http_response_code(403);
            $this->renderCheckout(['csrf' => 'Invalid or expired form token. Please try again.'], $data);
            return;
        }

        $errors = Validator::validate($data, [
            'customer_name' => ['required', 'min:3', 'max:100'],
            'email'         => ['required', 'email', 'max:100'],
            'phone'         => ['required'],
            'address'       => ['required', 'min:5', 'max:200'],
            'city'          => ['required', 'min:2', 'max:100'],
            'postal_code'   => ['required'],
            'comment'       => ['max:500'],
        ]);

        if (!isset($errors['phone']) && !preg_match('/^\+?[0-9][0-9 -]{7,17}[0-9]$/D', $data['phone'])) {
            $errors['phone'] = 'Enter a valid phone number.';
        }

        if (!isset($errors['postal_code']) && !preg_match('/^\d{2}-\d{3}$/D', $data['postal_code'])) {
            $errors['postal_code'] = 'Use the format 00-000.';
        }

        if ($errors) {
            $this->renderCheckout($errors, $data);
            return;
        }

        [$orderId, $error] = Order::place(
            (int) Auth::user()['id'],
            $data,
            Cart::quantities(),
            Request::post('expected_total')
        );

        if ($error !== null) {
            $this->renderCheckout(['order' => $error], $data);
            return;
        }

        Cart::clear();

        Flash::redirect('/order?id=' . $orderId, 'success', 'Thank you! Your order has been placed.');
    }

    public function index(): void
    {
        $this->requireLogin('/orders');

        View::render('pages/orders', [
            'title'  => 'My orders',
            'orders' => Order::forUser((int) Auth::user()['id']),
        ]);
    }

    public function show(): void
    {
        $this->requireLogin('/orders');

        $id    = Request::getId();
        $order = $id ? Order::find($id) : null;

        // Чужой заказ выглядит так же, как несуществующий
        if ($order === null || (int) $order['user_id'] !== (int) Auth::user()['id']) {
            View::notFound();
            return;
        }

        View::render('pages/order', [
            'title' => 'Order #' . $order['id'],
            'order' => $order,
            'items' => Order::items((int) $order['id']),
        ]);
    }

    private function requireLogin(string $returnTo): void
    {
        if (!Auth::check()) {
            $_SESSION['after_login'] = $returnTo;
            Flash::redirect('/login', 'error', 'Please log in first.');
        }
    }

    private function renderCheckout(array $errors, array $old): void
    {
        $lines = Cart::lines();

        if (!$lines) {
            Flash::redirect('/cart', 'error', 'Your cart is empty.');
        }

        View::render('pages/checkout', [
            'title'  => 'Checkout',
            'lines'  => $lines,
            'total'  => Cart::total($lines),
            'errors' => $errors,
            'old'    => $old,
        ]);
    }
}
