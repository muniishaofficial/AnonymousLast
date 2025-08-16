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

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $user_id = $_GET['user_id'] ?? null;
    $limit = $_GET['limit'] ?? 50;
    $offset = $_GET['offset'] ?? 0;
    
    if (!$user_id) {
        sendResponse(false, 'User ID is required');
    }
    
    try {
        // Get notifications for the user
        $sql = "SELECT * FROM Notifications WHERE user_id = ? ORDER BY created_at DESC LIMIT ? OFFSET ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("iii", $user_id, $limit, $offset);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $notifications = [];
        while ($row = $result->fetch_assoc()) {
            $notifications[] = [
                'notification_id' => $row['notification_id'],
                'message' => $row['message'],
                'is_read' => (bool)$row['is_read'],
                'notification_type' => $row['notification_type'],
                'related_id' => $row['related_id'],
                'created_at' => $row['created_at']
            ];
        }
        
        // Get unread count
        $count_sql = "SELECT COUNT(*) as unread_count FROM Notifications WHERE user_id = ? AND is_read = FALSE";
        $count_stmt = $conn->prepare($count_sql);
        $count_stmt->bind_param("i", $user_id);
        $count_stmt->execute();
        $count_result = $count_stmt->get_result();
        $unread_count = $count_result->fetch_assoc()['unread_count'];
        
        sendResponse(true, 'Notifications retrieved successfully', [
            'notifications' => $notifications,
            'unread_count' => (int)$unread_count
        ]);
        
    } catch (Exception $e) {
        sendResponse(false, 'Error retrieving notifications: ' . $e->getMessage());
    }
} else {
    sendResponse(false, 'Invalid request method');
}
?>
