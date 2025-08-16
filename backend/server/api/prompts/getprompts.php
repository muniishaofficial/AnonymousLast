<?php
header('Content-Type: application/json');
include '../../includes/db.php';
include '../auth.php';
checkAdminAuth();

$query = "SELECT 
    p.*,
    a.username as admin_username
FROM Prompts p
LEFT JOIN admins a ON p.admin_id = a.id
ORDER BY p.scheduled_at DESC";

$result = $conn->query($query);
$prompts = array();

while ($row = $result->fetch_assoc()) {
    $prompts[] = $row;
}

echo json_encode($prompts);
$conn->close();
?>