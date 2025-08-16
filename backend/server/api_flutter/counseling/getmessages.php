<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
include '../../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

$session_id = $_GET['session_id'] ?? null;

if (!$session_id) {
    http_response_code(400);
    echo json_encode(['error' => 'Session ID is required']);
    exit;
}

try {
    // Verify session exists and is accessible
    $stmt = $conn->prepare("SELECT session_id FROM CounselingSessions WHERE session_id = ?");
    $stmt->bind_param("i", $session_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if (!$result->fetch_assoc()) {
        http_response_code(404);
        echo json_encode(['error' => 'Session not found']);
        exit;
    }

    // Get messages with sender usernames
    $query = "
        SELECT 
            m.message_id,
            m.session_id,
            m.sender_id,
            m.message_text,
            m.image_url,
            m.audio_url,
            m.sent_at,
            u.username as sender_username,
            u.avatar as sender_avatar
        FROM Messages m
        JOIN Users u ON m.sender_id = u.user_id
        WHERE m.session_id = ?
        ORDER BY m.sent_at ASC
    ";

    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $session_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $messages = $result->fetch_all(MYSQLI_ASSOC);

    echo json_encode(['success' => true, 'messages' => $messages]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
}
?>