<?php
header('Content-Type: application/json');
include '../../includes/db.php';
include '../auth.php';
checkAdminAuth();

if (!isset($_GET['id'])) {
    echo json_encode(['success' => false, 'message' => 'Action ID is required']);
    exit;
}

$actionId = intval($_GET['id']);

$query = "SELECT 
    ca.*,
    u.username
FROM case_actions ca
LEFT JOIN Users u ON ca.moderator_id = u.user_id
WHERE ca.id = ?";

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $actionId);
$stmt->execute();
$result = $stmt->get_result();
$action = $result->fetch_assoc();

if ($action) {
    echo json_encode(['success' => true, 'data' => $action]);
} else {
    echo json_encode(['success' => false, 'message' => 'Action not found']);
}

$stmt->close();
$conn->close();
?>