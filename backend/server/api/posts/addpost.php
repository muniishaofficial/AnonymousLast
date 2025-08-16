<?php
header('Content-Type: application/json');
include '../../includes/db.php';
include '../auth.php';
checkAdminAuth();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $content = $conn->real_escape_string($_POST['content']);
    $userId = intval($_POST['user_id']);
    $hashtags = $_POST['hashtags'] ?? '[]';
    $category = isset($_POST['category']) ? $conn->real_escape_string($_POST['category']) : 'NO_CATEGORY';

    $stmt = $conn->prepare("INSERT INTO Posts (user_id, content, hashtags, category) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("isss", $userId, $content, $hashtags, $category);

    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Post added successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error adding post: ' . $stmt->error]);
    }

    $stmt->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}

$conn->close();
?>