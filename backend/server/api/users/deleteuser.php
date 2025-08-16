<?php
header('Content-Type: application/json');
include '../../includes/db.php';
include '../auth.php';
checkAdminAuth();

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $user_id = isset($_GET['user_id']) ? intval($_GET['user_id']) : 0;

    if ($user_id <= 0) {
        echo json_encode(['success' => false, 'message' => 'Invalid User ID.']);
        exit;
    }

    // Start transaction
    $conn->begin_transaction();

    try {
        // Delete user's posts
        $stmt = $conn->prepare("DELETE FROM Posts WHERE user_id = ?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();

        // Delete user's comments
        $stmt = $conn->prepare("DELETE FROM Comments WHERE user_id = ?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();

        // Delete user's votes
        $stmt = $conn->prepare("DELETE FROM Votes WHERE user_id = ?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();

        // Finally, delete the user
        $stmt = $conn->prepare("DELETE FROM Users WHERE user_id = ?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();

        $conn->commit();
        echo json_encode(['success' => true, 'message' => 'User and all related data deleted successfully.']);
    } catch (Exception $e) {
        $conn->rollback();
        echo json_encode(['success' => false, 'message' => 'Error deleting user: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
}

$conn->close();
?>