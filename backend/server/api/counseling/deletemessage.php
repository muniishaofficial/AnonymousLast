<?php
header('Content-Type: application/json');
include '../../includes/db.php';
include '../auth.php';
checkAdminAuth();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);

    if (!isset($data['message_id'])) {
        echo json_encode(['success' => false, 'message' => 'Message ID is required']);
        exit;
    }

    $messageId = intval($data['message_id']);

    // Verify message exists and belongs to an active session
    $checkMessage = $conn->prepare("
        SELECT m.message_id, cs.status 
        FROM Messages m
        JOIN CounselingSessions cs ON m.session_id = cs.session_id
        WHERE m.message_id = ?
    ");
    $checkMessage->bind_param("i", $messageId);
    $checkMessage->execute();
    $messageResult = $checkMessage->get_result()->fetch_assoc();

    if (!$messageResult) {
        echo json_encode(['success' => false, 'message' => 'Message not found']);
        exit;
    }

    if ($messageResult['status'] === 'closed') {
        echo json_encode(['success' => false, 'message' => 'Cannot delete message from closed session']);
        exit;
    }

    // Delete message
    $stmt = $conn->prepare("DELETE FROM Messages WHERE message_id = ?");
    $stmt->bind_param("i", $messageId);

    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Message deleted successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error deleting message: ' . $stmt->error]);
    }

    $stmt->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}

$conn->close();
?>