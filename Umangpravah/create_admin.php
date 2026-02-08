<?php
// REMOVED: include 'db_connect.php'; 
// REASON: It was not providing the $conn variable correctly.
// We will connect directly below.

// --- Database Configuration ---
$servername = "localhost";
$db_username = "root";     // Default XAMPP username
$db_password = "";         // Default XAMPP password is empty
$dbname = "umangpravah";   // CONFIRM YOUR DATABASE NAME HERE

// Create connection
$conn = new mysqli($servername, $db_username, $db_password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// --- Admin Configuration ---
$name = "Admin User";
$email = "super@admin.com";
$raw_password = "admin123"; // This is the password you will use to login
$role = "admin";            // Setting role explicitly based on your table schema

// --- Password Hashing ---
// Your login.php uses password_verify(), so we MUST hash the password here.
$hashed_password = password_hash($raw_password, PASSWORD_DEFAULT);

// --- Database Operation ---

// 1. Check if admin already exists
$check_sql = "SELECT id FROM users WHERE email = '$email'";
$result = $conn->query($check_sql);

if ($result->num_rows > 0) {
    echo "<h3>Error: User '$email' already exists.</h3>";
} else {
    // 2. Insert the new admin
    // UPDATED: Query now matches your specific table schema (id, name, email, password, role, created_at)
    $sql = "INSERT INTO users (name, email, password, role) 
            VALUES (?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);

    if ($stmt) {
        // "ssss" means 4 strings: name, email, password, role
        $stmt->bind_param("ssss", $name, $email, $hashed_password, $role);

        if ($stmt->execute()) {
            echo "<div style='font-family: sans-serif; padding: 20px; border: 1px solid #ccc; border-radius: 8px; max-width: 500px; margin: 20px auto; background: #f0fdf4;'>";
            echo "<h2 style='color: #16a34a; margin-top:0;'>Admin User Created! ✅</h2>";
            echo "<p>You can now login with:</p>";
            echo "<ul>";
            echo "<li><strong>Email:</strong> $email</li>";
            echo "<li><strong>Password:</strong> $raw_password</li>";
            echo "<li><strong>Role:</strong> $role</li>";
            echo "</ul>";
            echo "<hr>";
            echo "<p style='color: #dc2626; font-weight: bold;'>⚠️ SECURITY WARNING: Please delete this file (create_admin.php) from your server immediately.</p>";
            echo "</div>";
        } else {
            echo "Error executing query: " . $stmt->error;
        }
        $stmt->close();
    } else {
        echo "Error preparing query: " . $conn->error;
    }
}

$conn->close();
?>