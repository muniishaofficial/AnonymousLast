<?php
include '../auth.php';
include '../../includes/db.php';

$userId = checkAuth();

$query = "SELECT user_type, trust_score FROM Users WHERE user_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if ($user) {
    echo json_encode([
        'success' => true,
        'is_moderator' => ($user['user_type'] === 'moderator'),
        'trust_score' => $user['trust_score']
    ]);
} else {
    echo json_encode(['success' => false, 'message' => 'User not found']);
}
?>