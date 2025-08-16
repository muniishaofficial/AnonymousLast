<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');
header('Access-Control-Allow-Headers: Content-Type');

include '../../includes/db.php';

try {
    // Get all requests with user and moderator details
    $query = "
        SELECT 
            r.request_id,
            r.title,
            r.description,
            r.meeting_type,
            r.status,
            r.payment_status,
            r.amount,
            r.mobile_number,
            r.created_at,
            r.updated_at,
            u.username as user_username,
            u.avatar as user_avatar,
            m.username as moderator_username,
            m.avatar as moderator_avatar
        FROM Requests r
        JOIN Users u ON r.user_id = u.user_id
        LEFT JOIN Users m ON r.moderator_id = m.user_id
        ORDER BY r.created_at DESC
    ";

    $result = $conn->query($query);
    $requests = [];

    while ($row = $result->fetch_assoc()) {
        $requests[] = $row;
    }

    echo json_encode($requests);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
}
?>
