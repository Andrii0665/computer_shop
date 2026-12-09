<?php

class User
{
    public static function findByEmail(string $email): ?array
    {
        $stmt = Database::connection()->prepare(
            'SELECT id, username, email, hash_password, role FROM users WHERE email = :email'
        );
        $stmt->execute(['email' => $email]);

        return $stmt->fetch() ?: null;
    }

    public static function findById(int $id): ?array
    {
        $stmt = Database::connection()->prepare(
            'SELECT id, username, email, role FROM users WHERE id = :id'
        );
        $stmt->execute(['id' => $id]);

        return $stmt->fetch() ?: null;
    }

    public static function create(string $username, string $email, string $password): int
    {
        $hash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = Database::connection()->prepare(
            "INSERT INTO users (username, email, hash_password, role)
             VALUES (:username, :email, :hash, 'user')"
        );
        $stmt->execute([
            'username' => $username,
            'email'    => $email,
            'hash'     => $hash,
        ]);

        return (int) Database::connection()->lastInsertId();
    }
}