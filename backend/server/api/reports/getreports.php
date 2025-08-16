<?php
header('Content-Type: application/json');
include '../../includes/db.php';
include '../auth.php';
checkAdminAuth();

$status = isset($_GET['status']) ? $conn->real_escape_string($_GET['status']) : '';
$type = isset($_GET['type']) ? $conn->real_escape_string($_GET['type']) : '';
$search = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';

$query = "SELECT 
    r.*,
    u.username,
    p.content as post_content
FROM Reports r
LEFT JOIN Users u ON r.user_id = u.user_id
LEFT JOIN Posts p ON r.post_id = p.post_id
WHERE 1=1";

if ($status) {
    $query .= " AND r.status = '$status'";
}
if ($type) {
    $query .= " AND r.report_type = '$type'";
}
if ($search) {
    $query .= " AND (r.description LIKE '%$search%' OR p.content LIKE '%$search%')";
}

$query .= " ORDER BY r.created_at DESC";

$result = $conn->query($query);
$reports = array();

while ($row = $result->fetch_assoc()) {
    $reports[] = $row;
}

echo json_encode($reports);
$conn->close();
?>