<?php

class Product
{
    private const SELECT = "
        SELECT
            p.*,
            c.name AS category,
            c.slug AS category_slug,
            m.name AS manufacturer,

            (
                SELECT img_path
                FROM img_products
                WHERE product_id = p.id AND is_main = 1
                LIMIT 1
            ) AS image

        FROM products p
        JOIN categories c ON c.id = p.category_id
        JOIN manufacturers m ON m.id = p.manufacturer_id
    ";

    private static function addPricing(array $product): array
    {
        $price = (float) $product['price'];

        $discount = max(
            0,
            min(99, (int) ($product['discount_percent'] ?? 0))
        );

        $product['discount_percent'] = $discount;

        $product['sale_price'] = round(
            $price * (100 - $discount) / 100,
            2
        );

        return $product;
    }

    private static function addPricingToList(array $products): array
    {
        return array_map(
            [self::class, 'addPricing'],
            $products
        );
    }

    public static function find(int $id): ?array
    {
        $product = Database::one(
            self::SELECT . "
            WHERE p.id = :id AND p.is_active = 1
            ",
            ['id' => $id]
        );

        return $product
            ? self::addPricing($product)
            : null;
    }

    public static function findAny(int $id): ?array
    {
        return Database::one(
            "SELECT id, name, is_active, discount_percent
             FROM products
             WHERE id = :id",
            ['id' => $id]
        );
    }

    public static function findForEdit(int $id): ?array
    {
        return Database::one(self::SELECT . ' WHERE p.id = :id', ['id' => $id]);
    }

    /**
     * Активные товары по списку id: id => товар.
     * $lock блокирует строки до конца транзакции (оформление заказа).
     */
    public static function findMany(array $ids, bool $lock = false): array
    {
        if (!$ids) {
            return [];
        }

        $marks = implode(', ', array_fill(0, count($ids), '?'));

        $products = Database::all(
            "SELECT * FROM products
             WHERE is_active = 1 AND id IN ($marks)
             ORDER BY id" . ($lock ? ' FOR UPDATE' : ''),
            array_values($ids)
        );

        return array_column(self::addPricingToList($products), null, 'id');
    }

    public static function changeStock(int $id, int $delta): void
    {
        Database::run(
            'UPDATE products SET stock = stock + :delta WHERE id = :id',
            ['delta' => $delta, 'id' => $id]
        );
    }

    public static function update(int $id, array $data): void
    {
        Database::run(
            'UPDATE products
             SET name = :name, description = :description, price = :price, stock = :stock,
                 category_id = :category_id, manufacturer_id = :manufacturer_id
             WHERE id = :id',
            [
                'name'            => $data['name'],
                'description'     => $data['description'],
                'price'           => $data['price'],
                'stock'           => $data['stock'],
                'category_id'     => $data['category_id'],
                'manufacturer_id' => $data['manufacturer_id'],
                'id'              => $id,
            ]
        );
    }

    public static function images(int $id): array
    {
        return array_column(
            Database::all('SELECT img_path FROM img_products WHERE product_id = :id', ['id' => $id]),
            'img_path'
        );
    }

    public static function replaceImage(int $id, string $path): void
    {
        Database::run('DELETE FROM img_products WHERE product_id = :id', ['id' => $id]);
        Database::insert(
            'INSERT INTO img_products (product_id, img_path, is_main) VALUES (:id, :path, 1)',
            ['id' => $id, 'path' => $path]
        );
    }

    public static function delete(int $id): void
    {
        Database::run('DELETE FROM products WHERE id = :id', ['id' => $id]);
    }

    public static function setGallery(int $id, bool $inGallery): void
    {
        Database::run(
            'UPDATE products SET is_in_gallery = :gallery WHERE id = :id',
            ['gallery' => (int) $inGallery, 'id' => $id]
        );
    }

    public static function setActive(int $id, bool $active): void
    {
        Database::run(
            "UPDATE products
             SET is_active = :active
             WHERE id = :id",
            [
                'active' => (int) $active,
                'id' => $id
            ]
        );
    }

    public static function setDiscount(int $id, int $percent): void
    {
        $percent = max(0, min(99, $percent));

        Database::run(
            "UPDATE products
             SET discount_percent = :discount
             WHERE id = :id",
            [
                'discount' => $percent,
                'id' => $id
            ]
        );
    }

    public static function search(
        array $filters = [],
        bool $onlyActive = true
    ): array {

        $where = $onlyActive
            ? ['p.is_active = 1']
            : [];

        $params = [];

        if (!empty($filters['name'])) {
            $where[] = 'p.name LIKE :name';
            $params['name'] = '%' . $filters['name'] . '%';
        }

        if (!empty($filters['category'])) {
            $where[] = 'p.category_id = :category';
            $params['category'] = (int) $filters['category'];
        }

        if (!empty($filters['manufacturer'])) {
            $where[] = 'p.manufacturer_id = :manufacturer';
            $params['manufacturer'] = (int) $filters['manufacturer'];
        }

        if (!empty($filters['discounted'])) {
            $where[] = 'p.discount_percent > 0';
        }

        $sql = self::SELECT;

        if ($where) {
            $sql .= ' WHERE ' . implode(' AND ', $where);
        }

        $sql .= ' ORDER BY p.created_at DESC, p.id DESC';

        return self::addPricingToList(
            Database::all($sql, $params)
        );
    }

    public static function latest(int $limit = 8): array
    {
        $limit = max(1, min(50, $limit));

        $products = Database::all(
            self::SELECT . "
            WHERE p.is_active = 1
            ORDER BY p.created_at DESC, p.id DESC
            LIMIT $limit"
        );

        return self::addPricingToList($products);
    }

    public static function discounted(int $limit = 8): array
    {
        $limit = max(1, min(50, $limit));

        $products = Database::all(
            self::SELECT . "
            WHERE p.is_active = 1
            AND p.discount_percent > 0
            ORDER BY p.discount_percent DESC, p.id DESC
            LIMIT $limit"
        );

        return self::addPricingToList($products);
    }

    public static function byCategorySlug(
        string $slug,
        int $limit = 8
    ): array {

        $limit = max(1, min(50, $limit));

        $products = Database::all(
            self::SELECT . "
            WHERE p.is_active = 1
            AND c.slug = :slug
            ORDER BY p.created_at DESC, p.id DESC
            LIMIT $limit",
            ['slug' => $slug]
        );

        return self::addPricingToList($products);
    }

        public static function addToGallery(int $id): void
    {
        Database::run(
            'UPDATE products
             SET is_in_gallery = 1
             WHERE id = :id',
            ['id' => $id]
        );
    }
    
    public static function gallery(): array
    {
        return self::addPricingToList(
            Database::all(
                self::SELECT . '
                WHERE p.is_active = 1
                AND p.is_in_gallery = 1
                ORDER BY p.created_at DESC'
            )
        );
    }
}
