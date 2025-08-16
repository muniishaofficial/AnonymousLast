<?php
header('Content-Type: application/json');
include '../../includes/db.php';
include '../auth.php';
checkAdminAuth();

if (!isset($_GET['case_id'])) {
    echo json_encode(['success' => false, 'message' => 'Case ID is required']);
    exit;
}

$caseId = intval($_GET['case_id']);

$query = "SELECT 
    ca.*,
    u.username
FROM case_actions ca
LEFT JOIN Users u ON ca.moderator_id = u.user_id
WHERE ca.emergency_case_id = ?
ORDER BY ca.created_at DESC";

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $caseId);
$stmt->execute();
$result = $stmt->get_result();

$actions = array();
while ($row = $result->fetch_assoc()) {
    $actions[] = $row;
}

echo json_encode($actions);

$stmt->close();
$conn->close();
?>