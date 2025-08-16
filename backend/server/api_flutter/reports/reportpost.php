<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
include '../../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['user_id']) || !isset($_POST['post_id']) || !isset($_POST['report_type'])) {
        echo json_encode([
            'success' => false,
            'message' => 'Missing required parameters'
        ]);
        exit;
    }

    $userId = intval($_POST['user_id']);
    $postId = intval($_POST['post_id']);
    $reportType = $conn->real_escape_string($_POST['report_type']);
    $description = $conn->real_escape_string($_POST['description'] ?? '');

    // Validate report_type ENUM
    $validTypes = ['fake', 'harassment', 'spam', 'other'];
    if (!in_array($reportType, $validTypes)) {
        echo json_encode([
            'success' => false,
            'message' => 'Invalid report type'
        ]);
        exit;
    }

    try {
        // Check if user already reported this post
        $checkStmt = $conn->prepare("SELECT report_id FROM Reports WHERE post_id = ? AND user_id = ?");
        $checkStmt->bind_param("ii", $postId, $userId);
        $checkStmt->execute();
        if ($checkStmt->get_result()->num_rows > 0) {
            echo json_encode([
                'success' => false,
                'message' => 'You have already reported this post'
            ]);
            exit;
        }

        $stmt = $conn->prepare("INSERT INTO Reports (user_id, post_id, report_type, description, status) VALUES (?, ?, ?, ?, 'pending')");
        $stmt->bind_param("iiss", $userId, $postId, $reportType, $description);

        if ($stmt->execute()) {
            echo json_encode([
                'success' => true,
                'message' => 'Report submitted successfully',
                'data' => null
            ]);
        } else {
            throw new Exception('Error submitting report');
        }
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