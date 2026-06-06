<?php
require_once "../../utils/response.php";
require_once "../../config/database.php";
require_once "../../models/Cart.php";

setCorsHeaders();

if ($_SERVER["REQUEST_METHOD"] !== "GET") sendError("Method not allowed", 405);

$auth    = requireAuth();
$user_id = $auth["user_id"];

$db    = (new Database())->getConnection();
$cart  = new Cart($db);
$items = $cart->getByUser($user_id);
$total = $cart->getCartTotal($user_id);
$count = $cart->getCount($user_id);

sendSuccess([
    "items" => $items,
    "total" => (float)$total,
    "count" => $count
]);
?>
