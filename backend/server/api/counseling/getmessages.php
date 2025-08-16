<?php
header('Content-Type: application/json');
include '../../includes/db.php';
include '../auth.php';
checkAdminAuth();

if (!isset($_GET['session_id'])) {
    echo json_encode(['success' => false, 'message' => 'Session ID is required']);
    exit;
}

$sessionId = intval($_GET['session_id']);

$query = "SELECT 
    m.*,
    u.username as sender_username
FROM Messages m
LEFT JOIN Users u ON m.sender_id = u.user_id
WHERE m.session_id = ?
ORDER BY m.sent_at ASC";

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $sessionId);
$stmt->execute();
$result = $stmt->get_result();

$messages = array();
while ($row = $result->fetch_assoc()) {
    $messages[] = $row;
}

echo json_encode($messages);

$stmt->close();
$conn->close();
?>