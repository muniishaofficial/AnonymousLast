<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
include '../../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid request method'
    ]);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
$session_id = $data['session_id'] ?? null;
$sender_id = $data['sender_id'] ?? null;
$message_text = $data['message_text'] ?? null;
$image_url = $data['image_url'] ?? null;
$audio_url = $data['audio_url'] ?? null;

if (!$session_id || !$sender_id) {
    echo json_encode([
        'success' => false,
        'message' => 'Session ID and sender ID are required'
    ]);
    exit;
}

// Require either message text, image URL, or audio URL
if ((!$message_text || trim($message_text) === '') && (!$image_url || trim($image_url) === '') && (!$audio_url || trim($audio_url) === '')) {
    echo json_encode([
        'success' => false,
        'message' => 'Either message text, image URL, or audio URL is required'
    ]);
    exit;
}

try {
    // Verify session exists and is active
    $stmt = $conn->prepare("
        SELECT session_id, status, user_id, moderator_id 
        FROM CounselingSessions 
        WHERE session_id = ?
    ");
    $stmt->bind_param("i", $session_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $session = $result->fetch_assoc();

    if (!$session) {
        echo json_encode([
            'success' => false,
            'message' => 'Session not found'
        ]);
        exit;
    }

    if ($session['status'] !== 'active') {
        echo json_encode([
            'success' => false,
            'message' => 'Session is not active'
        ]);
        exit;
    }

    // Verify sender is either the user or moderator of the session
    if ($sender_id != $session['user_id'] && $sender_id != $session['moderator_id']) {
        echo json_encode([
            'success' => false,
            'message' => 'You are not authorized to send messages in this session'
        ]);
        exit;
    }

    // Insert message
    $stmt = $conn->prepare("
        INSERT INTO Messages (session_id, sender_id, message_text, image_url, audio_url) 
        VALUES (?, ?, ?, ?, ?)
    ");
    $stmt->bind_param("iisss", $session_id, $sender_id, $message_text, $image_url, $audio_url);
    $stmt->execute();
    $message_id = $stmt->insert_id;

    // Fetch full message details
    $stmt = $conn->prepare("
        SELECT 
            m.message_id,
            m.session_id,
            m.sender_id,
            m.message_text,
            m.image_url,
            m.audio_url,
            m.sent_at,
            u.username as sender_username
        FROM Messages m
        JOIN Users u ON m.sender_id = u.user_id
        WHERE m.message_id = ?
    ");
    $stmt->bind_param("i", $message_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $message = $result->fetch_assoc();

    // Update session's updated_at timestamp
    $stmt = $conn->prepare("
        UPDATE CounselingSessions 
        SET updated_at = CURRENT_TIMESTAMP 
        WHERE session_id = ?
    ");
    $stmt->bind_param("i", $session_id);
    $stmt->execute();

    echo json_encode([
        'success' => true,
        'message' => 'Message sent successfully',
        'data' => $message
    ]);
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Server error: ' . $e->getMessage()
    ]);
}
?>