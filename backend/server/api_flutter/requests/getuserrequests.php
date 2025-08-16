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
    
    if (!$user_id) {
        sendResponse(false, 'User ID is required');
    }
    
    try {
        $sql = "SELECT r.*, u.username as moderator_name, u.avatar as moderator_avatar 
                FROM Requests r 
                JOIN Users u ON r.moderator_id = u.user_id 
                WHERE r.user_id = ? 
                ORDER BY r.created_at DESC";
        
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $requests = [];
        while ($row = $result->fetch_assoc()) {
            $requests[] = $row;
        }
        
        sendResponse(true, 'User requests retrieved successfully', $requests);
        
    } catch (Exception $e) {
        sendResponse(false, 'Error retrieving user requests: ' . $e->getMessage());
    }
} else {
    sendResponse(false, 'Invalid request method');
}
?>
