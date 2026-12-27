<?php

class Message
{
    public static function create(array $data): void
    {
        Database::run(
            'INSERT INTO messages (user_id, product_id, name, email, message)
             VALUES (:user_id, :product_id, :name, :email, :message)',
            [
                'user_id'    => $data['user_id'],
                'product_id' => $data['product_id'],
                'name'       => $data['name'],
                'email'      => $data['email'],
                'message'    => $data['message'],
            ]
        );
    }

    public static function all(): array
    {
        return Database::all(
            'SELECT m.id, m.product_id, m.name, m.email, m.message, m.created_at, p.name AS product
             FROM messages m
             LEFT JOIN products p ON p.id = m.product_id
             ORDER BY m.id DESC'
        );
    }

    public static function forUser(int $userId, ?int $productId = null): array
    {
        $sql = 'SELECT m.message, m.created_at, p.name AS product
                FROM messages m
                LEFT JOIN products p ON p.id = m.product_id
                WHERE m.user_id = :user_id';

        $params = ['user_id' => $userId];

        if ($productId !== null) {
            $sql .= ' AND m.product_id = :product_id';
            $params['product_id'] = $productId;
        }

        return Database::all($sql . ' ORDER BY m.id DESC', $params);
    }

    public static function find(int $id): ?array
    {
        return Database::one('SELECT id, email FROM messages WHERE id = :id', ['id' => $id]);
    }

    public static function delete(int $id): void
    {
        Database::run('DELETE FROM messages WHERE id = :id', ['id' => $id]);
    }
}
