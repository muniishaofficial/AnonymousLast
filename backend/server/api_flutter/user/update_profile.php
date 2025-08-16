<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
include '../../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get POST data directly instead of using php://input
    $data = $_POST;

    // Debug: Print received data
    error_log("Received data: " . print_r($data, true));

    // Check if user_id is provided
    if (!isset($data['user_id'])) {
        echo json_encode(['success' => false, 'message' => 'User ID is required']);
        exit;
    }

    $userId = intval($data['user_id']);

    // Start transaction
    $conn->begin_transaction();

    try {
        // If username is being updated
        if (isset($data['username'])) {
            // Check if username is available
            $checkStmt = $conn->prepare("SELECT user_id FROM Users WHERE username = ? AND user_id != ?");
            $checkStmt->bind_param("si", $data['username'], $userId);
            $checkStmt->execute();
            if ($checkStmt->get_result()->num_rows > 0) {
                throw new Exception('Username is already taken');
            }
        }

        // Build update query dynamically
        $updates = [];
        $types = "";
        $params = [];

        if (isset($data['username'])) {
            $updates[] = "username = ?";
            $types .= "s";
            $params[] = $data['username'];
        }

        if (isset($data['avatar'])) {
            $updates[] = "avatar = ?";
            $types .= "i";
            $params[] = intval($data['avatar']);
        }

        if (isset($data['password']) && !empty($data['password'])) {
            $updates[] = "password = ?";
            $types .= "s";
            $params[] = password_hash($data['password'], PASSWORD_DEFAULT);
        }

        if (!empty($updates)) {
            $query = "UPDATE Users SET " . implode(", ", $updates) . " WHERE user_id = ?";
            $types .= "i";
            $params[] = $userId;

            $stmt = $conn->prepare($query);
            $stmt->bind_param($types, ...$params);
            $stmt->execute();


        }

        // Get updated user data
        $userStmt = $conn->prepare("SELECT user_id, username, avatar, trust_score, user_type FROM Users WHERE user_id = ?");
        $userStmt->bind_param("i", $userId);
        $userStmt->execute();
        $user = $userStmt->get_result()->fetch_assoc();

        if (!$user) {
            throw new Exception('User not found after update');
        }

        $conn->commit();

        echo json_encode([
            'success' => true,
            'data' => [
                'id' => intval($user['user_id']),
                'username' => $user['username'],
                'avatar' => intval($user['avatar']),
                'trust_score' => intval($user['trust_score']),
                'is_moderator' => ($user['user_type'] === 'moderator')
            ]
        ]);
    } catch (Exception $e) {
        $conn->rollback();
        error_log("Update error: " . $e->getMessage());
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
?>