<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE');
header('Access-Control-Allow-Headers: Content-Type');

include '../../includes/db.php';

function sendResponse($success, $message, $data = null)
{
    echo json_encode([
        'success' => $success,
        'message' => $message,
        'data' => $data
    ]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $moderator_id = $_POST['moderator_id'] ?? null;
    $schedule_id = $_POST['schedule_id'] ?? null;
    
    if (!$moderator_id || !$schedule_id) {
        sendResponse(false, 'Moderator ID and Schedule ID are required');
    }
    
    try {
        // Check if user is a moderator
        $sql = "SELECT user_type FROM Users WHERE user_id = ?";
        $stmt = $conn->prepare($sql);
        if (!$stmt) {
            sendResponse(false, 'Database error');
        }
        
        $stmt->bind_param("i", $moderator_id);
        if (!$stmt->execute()) {
            sendResponse(false, 'Failed to execute query');
        }
        
        $result = $stmt->get_result();
        if ($result->num_rows === 0) {
            sendResponse(false, 'User not found');
        }
        
        $user = $result->fetch_assoc();
        if ($user['user_type'] !== 'moderator') {
            sendResponse(false, 'User is not a moderator');
        }
        
        // Delete the schedule
        $sql = "DELETE FROM ModeratorSchedules WHERE schedule_id = ? AND moderator_id = ?";
        $stmt = $conn->prepare($sql);
        if (!$stmt) {
            sendResponse(false, 'Database error');
        }
        
        $stmt->bind_param("ii", $schedule_id, $moderator_id);
        if (!$stmt->execute()) {
            sendResponse(false, 'Failed to delete schedule');
        }
        
        if ($stmt->affected_rows === 0) {
            sendResponse(false, 'Schedule not found or already deleted');
        }
        
        sendResponse(true, 'Schedule deleted successfully');
        
    } catch (Exception $e) {
        sendResponse(false, 'Database error: ' . $e->getMessage());
    } finally {
        if (isset($stmt)) {
            $stmt->close();
        }
    }
} else {
    sendResponse(false, 'Invalid request method');
}
?>
