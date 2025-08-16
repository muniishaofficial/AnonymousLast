<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
include '../../includes/db.php';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['content'])) {
        echo json_encode([
            'success' => false,
            'message' => 'Content is required'
        ]);
        exit;
    }

    try {
        $userId = $_POST['user_id'];
        $content = $conn->real_escape_string($_POST['content']);
        $hashtags = isset($_POST['hashtags']) ? json_encode(array_map('trim', explode(',', $_POST['hashtags']))) : '[]';
        $imageUrl = isset($_POST['image_url']) ? $conn->real_escape_string($_POST['image_url']) : null;
        $category = isset($_POST['category']) ? $conn->real_escape_string($_POST['category']) : 'NO_CATEGORY';

        $stmt = $conn->prepare("INSERT INTO Posts (user_id, content, hashtags, image_url, category) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("issss", $userId, $content, $hashtags, $imageUrl, $category);

        if (!$stmt->execute()) {
            throw new Exception('Failed to create post');
        }

        $postId = $stmt->insert_id;

        // Fetch the created post
        $query = "SELECT 
            p.*,
            u.username,
            u.avatar,
            u.trust_score,
            u.user_type
        FROM Posts p
        LEFT JOIN Users u ON p.user_id = u.user_id
        WHERE p.post_id = ?";

        $fetchStmt = $conn->prepare($query);
        $fetchStmt->bind_param("i", $postId);
        $fetchStmt->execute();
        $result = $fetchStmt->get_result();
        $post = $result->fetch_assoc();

        echo json_encode([
            'success' => true,
            'message' => 'Post created successfully',
            'data' => [
                'post' => [
                    'id' => intval($post['post_id']),
                    'content' => $post['content'],
                    'image_url' => $post['image_url'],
                    'hashtags' => json_decode($post['hashtags']),
                    'category' => $post['category'],
                    'author' => [
                        'id' => intval($post['user_id']),
                        'username' => $post['username'],
                        'avatar' => intval($post['avatar']),
                        'trust_score' => intval($post['trust_score']),
                        'is_moderator' => ($post['user_type'] === 'moderator')
                    ],
                    'stats' => [
                        'upvotes' => 0,
                        'downvotes' => 0,
                        'comments' => 0
                    ],
                    'created_at' => $post['created_at']
                ]
            ]
        ]);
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