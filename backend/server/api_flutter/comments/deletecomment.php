<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
include '../auth.php';
include '../../includes/db.php';

$userId = checkAuth();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $commentId = intval($_POST['comment_id']);

    // Check if user owns the comment
    $checkStmt = $conn->prepare("SELECT user_id FROM Comments WHERE comment_id = ?");
    $checkStmt->bind_param("i", $commentId);
    $checkStmt->execute();
    $result = $checkStmt->get_result();
    $comment = $result->fetch_assoc();

    if (!$comment) {
        echo json_encode(['success' => false, 'message' => 'Comment not found']);
        exit;
    }

    if ($comment['user_id'] !== $userId) {
        echo json_encode(['success' => false, 'message' => 'Not authorized to delete this comment']);
        exit;
    }

    $stmt = $conn->prepare("DELETE FROM Comments WHERE comment_id = ? AND user_id = ?");
    $stmt->bind_param("ii", $commentId, $userId);

    if ($stmt->execute() && $stmt->affected_rows > 0) {
        echo json_encode([
            'success' => true,
            'message' => 'Comment deleted successfully'
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error deleting comment']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
?>