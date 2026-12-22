<?php

class Request
{
    public static function post(string $key, bool $trim = true): string
    {
        $value = $_POST[$key] ?? '';

        if (!is_string($value)) {
            return '';
        }

        return $trim ? trim($value) : $value;
    }

    public static function get(string $key): string
    {
        $value = $_GET[$key] ?? '';

        return is_string($value) ? trim($value) : '';
    }

    public static function postId(string $key = 'id'): ?int
    {
        $id = filter_var(self::post($key), FILTER_VALIDATE_INT);

        return ($id !== false && $id > 0) ? $id : null;
    }

    public static function getId(string $key = 'id'): ?int
    {
        $id = filter_var(self::get($key), FILTER_VALIDATE_INT);

        return ($id !== false && $id > 0) ? $id : null;
    }

    public static function getNumber(string $key): ?float
    {
        $value = self::get($key);
    
        if (!is_numeric($value) || !is_finite((float) $value) || (float) $value < 0) {
            return null;
        }
    
        return (float) $value;
    }

    public static function page(): int
    {
        return max(1, (int) self::get('page'));
    }
}