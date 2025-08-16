<?php
header('Content-Type: application/json');
include '../../includes/db.php';
include '../auth.php';
checkAdminAuth();

$query = "SELECT 
    cs.*,
    u1.username as user_username,
    u2.username as moderator_username,
    u2.user_id as moderator_id,
    (SELECT COUNT(*) FROM Messages WHERE session_id = cs.session_id) as message_count
FROM CounselingSessions cs
LEFT JOIN Users u1 ON cs.user_id = u1.user_id
LEFT JOIN Users u2 ON cs.moderator_id = u2.user_id
ORDER BY cs.created_at DESC";

$result = $conn->query($query);
$sessions = array();

while ($row = $result->fetch_assoc()) {
    $sessions[] = $row;
}

echo json_encode($sessions);
$conn->close();
?>