<?php
header('Content-Type: application/json');
include '../../includes/db.php';
include '../auth.php';
checkAdminAuth();

if (!isset($_GET['id'])) {
    echo json_encode(['success' => false, 'message' => 'Admin ID is required']);
    exit;
}

$adminId = intval($_GET['id']);

// Prevent deleting the last admin
$countQuery = $conn->query("SELECT COUNT(*) as count FROM admins");
$count = $countQuery->fetch_assoc()['count'];
if ($count <= 1) {
    echo json_encode(['success' => false, 'message' => 'Cannot delete the last admin']);
    exit;
}

$stmt = $conn->prepare("DELETE FROM admins WHERE id = ?");
$stmt->bind_param("i", $adminId);

if ($stmt->execute()) {
    if ($stmt->affected_rows > 0) {
        echo json_encode(['success' => true, 'message' => 'Admin deleted successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Admin not found']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Error deleting admin: ' . $stmt->error]);
}

$stmt->close();
$conn->close();
?>