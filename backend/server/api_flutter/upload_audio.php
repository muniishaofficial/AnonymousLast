<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../includes/db.php';

function sendResponse($success, $message, $data = null) {
    echo json_encode([
        'success' => $success,
        'message' => $message,
        'data' => $data
    ]);
    exit;
}

// Check if it's a POST request
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendResponse(false, 'Only POST method is allowed');
}

// Check if audio file was uploaded
if (!isset($_FILES['audio']) || $_FILES['audio']['error'] !== UPLOAD_ERR_OK) {
    sendResponse(false, 'No audio file uploaded or upload error');
}

$audioFile = $_FILES['audio'];

// Debug information
error_log("Audio upload debug - File name: " . $audioFile['name']);
error_log("Audio upload debug - File size: " . $audioFile['size']);
error_log("Audio upload debug - File type: " . $audioFile['type']);

// Validate file type - more robust detection
$allowedTypes = ['audio/wav', 'audio/mp3', 'audio/mpeg', 'audio/ogg', 'audio/webm', 'audio/mp4', 'audio/aac', 'video/webm'];
$fileType = mime_content_type($audioFile['tmp_name']);

error_log("Audio upload debug - MIME content type: " . $fileType);

// If mime_content_type fails or returns generic type, check file extension
if (!$fileType || $fileType === 'application/octet-stream') {
    $extension = strtolower(pathinfo($audioFile['name'], PATHINFO_EXTENSION));
    $extensionMap = [
        'wav' => 'audio/wav',
        'mp3' => 'audio/mp3',
        'ogg' => 'audio/ogg',
        'webm' => 'audio/webm',
        'mp4' => 'audio/mp4',
        'aac' => 'audio/aac'
    ];
    
    // Also check if the detected MIME type is video/webm (which can contain audio)
    if ($fileType === 'video/webm') {
        $fileType = 'audio/webm'; // Treat video/webm as audio/webm for audio recordings
    }
    $fileType = $extensionMap[$extension] ?? null;
    error_log("Audio upload debug - Extension-based type: " . $fileType);
}

// Handle video/webm as audio/webm for audio recordings
if ($fileType === 'video/webm') {
    $fileType = 'audio/webm';
}

if (!$fileType || !in_array($fileType, $allowedTypes)) {
    sendResponse(false, 'Invalid audio file type. Allowed types: WAV, MP3, OGG, WEBM, MP4, AAC. Detected: ' . $fileType . ' (File: ' . $audioFile['name'] . ')');
}

// Validate file size (max 10MB)
$maxSize = 10 * 1024 * 1024; // 10MB
if ($audioFile['size'] > $maxSize) {
    sendResponse(false, 'Audio file too large. Maximum size is 10MB');
}

// Generate unique filename
$extension = strtolower(pathinfo($audioFile['name'], PATHINFO_EXTENSION));
if (empty($extension)) {
    // Determine extension from MIME type
    $mimeToExt = [
        'audio/wav' => 'wav',
        'audio/mp3' => 'mp3',
        'audio/mpeg' => 'mp3',
        'audio/ogg' => 'ogg',
        'audio/webm' => 'webm',
        'video/webm' => 'webm', // Handle video/webm as webm extension
        'audio/mp4' => 'mp4',
        'audio/aac' => 'aac'
    ];
    $extension = $mimeToExt[$fileType] ?? 'wav';
}

$filename = uniqid() . '_' . time() . '.' . $extension;
$uploadPath = '../../uploads/' . $filename;

// Create uploads directory if it doesn't exist
$uploadsDir = '../../uploads/';
if (!is_dir($uploadsDir)) {
    mkdir($uploadsDir, 0755, true);
}

// Move uploaded file
if (move_uploaded_file($audioFile['tmp_name'], $uploadPath)) {
    $audioUrl = 'uploads/' . $filename;
    
    sendResponse(true, 'Audio uploaded successfully', [
        'audio_url' => $audioUrl,
        'filename' => $filename,
        'size' => $audioFile['size'],
        'type' => $fileType
    ]);
} else {
    sendResponse(false, 'Failed to save audio file');
}
?>
