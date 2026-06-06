<?php
define('DB_HOST', 'localhost');
define('DB_NAME', 'shopping_app');
define('DB_USER', 'root');
define('DB_PASS', '');

function getDB() {
    static $pdo = null;
    if ($pdo === null) {
        try {
            $pdo = new PDO(
                "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8",
                DB_USER, DB_PASS,
                [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                ]
            );
        } catch (PDOException $e) {
            die('<div style="font-family:sans-serif;padding:40px;color:#e53e3e;">
                <h2>Database Connection Failed</h2>
                <p>' . $e->getMessage() . '</p>
                <p>Make sure XAMPP MySQL is running.</p>
            </div>');
        }
    }
    return $pdo;
}

// Auto-create admins table and default admin on first run
function setupAdminTable() {
    $db = getDB();
    $db->exec("CREATE TABLE IF NOT EXISTS admins (
        id          INT AUTO_INCREMENT PRIMARY KEY,
        username    VARCHAR(50) UNIQUE NOT NULL,
        password    VARCHAR(255) NOT NULL,
        name        VARCHAR(100) NOT NULL,
        created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    // Insert default admin if not exists
    $stmt = $db->prepare("SELECT id FROM admins WHERE username = 'admin'");
    $stmt->execute();
    if (!$stmt->fetch()) {
        $hash = password_hash('Admin@123', PASSWORD_DEFAULT);
        $db->prepare("INSERT INTO admins (username, password, name) VALUES ('admin', ?, 'Administrator')")
           ->execute([$hash]);
    }
}
setupAdminTable();
?>