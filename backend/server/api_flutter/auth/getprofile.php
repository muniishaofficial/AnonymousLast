<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
include '../../includes/db.php';

// Check if user_id is provided
if (!isset($_GET['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'User ID is required']);
    exit;
}

$userId = intval($_GET['user_id']);

$query = "SELECT 
    user_id,
    username,
    avatar,
    trust_score,
    user_type,
    category,
    created_at,
    updated_at,
    (SELECT COUNT(*) FROM Posts WHERE user_id = Users.user_id) as post_count,
    (SELECT COUNT(*) FROM Comments WHERE user_id = Users.user_id) as comment_count
FROM Users 
WHERE user_id = ?";

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();
$profile = $result->fetch_assoc();

if ($profile) {
    echo json_encode([
        'success' => true,
        'data' => [
            'id' => intval($profile['user_id']),
            'username' => $profile['username'],
            'avatar' => intval($profile['avatar']),
            'trust_score' => intval($profile['trust_score']),
            'is_moderator' => ($profile['user_type'] === 'moderator'),
            'category' => $profile['category'],
            'stats' => [
                'posts' => intval($profile['post_count']),
                'comments' => intval($profile['comment_count'])
            ],
            'dates' => [
                'created_at' => $profile['created_at'],
                'updated_at' => $profile['updated_at']
            ]
        ]
    ]);
} else {
    echo json_encode(['success' => false, 'message' => 'Profile not found']);
}
?>