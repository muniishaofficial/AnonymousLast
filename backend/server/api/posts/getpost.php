<?php
header('Content-Type: application/json');
include '../../includes/db.php';
include '../auth.php';
checkAdminAuth();

if (!isset($_GET['id'])) {
    echo json_encode(['success' => false, 'message' => 'Post ID is required']);
    exit;
}

$postId = intval($_GET['id']);

$query = "SELECT 
    p.*, 
    u.username,
    COUNT(DISTINCT c.comment_id) as comment_count,
    COUNT(CASE WHEN v.vote_type = 'upvote' THEN 1 END) as upvotes,
    COUNT(CASE WHEN v.vote_type = 'downvote' THEN 1 END) as downvotes
FROM Posts p
LEFT JOIN Users u ON p.user_id = u.user_id
LEFT JOIN Comments c ON p.post_id = c.post_id
LEFT JOIN Votes v ON p.post_id = v.post_id
WHERE p.post_id = ?
GROUP BY p.post_id";

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $postId);
$stmt->execute();
$result = $stmt->get_result();
$post = $result->fetch_assoc();

if ($post) {
    // Format the data consistently
    $post['hashtags'] = $post['hashtags'] ?? '[]'; // Ensure hashtags exist
    echo json_encode([
        'success' => true,
        'data' => array_merge($post, ['category' => $post['category']])
    ]);
} else {
    echo json_encode(['success' => false, 'message' => 'Post not found']);
}

$stmt->close();
$conn->close();
?>