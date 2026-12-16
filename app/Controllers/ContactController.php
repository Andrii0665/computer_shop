<?php

class ContactController
{
    public function show(): void
    {
        $this->showForm();
    }

    public function submit(): void
    {
        if (!Csrf::verify(Request::post('csrf_token'))) {
            http_response_code(403);
            $this->showForm(['csrf' => 'Invalid or expired form token. Please try again.']);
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

        if ($errors) {
            $this->showForm($errors, $data);
            return;
        }

        Message::create($data);

        Flash::redirect('/contact', 'success', 'Thank you! Your message has been sent.');
    }

    private function showForm(array $errors = [], array $old = []): void
    {
        View::render('pages/contact', ['title' => 'Contact', 'errors' => $errors, 'old' => $old]);
    }
}