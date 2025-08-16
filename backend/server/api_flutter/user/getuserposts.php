<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
include '../../includes/db.php';

if (!isset($_GET['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'User ID is required']);
    exit;
}

$userId = intval($_GET['user_id']);
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$limit = isset($_GET['limit']) ? intval($_GET['limit']) : 10;
$offset = ($page - 1) * $limit;

$query = "SELECT 
    p.*,
    u.username,
    u.avatar,
    u.trust_score,
    u.user_type,
    (SELECT COUNT(*) FROM Votes WHERE post_id = p.post_id AND vote_type = 'upvote') as upvotes,
    (SELECT COUNT(*) FROM Votes WHERE post_id = p.post_id AND vote_type = 'downvote') as downvotes,
    (SELECT COUNT(*) FROM Comments WHERE post_id = p.post_id) as comment_count
FROM Posts p
LEFT JOIN Users u ON p.user_id = u.user_id
WHERE p.user_id = ?
ORDER BY p.created_at DESC
LIMIT ? OFFSET ?";

$stmt = $conn->prepare($query);
$stmt->bind_param("iii", $userId, $limit, $offset);
$stmt->execute();
$result = $stmt->get_result();

$posts = [];
while ($row = $result->fetch_assoc()) {
    $posts[] = [
        'id' => intval($row['post_id']),
        'content' => $row['content'],
        'hashtags' => json_decode($row['hashtags'] ?? '[]'),
        'category' => $row['category'],
        'author' => [
            'id' => intval($row['user_id']),
            'username' => $row['username'],
            'avatar' => intval($row['avatar']),
            'trust_score' => intval($row['trust_score']),
            'is_moderator' => ($row['user_type'] === 'moderator')
        ],
        'stats' => [
            'upvotes' => intval($row['upvotes']),
            'downvotes' => intval($row['downvotes']),
            'comments' => intval($row['comment_count'])
        ],
        'created_at' => $row['created_at']
    ];
}

echo json_encode([
    'success' => true,
    'data' => [
        'posts' => $posts,
        'pagination' => [
            'page' => $page,
            'limit' => $limit
        ]
    ]
]);
?>