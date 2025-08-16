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
    $moderator_id = $_GET['moderator_id'] ?? null;

    if (!$moderator_id) {
        sendResponse(false, 'Moderator ID is required');
    }

    try {
        $sql = "
            SELECT 
                r.*,
                u.username as user_name,
                u.avatar as user_avatar
            FROM Requests r
            JOIN Users u ON r.user_id = u.user_id
            WHERE r.moderator_id = ?
            ORDER BY r.created_at DESC
        ";
        
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $moderator_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $requests = [];
        while ($row = $result->fetch_assoc()) {
            $requests[] = $row;
        }
        
        sendResponse(true, 'Requests retrieved successfully', $requests);

    } catch (Exception $e) {
        sendResponse(false, 'Database error: ' . $e->getMessage());
    }
} else {
    sendResponse(false, 'Invalid request method');
}
?>
