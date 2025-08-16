<?php
header('Content-Type: application/json');
include '../../includes/db.php';
include '../auth.php';
checkAdminAuth();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $conn->real_escape_string($_POST['title']);
    $description = $conn->real_escape_string($_POST['description']);
    $userId = intval($_POST['user_id']);
    $location = $conn->real_escape_string($_POST['location_details'] ?? '');
    $imageUrl = $conn->real_escape_string($_POST['image_url'] ?? '');

    $stmt = $conn->prepare("INSERT INTO emergency_cases (user_id, title, description, location_details, image_url) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("issss", $userId, $title, $description, $location, $imageUrl);

    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Emergency case added successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error adding emergency case: ' . $stmt->error]);
    }

    $stmt->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}

$conn->close();
?>