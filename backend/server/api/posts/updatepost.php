<?php
header('Content-Type: application/json');
include '../../includes/db.php';
include '../auth.php';
checkAdminAuth();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $postId = intval($_POST['post_id']);
    $content = $conn->real_escape_string($_POST['content']);
    $hashtags = $_POST['hashtags'] ?? '[]';
    $category = isset($_POST['category']) ? $conn->real_escape_string($_POST['category']) : 'NO_CATEGORY';

    $stmt = $conn->prepare("UPDATE Posts SET content = ?, hashtags = ?, category = ? WHERE post_id = ?");
    $stmt->bind_param("sssi", $content, $hashtags, $category, $postId);

    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Post updated successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error updating post: ' . $stmt->error]);
    }

    $stmt->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}

$conn->close();
?>