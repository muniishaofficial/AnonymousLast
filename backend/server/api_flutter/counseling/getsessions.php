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

$user_id = $_GET['user_id'] ?? null;
$user_type = $_GET['user_type'] ?? null;

if (!$user_id || !$user_type) {
    http_response_code(400);
    echo json_encode(['error' => 'User ID and type are required']);
    exit;
}

try {
    $query = "
        SELECT 
            cs.session_id,
            cs.user_id,
            cs.moderator_id,
            u.avatar as user_avatar,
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
        WHERE ";

    if ($user_type === 'user') {
        $query .= "cs.user_id = ?";
        $params = [$user_id];
    } else if ($user_type === 'moderator') {
        $query .= "(cs.moderator_id = ? OR (cs.moderator_id IS NULL AND cs.status = 'pending'))";
        $params = [$user_id];
    } else {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid user type']);
        exit;
    }

    $query .= " ORDER BY cs.updated_at DESC";

    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $sessions = $result->fetch_all(MYSQLI_ASSOC);

    echo json_encode(['success' => true, 'sessions' => $sessions]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
}
?>