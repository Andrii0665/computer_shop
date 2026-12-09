<?php

class ContactController
{
    public function show(): void
    {
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);

        $this->renderForm([], [], $flash);
    }

    public function submit(): void
    {
        if (!Csrf::verify(Request::post('csrf_token'))) {
            http_response_code(403);
            $this->renderForm(['csrf' => 'Invalid or expired form token. Please try again.']);
            return;
        }

        $data = [
            'name'    => Request::post('name'),
            'email'   => mb_strtolower(Request::post('email')),
            'message' => Request::post('message'),
        ];

        $errors = Validator::validate($data, [
            'name'    => ['required', 'min:2', 'max:50'],
            'email'   => ['required', 'email', 'max:100'],
            'message' => ['required', 'min:10', 'max:1000'],
        ]);

        if (!empty($errors)) {
            $this->renderForm($errors, $data);
            return;
        }

        Message::create($data);

        $_SESSION['flash'] = 'Thank you! Your message has been sent.';
        View::redirect('/contact');
    }

    private function renderForm(array $errors = [], array $old = [], ?string $flash = null): void
    {
        View::render('pages/contact', [
            'title'  => 'Contact',
            'errors' => $errors,
            'old'    => $old,
            'flash'  => $flash,
        ]);
    }
}