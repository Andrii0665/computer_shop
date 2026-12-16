<?php

class AdminUsersController
{
    public function index(): void
    {
        $role = Request::get('role');

        $filters = [
            'username' => mb_substr(Request::get('username'), 0, 50),
            'email'    => mb_substr(Request::get('email'), 0, 100),
            'role'     => in_array($role, ['user', 'admin'], true) ? $role : '',
        ];

        View::render('admin/users/user', [
            'title'     => 'Users',
            'users'     => User::search($filters),
            'filters'   => $filters,
            'currentId' => $this->myId(),
        ], 'layout_admin');
    }

    public function changeRole(): void
    {
        Csrf::check('/admin/users');

        $id   = Request::postId();
        $role = Request::post('role');

        if ($id === null || !in_array($role, ['user', 'admin'], true)) {
            Flash::redirect('/admin/users', 'error', 'Invalid request.');
        }

        if ($id === $this->myId()) {
            Flash::redirect('/admin/users', 'error', 'You cannot change your own role.');
        }

        $error = User::changeRole($id, $role);

        if ($error) {
            Flash::redirect('/admin/users', 'error', $error);
        }

        AdminLog::write('change_role', 'user', $id, "role -> $role");
        Flash::redirect('/admin/users', 'success', 'Role updated.');
    }

    public function block(): void
    {
        Csrf::check('/admin/users');

        $id      = Request::postId();
        $blocked = Request::post('blocked');

        if ($id === null || !in_array($blocked, ['0', '1'], true)) {
            Flash::redirect('/admin/users', 'error', 'Invalid request.');
        }

        if ($id === $this->myId()) {
            Flash::redirect('/admin/users', 'error', 'You cannot block yourself.');
        }

        $error = User::setBlocked($id, $blocked === '1');

        if ($error) {
            Flash::redirect('/admin/users', 'error', $error);
        }

        AdminLog::write($blocked === '1' ? 'block' : 'unblock', 'user', $id);
        Flash::redirect('/admin/users', 'success', $blocked === '1' ? 'User blocked.' : 'User unblocked.');
    }

    public function delete(): void
    {
        Csrf::check('/admin/users');

        $id = Request::postId();

        if ($id === null) {
            Flash::redirect('/admin/users', 'error', 'Invalid request.');
        }

        if ($id === $this->myId()) {
            Flash::redirect('/admin/users', 'error', 'You cannot delete yourself.');
        }

        $error = User::delete($id);

        if ($error) {
            Flash::redirect('/admin/users', 'error', $error);
        }

        AdminLog::write('delete', 'user', $id);
        Flash::redirect('/admin/users', 'success', 'User deleted.');
    }

    private function myId(): int
    {
        return (int) Auth::user()['id'];
    }
}