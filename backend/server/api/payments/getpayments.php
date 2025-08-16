<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');
header('Access-Control-Allow-Headers: Content-Type');

include '../../includes/db.php';

try {
    // Get all payments with user and moderator details
    $query = "
        SELECT 
            p.payment_id,
            p.amount,
            p.payment_reference,
            p.payment_status,
            p.waafi_response_code,
            p.waafi_response_message,
            p.mobile_number,
            p.created_at,
            p.updated_at,
            u.username as user_username,
            u.avatar as user_avatar,
            m.username as moderator_username,
            m.avatar as moderator_avatar,
            r.title as request_title,
            r.description as request_description
        FROM Payments p
        JOIN Users u ON p.user_id = u.user_id
        JOIN Users m ON p.moderator_id = m.user_id
        LEFT JOIN Requests r ON p.request_id = r.request_id
        ORDER BY p.created_at DESC
    ";

    $result = $conn->query($query);
    $payments = [];

    while ($row = $result->fetch_assoc()) {
        $payments[] = $row;
    }

    echo json_encode($payments);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
}
?>
