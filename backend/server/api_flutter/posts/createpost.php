<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
include '../auth.php';
include '../../includes/db.php';

$userId = checkAuth();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $content = $conn->real_escape_string($_POST['content']);
    $hashtags = isset($_POST['hashtags']) ? json_decode($_POST['hashtags']) : [];
    $category = isset($_POST['category']) ? $conn->real_escape_string($_POST['category']) : 'NO_CATEGORY';

    // Validate hashtags is a valid JSON array
    if (!is_array($hashtags)) {
        echo json_encode(['success' => false, 'message' => 'Invalid hashtags format']);
        exit;
    }

    $stmt = $conn->prepare("INSERT INTO Posts (user_id, content, hashtags, category) VALUES (?, ?, ?, ?)");
    $hashtagsJson = json_encode($hashtags);
    $stmt->bind_param("isss", $userId, $content, $hashtagsJson, $category);

    if ($stmt->execute()) {
        $postId = $stmt->insert_id;

        // Fetch the created post
        $query = "SELECT 
            p.*,
            u.username,
            u.avatar,
            u.trust_score,
            (SELECT COUNT(*) FROM Comments WHERE post_id = p.post_id) as comment_count,
            (SELECT COUNT(*) FROM Votes WHERE post_id = p.post_id AND vote_type = 'upvote') as upvotes,
            (SELECT COUNT(*) FROM Votes WHERE post_id = p.post_id AND vote_type = 'downvote') as downvotes
        FROM Posts p
        LEFT JOIN Users u ON p.user_id = u.user_id
        WHERE p.post_id = ?";

        $fetchStmt = $conn->prepare($query);
        $fetchStmt->bind_param("i", $postId);
        $fetchStmt->execute();
        $post = $fetchStmt->get_result()->fetch_assoc();

        echo json_encode([
            'success' => true,
            'post' => [
                'id' => $post['post_id'],
                'content' => $post['content'],
                'hashtags' => json_decode($post['hashtags']),
                'category' => $post['category'],
                'author' => [
                    'id' => $post['user_id'],
                    'username' => $post['username'],
                    'avatar' => intval($post['avatar']),
                    'trust_score' => intval($post['trust_score'])
                ],
                'stats' => [
                    'comments' => intval($post['comment_count']),
                    'upvotes' => intval($post['upvotes']),
                    'downvotes' => intval($post['downvotes'])
                ],
                'created_at' => $post['created_at'],
                'updated_at' => $post['updated_at']
            ]
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error creating post']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
?>