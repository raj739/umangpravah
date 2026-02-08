<?php
include 'db_connect.php';
header('Content-Type: application/json');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Decode the JSON sent by the frontend
    $data = json_decode(file_get_contents("php://input"), true);

    // Capture and sanitize input data
    // Note: 'name' comes from the HTML input name="name"
    $username = $conn->real_escape_string($data['name'] ?? '');
    $email = $conn->real_escape_string($data['email'] ?? '');
    $password = password_hash($data['password'] ?? '', PASSWORD_DEFAULT); // Hash the password

    // New fields added from the registration form
    $age = isset($data['age']) ? (int) $data['age'] : 0;
    $institute = $conn->real_escape_string($data['institute'] ?? '');
    $interest = $conn->real_escape_string($data['interest'] ?? '');
    $bio = $conn->real_escape_string($data['bio'] ?? '');

    // Basic Validation
    if (empty($username) || empty($email) || empty($data['password'])) {
        echo json_encode(["status" => "error", "message" => "Required fields are missing."]);
        exit();
    }

    // Check if email already exists
    $check = $conn->query("SELECT id FROM users WHERE email = '$email'");
    if ($check->num_rows > 0) {
        echo json_encode(["status" => "error", "message" => "Email already registered."]);
        exit();
    }

    // Updated INSERT statement with new columns
    $sql = "INSERT INTO users (username, email, password, age, institute, interest, bio) 
            VALUES ('$username', '$email', '$password', '$age', '$institute', '$interest', '$bio')";

    if ($conn->query($sql) === TRUE) {
        echo json_encode(["status" => "success", "message" => "Registration successful! Please login."]);
    } else {
        echo json_encode(["status" => "error", "message" => "Error: " . $conn->error]);
    }
}
$conn->close();
?>