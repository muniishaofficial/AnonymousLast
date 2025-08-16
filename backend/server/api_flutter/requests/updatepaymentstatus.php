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
    $payment_status = $input['payment_status'] ?? null;
    $payment_reference = $input['payment_reference'] ?? null;
    
    if (!$request_id || !$payment_status) {
        sendResponse(false, 'Request ID and payment status are required');
    }
    
    // Validate payment status
    $valid_statuses = ['pending', 'paid', 'failed'];
    if (!in_array($payment_status, $valid_statuses)) {
        sendResponse(false, 'Invalid payment status');
    }
    
    try {
        $sql = "UPDATE Requests SET payment_status = ?, payment_reference = ? WHERE request_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssi", $payment_status, $payment_reference, $request_id);
        
        if (!$stmt->execute()) {
            sendResponse(false, 'Failed to update payment status');
        }
        
        if ($stmt->affected_rows === 0) {
            sendResponse(false, 'Request not found');
        }
        
        sendResponse(true, 'Payment status updated successfully');
        
    } catch (Exception $e) {
        sendResponse(false, 'Database error: ' . $e->getMessage());
    }
} else {
    sendResponse(false, 'Invalid request method');
}
?>
