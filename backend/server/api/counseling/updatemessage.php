<?php
header('Content-Type: application/json');
include '../../includes/db.php';
include '../auth.php';
checkAdminAuth();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (
        !isset($_POST['message_id']) || !isset($_POST['message_text']) ||
        empty($_POST['message_text'])
    ) {
        echo json_encode(['success' => false, 'message' => 'Message ID and text are required']);
        exit;
    }

    $messageId = intval($_POST['message_id']);
    $messageText = trim($_POST['message_text']);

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
        echo json_encode(['success' => false, 'message' => 'Cannot edit message in closed session']);
        exit;
    }

    // Update message
    $stmt = $conn->prepare("UPDATE Messages SET message_text = ? WHERE message_id = ?");
    $stmt->bind_param("si", $messageText, $messageId);

    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Message updated successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error updating message: ' . $stmt->error]);
    }

    $stmt->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}

$conn->close();
?>