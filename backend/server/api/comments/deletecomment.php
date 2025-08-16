<?php
header('Content-Type: application/json');
include '../../includes/db.php';
include '../auth.php';
checkAdminAuth();

if (!isset($_GET['id'])) {
    echo json_encode(['success' => false, 'message' => 'Comment ID is required']);
    exit;
}

$commentId = intval($_GET['id']);

$stmt = $conn->prepare("DELETE FROM Comments WHERE comment_id = ?");
$stmt->bind_param("i", $commentId);

if ($stmt->execute()) {
    if ($stmt->affected_rows > 0) {
        echo json_encode(['success' => true, 'message' => 'Comment deleted successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Comment not found']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Error deleting comment: ' . $stmt->error]);
}

$stmt->close();
$conn->close();
?>