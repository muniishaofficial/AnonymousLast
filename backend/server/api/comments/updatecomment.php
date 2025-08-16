<?php
header('Content-Type: application/json');
include '../../includes/db.php';
include '../auth.php';
checkAdminAuth();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $commentId = intval($_POST['comment_id']);
    $content = $conn->real_escape_string($_POST['content']);

    $stmt = $conn->prepare("UPDATE Comments SET content = ? WHERE comment_id = ?");
    $stmt->bind_param("si", $content, $commentId);

    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Comment updated successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error updating comment: ' . $stmt->error]);
    }

    $stmt->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}

$conn->close();
?>