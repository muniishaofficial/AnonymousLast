<?php
header('Content-Type: application/json');
include '../../includes/db.php';
include '../auth.php';
checkAdminAuth();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $caseId = intval($_POST['emergency_case_id']);
    $moderatorId = intval($_POST['moderator_id']);
    $comment = $conn->real_escape_string($_POST['comment']);

    // Validate case exists
    $checkCase = $conn->prepare("SELECT id FROM emergency_cases WHERE id = ?");
    $checkCase->bind_param("i", $caseId);
    $checkCase->execute();
    if (!$checkCase->get_result()->fetch_assoc()) {
        echo json_encode(['success' => false, 'message' => 'Emergency case not found']);
        exit;
    }

    // Validate moderator exists and is actually a moderator
    $checkMod = $conn->prepare("SELECT user_id FROM Users WHERE user_id = ? AND user_type = 'moderator'");
    $checkMod->bind_param("i", $moderatorId);
    $checkMod->execute();
    if (!$checkMod->get_result()->fetch_assoc()) {
        echo json_encode(['success' => false, 'message' => 'Invalid moderator']);
        exit;
    }

    $stmt = $conn->prepare("INSERT INTO case_actions (emergency_case_id, moderator_id, comment) VALUES (?, ?, ?)");
    $stmt->bind_param("iis", $caseId, $moderatorId, $comment);

    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Action added successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error adding action: ' . $stmt->error]);
    }

    $stmt->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}

$conn->close();
?>