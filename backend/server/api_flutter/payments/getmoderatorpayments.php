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
        // Fetch payments with user names
        $sql = "SELECT 
                    p.payment_id,
                    p.request_id,
                    p.amount,
                    p.payment_reference,
                    p.payment_status,
                    p.waafi_response_code,
                    p.waafi_response_message,
                    p.mobile_number,
                    p.created_at,
                    r.title as request_title,
                    r.description as request_description,
                    r.meeting_type,
                    r.status as request_status,
                    u.username as user_name,
                    u.avatar as user_avatar
                FROM Payments p
                JOIN Requests r ON p.request_id = r.request_id
                JOIN Users u ON p.user_id = u.user_id
                WHERE p.moderator_id = ?
                ORDER BY p.created_at DESC";
        
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $moderator_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $payments = [];
        while ($row = $result->fetch_assoc()) {
            $payments[] = $row;
        }
        
        sendResponse(true, 'Payments retrieved successfully', $payments);
        
    } catch (Exception $e) {
        sendResponse(false, 'Error retrieving payments: ' . $e->getMessage());
    }
} else {
    sendResponse(false, 'Invalid request method');
}
?>
