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
    
    $request_id = $input['request_id'] ?? null;
    $status = $input['status'] ?? null;
    
    if (!$request_id || !$status) {
        sendResponse(false, 'Request ID and status are required');
    }
    
    // Validate status
    $valid_statuses = ['pending', 'scheduled', 'completed'];
    if (!in_array($status, $valid_statuses)) {
        sendResponse(false, 'Invalid status');
    }
    
    try {
        $sql = "UPDATE Requests SET status = ? WHERE request_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("si", $status, $request_id);
        
        if (!$stmt->execute()) {
            sendResponse(false, 'Failed to update request status');
        }
        
        if ($stmt->affected_rows === 0) {
            sendResponse(false, 'Request not found');
        }
        
        sendResponse(true, 'Request status updated successfully');
        
    } catch (Exception $e) {
        sendResponse(false, 'Database error: ' . $e->getMessage());
    }
} else {
    sendResponse(false, 'Invalid request method');
}
?>
