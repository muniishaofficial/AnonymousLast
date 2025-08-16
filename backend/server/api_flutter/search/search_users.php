<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
include '../../includes/db.php';

if (!isset($_GET['query'])) {
    echo json_encode([
        'success' => false,
        'message' => 'Search query is required'
    ]);
    exit;
}

$query = '%' . $conn->real_escape_string($_GET['query']) . '%';
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$limit = isset($_GET['limit']) ? intval($_GET['limit']) : 10;
$offset = ($page - 1) * $limit;

$sql = "SELECT 
    user_id,
    username,
    avatar,
    trust_score,
    user_type,
    created_at,
    (SELECT COUNT(*) FROM Posts WHERE user_id = Users.user_id) as post_count
FROM Users 
WHERE username LIKE ? 
ORDER BY username ASC 
LIMIT ? OFFSET ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("sii", $query, $limit, $offset);
$stmt->execute();
$result = $stmt->get_result();

$users = [];
while ($row = $result->fetch_assoc()) {
    $users[] = [
        'id' => intval($row['user_id']),
        'username' => $row['username'],
        'avatar' => intval($row['avatar']),
        'trust_score' => intval($row['trust_score']),
        'is_moderator' => ($row['user_type'] === 'moderator'),
        'post_count' => intval($row['post_count']),
        'joined_date' => $row['created_at']
    ];
}

echo json_encode([
    'success' => true,
    'data' => [
        'users' => $users,
        'pagination' => [
            'page' => $page,
            'limit' => $limit
        ]
    ]
]);
?>