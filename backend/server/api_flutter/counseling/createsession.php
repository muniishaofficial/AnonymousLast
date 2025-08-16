<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
include '../../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid request method'
    ]);
    exit;
}

// Read raw JSON input
$data = json_decode(file_get_contents('php://input'), true);
$user_id = $data['user_id'] ?? null;
$moderator_id = $data['moderator_id'] ?? null;

if (!$user_id || !$moderator_id) {
    echo json_encode([
        'success' => false,
        'message' => 'User ID and Moderator ID are required'
    ]);
    exit;
}

try {
    // Check if user exists
    $stmt = $conn->prepare("SELECT user_id FROM Users WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if (!$user) {
        echo json_encode([
            'success' => false,
            'message' => 'User not found'
        ]);
        exit;
    }

    // Verify moderator exists
    $stmt = $conn->prepare("SELECT user_id FROM Users WHERE user_id = ? AND user_type = 'moderator'");
    $stmt->bind_param("i", $moderator_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $moderator = $result->fetch_assoc();

    if (!$moderator) {
        echo json_encode([
            'success' => false,
            'message' => 'Invalid moderator'
        ]);
        exit;
    }

    // Check for existing session between user and moderator
    $stmt = $conn->prepare("
        SELECT session_id, status 
        FROM CounselingSessions 
        WHERE user_id = ? AND moderator_id = ? 
        AND status IN ('pending', 'active')
    ");
    $stmt->bind_param("ii", $user_id, $moderator_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $existingSession = $result->fetch_assoc();

    if ($existingSession) {
        // If session exists but is pending, update it to active
        if ($existingSession['status'] === 'pending') {
            $stmt = $conn->prepare("UPDATE CounselingSessions SET status = 'active' WHERE session_id = ?");
            $stmt->bind_param("i", $existingSession['session_id']);
            $stmt->execute();
        }

        // Get full session details
        $stmt = $conn->prepare("
            SELECT 
                cs.session_id,
                cs.user_id,
                cs.moderator_id,
                cs.status,
                cs.created_at,
                cs.updated_at,
                u.username AS user_username,
                m.username AS moderator_username,
                (SELECT COUNT(*) FROM Messages WHERE session_id = cs.session_id) AS message_count
            FROM CounselingSessions cs
            LEFT JOIN Users u ON cs.user_id = u.user_id
            LEFT JOIN Users m ON cs.moderator_id = m.user_id
            WHERE cs.session_id = ?
        ");
        $stmt->bind_param("i", $existingSession['session_id']);
        $stmt->execute();
        $result = $stmt->get_result();
        $session = $result->fetch_assoc();

        echo json_encode([
            'success' => true,
            'message' => 'Existing session found',
            'data' => $session
        ]);
        exit;
    }

    // Create new session with moderator
    $stmt = $conn->prepare("INSERT INTO CounselingSessions (user_id, moderator_id, status) VALUES (?, ?, 'active')");
    $stmt->bind_param("ii", $user_id, $moderator_id);

    if (!$stmt->execute()) {
        throw new Exception('Failed to create session');
    }
    $session_id = $stmt->insert_id;

    // Get full session details
    $stmt = $conn->prepare("
        SELECT 
            cs.session_id,
            cs.user_id,
            cs.moderator_id,
            cs.status,
            cs.created_at,
            cs.updated_at,
            u.username AS user_username,
            m.username AS moderator_username,
            (SELECT COUNT(*) FROM Messages WHERE session_id = cs.session_id) AS message_count
        FROM CounselingSessions cs
        LEFT JOIN Users u ON cs.user_id = u.user_id
        LEFT JOIN Users m ON cs.moderator_id = m.user_id
        WHERE cs.session_id = ?
    ");
    $stmt->bind_param("i", $session_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $session = $result->fetch_assoc();

    echo json_encode([
        'success' => true,
        'message' => 'Session created successfully',
        'data' => $session
    ]);
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Server error: ' . $e->getMessage()
    ]);
}
?>