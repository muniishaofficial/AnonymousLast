<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE');
header('Access-Control-Allow-Headers: Content-Type');

include '../../includes/db.php';

// WaafiPay Configuration
define('WAFFI_URL', 'https://api.waafipay.com/asm');
define('WAFFI_MERCHANT_UID', 'M0910291');
define('WAFFI_API_USER_ID', '1000416');
define('WAFFI_API_KEY', 'API-675418888AHX');

function sendResponse($success, $message, $data = null)
{
    echo json_encode([
        'success' => $success,
        'message' => $message,
        'data' => $data
    ]);
    exit;
}

function validatePhoneNumber($phone, $country_code = '252') {
    // Remove any non-digit characters
    $phone = preg_replace('/[^0-9]/', '', $phone);
    
    // Remove country code if present
    if (strpos($phone, $country_code) === 0) {
        $phone = substr($phone, strlen($country_code));
    }
    
    // Check if phone number is valid (9 digits for Somalia)
    if (strlen($phone) !== 9) {
        return false;
    }
    
    // Check if it starts with valid prefix (6, 7, 8, 9 for Somalia)
    $valid_prefixes = ['6', '7', '8', '9'];
    if (!in_array(substr($phone, 0, 1), $valid_prefixes)) {
        return false;
    }
    
    return true;
}

function formatPhoneNumber($phone, $country_code = '252') {
    // Remove any non-digit characters
    $phone = preg_replace('/[^0-9]/', '', $phone);
    
    // Remove country code if present
    if (strpos($phone, $country_code) === 0) {
        $phone = substr($phone, strlen($country_code));
    }
    
    // Add country code if not present
    if (strlen($phone) === 9) {
        return $country_code . $phone;
    }
    
    return $phone;
}

function generateReferenceId($prefix = 'ref_') {
    return $prefix . uniqid() . '_' . time();
}

function callWaafiPayAPI($payload) {
    // Initialize cURL
    $ch = curl_init(WAFFI_URL);
    
    // Set cURL options
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);
    curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 10);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    
    // Execute request
    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curl_error = curl_error($ch);
    curl_close($ch);
    
    // Handle cURL errors
    if ($curl_error) {
        throw new Exception('cURL error: ' . $curl_error);
    }
    
    // Handle empty response
    if (!$response || !is_string($response) || trim($response) === '') {
        throw new Exception('No response from WaafiPay API');
    }
    
    // Parse JSON response
    $waafi_response = json_decode($response, true);
    if (json_last_error() !== JSON_ERROR_NONE) {
        throw new Exception('Invalid JSON response from WaafiPay: ' . $response);
    }
    
    return $waafi_response;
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
        
        // Validate phone number
        if (!validatePhoneNumber($mobile_number)) {
            sendResponse(false, 'Invalid phone number format. Please use a valid Somalia mobile number (e.g., 612995362)');
        }
        
        // Format phone number
        $formatted_phone = formatPhoneNumber($mobile_number);
        
        // Generate reference IDs
        $reference_id = generateReferenceId('REQ_');
        $invoice_id = generateReferenceId('INV_');
        
        // Prepare WaafiPay API payload
        $waafi_payload = [
            'schemaVersion' => '1.0',
            'requestId' => generateReferenceId('req_'),
            'timestamp' => date('Y-m-d H:i:s'),
            'channelName' => 'WEB',
            'serviceName' => 'API_PURCHASE',
            'serviceParams' => [
                'merchantUid' => WAFFI_MERCHANT_UID,
                'apiUserId' => WAFFI_API_USER_ID,
                'apiKey' => WAFFI_API_KEY,
                'paymentMethod' => 'MWALLET_ACCOUNT',
                'payerInfo' => [
                    'accountNo' => $formatted_phone
                ],
                'transactionInfo' => [
                    'referenceId' => $reference_id,
                    'invoiceId' => $invoice_id,
                    'amount' => number_format($amount, 2, '.', ''),
                    'currency' => 'USD',
                    'description' => "Counseling request: $title"
                ]
            ]
        ];
        
        // Make payment request to WaafiPay
        $waafi_response = callWaafiPayAPI($waafi_payload);
        
        // Check payment response
        $response_code = $waafi_response['responseCode'] ?? '';
        $response_msg = $waafi_response['responseMsg'] ?? '';
        
        if ($response_code === '2001' || $response_msg === 'RCS_SUCCESS') {
            // Payment successful - create the request record
            $insert_sql = "INSERT INTO Requests (moderator_id, user_id, title, description, meeting_type, mobile_number, amount, payment_reference, payment_status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'paid')";
            $insert_stmt = $conn->prepare($insert_sql);
            $insert_stmt->bind_param("iissssds", $moderator_id, $user_id, $title, $description, $meeting_type, $mobile_number, $amount, $reference_id);
            
            if (!$insert_stmt->execute()) {
                sendResponse(false, 'Payment successful but failed to create request record');
            }
            
            $request_id = $conn->insert_id;
            
            // Create payment record
            $payment_sql = "INSERT INTO Payments (request_id, user_id, moderator_id, amount, payment_reference, payment_status, waafi_response_code, waafi_response_message, mobile_number) VALUES (?, ?, ?, ?, ?, 'success', ?, ?, ?)";
            $payment_stmt = $conn->prepare($payment_sql);
            $payment_stmt->bind_param("iiidssss", $request_id, $user_id, $moderator_id, $amount, $reference_id, $response_code, $response_msg, $mobile_number);
            $payment_stmt->execute();
            
            // Create notification for user
            $user_notification_sql = "INSERT INTO Notifications (user_id, message, notification_type, related_id) VALUES (?, ?, 'payment_success', ?)";
            $user_notification_stmt = $conn->prepare($user_notification_sql);
            $user_message = "Payment successful! Your counseling request '{$title}' has been submitted. Amount: \${$amount}";
            $user_notification_stmt->bind_param("isi", $user_id, $user_message, $request_id);
            $user_notification_stmt->execute();
            
            // Create notification for moderator
            $moderator_notification_sql = "INSERT INTO Notifications (user_id, message, notification_type, related_id) VALUES (?, ?, 'new_request', ?)";
            $moderator_notification_stmt = $conn->prepare($moderator_notification_sql);
            $moderator_message = "New counseling request received: '{$title}' from user. Amount: \${$amount}";
            $moderator_notification_stmt->bind_param("isi", $moderator_id, $moderator_message, $request_id);
            $moderator_notification_stmt->execute();
            
            $response_data = [
                'request_id' => $request_id,
                'amount' => $amount,
                'payment_reference' => $reference_id,
                'waafi_response' => $waafi_response,
                'moderator_name' => $moderator['moderator_name'],
                'status' => 'paid'
            ];
            
            sendResponse(true, 'Payment successful! Your counseling request has been created.', $response_data);
            
        } else {
            // Payment failed
            $error_messages = [
                '5306' => 'Payment cancelled by user',
                '5307' => 'Payment token expired',
                '5309' => 'Payment timeout',
                '5310' => 'Payment rejected by user',
                '5311' => 'Incorrect PIN entered',
                '5312' => 'Insufficient balance',
                '5313' => 'Transaction limit exceeded',
                '5001' => 'System error',
                '5002' => 'Invalid merchant credentials',
                '5003' => 'Invalid payment method',
                '5004' => 'Invalid currency',
                '5005' => 'Invalid amount format',
                '5101' => 'Account not found',
                '5102' => 'Account inactive',
                '5103' => 'Account blocked',
                '5201' => 'Network error',
                '5202' => 'Service temporarily unavailable'
            ];
            
            $error_message = $error_messages[$response_code] ?? ($waafi_response['responseMsg'] ?? 'Payment failed');
            sendResponse(false, 'Payment failed: ' . $error_message, ['waafi_response' => $waafi_response]);
        }
        
    } catch (Exception $e) {
        sendResponse(false, 'Payment processing error: ' . $e->getMessage());
    }
} else {
    sendResponse(false, 'Invalid request method');
}
?>
