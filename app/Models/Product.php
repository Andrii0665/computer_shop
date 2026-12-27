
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
