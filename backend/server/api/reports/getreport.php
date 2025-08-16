<?php
header('Content-Type: application/json');
include '../../includes/db.php';
include '../auth.php';
checkAdminAuth();

if (!isset($_GET['id'])) {
    echo json_encode(['success' => false, 'message' => 'Report ID is required']);
    exit;
}

$reportId = intval($_GET['id']);

$query = "SELECT 
    r.*,
    u.username as reporter_username,
    p.content as post_content,
    p.hashtags as post_hashtags,
    pu.username as post_author
FROM Reports r
LEFT JOIN Users u ON r.user_id = u.user_id
LEFT JOIN Posts p ON r.post_id = p.post_id
LEFT JOIN Users pu ON p.user_id = pu.user_id
WHERE r.report_id = ?";

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $reportId);
$stmt->execute();
$result = $stmt->get_result();
$report = $result->fetch_assoc();

if ($report) {
    echo json_encode(['success' => true, 'data' => $report]);
} else {
    echo json_encode(['success' => false, 'message' => 'Report not found']);
}

$stmt->close();
$conn->close();
?>