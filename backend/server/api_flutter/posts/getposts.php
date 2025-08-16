<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
include '../../includes/db.php';

$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$limit = isset($_GET['limit']) ? intval($_GET['limit']) : 10;
$offset = ($page - 1) * $limit;

$category = isset($_GET['category']) ? $_GET['category'] : '';

$query = "SELECT 
    p.*,
    u.username,
    u.avatar,
    u.trust_score,
    u.user_type,
    (SELECT COUNT(*) FROM Votes WHERE post_id = p.post_id AND vote_type = 'upvote') as upvotes,
    (SELECT COUNT(*) FROM Votes WHERE post_id = p.post_id AND vote_type = 'downvote') as downvotes,
    (SELECT COUNT(*) FROM Comments WHERE post_id = p.post_id) as comment_count,
    COALESCE(v.vote_type, 'none') as user_vote
FROM Posts p
LEFT JOIN Users u ON p.user_id = u.user_id
LEFT JOIN Votes v ON p.post_id = v.post_id AND v.user_id = ?
";
if ($category !== '') {
    $query .= " WHERE p.category = ? ";
}
$query .= "ORDER BY p.created_at DESC
LIMIT ? OFFSET ?";

if ($category !== '') {
    $stmt = $conn->prepare($query);
    $stmt->bind_param("isii", $userId, $category, $limit, $offset);
} else {
    $stmt = $conn->prepare($query);
    $stmt->bind_param("iii", $userId, $limit, $offset);
}
$stmt->execute();
$result = $stmt->get_result();

$posts = [];
while ($row = $result->fetch_assoc()) {
    $posts[] = [
        'id' => intval($row['post_id']),
        'content' => $row['content'],
        'image_url' => $row['image_url'],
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
        'user_vote' => $row['user_vote'],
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