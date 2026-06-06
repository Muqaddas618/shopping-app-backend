<?php
require_once "../../utils/response.php";
require_once "../../utils/jwt.php";
require_once "../../config/database.php";
require_once "../../models/User.php";

setCorsHeaders();

if ($_SERVER["REQUEST_METHOD"] !== "POST") sendError("Method not allowed", 405);

$body = getBody();
$name     = trim($body["name"]     ?? "");
$email    = trim($body["email"]    ?? "");
$password = trim($body["password"] ?? "");

// Validation
if (!$name)                        sendError("Name is required");
if (!$email)                       sendError("Email is required");
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) sendError("Invalid email format");
if (strlen($password) < 6)         sendError("Password must be at least 6 characters");

$db   = (new Database())->getConnection();
$user = new User($db);
$user->email = $email;

if ($user->emailExists()) sendError("Email already registered. Please login.");

$user->name     = $name;
$user->password = $password;
$user->register();

$token = JWT::generate(["user_id" => $user->id, "email" => $email]);

sendSuccess([
    "token" => $token,
    "user"  => ["id" => $user->id, "name" => $name, "email" => $email]
], "Registration successful", 201);
?>
