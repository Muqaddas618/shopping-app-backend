<?php
class User {
    private $conn;
    private $table = "users";

    public $id;
    public $name;
    public $email;
    public $password;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function emailExists() {
        $query = "SELECT id, name, email, password_hash FROM {$this->table} WHERE email = ? LIMIT 1";
        $stmt  = $this->conn->prepare($query);
        $stmt->execute([$this->email]);
        if ($stmt->rowCount() === 0) return false;
        $row = $stmt->fetch();
        $this->id       = $row["id"];
        $this->name     = $row["name"];
        $this->password = $row["password_hash"];
        return true;
    }

    public function register() {
        $query = "INSERT INTO {$this->table} (name, email, password_hash) VALUES (?, ?, ?)";
        $stmt  = $this->conn->prepare($query);
        $hash  = password_hash($this->password, PASSWORD_BCRYPT);
        $stmt->execute([$this->name, $this->email, $hash]);
        $this->id = $this->conn->lastInsertId();
        return true;
    }

    public function verifyPassword($plain) {
        return password_verify($plain, $this->password);
    }

    public function getById($id) {
        $query = "SELECT id, name, email, created_at FROM {$this->table} WHERE id = ? LIMIT 1";
        $stmt  = $this->conn->prepare($query);
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
}
?>
