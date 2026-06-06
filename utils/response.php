<?php

// CORS is handled by .htaccess — this function only handles OPTIONS exit
function setCorsHeaders() {
    header("Content-Type: application/json; charset=UTF-8");

    // Handle preflight OPTIONS request
    if ($_SERVER["REQUEST_METHOD"] === "OPTIONS") {
        http_response_code(200);
        exit();
    }
}

function sendSuccess($data = [], $message = "Success", $code = 200) {
    http_response_code($code);
    echo json_encode([
        "success" => true,
        "message" => $message,
        "data"    => $data
    ]);
    exit();
}

function sendError($message = "Error", $code = 400) {
    http_response_code($code);
    echo json_encode([
        "success" => false,
        "message" => $message,
        "data"    => null
    ]);
    exit();
}

// Require valid JWT — call this on protected endpoints
function requireAuth() {
    require_once __DIR__ . "/jwt.php";

    $token = JWT::getBearerToken();

    if (!$token) sendError("No token provided. Please login.", 401);

    $payload = JWT::validate($token);

    if (!$payload) sendError("Invalid or expired token. Please login again.", 401);

    return $payload;
}

// Get JSON body from request
function getBody() {
    return json_decode(file_get_contents("php://input"), true) ?? [];
}