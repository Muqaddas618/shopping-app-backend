<?php
require_once "../../utils/response.php";
require_once "../../config/database.php";
require_once "../../models/Cart.php";

setCorsHeaders();

if ($_SERVER["REQUEST_METHOD"] !== "DELETE") sendError("Method not allowed", 405);

$auth    = requireAuth();
$user_id = $auth["user_id"];
$body    = getBody();
$cart_id = (int)($body["cart_id"] ?? 0);

if (!$cart_id) sendError("Cart item ID is required");

$db   = (new Database())->getConnection();
$cart = new Cart($db);
$cart->delete($cart_id, $user_id);

$count = $cart->getCount($user_id);
sendSuccess(["cart_count" => $count], "Item removed from cart");
?>
