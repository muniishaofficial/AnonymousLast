<?php
session_start();

function checkAdminAuth()
{
    global $conn; // Use the existing database connection

    // Check if admin_id and is_admin flag are set in the session
    if (!isset($_SESSION['admin_id']) || !$_SESSION['is_admin']) {
        echo json_encode([
            'success' => false,
            'message' => 'Unauthorized access.'
        ]);
        http_response_code(403);
        exit();
    }

    $adminId = $_SESSION['admin_id'];

    // Prepare SQL query to check if the admin exists in the database
    $stmt = $conn->prepare("SELECT id FROM admins WHERE id = ?");
    $stmt->bind_param("i", $adminId);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        // If no such admin exists, log them out and deny access
        session_destroy(); // Destroy the session as the admin is invalid
        echo json_encode([
            'success' => false,
            'message' => 'Unauthorized access.'
        ]);
        http_response_code(403);
        exit();
    }

    $stmt->close();
    // Don't close $conn here as it's needed in the calling script
}
?>