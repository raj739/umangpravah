<?php
include 'db_connect.php';

header('Content-Type: application/json');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $data = json_decode(file_get_contents("php://input"), true);
    $email = $conn->real_escape_string($data['email']);

    $sql = "INSERT INTO newsletter (email) VALUES ('$email')";

    if ($conn->query($sql) === TRUE) {
        echo json_encode(["status" => "success", "message" => "Subscribed successfully!"]);
    } else {
        // Handle duplicate entry error (Code 1062)
        if ($conn->errno == 1062) {
            echo json_encode(["status" => "info", "message" => "You are already subscribed."]);
        } else {
            echo json_encode(["status" => "error", "message" => "Error: " . $conn->error]);
        }
    }
}
$conn->close();
?>