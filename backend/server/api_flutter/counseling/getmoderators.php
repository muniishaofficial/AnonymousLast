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

if (!$user_id) {
    http_response_code(400);
    echo json_encode(['error' => 'User ID is required']);
    exit;
}

try {
    // Get all available moderators regardless of category
    $query = "
        SELECT 
            u.user_id,
            u.username,
            u.category,
            u.trust_score,
            u.avatar,
            (SELECT COUNT(*) FROM CounselingSessions 
             WHERE moderator_id = u.user_id 
             AND status = 'active') as active_sessions
        FROM Users u
        WHERE u.user_type = 'moderator'
        ORDER BY u.trust_score DESC, u.username ASC
    ";

    $stmt = $conn->prepare($query);
    $stmt->execute();
    $result = $stmt->get_result();
    $moderators = $result->fetch_all(MYSQLI_ASSOC);

    echo json_encode([
        'success' => true,
        'moderators' => $moderators
    ]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
}
?>