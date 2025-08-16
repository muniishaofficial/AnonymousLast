<?php
header('Content-Type: application/json');
include '../../includes/db.php';
include '../auth.php';
checkAdminAuth();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $postId = intval($_POST['post_id']);
    $userId = intval($_POST['user_id']);
    $content = $conn->real_escape_string($_POST['content']);

    // Validate post exists
    $checkPost = $conn->prepare("SELECT post_id FROM Posts WHERE post_id = ?");
    $checkPost->bind_param("i", $postId);
    $checkPost->execute();
    if (!$checkPost->get_result()->fetch_assoc()) {
        echo json_encode(['success' => false, 'message' => 'Post not found']);
        exit;
    }

    $stmt = $conn->prepare("INSERT INTO Comments (post_id, user_id, content) VALUES (?, ?, ?)");
    $stmt->bind_param("iis", $postId, $userId, $content);

    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Comment added successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error adding comment: ' . $stmt->error]);
    }

    $stmt->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}

$conn->close();
?>