<?php
require_once "../../utils/response.php";
require_once "../../config/database.php";

setCorsHeaders();

if ($_SERVER["REQUEST_METHOD"] !== "GET") sendError("Method not allowed", 405);

$db    = (new Database())->getConnection();
$query = "SELECT c.*, COUNT(p.id) as product_count
          FROM categories c
          LEFT JOIN products p ON p.category_id = c.id
          GROUP BY c.id
          ORDER BY c.name ASC";
$stmt  = $db->prepare($query);
$stmt->execute();
$categories = $stmt->fetchAll();

sendSuccess(["categories" => $categories]);
?>
