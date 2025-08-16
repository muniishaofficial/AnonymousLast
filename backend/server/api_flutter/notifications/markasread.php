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
    $input = json_decode(file_get_contents('php://input'), true);
    
    $user_id = $input['user_id'] ?? null;
    $notification_id = $input['notification_id'] ?? null;
    $mark_all = $input['mark_all'] ?? false;
    
    if (!$user_id) {
        sendResponse(false, 'User ID is required');
    }
    
    try {
        if ($mark_all) {
            // Mark all notifications as read for the user
            $sql = "UPDATE Notifications SET is_read = TRUE WHERE user_id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("i", $user_id);
            $stmt->execute();
            
            sendResponse(true, 'All notifications marked as read');
        } else {
            // Mark specific notification as read
            if (!$notification_id) {
                sendResponse(false, 'Notification ID is required when not marking all');
            }
            
            $sql = "UPDATE Notifications SET is_read = TRUE WHERE notification_id = ? AND user_id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ii", $notification_id, $user_id);
            $stmt->execute();
            
            if ($stmt->affected_rows > 0) {
                sendResponse(true, 'Notification marked as read');
            } else {
                sendResponse(false, 'Notification not found or already read');
            }
        }
        
    } catch (Exception $e) {
        sendResponse(false, 'Error marking notification as read: ' . $e->getMessage());
    }
} else {
    sendResponse(false, 'Invalid request method');
}
?>
