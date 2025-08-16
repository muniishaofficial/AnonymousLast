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
    $education_level = $_POST['education_level'] ?? null;
    $bio = $_POST['bio'] ?? null;
    $price = $_POST['price'] ?? null;
    
    if (!$moderator_id || !$education_level || !$bio || !$price) {
        sendResponse(false, 'All fields are required: moderator_id, education_level, bio, price');
    }
    
    // Validate price
    if (!is_numeric($price) || $price <= 0) {
        sendResponse(false, 'Price must be a positive number');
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
        
        // Check if profile already exists
        $sql = "SELECT profile_id FROM ModeratorProfiles WHERE moderator_id = ?";
        $stmt = $conn->prepare($sql);
        if (!$stmt) {
            sendResponse(false, 'Database error');
        }
        
        $stmt->bind_param("i", $moderator_id);
        if (!$stmt->execute()) {
            sendResponse(false, 'Failed to execute query');
        }
        
        $result = $stmt->get_result();
        $existing_profile = $result->fetch_assoc();
        
        if ($existing_profile) {
            // Update existing profile
            $sql = "
                UPDATE ModeratorProfiles 
                SET education_level = ?, bio = ?, price = ?, updated_at = CURRENT_TIMESTAMP
                WHERE moderator_id = ?
            ";
            $stmt = $conn->prepare($sql);
            if (!$stmt) {
                sendResponse(false, 'Database error');
            }
            
            $stmt->bind_param("ssdi", $education_level, $bio, $price, $moderator_id);
            if (!$stmt->execute()) {
                sendResponse(false, 'Failed to update profile');
            }
            
            sendResponse(true, 'Profile updated successfully');
        } else {
            // Create new profile
            $sql = "
                INSERT INTO ModeratorProfiles (moderator_id, education_level, bio, price)
                VALUES (?, ?, ?, ?)
            ";
            $stmt = $conn->prepare($sql);
            if (!$stmt) {
                sendResponse(false, 'Database error');
            }
            
            $stmt->bind_param("issd", $moderator_id, $education_level, $bio, $price);
            if (!$stmt->execute()) {
                sendResponse(false, 'Failed to create profile');
            }
            
            sendResponse(true, 'Profile created successfully');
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
