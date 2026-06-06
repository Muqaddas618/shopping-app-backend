<?php

class JWT {

    // Change this to a long random string in production
    private static $secret = "ShoppingApp_SuperSecret_Key_2024!@#";
    private static $algo   = "sha256";

    // Create a JWT token
    public static function generate($payload) {
        $header = self::base64url_encode(json_encode([
            "typ" => "JWT",
            "alg" => "HS256"
        ]));

        // Add issued-at and expiry (24 hours)
        $payload["iat"] = time();
        $payload["exp"] = time() + (60 * 60 * 24);

        $payload_encoded = self::base64url_encode(json_encode($payload));

        $signature = self::base64url_encode(
            hash_hmac(self::$algo, "$header.$payload_encoded", self::$secret, true)
        );

        return "$header.$payload_encoded.$signature";
    }

    // Validate and decode a JWT token
    public static function validate($token) {
        $parts = explode(".", $token);
        if (count($parts) !== 3) return null;

        [$header, $payload, $signature] = $parts;

        // Verify signature
        $expected = self::base64url_encode(
            hash_hmac(self::$algo, "$header.$payload", self::$secret, true)
        );

        if (!hash_equals($expected, $signature)) return null;

        // Decode payload
        $data = json_decode(self::base64url_decode($payload), true);
        if (!$data) return null;

        // Check expiry
        if (isset($data["exp"]) && $data["exp"] < time()) return null;

        return $data;
    }

    // Get token from Authorization header
    // Handles: mobile (Android), Chrome (web), Postman
    public static function getBearerToken() {
        $headers = null;

        // Method 1: Standard server variable (most common)
        if (isset($_SERVER["HTTP_AUTHORIZATION"])) {
            $headers = $_SERVER["HTTP_AUTHORIZATION"];
        }
        // Method 2: Set by .htaccess RewriteRule (fixes XAMPP mobile issue)
        elseif (isset($_SERVER["REDIRECT_HTTP_AUTHORIZATION"])) {
            $headers = $_SERVER["REDIRECT_HTTP_AUTHORIZATION"];
        }
        // Method 3: Non-standard server variable
        elseif (isset($_SERVER["Authorization"])) {
            $headers = $_SERVER["Authorization"];
        }
        // Method 4: apache_request_headers() fallback (Chrome/browser)
        elseif (function_exists("apache_request_headers")) {
            $all = apache_request_headers();
            // Case-insensitive check
            foreach ($all as $key => $value) {
                if (strtolower($key) === "authorization") {
                    $headers = $value;
                    break;
                }
            }
        }

        if ($headers && preg_match("/Bearer\s(\S+)/", $headers, $matches)) {
            return $matches[1];
        }

        return null;
    }

    private static function base64url_encode($data) {
        return rtrim(strtr(base64_encode($data), "+/", "-_"), "=");
    }

    private static function base64url_decode($data) {
        return base64_decode(strtr($data, "-_", "+/") . str_repeat("=", 4 - strlen($data) % 4));
    }
}

?>