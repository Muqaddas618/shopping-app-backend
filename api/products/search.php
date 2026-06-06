<?php
require_once "../../utils/response.php";
require_once "../../config/database.php";
require_once "../../models/Product.php";

setCorsHeaders();

if ($_SERVER["REQUEST_METHOD"] !== "GET") sendError("Method not allowed", 405);

$keyword = trim($_GET["q"] ?? "");
if (!$keyword) sendError("Search keyword is required");

$page  = max(1, (int)($_GET["page"]  ?? 1));
$limit = min(50, max(1, (int)($_GET["limit"] ?? 12)));

$db      = (new Database())->getConnection();
$product = new Product($db);
$results = $product->search($keyword, $page, $limit);

sendSuccess([
    "products" => $results,
    "keyword"  => $keyword,
    "count"    => count($results)
]);
?>
