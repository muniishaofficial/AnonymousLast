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

// Start transaction to ensure all related records are deleted
$conn->begin_transaction();

try {
    // Delete related case actions first
    $stmt = $conn->prepare("DELETE FROM case_actions WHERE emergency_case_id = ?");
    $stmt->bind_param("i", $caseId);
    $stmt->execute();

    // Delete the emergency case
    $stmt = $conn->prepare("DELETE FROM emergency_cases WHERE id = ?");
    $stmt->bind_param("i", $caseId);
    $stmt->execute();

    $conn->commit();
    echo json_encode(['success' => true, 'message' => 'Emergency case and related actions deleted successfully']);
} catch (Exception $e) {
    $conn->rollback();
    echo json_encode(['success' => false, 'message' => 'Error deleting emergency case: ' . $e->getMessage()]);
}

$stmt->close();
$conn->close();
?>