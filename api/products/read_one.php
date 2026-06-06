<?php
require_once "../../utils/response.php";
require_once "../../config/database.php";
require_once "../../models/Product.php";

setCorsHeaders();

if ($_SERVER["REQUEST_METHOD"] !== "GET") sendError("Method not allowed", 405);

$id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;
if (!$id) sendError("Product ID is required");

$db      = (new Database())->getConnection();
$product = new Product($db);
$item    = $product->getById($id);

if (!$item) sendError("Product not found", 404);

sendSuccess($item);
?>
