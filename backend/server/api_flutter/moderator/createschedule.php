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
    $moderator_id = $_POST['moderator_id'] ?? null;
    $day_of_week = $_POST['day_of_week'] ?? null;
    $start_time = $_POST['start_time'] ?? null;
    $end_time = $_POST['end_time'] ?? null;
    $schedule_id = $_POST['schedule_id'] ?? null; // For updates
    
    if (!$moderator_id || !$day_of_week || !$start_time || !$end_time) {
        sendResponse(false, 'All fields are required: moderator_id, day_of_week, start_time, end_time');
    }
    
    // Validate day of week
    $valid_days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
    if (!in_array($day_of_week, $valid_days)) {
        sendResponse(false, 'Invalid day of week');
    }
    
    // Validate time format
    if (!preg_match('/^([01]?[0-9]|2[0-3]):[0-5][0-9]:[0-5][0-9]$/', $start_time) || 
        !preg_match('/^([01]?[0-9]|2[0-3]):[0-5][0-9]:[0-5][0-9]$/', $end_time)) {
        sendResponse(false, 'Invalid time format. Use HH:MM:SS format');
    }
    
    // Validate that end time is after start time
    if (strtotime($end_time) <= strtotime($start_time)) {
        sendResponse(false, 'End time must be after start time');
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
        
        if ($schedule_id) {
            // Update existing schedule
            $sql = "
                UPDATE ModeratorSchedules 
                SET day_of_week = ?, start_time = ?, end_time = ?, updated_at = CURRENT_TIMESTAMP
                WHERE schedule_id = ? AND moderator_id = ?
            ";
            $stmt = $conn->prepare($sql);
            if (!$stmt) {
                sendResponse(false, 'Database error');
            }
            
            $stmt->bind_param("sssii", $day_of_week, $start_time, $end_time, $schedule_id, $moderator_id);
            if (!$stmt->execute()) {
                sendResponse(false, 'Failed to update schedule');
            }
            
            if ($stmt->affected_rows === 0) {
                sendResponse(false, 'Schedule not found or no changes made');
            }
            
            sendResponse(true, 'Schedule updated successfully');
        } else {
            // Check if schedule already exists for this day
            $sql = "SELECT schedule_id FROM ModeratorSchedules WHERE moderator_id = ? AND day_of_week = ?";
            $stmt = $conn->prepare($sql);
            if (!$stmt) {
                sendResponse(false, 'Database error');
            }
            
            $stmt->bind_param("is", $moderator_id, $day_of_week);
            if (!$stmt->execute()) {
                sendResponse(false, 'Failed to execute query');
            }
            
            $result = $stmt->get_result();
            if ($result->num_rows > 0) {
                sendResponse(false, 'Schedule already exists for this day. Please update the existing schedule instead.');
            }
            
            // Create new schedule
            $sql = "
                INSERT INTO ModeratorSchedules (moderator_id, day_of_week, start_time, end_time)
                VALUES (?, ?, ?, ?)
            ";
            $stmt = $conn->prepare($sql);
            if (!$stmt) {
                sendResponse(false, 'Database error');
            }
            
            $stmt->bind_param("isss", $moderator_id, $day_of_week, $start_time, $end_time);
            if (!$stmt->execute()) {
                sendResponse(false, 'Failed to create schedule');
            }
            
            sendResponse(true, 'Schedule created successfully');
        }
        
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
