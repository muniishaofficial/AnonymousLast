<?php
session_start();
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
include '../../includes/db.php';

// // Handle preflight requests
// if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
//     http_response_code(200);
//     exit();
// }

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

    if (empty($username) || empty($password)) {
        sendResponse(false, 'Username and password are required');
    }

    // Prepare and execute query
    $sql = "SELECT * FROM Users WHERE username = ?";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        sendResponse(false, 'Database error');
    }

    $stmt->bind_param("s", $username);
    if (!$stmt->execute()) {
        sendResponse(false, 'Failed to execute query');
    }

    $result = $stmt->get_result();
    if ($result->num_rows === 0) {
        sendResponse(false, 'User not found');
    }

    $row = $result->fetch_assoc();
    if (!password_verify($password, $row['password'])) {
        sendResponse(false, 'Invalid password');
    }

    // Clear any existing admin session
    unset($_SESSION['admin_id']);
    unset($_SESSION['is_admin']);

    // Success response
    sendResponse(true, 'Login successful', [
        'id' => intval($row['user_id']),
        'username' => $row['username'],
        'avatar' => intval($row['avatar']),
        'trust_score' => intval($row['trust_score']),
        'is_moderator' => ($row['user_type'] === 'moderator')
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