<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
include '../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid request method'
    ]);
    exit;
}

// Check if file was uploaded
if (!isset($_FILES['image']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK) {
    echo json_encode([
        'success' => false,
        'message' => 'No image file uploaded or upload error'
    ]);
    exit;
}

$file = $_FILES['image'];
$fileName = $file['name'];
$fileTmpName = $file['tmp_name'];
$fileSize = $file['size'];
$fileError = $file['error'];
$fileType = $file['type'];

// Debug: Log file information
error_log("File upload attempt - Name: $fileName, Type: $fileType, Size: $fileSize");

// Get file extension
$fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

// Validate file type by both MIME type and extension
$allowedMimeTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
$allowedExtensions = ['jpg', 'jpeg', 'png', 'gif'];

$isValidMimeType = in_array($fileType, $allowedMimeTypes);
$isValidExtension = in_array($fileExtension, $allowedExtensions);

if (!$isValidMimeType && !$isValidExtension) {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid file type. Only JPEG, PNG, and GIF are allowed. Received MIME: ' . $fileType . ', Extension: ' . $fileExtension
    ]);
    exit;
}

// Validate file size (5MB max)
$maxSize = 5 * 1024 * 1024; // 5MB
if ($fileSize > $maxSize) {
    echo json_encode([
        'success' => false,
        'message' => 'File size too large. Maximum size is 5MB.'
    ]);
    exit;
}

// Create uploads directory if it doesn't exist
$uploadDir = '../../uploads/';
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

// Generate unique filename
$uniqueFileName = uniqid() . '_' . time() . '.' . $fileExtension;
$uploadPath = $uploadDir . $uniqueFileName;

// Debug: Log upload path
error_log("Upload path: $uploadPath");

// Move uploaded file
if (move_uploaded_file($fileTmpName, $uploadPath)) {
    // Return the relative path for database storage
    $relativePath = 'uploads/' . $uniqueFileName;

    echo json_encode([
        'success' => true,
        'message' => 'Image uploaded successfully',
        'data' => [
            'image_url' => $relativePath,
            'filename' => $uniqueFileName
        ]
    ]);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Failed to save image file'
    ]);
}
?>