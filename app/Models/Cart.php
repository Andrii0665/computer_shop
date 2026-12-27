<?php

// Корзина хранится в сессии: id товара => количество
class Cart
{
    public static function quantities(): array
    {
        return $_SESSION['cart'] ?? [];
    }

    public static function quantity(int $productId): int
    {
        return self::quantities()[$productId] ?? 0;
    }

    public static function set(int $productId, int $quantity): void
    {
        if ($quantity > 0) {
            $_SESSION['cart'][$productId] = $quantity;
        } else {
            unset($_SESSION['cart'][$productId]);
        }
    }

    public static function clear(): void
    {
        unset($_SESSION['cart']);
    }

    public static function count(): int
    {
        return array_sum(self::quantities());
    }

    /**
     * Строки корзины с актуальными ценами из базы.
     * Скрытые и удалённые товары из корзины убираются.
     */
    public static function lines(): array
    {
        $products = Product::findMany(array_keys(self::quantities()));
        $lines    = [];

        foreach (self::quantities() as $id => $quantity) {
            if (!isset($products[$id])) {
                self::set($id, 0);
                continue;
            }

            $lines[] = self::line($products[$id], $quantity);
        }

        return $lines;
    }

    public static function line(array $product, int $quantity): array
    {
        return [
            'id'        => (int) $product['id'],
            'name'      => $product['name'],
            'price'     => $product['sale_price'],
            'old_price' => $product['discount_percent'] > 0 ? (float) $product['price'] : null,
            'stock'     => (int) $product['stock'],
            'quantity'  => $quantity,
            'total'     => round($product['sale_price'] * $quantity, 2),
            'available' => $quantity <= (int) $product['stock'],
        ];
    }

    public static function total(array $lines): float
    {
        return round(array_sum(array_column($lines, 'total')), 2);
    }
}
