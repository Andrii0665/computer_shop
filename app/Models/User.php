<?php

class User
{
    public static function search(array $filters = []): array
    {
        $where  = [];
        $params = [];

        if (!empty($filters['username'])) {
            $where[]            = 'username LIKE :username';
            $params['username'] = '%' . $filters['username'] . '%';
        }

        if (!empty($filters['email'])) {
            $where[]         = 'email LIKE :email';
            $params['email'] = '%' . $filters['email'] . '%';
        }

        if (!empty($filters['role'])) {
            $where[]        = 'role = :role';
            $params['role'] = $filters['role'];
        }

        $sql = 'SELECT id, username, email, role, is_blocked, created_at FROM users';

        if ($where) {
            $sql .= ' WHERE ' . implode(' AND ', $where);
        }

        return Database::all($sql . ' ORDER BY username', $params);
    }

    // Только для входа: единственное место, где читается хеш пароля
    public static function findByEmail(string $email): ?array
    {
        return Database::one(
            'SELECT id, username, email, hash_password, role, is_blocked FROM users WHERE email = :email',
            ['email' => $email]
        );
    }

    public static function findById(int $id): ?array
    {
        return Database::one(
            'SELECT id, username, email, role, is_blocked FROM users WHERE id = :id',
            ['id' => $id]
        );
    }

    public static function create(string $username, string $email, string $password): int
    {
        return Database::insert(
            "INSERT INTO users (username, email, hash_password, role) VALUES (:username, :email, :hash, 'user')",
            ['username' => $username, 'email' => $email, 'hash' => password_hash($password, PASSWORD_DEFAULT)]
        );
    }

    public static function changeRole(int $id, string $role): ?string
    {
        $pdo = Database::connection();
        $pdo->beginTransaction();

        $user  = Database::one('SELECT id, role FROM users WHERE id = :id FOR UPDATE', ['id' => $id]);
        $error = null;

        if ($user === null) {
            $error = 'User not found.';
        } elseif ($user['role'] === $role) {
            $error = 'The user already has this role.';
        } elseif ($user['role'] === 'admin' && self::activeAdmins() <= 1) {
            $error = 'Cannot remove the last administrator.';
        }

        if ($error === null) {
            Database::run('UPDATE users SET role = :role WHERE id = :id', ['role' => $role, 'id' => $id]);
            $pdo->commit();
        } else {
            $pdo->rollBack();
        }

        return $error;
    }

    public static function setBlocked(int $id, bool $blocked): ?string
    {
        $pdo = Database::connection();
        $pdo->beginTransaction();

        $user  = Database::one('SELECT id, role, is_blocked FROM users WHERE id = :id FOR UPDATE', ['id' => $id]);
        $error = null;

        if ($user === null) {
            $error = 'User not found.';
        } elseif ((int) $user['is_blocked'] === (int) $blocked) {
            $error = 'Nothing to change.';
        } elseif ($blocked && $user['role'] === 'admin' && self::activeAdmins() <= 1) {
            $error = 'Cannot block the last active administrator.';
        }

        if ($error === null) {
            Database::run('UPDATE users SET is_blocked = :blocked WHERE id = :id', ['blocked' => (int) $blocked, 'id' => $id]);
            $pdo->commit();
        } else {
            $pdo->rollBack();
        }

        return $error;
    }

    public static function delete(int $id): ?string
    {
        $user = self::findById($id);

        if ($user === null) {
            return 'User not found.';
        }

        if ($user['role'] === 'admin') {
            return 'Demote the administrator to user before deleting.';
        }

        Database::run("DELETE FROM users WHERE id = :id AND role = 'user'", ['id' => $id]);

        return null;
    }

    private static function activeAdmins(): int
    {
        return count(Database::all("SELECT id FROM users WHERE role = 'admin' AND is_blocked = 0 FOR UPDATE"));
    }
}