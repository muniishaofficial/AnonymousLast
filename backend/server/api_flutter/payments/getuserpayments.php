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
        // Fetch payments with moderator names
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
                    m.username as moderator_name,
                    m.avatar as moderator_avatar
                FROM Payments p
                JOIN Requests r ON p.request_id = r.request_id
                JOIN Users m ON p.moderator_id = m.user_id
                WHERE p.user_id = ?
                ORDER BY p.created_at DESC";
        
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $user_id);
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
