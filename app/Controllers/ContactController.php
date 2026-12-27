<?php

class ContactController
{
    public function show(): void
    {
        $this->showForm();
    }

    public function submit(): void
    {
        $productId = Request::postId('product_id');
        $product   = $productId ? Product::find($productId) : null;
        $returnTo  = $product !== null ? '/product?id=' . $product['id'] : '/contact';

        if (!Csrf::verify(Request::post('csrf_token'))) {
            http_response_code(403);
            $this->showForm(['csrf' => 'Invalid or expired form token. Please try again.'], [], $product);
            return;
        }

        $user = Auth::user();

        if ($user === null) {
            $_SESSION['after_login'] = $returnTo;
            Flash::redirect('/login', 'error', 'Please log in to send us a message.');
        }

        $data = [
            'user_id'    => (int) $user['id'],
            'product_id' => $product['id'] ?? null,
            'name'       => $user['username'],
            'email'      => $user['email'],
            'message'    => Request::post('message'),
        ];

        $errors = Validator::validate($data, [
            'message' => ['required', 'min:10', 'max:1000'],
        ]);

        if ($errors) {
            $this->showForm($errors, $data, $product);
            return;
        }

        Message::create($data);

        Flash::redirect($returnTo, 'success', 'Your message has been sent. You can see it below.');
    }

    private function showForm(array $errors = [], array $old = [], ?array $product = null): void
    {
        $user = Auth::user();

        View::render('pages/contact', [
            'title'    => 'Contact',
            'errors'   => $errors,
            'old'      => $old,
            'product'  => $product,
            'messages' => $user ? Message::forUser((int) $user['id'], $product['id'] ?? null) : [],
        ]);
    }
}
