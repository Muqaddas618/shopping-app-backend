<?php
require_once "../../utils/response.php";
require_once "../../config/database.php";
require_once "../../models/Cart.php";

setCorsHeaders();

if ($_SERVER["REQUEST_METHOD"] !== "POST") sendError("Method not allowed", 405);

$auth       = requireAuth();
$user_id    = $auth["user_id"];
$body       = getBody();
$product_id = (int)($body["product_id"] ?? 0);
$quantity   = max(1, (int)($body["quantity"] ?? 1));

if (!$product_id) sendError("Product ID is required");

// Check product exists and has stock
$db   = (new Database())->getConnection();
$stmt = $db->prepare("SELECT id, stock FROM products WHERE id = ? LIMIT 1");
$stmt->execute([$product_id]);
$product = $stmt->fetch();

if (!$product)             sendError("Product not found", 404);
if ($product["stock"] < 1) sendError("Product is out of stock");

$cart = new Cart($db);
$cart->add($user_id, $product_id, $quantity);

$count = $cart->getCount($user_id);
sendSuccess(["cart_count" => $count], "Added to cart");
?>
