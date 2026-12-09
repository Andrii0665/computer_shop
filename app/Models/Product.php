
<?php

class Product
{
    public static function all(): array
    {
        return Database::connection()
            ->query('SELECT * FROM v_products_full ORDER BY name')
            ->fetchAll();
    }

    public static function byCategory(int $id): array
    {
        $stmt = Database::connection()->prepare(
            'SELECT * FROM v_products_full WHERE category_id = :id ORDER BY name'
        );
        $stmt->execute(['id' => $id]);
        return $stmt->fetchAll();
    }

    public static function byManufacturer(int $id): array
    {
        $stmt = Database::connection()->prepare(
            'SELECT * FROM v_products_full WHERE manufacturer_id = :id ORDER BY name'
        );
        $stmt->execute(['id' => $id]);
        return $stmt->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $stmt = Database::connection()->prepare(
            'SELECT * FROM v_products_full WHERE id = :id LIMIT 1'
        );
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row === false ? null : $row;
    }
}
