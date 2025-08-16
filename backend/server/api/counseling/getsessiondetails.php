<?php
header('Content-Type: application/json');
include '../../includes/db.php';
include '../auth.php';
checkAdminAuth();

if (!isset($_GET['id'])) {
    echo json_encode(['success' => false, 'message' => 'Session ID is required']);
    exit;
}

$sessionId = intval($_GET['id']);

$query = "SELECT 
    cs.*,
    u1.username as user_username,
    u1.user_id as user_id,
    u2.username as moderator_username,
    u2.user_id as moderator_id,
    (SELECT COUNT(*) FROM Messages WHERE session_id = cs.session_id) as message_count
FROM CounselingSessions cs
LEFT JOIN Users u1 ON cs.user_id = u1.user_id
LEFT JOIN Users u2 ON cs.moderator_id = u2.user_id
WHERE cs.session_id = ?";

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $sessionId);
$stmt->execute();
$result = $stmt->get_result();
$session = $result->fetch_assoc();

if ($session) {
    echo json_encode(['success' => true, 'data' => $session]);
} else {
    echo json_encode(['success' => false, 'message' => 'Session not found']);
}

$stmt->close();
$conn->close();
?>