<?php

class AuthController
{
    public function showRegister(): void
    {
        $this->rememberReturn();
        $this->renderRegister();
    }

    public function register(): void
    {
        if (!Csrf::verify(Request::post('csrf_token'))) {
            http_response_code(403);
            $this->renderRegister(['csrf' => 'Invalid or expired form token. Please try again.']);
            return;
        }

        $username = Request::post('username');
        $email    = mb_strtolower(Request::post('email'));
        $password = Request::post('password', false);
        $confirm  = Request::post('password_confirm', false);

        $errors = Validator::validate(
            ['username' => $username, 'email' => $email, 'password' => $password],
            [
                'username' => ['required', 'min:3', 'max:30'],
                'email'    => ['required', 'email', 'max:100'],
                'password' => ['required', 'min:8', 'max:72'],
            ]
        );

        if (!isset($errors['password']) && $password !== $confirm) {
            $errors['password_confirm'] = 'Passwords do not match.';
        }

        if (!isset($errors['email']) && User::findByEmail($email) !== null) {
            $errors['email'] = 'This email is already registered.';
        }

        if (!empty($errors)) {
            $this->renderRegister($errors, ['username' => $username, 'email' => $email]);
            return;
        }

        $id = User::create($username, $email, $password);

        Auth::login($id);
        $this->redirectAfterLogin();
    }

    public function showLogin(): void
    {
        $this->rememberReturn();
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

        if ($user === null || !password_verify($password, $user['hash_password'])) {
            $this->renderLogin(['credentials' => 'Invalid email or password.'], ['email' => $email]);
            return;
        }

        if ((int) $user['is_blocked'] === 1) {
            $this->renderLogin(['credentials' => 'This account is blocked.'], ['email' => $email]);
            return;
        }

        Auth::login((int) $user['id']);
        $this->redirectAfterLogin();
    }

    public function logout(): void
    {
        if (!Csrf::verify(Request::post('csrf_token'))) {
            View::redirect('/');
        }

        Auth::logout();
        View::redirect('/');
    }

    private function rememberReturn(): void
    {
        $returnTo = Request::get('return');

        if (preg_match('~^/(contact|product\?id=\d+)$~D', $returnTo)) {
            $_SESSION['after_login'] = $returnTo;
        }
    }

    private function redirectAfterLogin(): void
    {
        $path = $_SESSION['after_login'] ?? '/';
        unset($_SESSION['after_login']);

        View::redirect($path);
    }

    private function renderRegister(array $errors = [], array $old = []): void
    {
        View::render('pages/register', [
            'title'  => 'Register',
            'errors' => $errors,
            'old'    => $old,
        ]);
    }

    private function renderLogin(array $errors = [], array $old = []): void
    {
        View::render('pages/login', [
            'title'  => 'Login',
            'errors' => $errors,
            'old'    => $old,
        ]);
    }
}