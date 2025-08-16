<?php
header('Content-Type: application/json');
include '../../includes/db.php';
include '../auth.php';
checkAdminAuth();

$query = "SELECT user_id, username FROM Users WHERE user_type = 'moderator' ORDER BY username";
$result = $conn->query($query);

$moderators = array();
while ($row = $result->fetch_assoc()) {
    $moderators[] = $row;
}

echo json_encode($moderators);
$conn->close();
?>