<?php
header('Content-Type: application/json');
include '../../includes/db.php';
include '../auth.php';
checkAdminAuth();

$query = "SELECT 
    p.*,
    u.username,
    (SELECT COUNT(*) FROM Comments WHERE post_id = p.post_id) as comment_count,
    (SELECT COUNT(*) FROM Votes WHERE post_id = p.post_id AND vote_type = 'upvote') as upvotes,
    (SELECT COUNT(*) FROM Votes WHERE post_id = p.post_id AND vote_type = 'downvote') as downvotes
FROM Posts p
LEFT JOIN Users u ON p.user_id = u.user_id
ORDER BY p.created_at DESC";

$result = $conn->query($query);
$posts = array();

while ($row = $result->fetch_assoc()) {
    $row['category'] = $row['category'];
    $posts[] = $row;
}

echo json_encode($posts);
$conn->close();
?>