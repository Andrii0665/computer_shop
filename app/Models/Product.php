<?php

class Product
{
    private const SELECT = 'SELECT p.*, c.name AS category, m.name AS manufacturer
                            FROM products p
                            JOIN categories c    ON c.id = p.category_id
                            JOIN manufacturers m ON m.id = p.manufacturer_id';

    private const SORTS = [
        'name'       => 'p.name ASC',
        'price_asc'  => 'p.price ASC',
        'price_desc' => 'p.price DESC',
        'new'        => 'p.id DESC',
    ];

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

    public static function search(array $filters = [], bool $onlyActive = true, int $limit = 0, int $offset = 0): array
    {
        [$where, $params] = self::conditions($filters, $onlyActive);

        $sql = self::SELECT . $where
             . ' ORDER BY ' . (self::SORTS[$filters['sort'] ?? ''] ?? self::SORTS['name']);

        if ($limit > 0) {
            $sql .= ' LIMIT ' . $limit . ' OFFSET ' . $offset;
        }

        return Database::all($sql, $params);
    }

    public static function count(array $filters = [], bool $onlyActive = true): int
    {
        [$where, $params] = self::conditions($filters, $onlyActive);

        return (int) Database::value('SELECT COUNT(*) FROM products p' . $where, $params);
    }

    private static function conditions(array $filters, bool $onlyActive): array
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

        if (($filters['price_min'] ?? null) !== null) {
            $where[]             = 'p.price >= :price_min';
            $params['price_min'] = (float) $filters['price_min'];
        }

        if (($filters['price_max'] ?? null) !== null) {
            $where[]             = 'p.price <= :price_max';
            $params['price_max'] = (float) $filters['price_max'];
        }

        return [$where ? ' WHERE ' . implode(' AND ', $where) : '', $params];
    }
}