<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
include '../auth.php';
include '../../includes/db.php';

$userId = checkModeratorAuth(); // Only moderators can view all emergency cases

$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$limit = isset($_GET['limit']) ? intval($_GET['limit']) : 10;
$offset = ($page - 1) * $limit;

$query = "SELECT 
    ec.*,
    u.username,
    u.avatar,
    u.trust_score,
    (SELECT COUNT(*) FROM case_actions WHERE emergency_case_id = ec.id) as action_count
FROM emergency_cases ec
LEFT JOIN Users u ON ec.user_id = u.user_id
ORDER BY ec.created_at DESC
LIMIT ? OFFSET ?";

$stmt = $conn->prepare($query);
$stmt->bind_param("ii", $limit, $offset);
$stmt->execute();
$result = $stmt->get_result();

$cases = [];
while ($row = $result->fetch_assoc()) {
    $cases[] = [
        'id' => $row['id'],
        'title' => $row['title'],
        'description' => $row['description'],
        'location_details' => $row['location_details'],
        'image_url' => $row['image_url'] ? '/uploads/emergency/' . $row['image_url'] : null,
        'author' => [
            'id' => $row['user_id'],
            'username' => $row['username'],
            'avatar' => $row['avatar'],
            'trust_score' => $row['trust_score']
        ],
        'stats' => [
            'actions' => intval($row['action_count'])
        ],
        'created_at' => $row['created_at']
    ];
}

echo json_encode([
    'success' => true,
    'cases' => $cases,
    'pagination' => [
        'page' => $page,
        'limit' => $limit
    ]
]);
?>