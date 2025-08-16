<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
include '../auth.php';
include '../../includes/db.php';

$userId = checkAuth();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['title'])) {
        echo json_encode(['success' => false, 'message' => 'Title is required']);
        exit;
    }

    $title = $conn->real_escape_string($_POST['title']);
    $description = $conn->real_escape_string($_POST['description']);
    $location_details = $conn->real_escape_string($_POST['location_details'] ?? '');

    // Handle image upload
    $image_url = null;
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $targetDir = "../../uploads/emergency/";
        if (!file_exists($targetDir)) {
            mkdir($targetDir, 0777, true);
        }

        $imageFileType = strtolower(pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION));
        $imageName = uniqid() . '.' . $imageFileType;
        $targetFile = $targetDir . $imageName;

        if ($check = getimagesize($_FILES["image"]["tmp_name"])) {
            if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile)) {
                $image_url = $imageName;
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'File is not an image']);
            exit;
        }
    }

    $stmt = $conn->prepare("INSERT INTO emergency_cases (user_id, title, description, location_details, image_url) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("issss", $userId, $title, $description, $location_details, $image_url);

    if ($stmt->execute()) {
        $caseId = $stmt->insert_id;
        echo json_encode([
            'success' => true,
            'message' => 'Emergency case submitted successfully',
            'case' => [
                'id' => $caseId,
                'title' => $title,
                'description' => $description,
                'location_details' => $location_details,
                'image_url' => $image_url ? '/uploads/emergency/' . $image_url : null,
                'created_at' => date('Y-m-d H:i:s')
            ]
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error submitting emergency case']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
?>