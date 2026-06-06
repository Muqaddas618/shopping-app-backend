<?php
class Cart {
    private $conn;
    private $table = "cart";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getByUser($user_id) {
        $query = "SELECT c.id, c.quantity, c.product_id,
                         p.name, p.price, p.image_url, p.stock,
                         (p.price * c.quantity) as subtotal
                  FROM {$this->table} c
                  JOIN products p ON c.product_id = p.id
                  WHERE c.user_id = ?
                  ORDER BY c.id DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$user_id]);
        return $stmt->fetchAll();
    }

    public function getCartTotal($user_id) {
        $query = "SELECT SUM(p.price * c.quantity) as total
                  FROM {$this->table} c
                  JOIN products p ON c.product_id = p.id
                  WHERE c.user_id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$user_id]);
        return $stmt->fetch()["total"] ?? 0;
    }

    public function add($user_id, $product_id, $quantity = 1) {
        // If already in cart, update quantity
        $existing = $this->getItem($user_id, $product_id);
        if ($existing) {
            return $this->update($existing["id"], $existing["quantity"] + $quantity);
        }
        $query = "INSERT INTO {$this->table} (user_id, product_id, quantity) VALUES (?, ?, ?)";
        $stmt  = $this->conn->prepare($query);
        return $stmt->execute([$user_id, $product_id, $quantity]);
    }

    public function update($cart_id, $quantity) {
        $query = "UPDATE {$this->table} SET quantity = ? WHERE id = ?";
        $stmt  = $this->conn->prepare($query);
        return $stmt->execute([$quantity, $cart_id]);
    }

    public function delete($cart_id, $user_id) {
        $query = "DELETE FROM {$this->table} WHERE id = ? AND user_id = ?";
        $stmt  = $this->conn->prepare($query);
        return $stmt->execute([$cart_id, $user_id]);
    }

    public function clearUser($user_id) {
        $query = "DELETE FROM {$this->table} WHERE user_id = ?";
        $stmt  = $this->conn->prepare($query);
        return $stmt->execute([$user_id]);
    }

    public function getItem($user_id, $product_id) {
        $query = "SELECT * FROM {$this->table} WHERE user_id = ? AND product_id = ? LIMIT 1";
        $stmt  = $this->conn->prepare($query);
        $stmt->execute([$user_id, $product_id]);
        return $stmt->fetch();
    }

    public function getCount($user_id) {
        $query = "SELECT SUM(quantity) as count FROM {$this->table} WHERE user_id = ?";
        $stmt  = $this->conn->prepare($query);
        $stmt->execute([$user_id]);
        return (int)($stmt->fetch()["count"] ?? 0);
    }
}
?>
