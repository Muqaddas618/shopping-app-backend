<?php
class Product {
    private $conn;
    private $table = "products";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getAll($category_id = null, $page = 1, $limit = 12) {
        $limit  = (int)$limit;
        $offset = (int)(($page - 1) * $limit);

        if ($category_id) {
            $query = "SELECT p.*, c.name as category_name
                      FROM {$this->table} p
                      LEFT JOIN categories c ON p.category_id = c.id
                      WHERE p.category_id = ?
                      ORDER BY p.created_at DESC
                      LIMIT $limit OFFSET $offset";
            $stmt = $this->conn->prepare($query);
            $stmt->execute([(int)$category_id]);
        } else {
            $query = "SELECT p.*, c.name as category_name
                      FROM {$this->table} p
                      LEFT JOIN categories c ON p.category_id = c.id
                      ORDER BY p.created_at DESC
                      LIMIT $limit OFFSET $offset";
            $stmt = $this->conn->prepare($query);
            $stmt->execute([]);
        }
        return $stmt->fetchAll();
    }

    public function countAll($category_id = null) {
        $where = $category_id ? "WHERE category_id = ?" : "";
        $query = "SELECT COUNT(*) as total FROM {$this->table} $where";
        $stmt  = $this->conn->prepare($query);
        $stmt->execute($category_id ? [(int)$category_id] : []);
        return $stmt->fetch()["total"];
    }

    public function getById($id) {
        $query = "SELECT p.*, c.name as category_name
                  FROM {$this->table} p
                  LEFT JOIN categories c ON p.category_id = c.id
                  WHERE p.id = ? LIMIT 1";
        $stmt  = $this->conn->prepare($query);
        $stmt->execute([(int)$id]);
        return $stmt->fetch();
    }

    public function search($keyword, $page = 1, $limit = 12) {
        $limit   = (int)$limit;
        $offset  = (int)(($page - 1) * $limit);
        $keyword = "%" . $keyword . "%";

        $query = "SELECT p.*, c.name as category_name
                  FROM {$this->table} p
                  LEFT JOIN categories c ON p.category_id = c.id
                  WHERE p.name LIKE ? OR p.description LIKE ?
                  ORDER BY p.name ASC
                  LIMIT $limit OFFSET $offset";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$keyword, $keyword]);
        return $stmt->fetchAll();
    }

    public function getFeatured($limit = 8) {
        $limit = (int)$limit;
        $query = "SELECT p.*, c.name as category_name
                  FROM {$this->table} p
                  LEFT JOIN categories c ON p.category_id = c.id
                  WHERE p.stock > 0
                  ORDER BY p.created_at DESC
                  LIMIT $limit";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([]);
        return $stmt->fetchAll();
    }
}
?>