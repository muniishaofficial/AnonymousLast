<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
include '../../includes/db.php';

// Function to match the structure of your other APIs
function sendResponse($success, $message, $data = null)
{
    echo json_encode([
        'success' => $success,
        'message' => $message,
        'data' => $data
    ]);
    exit;
}

if (!isset($_GET['id'])) {
    sendResponse(false, 'Post ID is required');
}

$postId = intval($_GET['id']);
$userId = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 0;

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
WHERE p.post_id = ?";

$stmt = $conn->prepare($query);
$stmt->bind_param("ii", $userId, $postId);
$stmt->execute();
$result = $stmt->get_result();
$post = $result->fetch_assoc();

if ($post) {
    // Get comments for the post
    $commentQuery = "SELECT 
        c.*,
        u.username,
        u.avatar,
        u.trust_score,
        u.user_type
    FROM Comments c
    LEFT JOIN Users u ON c.user_id = u.user_id
    WHERE c.post_id = ?
    ORDER BY c.created_at DESC";

    $commentStmt = $conn->prepare($commentQuery);
    $commentStmt->bind_param("i", $postId);
    $commentStmt->execute();
    $commentResult = $commentStmt->get_result();

    $comments = [];
    while ($comment = $commentResult->fetch_assoc()) {
        $comments[] = [
            'id' => $comment['comment_id'],
            'content' => $comment['content'],
            'author' => [
                'id' => $comment['user_id'],
                'username' => $comment['username'],
                'avatar' => $comment['avatar'],
                'trust_score' => $comment['trust_score'],
                'is_moderator' => ($comment['user_type'] === 'moderator')
            ],
            'created_at' => $comment['created_at']
        ];
    }

    $postData = [
        'id' => $post['post_id'],
        'content' => $post['content'],
        'hashtags' => json_decode($post['hashtags']),
        'image_url' => $post['image_url'],
        'category' => $post['category'],
        'author' => [
            'id' => $post['user_id'],
            'username' => $post['username'],
            'avatar' => $post['avatar'],
            'trust_score' => $post['trust_score'],
            'is_moderator' => ($post['user_type'] === 'moderator')
        ],
        'stats' => [
            'upvotes' => intval($post['upvotes']),
            'downvotes' => intval($post['downvotes']),
            'comments' => intval($post['comment_count'])
        ],
        'user_vote' => $post['user_vote'],
        'created_at' => $post['created_at'],
        'comments' => $comments
    ];

    // Send response in the same format as your other APIs
    sendResponse(true, 'Post fetched successfully', $postData);
} else {
    sendResponse(false, 'Post not found');
}
?>