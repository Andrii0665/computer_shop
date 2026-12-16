<?php

class Message
{
    public static function create(array $data): void
    {
        Database::run(
            'INSERT INTO messages (name, email, message) VALUES (:name, :email, :message)',
            ['name' => $data['name'], 'email' => $data['email'], 'message' => $data['message']]
        );
    }
}