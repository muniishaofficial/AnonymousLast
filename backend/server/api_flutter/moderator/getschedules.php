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
        // Check if user is a moderator
        $sql = "SELECT user_type FROM Users WHERE user_id = ?";
        $stmt = $conn->prepare($sql);
        if (!$stmt) {
            sendResponse(false, 'Database error');
        }
        
        $stmt->bind_param("i", $moderator_id);
        if (!$stmt->execute()) {
            sendResponse(false, 'Failed to execute query');
        }
        
        $result = $stmt->get_result();
        if ($result->num_rows === 0) {
            sendResponse(false, 'User not found');
        }
        
        $user = $result->fetch_assoc();
        if ($user['user_type'] !== 'moderator') {
            sendResponse(false, 'User is not a moderator');
        }
        
        // Get moderator schedules
        $sql = "
            SELECT schedule_id, day_of_week, start_time, end_time, is_active, created_at, updated_at
            FROM ModeratorSchedules 
            WHERE moderator_id = ? 
            ORDER BY 
                CASE day_of_week
                    WHEN 'Monday' THEN 1
                    WHEN 'Tuesday' THEN 2
                    WHEN 'Wednesday' THEN 3
                    WHEN 'Thursday' THEN 4
                    WHEN 'Friday' THEN 5
                    WHEN 'Saturday' THEN 6
                    WHEN 'Sunday' THEN 7
                END
        ";
        $stmt = $conn->prepare($sql);
        if (!$stmt) {
            sendResponse(false, 'Database error');
        }
        
        $stmt->bind_param("i", $moderator_id);
        if (!$stmt->execute()) {
            sendResponse(false, 'Failed to execute query');
        }
        
        $result = $stmt->get_result();
        $schedules = [];
        
        while ($row = $result->fetch_assoc()) {
            $schedules[] = $row;
        }
        
        sendResponse(true, 'Schedules retrieved successfully', $schedules);
        
    } catch (Exception $e) {
        sendResponse(false, 'Database error: ' . $e->getMessage());
    } finally {
        if (isset($stmt)) {
            $stmt->close();
        }
    }
} else {
    sendResponse(false, 'Invalid request method');
}
?>
