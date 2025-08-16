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
    
    $moderator_id = $input['moderator_id'] ?? null;
    $user_id = $input['user_id'] ?? null;
    $title = $input['title'] ?? null;
    $description = $input['description'] ?? null;
    $meeting_type = $input['meeting_type'] ?? 'online';
    $mobile_number = $input['mobile_number'] ?? null;
    
    if (!$moderator_id || !$user_id || !$title || !$description || !$mobile_number) {
        sendResponse(false, 'All fields are required');
    }
    
    try {
        // Check if moderator exists and has a profile
        $sql = "SELECT mp.price, u.username as moderator_name FROM Users u LEFT JOIN ModeratorProfiles mp ON u.user_id = mp.moderator_id WHERE u.user_id = ? AND u.user_type = 'moderator'";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $moderator_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 0) {
            sendResponse(false, 'Moderator not found');
        }
        
        $moderator = $result->fetch_assoc();
        if (!$moderator['price']) {
            sendResponse(false, 'Moderator does not have a profile with pricing information');
        }
        
        $amount = $moderator['price'];
        $payment_reference = 'REQ_' . time() . '_' . $user_id . '_' . $moderator_id;
        
        // Insert the request
        $insert_sql = "INSERT INTO Requests (moderator_id, user_id, title, description, meeting_type, mobile_number, amount, payment_reference) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $insert_stmt = $conn->prepare($insert_sql);
        $insert_stmt->bind_param("iissssds", $moderator_id, $user_id, $title, $description, $meeting_type, $mobile_number, $amount, $payment_reference);
        
        if (!$insert_stmt->execute()) {
            sendResponse(false, 'Failed to create request');
        }
        
        $request_id = $conn->insert_id;
        
        // Prepare WaafiPay API data
        $waafi_data = [
            'channelName' => 'WEB',
            'serviceName' => 'API_PURCHASE',
            'serviceParams' => [
                'merchantUid' => 'SPL',
                'apiUserId' => 'SPL_USER',
                'apiKey' => 'SPL_KEY',
                'paymentMethod' => 'WAAFI_DJIBOUTI',
                'referenceId' => $payment_reference,
                'amount' => $amount,
                'currency' => 'DJF',
                'description' => "Counseling request: $title",
                'customerPhone' => $mobile_number,
                'returnUrl' => 'https://yourdomain.com/payment-success',
                'cancelUrl' => 'https://yourdomain.com/payment-cancel'
            ]
        ];
        
        $response_data = [
            'request_id' => $request_id,
            'amount' => $amount,
            'payment_reference' => $payment_reference,
            'waafi_payment_data' => $waafi_data,
            'moderator_name' => $moderator['moderator_name']
        ];
        
        sendResponse(true, 'Request created successfully. Please complete payment.', $response_data);
        
    } catch (Exception $e) {
        sendResponse(false, 'Database error: ' . $e->getMessage());
    }
} else {
    sendResponse(false, 'Invalid request method');
}
?>
