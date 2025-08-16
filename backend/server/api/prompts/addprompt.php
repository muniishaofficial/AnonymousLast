<?php
header('Content-Type: application/json');
include '../../includes/db.php';
include '../auth.php';
checkAdminAuth();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $adminId = $_SESSION['admin_id'];
    $content = $conn->real_escape_string($_POST['content']);
    $scheduledAt = $conn->real_escape_string($_POST['scheduled_at']);

    $stmt = $conn->prepare("INSERT INTO Prompts (admin_id, content, scheduled_at) VALUES (?, ?, ?)");
    $stmt->bind_param("iss", $adminId, $content, $scheduledAt);

    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Prompt added successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error adding prompt: ' . $stmt->error]);
    }

    $stmt->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}

$conn->close();
?>