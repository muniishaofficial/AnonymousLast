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

$query = "SELECT 
    c.*,
    u.username
FROM Comments c
LEFT JOIN Users u ON c.user_id = u.user_id
WHERE c.comment_id = ?";

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $commentId);
$stmt->execute();
$result = $stmt->get_result();
$comment = $result->fetch_assoc();

if ($comment) {
    echo json_encode(['success' => true, 'data' => $comment]);
} else {
    echo json_encode(['success' => false, 'message' => 'Comment not found']);
}

$stmt->close();
$conn->close();
?>