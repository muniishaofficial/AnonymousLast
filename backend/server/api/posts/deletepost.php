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

// Start transaction to ensure all related records are deleted
$conn->begin_transaction();

try {
    // Delete related votes
    $stmt = $conn->prepare("DELETE FROM Votes WHERE post_id = ?");
    $stmt->bind_param("i", $postId);
    $stmt->execute();

    // Delete related comments
    $stmt = $conn->prepare("DELETE FROM Comments WHERE post_id = ?");
    $stmt->bind_param("i", $postId);
    $stmt->execute();

    // Delete related reports
    $stmt = $conn->prepare("DELETE FROM Reports WHERE post_id = ?");
    $stmt->bind_param("i", $postId);
    $stmt->execute();

    // Delete the post
    $stmt = $conn->prepare("DELETE FROM Posts WHERE post_id = ?");
    $stmt->bind_param("i", $postId);
    $stmt->execute();

    $conn->commit();
    echo json_encode(['success' => true, 'message' => 'Post and related data deleted successfully']);
} catch (Exception $e) {
    $conn->rollback();
    echo json_encode(['success' => false, 'message' => 'Error deleting post: ' . $e->getMessage()]);
}

$stmt->close();
$conn->close();
?>