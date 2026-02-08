<?php
session_start();
include 'db_connect.php';
header('Content-Type: application/json');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Decode JSON input
    $data = json_decode(file_get_contents("php://input"), true);

    // Validate inputs to prevent errors if fields are missing
    $email = $conn->real_escape_string($data['email'] ?? '');
    $password = $data['password'] ?? '';

    if (empty($email) || empty($password)) {
        echo json_encode(["status" => "error", "message" => "Email and Password are required."]);
        exit();
    }

    // UPDATED SQL: Select the new fields (age, institute, interest, bio) as well
    $sql = "SELECT id, username, password, age, institute, interest, bio FROM users WHERE email = '$email'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();

        if (password_verify($password, $row['password'])) {
            // Set Session Variables
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['username'] = $row['username'];
            $_SESSION['email'] = $email;

            // Return the full user profile (excluding the password)
            echo json_encode([
                "status" => "success",
                "message" => "Login successful!",
                "user" => [
                    "id" => $row['id'],
                    "username" => $row['username'],
                    "email" => $email,
                    "age" => $row['age'],
                    "institute" => $row['institute'],
                    "interest" => $row['interest'],
                    "bio" => $row['bio']
                ]
            ]);
        } else {
            echo json_encode(["status" => "error", "message" => "Invalid password."]);
        }
    } else {
        echo json_encode(["status" => "error", "message" => "User not found."]);
    }
}
$conn->close();
?>