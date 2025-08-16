<?php
header('Content-Type: application/json');
include '../../includes/db.php';
include '../auth.php';
checkAdminAuth();

if (!isset($_GET['id'])) {
    echo json_encode(['success' => false, 'message' => 'Case ID is required']);
    exit;
}

$caseId = intval($_GET['id']);

$query = "SELECT 
    e.*,
    u.username,
    (SELECT COUNT(*) FROM case_actions WHERE emergency_case_id = e.id) as action_count
FROM emergency_cases e
LEFT JOIN Users u ON e.user_id = u.user_id
WHERE e.id = ?";

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $caseId);
$stmt->execute();
$result = $stmt->get_result();
$case = $result->fetch_assoc();

if ($case) {
    echo json_encode(['success' => true, 'data' => $case]);
} else {
    echo json_encode(['success' => false, 'message' => 'Emergency case not found']);
}

$stmt->close();
$conn->close();
?>