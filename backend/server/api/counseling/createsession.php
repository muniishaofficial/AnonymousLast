<?php
header('Content-Type: application/json');
include '../../includes/db.php';
include '../auth.php';
checkAdminAuth();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['user_id']) || empty($_POST['user_id'])) {
        echo json_encode(['success' => false, 'message' => 'User ID is required']);
        exit;
    }

    $userId = intval($_POST['user_id']);

    // Verify user exists and is of type 'user'
    $checkUser = $conn->prepare("SELECT user_id FROM Users WHERE user_id = ? AND user_type = 'user'");
    $checkUser->bind_param("i", $userId);
    $checkUser->execute();
    if (!$checkUser->get_result()->fetch_assoc()) {
        echo json_encode(['success' => false, 'message' => 'Invalid user']);
        exit;
    }

    // Create new session
    $stmt = $conn->prepare("INSERT INTO CounselingSessions (user_id) VALUES (?)");
    $stmt->bind_param("i", $userId);

    if ($stmt->execute()) {
        $sessionId = $conn->insert_id;
        echo json_encode([
            'success' => true,
            'message' => 'Counseling session created successfully',
            'session_id' => $sessionId
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error creating session: ' . $stmt->error]);
    }

    $stmt->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}

$conn->close();
?>