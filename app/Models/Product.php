<?php

class Product
{
    private const SELECT = 'SELECT p.*, c.name AS category, m.name AS manufacturer
                            FROM products p
                            JOIN categories c    ON c.id = p.category_id
                            JOIN manufacturers m ON m.id = p.manufacturer_id';

    public static function find(int $id): ?array
    {
        return Database::one(
            self::SELECT . ' WHERE p.id = :id AND p.is_active = 1',
            ['id' => $id]
        );
    }

    public static function findAny(int $id): ?array
    {
        return Database::one('SELECT id, name, is_active FROM products WHERE id = :id', ['id' => $id]);
    }

    public static function setActive(int $id, bool $active): void
    {
        Database::run(
            'UPDATE products SET is_active = :active WHERE id = :id',
            ['active' => (int) $active, 'id' => $id]
        );
    }

    public static function search(array $filters = [], bool $onlyActive = true): array
    {
        $where  = $onlyActive ? ['p.is_active = 1'] : [];
        $params = [];

        if (!empty($filters['name'])) {
            $where[]        = 'p.name LIKE :name';
            $params['name'] = '%' . $filters['name'] . '%';
        }

        if (!empty($filters['category'])) {
            $where[]            = 'p.category_id = :category';
            $params['category'] = (int) $filters['category'];
        }

        if (!empty($filters['manufacturer'])) {
            $where[]                = 'p.manufacturer_id = :manufacturer';
            $params['manufacturer'] = (int) $filters['manufacturer'];
        }

        $sql = self::SELECT;

        if ($where) {
            $sql .= ' WHERE ' . implode(' AND ', $where);
        }

        return Database::all($sql . ' ORDER BY p.name', $params);
    }
}