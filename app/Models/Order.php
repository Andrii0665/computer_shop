<?php

class Order
{
    public const STATUSES = [
        'new'        => 'New',
        'processing' => 'Processing',
        'shipped'    => 'Shipped',
        'completed'  => 'Completed',
        'cancelled'  => 'Cancelled',
    ];

    /**
     * Создаёт заказ и списывает товар со склада в одной транзакции.
     * Цены и остатки берутся из базы, а не из формы.
     *
     * @return array [id заказа или null, текст ошибки или null]
     */
    public static function place(int $userId, array $customer, array $quantities, string $expectedTotal): array
    {
        $pdo = Database::connection();
        $pdo->beginTransaction();

        try {
            $products = Product::findMany(array_keys($quantities), true);
            $lines    = [];
            $error    = $quantities ? null : 'Your cart is empty.';

            foreach ($quantities as $id => $quantity) {
                if (!isset($products[$id])) {
                    $error = 'Some products are no longer available. Please check your cart.';
                    break;
                }

                $line = Cart::line($products[$id], $quantity);

                if (!$line['available']) {
                    $error = "Only {$line['stock']} of \"{$line['name']}\" left in stock.";
                    break;
                }

                $lines[] = $line;
            }

            $total = Cart::total($lines);

            if ($error === null && number_format($total, 2, '.', '') !== $expectedTotal) {
                $error = 'Prices have changed. Please check the new total.';
            }

            if ($error !== null) {
                $pdo->rollBack();

                return [null, $error];
            }

            $orderId = Database::insert(
                'INSERT INTO orders
                 (user_id, customer_name, email, phone, address, city, postal_code, comment, total)
                 VALUES
                 (:user_id, :customer_name, :email, :phone, :address, :city, :postal_code, :comment, :total)',
                [
                    'user_id'       => $userId,
                    'customer_name' => $customer['customer_name'],
                    'email'         => $customer['email'],
                    'phone'         => $customer['phone'],
                    'address'       => $customer['address'],
                    'city'          => $customer['city'],
                    'postal_code'   => $customer['postal_code'],
                    'comment'       => $customer['comment'] !== '' ? $customer['comment'] : null,
                    'total'         => $total,
                ]
            );

            foreach ($lines as $line) {
                Database::insert(
                    'INSERT INTO order_items (order_id, product_id, product_name, unit_price, quantity)
                     VALUES (:order_id, :product_id, :product_name, :unit_price, :quantity)',
                    [
                        'order_id'     => $orderId,
                        'product_id'   => $line['id'],
                        'product_name' => $line['name'],
                        'unit_price'   => $line['price'],
                        'quantity'     => $line['quantity'],
                    ]
                );

                Product::changeStock($line['id'], -$line['quantity']);
            }

            $pdo->commit();

            return [$orderId, null];
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            throw $e;
        }
    }

    public static function find(int $id): ?array
    {
        return Database::one('SELECT * FROM orders WHERE id = :id', ['id' => $id]);
    }

    public static function items(int $orderId): array
    {
        return Database::all(
            'SELECT product_id, product_name, unit_price, quantity, unit_price * quantity AS total
             FROM order_items
             WHERE order_id = :id
             ORDER BY id',
            ['id' => $orderId]
        );
    }

    public static function forUser(int $userId): array
    {
        return Database::all(
            'SELECT id, total, status, created_at FROM orders WHERE user_id = :id ORDER BY id DESC',
            ['id' => $userId]
        );
    }

    public static function search(string $status = ''): array
    {
        $sql    = 'SELECT id, customer_name, email, total, status, created_at FROM orders';
        $params = [];

        if ($status !== '') {
            $sql .= ' WHERE status = :status';
            $params['status'] = $status;
        }

        return Database::all($sql . ' ORDER BY id DESC', $params);
    }

    // Отмена возвращает товар на склад, поэтому отменённый заказ снова открыть нельзя
    public static function changeStatus(int $id, string $status): ?string
    {
        $pdo = Database::connection();
        $pdo->beginTransaction();

        try {
            $order = Database::one('SELECT id, status FROM orders WHERE id = :id FOR UPDATE', ['id' => $id]);
            $error = null;

            if ($order === null) {
                $error = 'Order not found.';
            } elseif ($order['status'] === $status) {
                $error = 'The order already has this status.';
            } elseif ($order['status'] === 'cancelled') {
                $error = 'A cancelled order cannot be reopened.';
            }

            if ($error !== null) {
                $pdo->rollBack();

                return $error;
            }

            if ($status === 'cancelled') {
                foreach (self::items($id) as $item) {
                    if ($item['product_id'] !== null) {
                        Product::changeStock((int) $item['product_id'], (int) $item['quantity']);
                    }
                }
            }

            Database::run('UPDATE orders SET status = :status WHERE id = :id', ['status' => $status, 'id' => $id]);
            $pdo->commit();

            return null;
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            throw $e;
        }
    }
}
