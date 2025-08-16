<?php
header('Content-Type: application/json');
include '../../includes/db.php';
include '../auth.php';
checkAdminAuth();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $caseId = intval($_POST['case_id']);
    $title = $conn->real_escape_string($_POST['title']);
    $description = $conn->real_escape_string($_POST['description']);
    $location = $conn->real_escape_string($_POST['location_details'] ?? '');
    $imageUrl = $conn->real_escape_string($_POST['image_url'] ?? '');

    $stmt = $conn->prepare("UPDATE emergency_cases SET title = ?, description = ?, location_details = ?, image_url = ? WHERE id = ?");
    $stmt->bind_param("ssssi", $title, $description, $location, $imageUrl, $caseId);

    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Emergency case updated successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error updating emergency case: ' . $stmt->error]);
    }

    $stmt->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}

$conn->close();
?>