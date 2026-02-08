<?php
session_start(); // Resume the existing session

// Prevent caching (Added to ensure browser doesn't load old state)
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

// 1. Unset all session variables
$_SESSION = array();

// 2. Delete the session cookie (Critical for full logout)
// This invalidates the session ID on the client side
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params["path"],
        $params["domain"],
        $params["secure"],
        $params["httponly"]
    );
}

// 3. Destroy the session storage on server
session_destroy();

// 4. Return success response
header('Content-Type: application/json');
echo json_encode(["status" => "success", "message" => "Logged out successfully"]);
?>