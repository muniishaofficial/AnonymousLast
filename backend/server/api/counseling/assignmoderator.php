<?php
header('Content-Type: application/json');
include '../../includes/db.php';
include '../auth.php';
checkAdminAuth();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sessionId = intval($_POST['session_id']);
    $moderatorId = intval($_POST['moderator_id']);

    // Verify moderator exists and is actually a moderator
    $checkMod = $conn->prepare("SELECT user_id FROM Users WHERE user_id = ? AND user_type = 'moderator'");
    $checkMod->bind_param("i", $moderatorId);
    $checkMod->execute();
    if (!$checkMod->get_result()->fetch_assoc()) {
        echo json_encode(['success' => false, 'message' => 'Invalid moderator']);
        exit;
    }

    // Update moderator and set status to active if not closed
    $stmt = $conn->prepare("
        UPDATE CounselingSessions 
        SET moderator_id = ?,
            status = CASE 
                WHEN status != 'closed' THEN 'active'
                ELSE status
            END
        WHERE session_id = ?
    ");
    $stmt->bind_param("ii", $moderatorId, $sessionId);

    if ($stmt->execute()) {
        if ($stmt->affected_rows > 0) {
            echo json_encode(['success' => true, 'message' => 'Moderator assigned successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Session not found']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Error assigning moderator: ' . $stmt->error]);
    }

    $stmt->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}

$conn->close();
?>