<?php
require_once "../../utils/response.php";
require_once "../../config/database.php";
require_once "../../models/Order.php";

setCorsHeaders();

if ($_SERVER["REQUEST_METHOD"] !== "GET") sendError("Method not allowed", 405);

$auth    = requireAuth();
$user_id = $auth["user_id"];

$db     = (new Database())->getConnection();
$order  = new Order($db);
$orders = $order->getByUser($user_id);

sendSuccess(["orders" => $orders]);
?>
