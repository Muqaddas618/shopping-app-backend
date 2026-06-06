<?php
class Order {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function create($user_id, $total_price, $address, $items) {
        try {
            $this->conn->beginTransaction();

            // Insert order
            $query = "INSERT INTO orders (user_id, total_price, address, status) VALUES (?, ?, ?, 'pending')";
            $stmt  = $this->conn->prepare($query);
            $stmt->execute([$user_id, $total_price, $address]);
            $order_id = $this->conn->lastInsertId();

            // Insert order items and reduce stock
            $itemQuery  = "INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)";
            $stockQuery = "UPDATE products SET stock = stock - ? WHERE id = ? AND stock >= ?";

            foreach ($items as $item) {
                $itemStmt = $this->conn->prepare($itemQuery);
                $itemStmt->execute([$order_id, $item["product_id"], $item["quantity"], $item["price"]]);

                $stockStmt = $this->conn->prepare($stockQuery);
                $stockStmt->execute([$item["quantity"], $item["product_id"], $item["quantity"]]);

                if ($stockStmt->rowCount() === 0) {
                    $this->conn->rollBack();
                    return ["success" => false, "message" => "Insufficient stock for product ID " . $item["product_id"]];
                }
            }

            $this->conn->commit();
            return ["success" => true, "order_id" => $order_id];
        } catch (Exception $e) {
            $this->conn->rollBack();
            return ["success" => false, "message" => $e->getMessage()];
        }
    }

    public function getByUser($user_id) {
        $query = "SELECT o.*, COUNT(oi.id) as item_count
                  FROM orders o
                  LEFT JOIN order_items oi ON o.id = oi.order_id
                  WHERE o.user_id = ?
                  GROUP BY o.id
                  ORDER BY o.created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$user_id]);
        return $stmt->fetchAll();
    }

    public function getDetail($order_id, $user_id) {
        // Get order header
        $query = "SELECT * FROM orders WHERE id = ? AND user_id = ? LIMIT 1";
        $stmt  = $this->conn->prepare($query);
        $stmt->execute([$order_id, $user_id]);
        $order = $stmt->fetch();
        if (!$order) return null;

        // Get order items with product info
        $query = "SELECT oi.*, p.name, p.image_url
                  FROM order_items oi
                  JOIN products p ON oi.product_id = p.id
                  WHERE oi.order_id = ?";
        $stmt  = $this->conn->prepare($query);
        $stmt->execute([$order_id]);
        $order["items"] = $stmt->fetchAll();

        return $order;
    }
}
?>
