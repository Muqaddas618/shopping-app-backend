<?php
require_once "../../utils/response.php";
require_once "../../config/database.php";
require_once "../../models/Cart.php";

setCorsHeaders();

if ($_SERVER["REQUEST_METHOD"] !== "PUT") sendError("Method not allowed", 405);

$auth     = requireAuth();
$user_id  = $auth["user_id"];
$body     = getBody();
$cart_id  = (int)($body["cart_id"]  ?? 0);
$quantity = (int)($body["quantity"] ?? 0);

if (!$cart_id)  sendError("Cart item ID is required");
if ($quantity < 1) sendError("Quantity must be at least 1");

$db   = (new Database())->getConnection();
$cart = new Cart($db);

// Verify cart item belongs to this user
$stmt = $db->prepare("SELECT id FROM cart WHERE id = ? AND user_id = ? LIMIT 1");
$stmt->execute([$cart_id, $user_id]);
if (!$stmt->fetch()) sendError("Cart item not found", 404);

$cart->update($cart_id, $quantity);

$items = $cart->getByUser($user_id);
$total = $cart->getCartTotal($user_id);
sendSuccess(["items" => $items, "total" => (float)$total], "Cart updated");
?>
