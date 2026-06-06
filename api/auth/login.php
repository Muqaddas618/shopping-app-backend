<?php
require_once "../../utils/response.php";
require_once "../../utils/jwt.php";
require_once "../../config/database.php";
require_once "../../models/User.php";

setCorsHeaders();

if ($_SERVER["REQUEST_METHOD"] !== "POST") sendError("Method not allowed", 405);

$body     = getBody();
$email    = trim($body["email"]    ?? "");
$password = trim($body["password"] ?? "");

if (!$email || !$password) sendError("Email and password are required");

$db   = (new Database())->getConnection();
$user = new User($db);
$user->email = $email;

if (!$user->emailExists())          sendError("No account found with this email", 401);
if (!$user->verifyPassword($password)) sendError("Incorrect password", 401);

$token = JWT::generate(["user_id" => $user->id, "email" => $email]);

sendSuccess([
    "token" => $token,
    "user"  => ["id" => $user->id, "name" => $user->name, "email" => $email]
], "Login successful");
?>
