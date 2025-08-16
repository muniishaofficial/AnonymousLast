<?php
header('Content-Type: application/json');
include '../../includes/db.php';
include '../auth.php';
checkAdminAuth();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sessionId = intval($_POST['session_id']);
    $action = isset($_POST['action']) ? $_POST['action'] : 'close';

    if ($action === 'reopen') {
        // Reopen session (set to active if has moderator, pending if not)
        $stmt = $conn->prepare("
            UPDATE CounselingSessions 
            SET status = CASE 
                WHEN moderator_id IS NOT NULL THEN 'active'
                ELSE 'pending'
            END 
            WHERE session_id = ? AND status = 'closed'
        ");
    } else {
        // Close session
        $stmt = $conn->prepare("
            UPDATE CounselingSessions 
            SET status = 'closed' 
            WHERE session_id = ? AND status != 'closed'
        ");
    }

    $stmt->bind_param("i", $sessionId);

    if ($stmt->execute()) {
        if ($stmt->affected_rows > 0) {
            $message = $action === 'reopen' ? 'Session reopened successfully' : 'Session closed successfully';
            echo json_encode(['success' => true, 'message' => $message]);
        } else {
            $message = $action === 'reopen' ? 'Session not found or not closed' : 'Session not found or already closed';
            echo json_encode(['success' => false, 'message' => $message]);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Error updating session: ' . $stmt->error]);
    }

    $stmt->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}

$conn->close();
?>