<?php
header('Content-Type: application/json');
include '../../includes/db.php';
include '../auth.php';
checkAdminAuth();

if (!isset($_GET['id'])) {
    echo json_encode(['success' => false, 'message' => 'Prompt ID is required']);
    exit;
}

$promptId = intval($_GET['id']);

$stmt = $conn->prepare("DELETE FROM Prompts WHERE prompt_id = ?");
$stmt->bind_param("i", $promptId);

if ($stmt->execute()) {
    if ($stmt->affected_rows > 0) {
        echo json_encode(['success' => true, 'message' => 'Prompt deleted successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Prompt not found']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Error deleting prompt: ' . $stmt->error]);
}

$stmt->close();
$conn->close();
?>