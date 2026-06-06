<?php
require_once "../../utils/response.php";
require_once "../../config/database.php";
require_once "../../models/Order.php";

setCorsHeaders();

if ($_SERVER["REQUEST_METHOD"] !== "GET") sendError("Method not allowed", 405);

$auth     = requireAuth();
$user_id  = $auth["user_id"];
$order_id = (int)($_GET["id"] ?? 0);

if (!$order_id) sendError("Order ID is required");

$db     = (new Database())->getConnection();
$order  = new Order($db);
$detail = $order->getDetail($order_id, $user_id);

if (!$detail) sendError("Order not found", 404);

sendSuccess($detail);
?>
