<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
include '../../includes/db.php';

if (!isset($_GET['post_id'])) {
    echo json_encode(['success' => false, 'message' => 'Post ID is required']);
    exit;
}

$postId = intval($_GET['post_id']);
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$limit = isset($_GET['limit']) ? intval($_GET['limit']) : 20;
$offset = ($page - 1) * $limit;

$query = "SELECT 
    c.*,
    u.username,
    u.avatar,
    u.trust_score,
    u.user_type
FROM Comments c
LEFT JOIN Users u ON c.user_id = u.user_id
WHERE c.post_id = ?
ORDER BY c.created_at DESC
LIMIT ? OFFSET ?";

$stmt = $conn->prepare($query);
$stmt->bind_param("iii", $postId, $limit, $offset);
$stmt->execute();
$result = $stmt->get_result();

$comments = [];
while ($row = $result->fetch_assoc()) {
    $comments[] = [
        'id' => $row['comment_id'],
        'content' => $row['content'],
        'author' => [
            'id' => $row['user_id'],
            'username' => $row['username'],
            'avatar' => $row['avatar'],
            'trust_score' => $row['trust_score'],
            'is_moderator' => ($row['user_type'] === 'moderator')
        ],
        'created_at' => $row['created_at']
    ];
}

echo json_encode([
    'success' => true,
    'comments' => $comments,
    'pagination' => [
        'page' => $page,
        'limit' => $limit
    ]
]);
?>