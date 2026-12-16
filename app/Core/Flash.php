<?php

class Flash
{
    public static function set(string $type, string $message): void
    {
        $_SESSION['flash_messages'][] = ['type' => $type, 'message' => $message];
    }

    public static function all(): array
    {
        $messages = $_SESSION['flash_messages'] ?? [];
        unset($_SESSION['flash_messages']);

        return $messages;
    }

    public static function redirect(string $path, string $type, string $message): void
    {
        self::set($type, $message);
        View::redirect($path);
    }
}