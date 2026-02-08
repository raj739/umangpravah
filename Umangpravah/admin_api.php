<?php
session_start();
require 'db_connect.php';

header('Content-Type: application/json');

// 1. Security Check: Ensure user is logged in and is an Admin
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    // Note: You must ensure your login logic in auth.php sets $_SESSION['user']['role']
    // For development testing without login, you might comment this out temporarily.
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized Access']);
    exit;
}

$action = $_POST['action'] ?? '';

// 2. Fetch Dashboard Stats
if ($action === 'fetch_stats') {
    try {
        // Total Submissions
        $stmtTotal = $pdo->query("SELECT COUNT(*) FROM submissions");
        $total = $stmtTotal->fetchColumn();

        // Pending Submissions
        $stmtPending = $pdo->query("SELECT COUNT(*) FROM submissions WHERE status = 'pending'");
        $pending = $stmtPending->fetchColumn();

        echo json_encode(['status' => 'success', 'data' => ['total' => $total, 'pending' => $pending]]);
    } catch (PDOException $e) {
        echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
    }
    exit;
}

// 3. Fetch Pending Submissions
if ($action === 'fetch_pending') {
    try {
        $stmt = $pdo->query("SELECT id, title, author_name as author, type, DATE_FORMAT(created_at, '%d %b %Y') as date FROM submissions WHERE status = 'pending' ORDER BY created_at DESC");
        $submissions = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode(['status' => 'success', 'data' => $submissions]);
    } catch (PDOException $e) {
        echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
    }
    exit;
}

// 4. Approve or Reject Submission
if ($action === 'update_status') {
    $id = $_POST['id'];
    $status = $_POST['status']; // 'approved' or 'rejected'

    if (!in_array($status, ['approved', 'rejected'])) {
        echo json_encode(['status' => 'error', 'message' => 'Invalid status']);
        exit;
    }

    try {
        $stmt = $pdo->prepare("UPDATE submissions SET status = ? WHERE id = ?");
        $stmt->execute([$status, $id]);
        echo json_encode(['status' => 'success', 'message' => "Submission $status successfully"]);
    } catch (PDOException $e) {
        echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
    }
    exit;
}

// 5. Admin Adding Content Directly
if ($action === 'add_content') {
    $title = $_POST['title'];
    $author = $_POST['author'];
    $type = $_POST['type'];
    $content = $_POST['content'];
    $user_id = $_SESSION['user_id']; // The admin's ID

    try {
        $stmt = $pdo->prepare("INSERT INTO submissions (user_id, author_name, title, type, content, status) VALUES (?, ?, ?, ?, ?, 'approved')");
        $stmt->execute([$user_id, $author, $title, $type, $content]);
        echo json_encode(['status' => 'success', 'message' => 'Content published successfully']);
    } catch (PDOException $e) {
        echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
    }
    exit;
}
?>