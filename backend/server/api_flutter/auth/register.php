<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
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

try {
    if ($_SERVER['REQUEST_METHOD'] != 'POST') {
        sendResponse(false, 'Invalid request method');
    }

    // Validate input
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $avatar = intval($_POST['avatar'] ?? 1);
    $category = isset($_POST['category']) ? trim($_POST['category']) : null;

    if (empty($username) || empty($password)) {
        sendResponse(false, 'Username and password are required');
    }

    // Validate avatar number
    if ($avatar < 1 || $avatar > 10) {
        sendResponse(false, 'Avatar must be between 1 and 10');
    }

    // Validate category if provided
    if ($category !== null) {
        $validCategories = [
            'MENTAL_HEALTH',
            'GENDER_BASED_VIOLENCE',
            'FGM_AND_REPRODUCTIVE_HEALTH',
            'EARLY_MARRIAGE_AND_MOTHERHOOD',
            'FAMILY_AND_PARENTING',
            'SELF_CONFIDENCE_AND_EMPOWERMENT',
            'SPIRITUAL_AND_COMMUNITY_SUPPORT'
        ];
        if (!in_array($category, $validCategories)) {
            sendResponse(false, 'Invalid category');
        }
    }

    // Check username length
    if (strlen($username) > 50) {
        sendResponse(false, 'Username must be less than 50 characters');
    }

    // Check if username exists
    $checkStmt = $conn->prepare("SELECT user_id FROM Users WHERE username = ?");
    if (!$checkStmt) {
        sendResponse(false, 'Database error');
    }

    $checkStmt->bind_param("s", $username);
    if (!$checkStmt->execute()) {
        sendResponse(false, 'Failed to check username');
    }

    if ($checkStmt->get_result()->num_rows > 0) {
        sendResponse(false, 'Username already exists');
    }
    $checkStmt->close();

    // Create new user
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $conn->prepare("INSERT INTO Users (username, password, avatar, trust_score, user_type, category) VALUES (?, ?, ?, 0, 'user', ?)");
    if (!$stmt) {
        sendResponse(false, 'Database error');
    }

    $stmt->bind_param("ssis", $username, $hashedPassword, $avatar, $category);
    if (!$stmt->execute()) {
        sendResponse(false, 'Registration failed');
    }

    $userId = $stmt->insert_id;

    // Success response
    sendResponse(true, 'Registration successful', [
        'id' => intval($userId),
        'username' => $username,
        'avatar' => $avatar,
        'trust_score' => 0,
        'is_moderator' => false,
        'category' => $category
    ]);

} catch (Exception $e) {
    sendResponse(false, 'An unexpected error occurred');
} finally {
    if (isset($stmt)) {
        $stmt->close();
    }
    if (isset($conn)) {
        $conn->close();
    }
}
?>