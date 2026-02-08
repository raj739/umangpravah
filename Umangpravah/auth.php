<?php
session_start();

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database connection
$servername = "localhost";
$username_db = "root";
$password_db = "";
$dbname = "umangpravah";

$conn = new mysqli($servername, $username_db, $password_db, $dbname);

if ($conn->connect_error) {
    die(json_encode(["status" => "error", "message" => "Database connection failed"]));
}

header('Content-Type: application/json');

// Get the Action (login, register, logout, check_session)
$action = $_POST['action'] ?? '';

// --- LOGIN LOGIC ---
if ($action === 'login') {
    $email = $conn->real_escape_string($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $sql = "SELECT id, name, password, role FROM users WHERE email = '$email'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        if (password_verify($password, $row['password'])) {

            // Set Session
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['name'] = $row['name'];
            $_SESSION['role'] = $row['role']; // Important: Save role

            echo json_encode([
                "status" => "success",
                "message" => "Login successful!",
                "user" => [
                    "id" => $row['id'],
                    "name" => $row['name'],
                    "email" => $email,
                    "role" => $row['role'] // Send role to frontend
                ]
            ]);
        } else {
            echo json_encode(["status" => "error", "message" => "Invalid password."]);
        }
    } else {
        echo json_encode(["status" => "error", "message" => "User not found."]);
    }

    // --- CHECK SESSION LOGIC (Run on page load) ---
} elseif ($action === 'check_session') {
    if (isset($_SESSION['user_id'])) {
        echo json_encode([
            "status" => "logged_in",
            "user" => [
                "id" => $_SESSION['user_id'],
                "name" => $_SESSION['name'],
                "role" => $_SESSION['role'] ?? 'user'
            ]
        ]);
    } else {
        echo json_encode(["status" => "guest"]);
    }

    // --- LOGOUT LOGIC ---
} elseif ($action === 'logout') {
    session_unset();
    session_destroy();
    echo json_encode(["status" => "success", "message" => "Logged out"]);

    // --- REGISTER LOGIC (Basic) ---
} elseif ($action === 'register') {
    $name = $conn->real_escape_string($_POST['name'] ?? '');
    $email = $conn->real_escape_string($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    // Check if user exists
    $check = $conn->query("SELECT id FROM users WHERE email = '$email'");
    if ($check->num_rows > 0) {
        echo json_encode(["status" => "error", "message" => "Email already registered."]);
    } else {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $role = 'user'; // Default role

        $sql = "INSERT INTO users (name, email, password, role) VALUES ('$name', '$email', '$hashed_password', '$role')";

        if ($conn->query($sql) === TRUE) {
            // Auto login after register
            $_SESSION['user_id'] = $conn->insert_id;
            $_SESSION['name'] = $name;
            $_SESSION['role'] = $role;

            echo json_encode([
                "status" => "success",
                "message" => "Registration successful!",
                "user" => ["name" => $name, "role" => $role]
            ]);
        } else {
            echo json_encode(["status" => "error", "message" => "Error: " . $conn->error]);
        }
    }

} else {
    echo json_encode(["status" => "error", "message" => "Invalid action."]);
}

$conn->close();
?>