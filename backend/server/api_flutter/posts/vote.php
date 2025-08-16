<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
include '../../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['user_id']) || !isset($_POST['post_id']) || !isset($_POST['vote_type'])) {
        echo json_encode([
            'success' => false,
            'message' => 'Missing required parameters'
        ]);
        exit;
    }

    $userId = intval($_POST['user_id']);
    $postId = intval($_POST['post_id']);
    $voteType = $conn->real_escape_string($_POST['vote_type']); // 'upvote' or 'downvote'

    if (!in_array($voteType, ['upvote', 'downvote'])) {
        echo json_encode([
            'success' => false,
            'message' => 'Invalid vote type'
        ]);
        exit;
    }

    // Start transaction
    $conn->begin_transaction();

    try {
        // Check if user already voted
        $checkStmt = $conn->prepare("SELECT vote_type FROM Votes WHERE post_id = ? AND user_id = ?");
        $checkStmt->bind_param("ii", $postId, $userId);
        $checkStmt->execute();
        $existingVote = $checkStmt->get_result()->fetch_assoc();

        if ($existingVote) {
            if ($existingVote['vote_type'] === $voteType) {
                // Remove vote if same type
                $stmt = $conn->prepare("DELETE FROM Votes WHERE post_id = ? AND user_id = ?");
                $stmt->bind_param("ii", $postId, $userId);
                $stmt->execute();
                $newVoteType = 'none';
            } else {
                // Update vote if different type
                $stmt = $conn->prepare("UPDATE Votes SET vote_type = ? WHERE post_id = ? AND user_id = ?");
                $stmt->bind_param("sii", $voteType, $postId, $userId);
                $stmt->execute();
                $newVoteType = $voteType;
            }
        } else {
            // Add new vote
            $stmt = $conn->prepare("INSERT INTO Votes (post_id, user_id, vote_type) VALUES (?, ?, ?)");
            $stmt->bind_param("iis", $postId, $userId, $voteType);
            $stmt->execute();
            $newVoteType = $voteType;
        }

        // Get updated vote counts
        $countQuery = "SELECT 
            (SELECT COUNT(*) FROM Votes WHERE post_id = ? AND vote_type = 'upvote') as upvotes,
            (SELECT COUNT(*) FROM Votes WHERE post_id = ? AND vote_type = 'downvote') as downvotes";
        $countStmt = $conn->prepare($countQuery);
        $countStmt->bind_param("ii", $postId, $postId);
        $countStmt->execute();
        $counts = $countStmt->get_result()->fetch_assoc();

        $conn->commit();

        echo json_encode([
            'success' => true,
            'data' => [
                'vote_status' => [
                    'user_vote' => $newVoteType,
                    'upvotes' => intval($counts['upvotes']),
                    'downvotes' => intval($counts['downvotes'])
                ]
            ]
        ]);
    } catch (Exception $e) {
        $conn->rollback();
        echo json_encode([
            'success' => false,
            'message' => 'Error processing vote'
        ]);
    }
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid request method'
    ]);
}
?>