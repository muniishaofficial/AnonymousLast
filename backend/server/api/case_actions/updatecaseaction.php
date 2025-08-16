<?php
header('Content-Type: application/json');
include '../../includes/db.php';
include '../auth.php';
checkAdminAuth();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $actionId = intval($_POST['action_id']);
    $comment = $conn->real_escape_string($_POST['comment']);

    $stmt = $conn->prepare("UPDATE case_actions SET comment = ? WHERE id = ?");
    $stmt->bind_param("si", $comment, $actionId);

    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Action updated successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error updating action: ' . $stmt->error]);
    }

    $stmt->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}

$conn->close();
?>