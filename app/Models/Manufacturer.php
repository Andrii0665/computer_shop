<?php

class Manufacturer
{
    public static function all(): array
    {
        return Database::all('SELECT * FROM manufacturers ORDER BY name');
    }

    public static function allWithCount(): array
    {
        return Database::all(
            'SELECT m.id, m.name, m.country, COUNT(p.id) AS products
             FROM manufacturers m
             LEFT JOIN products p ON p.manufacturer_id = m.id
             GROUP BY m.id, m.name, m.country
             ORDER BY m.name'
        );
    }

    public static function find(int $id): ?array
    {
        return Database::one('SELECT * FROM manufacturers WHERE id = :id', ['id' => $id]);
    }

    public static function exists(string $name, int $exceptId = 0): bool
    {
        return (bool) Database::value(
            'SELECT 1 FROM manufacturers WHERE name = :name AND id <> :id LIMIT 1',
            ['name' => $name, 'id' => $exceptId]
        );
    }

    public static function create(string $name, ?string $country): int
    {
        return Database::insert(
            'INSERT INTO manufacturers (name, country) VALUES (:name, :country)',
            ['name' => $name, 'country' => $country]
        );
    }

    public static function update(int $id, string $name, ?string $country): void
    {
        Database::run(
            'UPDATE manufacturers SET name = :name, country = :country WHERE id = :id',
            ['name' => $name, 'country' => $country, 'id' => $id]
        );
    }

    public static function productCount(int $id): int
    {
        return (int) Database::value(
            'SELECT COUNT(*) FROM products WHERE manufacturer_id = :id',
            ['id' => $id]
        );
    }

    public static function delete(int $id): void
    {
        Database::run('DELETE FROM manufacturers WHERE id = :id', ['id' => $id]);
    }
}