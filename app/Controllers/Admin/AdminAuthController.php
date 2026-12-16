<?php

class AdminAuthController
{
    public function showLogin(): void
    {
        if (Auth::isAdmin()) {
            View::redirect('/admin');
        }

        $this->renderLogin();
    }

    public function login(): void
    {
        if (!Csrf::verify(Request::post('csrf_token'))) {
            http_response_code(403);
            $this->renderLogin(['csrf' => 'Invalid or expired form token. Please try again.']);
            return;
        }

        $email    = mb_strtolower(Request::post('email'));
        $password = Request::post('password', false);

        $user = User::findByEmail($email);

        if ($user === null || $user['role'] !== 'admin' || (int) $user['is_blocked'] === 1 || !password_verify($password, $user['hash_password'])) {
            $this->renderLogin(['credentials' => 'Invalid email or password.'], ['email' => $email]);
            return;
        }

        Auth::login((int) $user['id']);
        View::redirect('/admin');
    }

    public function logout(): void
    {
        if (!Csrf::verify(Request::post('csrf_token'))) {
            View::redirect('/admin');
        }

        Auth::logout();
        View::redirect('/admin/login');
    }

    private function renderLogin(array $errors = [], array $old = []): void
    {
        View::render('admin/login', [
            'title'  => 'Admin login',
            'errors' => $errors,
            'old'    => $old,
        ], 'layout_plain');
    }
}