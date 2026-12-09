<?php

class Message
{
    public static function create(array $data): void
    {

        if (!isset($data['name']) || !isset($data['email']) || !isset($data['message'])) {
            throw new InvalidArgumentException('Missing required fields for message creation.');
        }
        $stmt = Database::connection()->prepare(
            'INSERT INTO messages (name, email, message) VALUES (:name, :email, :message)'
        );

        $stmt->execute([
            'name'    => $data['name'],
            'email'   => $data['email'],
            'message' => $data['message'],
        ]);
    }
}