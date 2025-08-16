<?php
header('Content-Type: application/json');
include '../../includes/db.php';
include '../auth.php';
checkAdminAuth();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (
        !isset($_POST['session_id']) ||
        !isset($_POST['sender_id']) ||
        !isset($_POST['message_text']) ||
        empty($_POST['message_text'])
    ) {
        echo json_encode(['success' => false, 'message' => 'Session ID, sender ID, and message text are required']);
        exit;
    }

    $sessionId = intval($_POST['session_id']);
    $senderId = intval($_POST['sender_id']);
    $messageText = trim($_POST['message_text']);

    // Verify session exists and is not closed
    $checkSession = $conn->prepare("
        SELECT cs.status, 
               CASE 
                   WHEN ? = cs.user_id THEN 1
                   WHEN ? = cs.moderator_id THEN 1
                   ELSE 0
               END as valid_sender
        FROM CounselingSessions cs 
        WHERE cs.session_id = ?
    ");
    $checkSession->bind_param("iii", $senderId, $senderId, $sessionId);
    $checkSession->execute();
    $sessionResult = $checkSession->get_result()->fetch_assoc();

    if (!$sessionResult) {
        echo json_encode(['success' => false, 'message' => 'Session not found']);
        exit;
    }

    if ($sessionResult['status'] === 'closed') {
        echo json_encode(['success' => false, 'message' => 'Cannot send message to closed session']);
        exit;
    }

    if ($sessionResult['valid_sender'] !== 1) {
        echo json_encode(['success' => false, 'message' => 'Invalid sender for this session']);
        exit;
    }

    // Insert message
    $stmt = $conn->prepare("INSERT INTO Messages (session_id, sender_id, message_text) VALUES (?, ?, ?)");
    $stmt->bind_param("iis", $sessionId, $senderId, $messageText);

    if ($stmt->execute()) {
        echo json_encode([
            'success' => true,
            'message' => 'Message sent successfully',
            'message_id' => $conn->insert_id
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error sending message: ' . $stmt->error]);
    }

    $stmt->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}

$conn->close();
?>