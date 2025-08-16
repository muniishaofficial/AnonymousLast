<?php
header('Content-Type: application/json');
include '../../includes/db.php';
include '../auth.php';
checkAdminAuth();

$query = "SELECT id, username, created_at FROM admins ORDER BY id DESC";
$result = $conn->query($query);

$admins = array();
while ($row = $result->fetch_assoc()) {
    $admins[] = $row;
}

echo json_encode($admins);
$conn->close();
?>