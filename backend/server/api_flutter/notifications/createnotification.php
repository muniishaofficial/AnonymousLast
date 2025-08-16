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
    $message = $input['message'] ?? null;
    $notification_type = $input['notification_type'] ?? 'general';
    $related_id = $input['related_id'] ?? null;
    
    if (!$user_id || !$message) {
        sendResponse(false, 'User ID and message are required');
    }
    
    try {
        $sql = "INSERT INTO Notifications (user_id, message, notification_type, related_id) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("issi", $user_id, $message, $notification_type, $related_id);
        $stmt->execute();
        
        $notification_id = $conn->insert_id;
        
        sendResponse(true, 'Notification created successfully', [
            'notification_id' => $notification_id
        ]);
        
    } catch (Exception $e) {
        sendResponse(false, 'Error creating notification: ' . $e->getMessage());
    }
} else {
    sendResponse(false, 'Invalid request method');
}
?>
