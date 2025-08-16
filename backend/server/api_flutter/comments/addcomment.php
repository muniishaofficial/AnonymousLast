<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
include '../../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['post_id']) || !isset($_POST['content']) || !isset($_POST['user_id'])) {
        echo json_encode([
            'success' => false,
            'message' => 'Missing required parameters'
        ]);
        exit;
    }

    $postId = intval($_POST['post_id']);
    $userId = intval($_POST['user_id']);
    $content = $conn->real_escape_string($_POST['content']);

    try {
        $stmt = $conn->prepare("INSERT INTO Comments (post_id, user_id, content) VALUES (?, ?, ?)");
        $stmt->bind_param("iis", $postId, $userId, $content);

        if ($stmt->execute()) {
            $commentId = $stmt->insert_id;

            // Fetch the created comment with user details
            $query = "SELECT 
                c.*,
                u.username,
                u.avatar,
                u.trust_score,
                u.user_type
            FROM Comments c
            LEFT JOIN Users u ON c.user_id = u.user_id
            WHERE c.comment_id = ?";

            $fetchStmt = $conn->prepare($query);
            $fetchStmt->bind_param("i", $commentId);
            $fetchStmt->execute();
            $result = $fetchStmt->get_result();
            $comment = $result->fetch_assoc();

            echo json_encode([
                'success' => true,
                'message' => 'Comment added successfully',
                'data' => [
                    'id' => intval($comment['comment_id']),
                    'content' => $comment['content'],
                    'author' => [
                        'id' => intval($comment['user_id']),
                        'username' => $comment['username'],
                        'avatar' => intval($comment['avatar']),
                        'trust_score' => intval($comment['trust_score']),
                        'is_moderator' => ($comment['user_type'] === 'moderator')
                    ],
                    'created_at' => $comment['created_at']
                ]
            ]);
        } else {
            throw new Exception('Error adding comment');
        }
    } catch (Exception $e) {
        echo json_encode([
            'success' => false,
            'message' => $e->getMessage()
        ]);
    }
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid request method'
    ]);
}
?>