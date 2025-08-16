<?php
header('Content-Type: application/json');
include '../../includes/db.php';
include '../auth.php';
checkAdminAuth();

$query = "SELECT 
    e.*,
    u.username,
    (SELECT COUNT(*) FROM case_actions WHERE emergency_case_id = e.id) as action_count
FROM emergency_cases e
LEFT JOIN Users u ON e.user_id = u.user_id
ORDER BY e.created_at DESC";

$result = $conn->query($query);
$cases = array();

while ($row = $result->fetch_assoc()) {
    $cases[] = $row;
}

echo json_encode($cases);
$conn->close();
?>