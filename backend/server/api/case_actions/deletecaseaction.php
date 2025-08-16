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

$stmt = $conn->prepare("DELETE FROM case_actions WHERE id = ?");
$stmt->bind_param("i", $actionId);

if ($stmt->execute()) {
    if ($stmt->affected_rows > 0) {
        echo json_encode(['success' => true, 'message' => 'Action deleted successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Action not found']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Error deleting action: ' . $stmt->error]);
}

$stmt->close();
$conn->close();
?>