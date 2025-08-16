<?php
header('Content-Type: application/json');
include '../../includes/db.php';
include '../auth.php';
checkAdminAuth();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);

    if (!isset($data['session_id'])) {
        echo json_encode(['success' => false, 'message' => 'Session ID is required']);
        exit;
    }

    $sessionId = intval($data['session_id']);

    // Start transaction to ensure both session and messages are deleted
    $conn->begin_transaction();

    try {
        // Delete all messages first (due to foreign key constraint)
        $deleteMessages = $conn->prepare("DELETE FROM Messages WHERE session_id = ?");
        $deleteMessages->bind_param("i", $sessionId);
        $deleteMessages->execute();

        // Then delete the session
        $deleteSession = $conn->prepare("DELETE FROM CounselingSessions WHERE session_id = ?");
        $deleteSession->bind_param("i", $sessionId);
        $deleteSession->execute();

        if ($deleteSession->affected_rows > 0) {
            $conn->commit();
            echo json_encode(['success' => true, 'message' => 'Session and all messages deleted successfully']);
        } else {
            throw new Exception('Session not found');
        }
    } catch (Exception $e) {
        $conn->rollback();
        echo json_encode(['success' => false, 'message' => 'Error deleting session: ' . $e->getMessage()]);
    }

    $deleteMessages->close();
    $deleteSession->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}

$conn->close();
?>