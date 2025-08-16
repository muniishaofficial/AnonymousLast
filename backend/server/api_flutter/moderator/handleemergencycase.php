<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
include '../auth.php';
include '../../includes/db.php';

$userId = checkModeratorAuth(); // Only moderators can handle emergency cases

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $caseId = intval($_POST['case_id']);
    $comment = $conn->real_escape_string($_POST['comment']);

    // Verify emergency case exists
    $checkStmt = $conn->prepare("SELECT id FROM emergency_cases WHERE id = ?");
    $checkStmt->bind_param("i", $caseId);
    $checkStmt->execute();
    if ($checkStmt->get_result()->num_rows === 0) {
        echo json_encode(['success' => false, 'message' => 'Emergency case not found']);
        exit;
    }

    // Add moderator action
    $stmt = $conn->prepare("INSERT INTO case_actions (emergency_case_id, moderator_id, comment) VALUES (?, ?, ?)");
    $stmt->bind_param("iis", $caseId, $userId, $comment);

    if ($stmt->execute()) {
        $actionId = $stmt->insert_id;

        // Fetch the created action with moderator details
        $query = "SELECT 
            ca.*,
            u.username,
            u.avatar,
            u.trust_score
        FROM case_actions ca
        LEFT JOIN Users u ON ca.moderator_id = u.user_id
        WHERE ca.id = ?";

        $fetchStmt = $conn->prepare($query);
        $fetchStmt->bind_param("i", $actionId);
        $fetchStmt->execute();
        $action = $fetchStmt->get_result()->fetch_assoc();

        echo json_encode([
            'success' => true,
            'message' => 'Action added successfully',
            'action' => [
                'id' => $action['id'],
                'comment' => $action['comment'],
                'moderator' => [
                    'id' => $action['moderator_id'],
                    'username' => $action['username'],
                    'avatar' => $action['avatar'],
                    'trust_score' => $action['trust_score']
                ],
                'created_at' => $action['created_at']
            ]
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error adding action']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
?>