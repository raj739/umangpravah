<?php
session_start();
require 'db_connect.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
    exit;
}

$user_id = $_SESSION['user_id'];
$author = trim($_POST['author']);
$title = trim($_POST['title']);
$type = trim($_POST['type']);
$content = trim($_POST['content']);

if (empty($title) || empty($content)) {
    echo json_encode(['status' => 'error', 'message' => 'All fields are required']);
    exit;
}

$stmt = $pdo->prepare("INSERT INTO submissions (user_id, author_name, title, type, content) VALUES (?, ?, ?, ?, ?)");
if ($stmt->execute([$user_id, $author, $title, $type, $content])) {
    echo json_encode(['status' => 'success', 'message' => 'Submission received']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Database error']);
}
?>
