<?php
require_once "../../utils/response.php";
require_once "../../config/database.php";
require_once "../../models/Order.php";
require_once "../../models/Cart.php";

setCorsHeaders();

if ($_SERVER["REQUEST_METHOD"] !== "POST") sendError("Method not allowed", 405);

$auth    = requireAuth();
$user_id = $auth["user_id"];
$body    = getBody();
$address = trim($body["address"] ?? "");

if (!$address) sendError("Delivery address is required");

$db   = (new Database())->getConnection();
$cart = new Cart($db);

// Get user's cart
$items = $cart->getByUser($user_id);
if (empty($items)) sendError("Your cart is empty");

$total = $cart->getCartTotal($user_id);

// Build order items array
$orderItems = array_map(fn($i) => [
    "product_id" => $i["product_id"],
    "quantity"   => $i["quantity"],
    "price"      => $i["price"]
], $items);

$order  = new Order($db);
$result = $order->create($user_id, $total, $address, $orderItems);

if (!$result["success"]) sendError($result["message"]);

// Clear cart after successful order
$cart->clearUser($user_id);

sendSuccess(["order_id" => $result["order_id"]], "Order placed successfully!", 201);
?>
