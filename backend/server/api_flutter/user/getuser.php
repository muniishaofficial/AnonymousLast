<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
include '../../includes/db.php';

if (!isset($_GET['user_id'])) {
    echo json_encode([
        'success' => false,
        'message' => 'User ID is required'
    ]);
    exit;
}

$userId = intval($_GET['user_id']);

$query = "SELECT 
    u.user_id,
    u.username,
    u.avatar,
    u.trust_score,
    u.user_type,
    u.created_at,
    (SELECT COUNT(*) FROM Posts WHERE user_id = u.user_id) as post_count,
    (SELECT COUNT(*) FROM Comments WHERE user_id = u.user_id) as comment_count
FROM Users u 
WHERE u.user_id = ?";

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if ($user) {
    echo json_encode([
        'success' => true,
        'message' => 'User found successfully',
        'data' => [
            'user' => [
                'id' => intval($user['user_id']),
                'username' => $user['username'],
                'avatar' => intval($user['avatar']),
                'trust_score' => intval($user['trust_score']),
                'is_moderator' => ($user['user_type'] === 'moderator'),
                'stats' => [
                    'posts' => intval($user['post_count']),
                    'comments' => intval($user['comment_count'])
                ],
                'joined_date' => $user['created_at']
            ]
        ]
    ]);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'User not found'
    ]);
}
?>