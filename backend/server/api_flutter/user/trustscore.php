<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
include '../../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['user_id']) || !isset($_POST['target_user_id'])) {
        echo json_encode([
            'success' => false,
            'message' => 'Missing required parameters'
        ]);
        exit;
    }

    $userId = intval($_POST['user_id']);
    $targetUserId = intval($_POST['target_user_id']);

    // Check if user is trying to give trust score to themselves
    if ($userId === $targetUserId) {
        echo json_encode([
            'success' => false,
            'message' => 'Cannot give trust score to yourself'
        ]);
        exit;
    }

    try {
        // Start transaction
        $conn->begin_transaction();

        // Check if user has already given trust score
        $checkStmt = $conn->prepare("SELECT id FROM TrustScoreLog WHERE from_user_id = ? AND to_user_id = ?");
        $checkStmt->bind_param("ii", $userId, $targetUserId);
        $checkStmt->execute();
        if ($checkStmt->get_result()->num_rows > 0) {
            throw new Exception('You have already given trust score to this user');
        }

        // Add trust score log
        $logStmt = $conn->prepare("INSERT INTO TrustScoreLog (from_user_id, to_user_id) VALUES (?, ?)");
        $logStmt->bind_param("ii", $userId, $targetUserId);
        $logStmt->execute();

        // Update user's trust score
        $updateStmt = $conn->prepare("UPDATE Users SET trust_score = LEAST(trust_score + 1, 100) WHERE user_id = ?");
        $updateStmt->bind_param("i", $targetUserId);
        $updateStmt->execute();

        // Get updated trust score
        $scoreStmt = $conn->prepare("SELECT trust_score FROM Users WHERE user_id = ?");
        $scoreStmt->bind_param("i", $targetUserId);
        $scoreStmt->execute();
        $result = $scoreStmt->get_result();
        $newScore = $result->fetch_assoc()['trust_score'];

        $conn->commit();

        echo json_encode([
            'success' => true,
            'message' => 'Trust score given successfully',
            'data' => [
                'new_trust_score' => intval($newScore)
            ]
        ]);
    } catch (Exception $e) {
        $conn->rollback();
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