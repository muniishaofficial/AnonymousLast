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
    
    if (!$request_id) {
        sendResponse(false, 'Request ID is required');
    }
    
    try {
        // Start transaction
        $conn->begin_transaction();
        
        // Get request details
        $sql = "SELECT r.*, u.username as user_name, m.username as moderator_name 
                FROM Requests r 
                JOIN Users u ON r.user_id = u.user_id 
                JOIN Users m ON r.moderator_id = m.user_id 
                WHERE r.request_id = ? AND r.status = 'pending'";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $request_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 0) {
            $conn->rollback();
            sendResponse(false, 'Request not found or already processed');
        }
        
        $request = $result->fetch_assoc();
        
        // Check if there's already an active counseling session between this moderator and user
        $check_session_sql = "SELECT session_id FROM CounselingSessions 
                             WHERE moderator_id = ? AND user_id = ? AND status = 'active'";
        $check_session_stmt = $conn->prepare($check_session_sql);
        $check_session_stmt->bind_param("ii", $request['moderator_id'], $request['user_id']);
        $check_session_stmt->execute();
        $check_result = $check_session_stmt->get_result();
        
        if ($check_result->num_rows > 0) {
            $conn->rollback();
            sendResponse(false, 'There is already an active counseling session between this moderator and user');
        }
        
        // Update request status to scheduled
        $update_sql = "UPDATE Requests SET status = 'scheduled' WHERE request_id = ?";
        $update_stmt = $conn->prepare($update_sql);
        $update_stmt->bind_param("i", $request_id);
        $update_stmt->execute();
        
        // Create counseling session
        $session_sql = "INSERT INTO CounselingSessions (user_id, moderator_id, request_id, status) VALUES (?, ?, ?, 'active')";
        $session_stmt = $conn->prepare($session_sql);
        $session_stmt->bind_param("iii", $request['user_id'], $request['moderator_id'], $request_id);
        $session_stmt->execute();
        
        $session_id = $conn->insert_id;
        
        // Create notification for user
        $notification_sql = "INSERT INTO Notifications (user_id, message, notification_type, related_id) VALUES (?, ?, 'request_scheduled', ?)";
        $notification_stmt = $conn->prepare($notification_sql);
        $message = "Your counseling request '{$request['title']}' has been scheduled by {$request['moderator_name']}. A counseling session has been created.";
        $notification_stmt->bind_param("isi", $request['user_id'], $message, $session_id);
        $notification_stmt->execute();
        
        // Commit transaction
        $conn->commit();
        
        sendResponse(true, 'Request scheduled successfully and counseling session created', [
            'session_id' => $session_id,
            'request_id' => $request_id
        ]);
        
    } catch (Exception $e) {
        $conn->rollback();
        sendResponse(false, 'Error scheduling request: ' . $e->getMessage());
    }
} else {
    sendResponse(false, 'Invalid request method');
}
?>
