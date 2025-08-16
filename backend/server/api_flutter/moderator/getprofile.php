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
        
        // Get moderator profile
        $sql = "
            SELECT mp.*, u.username, u.avatar, u.trust_score, u.category
            FROM ModeratorProfiles mp
            JOIN Users u ON mp.moderator_id = u.user_id
            WHERE mp.moderator_id = ?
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
        if ($result->num_rows > 0) {
            $profile = $result->fetch_assoc();
            sendResponse(true, 'Profile found', $profile);
        } else {
            sendResponse(true, 'No profile found', null);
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
