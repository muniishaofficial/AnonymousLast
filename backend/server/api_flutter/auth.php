<?php
function checkAuth()
{
    session_start();
    header('Content-Type: application/json');

    if (!isset($_SESSION['user_id'])) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
        exit;
    }
    return $_SESSION['user_id'];
}

function checkModeratorAuth()
{
    $userId = checkAuth();
    global $conn;

    $stmt = $conn->prepare("SELECT user_type FROM Users WHERE user_id = ?");
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user['user_type'] !== 'moderator') {
        echo json_encode(['success' => false, 'message' => 'Moderator access required']);
        exit;
    }
    return $userId;
}
?>