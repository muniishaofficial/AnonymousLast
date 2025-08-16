<?php
header('Content-Type: application/json');
include '../includes/db.php';
include 'auth.php';
checkAdminAuth();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $adminId = intval($_POST['admin_id']);
    $username = $conn->real_escape_string($_POST['username']);
    $newPassword = $_POST['password'] ?? '';

    // Check if username already exists for other admins
    $checkStmt = $conn->prepare("SELECT id FROM admins WHERE username = ? AND id != ?");
    $checkStmt->bind_param("si", $username, $adminId);
    $checkStmt->execute();
    if ($checkStmt->get_result()->num_rows > 0) {
        echo json_encode(['success' => false, 'message' => 'Username already exists']);
        exit;
    }

    // Start transaction
    $conn->begin_transaction();

    try {
        if (!empty($newPassword)) {
            // Update with new password
            $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("UPDATE admins SET username = ?, password_hash = ? WHERE id = ?");
            $stmt->bind_param("ssi", $username, $hashedPassword, $adminId);
        } else {
            // Update only username
            $stmt = $conn->prepare("UPDATE admins SET username = ? WHERE id = ?");
            $stmt->bind_param("si", $username, $adminId);
        }

        if (!$stmt->execute()) {
            throw new Exception("Failed to update profile");
        }

        if ($stmt->affected_rows === 0) {
            throw new Exception("No changes made");
        }

        // Update session data

        $_SESSION['username'] = $username;

        $conn->commit();
        echo json_encode(['success' => true, 'message' => 'Profile updated successfully']);
    } catch (Exception $e) {
        $conn->rollback();
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }

    $stmt->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}

$conn->close();
?>