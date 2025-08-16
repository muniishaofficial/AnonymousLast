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

$session_id = $_GET['id'] ?? null;

if (!$session_id) {
    http_response_code(400);
    echo json_encode(['error' => 'Session ID is required']);
    exit;
}

try {
    $query = "
        SELECT 
            cs.session_id,
            cs.user_id,
            u.avatar as user_avatar,
            cs.moderator_id,
            m.avatar as moderator_avatar,
            cs.status,
            cs.created_at,
            cs.updated_at,
            u.username as user_username,
            m.username as moderator_username,
            (SELECT COUNT(*) FROM Messages WHERE session_id = cs.session_id) as message_count
        FROM CounselingSessions cs
        LEFT JOIN Users u ON cs.user_id = u.user_id
        LEFT JOIN Users m ON cs.moderator_id = m.user_id
        WHERE cs.session_id = ?
    ";

    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $session_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $session = $result->fetch_assoc();

    if (!$session) {
        http_response_code(404);
        echo json_encode(['error' => 'Session not found']);
        exit;
    }

    echo json_encode(['success' => true, 'data' => $session]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
}
?>