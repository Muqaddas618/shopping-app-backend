<?php
require_once "../../utils/response.php";
require_once "../../config/database.php";
require_once "../../models/Product.php";

setCorsHeaders();

if ($_SERVER["REQUEST_METHOD"] !== "GET") sendError("Method not allowed", 405);

$category_id = isset($_GET["category_id"]) ? (int)$_GET["category_id"] : null;
$page        = max(1, (int)($_GET["page"]  ?? 1));
$limit       = min(50, max(1, (int)($_GET["limit"] ?? 12)));

$db      = (new Database())->getConnection();
$product = new Product($db);

$products = $product->getAll($category_id, $page, $limit);
$total    = $product->countAll($category_id);

sendSuccess([
    "products"    => $products,
    "total"       => (int)$total,
    "page"        => $page,
    "limit"       => $limit,
    "total_pages" => (int)ceil($total / $limit)
]);
?>
