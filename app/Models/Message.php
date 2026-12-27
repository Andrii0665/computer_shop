<?php

class Message
{
    public static function create(array $data): void
    {
        Database::run(
            'INSERT INTO messages (product_id, name, email, message)
             VALUES (:product_id, :name, :email, :message)',
            [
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

    public static function find(int $id): ?array
    {
        return Database::one('SELECT id, email FROM messages WHERE id = :id', ['id' => $id]);
    }

    public static function delete(int $id): void
    {
        Database::run('DELETE FROM messages WHERE id = :id', ['id' => $id]);
    }
}
