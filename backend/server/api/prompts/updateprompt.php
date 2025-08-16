<?php
header('Content-Type: application/json');
include '../../includes/db.php';
include '../auth.php';
checkAdminAuth();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $promptId = intval($_POST['prompt_id']);
    $content = $conn->real_escape_string($_POST['content']);
    $scheduledAt = $conn->real_escape_string($_POST['scheduled_at']);

    $stmt = $conn->prepare("UPDATE Prompts SET content = ?, scheduled_at = ? WHERE prompt_id = ?");
    $stmt->bind_param("ssi", $content, $scheduledAt, $promptId);

    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Prompt updated successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error updating prompt: ' . $stmt->error]);
    }

    $stmt->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}

$conn->close();
?>