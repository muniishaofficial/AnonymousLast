<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE');
header('Access-Control-Allow-Headers: Content-Type');

include '../../includes/db.php';

function sendResponse($success, $message, $data = null)
{
    echo json_encode([
        'success' => $success,
        'message' => $message,
        'data' => $data
    ]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    try {
        // Get all moderators with their profiles
        $sql = "
            SELECT 
                u.user_id,
                u.username,
                u.avatar,
                u.trust_score,
                u.category,
                u.created_at,
                mp.education_level,
                mp.bio,
                mp.price
            FROM Users u
            LEFT JOIN ModeratorProfiles mp ON u.user_id = mp.moderator_id
            WHERE u.user_type = 'moderator'
            ORDER BY u.trust_score DESC, u.username
        ";
        
        $result = $conn->query($sql);
        if (!$result) {
            sendResponse(false, 'Database error: ' . $conn->error);
        }

        $moderators = [];
        while ($row = $result->fetch_assoc()) {
            // Get schedules for this moderator
            $schedule_sql = "
                SELECT day_of_week, start_time, end_time, is_active
                FROM ModeratorSchedules
                WHERE moderator_id = ? AND is_active = TRUE
                ORDER BY 
                    CASE day_of_week
                        WHEN 'Monday' THEN 1
                        WHEN 'Tuesday' THEN 2
                        WHEN 'Wednesday' THEN 3
                        WHEN 'Thursday' THEN 4
                        WHEN 'Friday' THEN 5
                        WHEN 'Saturday' THEN 6
                        WHEN 'Sunday' THEN 7
                    END
            ";
            
            $schedule_stmt = $conn->prepare($schedule_sql);
            if ($schedule_stmt) {
                $schedule_stmt->bind_param("i", $row['user_id']);
                $schedule_stmt->execute();
                $schedule_result = $schedule_stmt->get_result();
                
                $schedules = [];
                while ($schedule_row = $schedule_result->fetch_assoc()) {
                    $schedules[] = $schedule_row;
                }
                
                $row['schedules'] = $schedules;
                $schedule_stmt->close();
            } else {
                $row['schedules'] = [];
            }
            
            $moderators[] = $row;
        }

        sendResponse(true, 'Moderators retrieved successfully', $moderators);

    } catch (Exception $e) {
        sendResponse(false, 'Database error: ' . $e->getMessage());
    }
} else {
    sendResponse(false, 'Invalid request method');
}
?>
