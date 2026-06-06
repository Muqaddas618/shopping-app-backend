<?php
require_once "../../utils/response.php";
require_once "../../config/database.php";
require_once "../../models/Product.php";

setCorsHeaders();

if ($_SERVER["REQUEST_METHOD"] !== "GET") sendError("Method not allowed", 405);

$limit = min(20, max(1, (int)($_GET["limit"] ?? 8)));

$db       = (new Database())->getConnection();
$product  = new Product($db);
$featured = $product->getFeatured($limit);

sendSuccess(["products" => $featured]);
?>
