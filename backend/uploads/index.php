<?php
// File serving script for uploaded media
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

// Get the requested file path
$requestedFile = $_GET['file'] ?? '';

if (empty($requestedFile)) {
    http_response_code(404);
    echo 'File not found';
    exit;
}

// Security: Prevent directory traversal
$requestedFile = str_replace(['../', '..\\'], '', $requestedFile);
$filePath = __DIR__ . '/' . $requestedFile;

// Check if file exists and is within the uploads directory
if (!file_exists($filePath) || !is_file($filePath)) {
    http_response_code(404);
    echo 'File not found';
    exit;
}

// Get file extension
$extension = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));

// Set appropriate content type based on file extension
$contentTypes = [
    'jpg' => 'image/jpeg',
    'jpeg' => 'image/jpeg',
    'png' => 'image/png',
    'gif' => 'image/gif',
    'webp' => 'image/webp',
    'mp3' => 'audio/mpeg',
    'wav' => 'audio/wav',
    'ogg' => 'audio/ogg',
    'webm' => 'audio/webm',
    'mp4' => 'audio/mp4',
    'aac' => 'audio/aac',
];

$contentType = $contentTypes[$extension] ?? 'application/octet-stream';

// Set headers
header('Content-Type: ' . $contentType);
header('Content-Length: ' . filesize($filePath));
header('Cache-Control: public, max-age=31536000'); // Cache for 1 year
header('Expires: ' . gmdate('D, d M Y H:i:s \G\M\T', time() + 31536000));

// Output the file
readfile($filePath);
?>
