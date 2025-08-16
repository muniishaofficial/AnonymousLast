<?php
header('Content-Type: application/json');
include '../../includes/db.php';
include '../auth.php';
checkAdminAuth();

if (!isset($_GET['id'])) {
    echo json_encode(['success' => false, 'message' => 'Report ID is required']);
    exit;
}

$reportId = intval($_GET['id']);

$stmt = $conn->prepare("DELETE FROM Reports WHERE report_id = ?");
$stmt->bind_param("i", $reportId);

if ($stmt->execute()) {
    if ($stmt->affected_rows > 0) {
        echo json_encode(['success' => true, 'message' => 'Report deleted successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Report not found']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Error deleting report: ' . $stmt->error]);
}

$stmt->close();
$conn->close();
?>