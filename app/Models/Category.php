<?php

class Category
{
    public static function all(): array
    {
        $stmt = Database::connection()->query(
            'SELECT * FROM categories'
        );

        return $stmt->fetchAll();
    }
}