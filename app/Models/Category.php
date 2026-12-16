<?php

class Category
{
    public static function all(): array
    {
        return Database::all('SELECT * FROM categories ORDER BY name');
    }

    public static function allWithCount(): array
    {
        return Database::all(
            'SELECT c.id, c.name, c.slug, COUNT(p.id) AS products
             FROM categories c
             LEFT JOIN products p ON p.category_id = c.id
             GROUP BY c.id, c.name, c.slug
             ORDER BY c.name'
        );
    }

    public static function find(int $id): ?array
    {
        return Database::one('SELECT * FROM categories WHERE id = :id', ['id' => $id]);
    }

    public static function exists(string $name, string $slug, int $exceptId = 0): bool
    {
        return (bool) Database::value(
            'SELECT 1 FROM categories WHERE (name = :name OR slug = :slug) AND id <> :id LIMIT 1',
            ['name' => $name, 'slug' => $slug, 'id' => $exceptId]
        );
    }

    public static function create(string $name, string $slug): int
    {
        return Database::insert(
            'INSERT INTO categories (name, slug) VALUES (:name, :slug)',
            ['name' => $name, 'slug' => $slug]
        );
    }

    public static function update(int $id, string $name, string $slug): void
    {
        Database::run(
            'UPDATE categories SET name = :name, slug = :slug WHERE id = :id',
            ['name' => $name, 'slug' => $slug, 'id' => $id]
        );
    }

    public static function productCount(int $id): int
    {
        return (int) Database::value(
            'SELECT COUNT(*) FROM products WHERE category_id = :id',
            ['id' => $id]
        );
    }

    public static function delete(int $id): void
    {
        Database::run('DELETE FROM categories WHERE id = :id', ['id' => $id]);
    }
}