<?php
include 'includes/header.php';
include '../includes/db.php';

// Initialize variables with null safety
$result = null;
$reportType = $_POST['reportType'] ?? 'posts_report';
$startDate = $_POST['startDate'] ?? '';
$endDate = $_POST['endDate'] ?? '';
$sortBy = $_POST['sort_by'] ?? 'latest';
$error = null;

// Only process query if form has been submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
    // Initialize query variables
    $query = '';
    $params = [];
    $types = '';

    switch ($reportType) {
        case 'posts_report':
            $hashtag = $_POST['hashtag'] ?? '';
                $category = $_POST['category'] ?? '';

            $query = "SELECT 
                p.post_id,
                p.content,
                p.hashtags,
                    p.image_url,
                    p.category,
                u.username,
                    u.user_type,
                p.created_at,
                    p.updated_at,
                COUNT(DISTINCT c.comment_id) as comment_count,
                COUNT(DISTINCT CASE WHEN v.vote_type = 'upvote' THEN v.vote_id END) as upvotes,
                COUNT(DISTINCT CASE WHEN v.vote_type = 'downvote' THEN v.vote_id END) as downvotes,
                    COUNT(DISTINCT r.report_id) as report_count
            FROM Posts p
            LEFT JOIN Users u ON p.user_id = u.user_id
            LEFT JOIN Comments c ON p.post_id = c.post_id
            LEFT JOIN Votes v ON p.post_id = v.post_id
            LEFT JOIN Reports r ON p.post_id = r.post_id
            WHERE 1=1";

            if ($startDate) {
                $query .= " AND p.created_at >= ?";
                    $params[] = $startDate . ' 00:00:00';
                $types .= 's';
            }
            if ($endDate) {
                $query .= " AND p.created_at <= ?";
                    $params[] = $endDate . ' 23:59:59';
                $types .= 's';
            }
            if ($hashtag) {
                $query .= " AND p.hashtags LIKE ?";
                $params[] = '%' . $hashtag . '%';
                $types .= 's';
            }
                if ($category && $category !== 'all') {
                    $query .= " AND p.category = ?";
                    $params[] = $category;
                    $types .= 's';
                }

                $query .= " GROUP BY p.post_id, p.content, p.hashtags, p.image_url, p.category, u.username, u.user_type, p.created_at, p.updated_at";

            switch ($sortBy) {
                case 'most_votes':
                        $query .= " ORDER BY (upvotes - downvotes) DESC";
                    break;
                case 'most_comments':
                    $query .= " ORDER BY comment_count DESC";
                    break;
                    case 'most_reports':
                        $query .= " ORDER BY report_count DESC";
                        break;
                default: // latest
                    $query .= " ORDER BY p.created_at DESC";
            }
            break;

        case 'users_report':
            $userType = $_POST['user_type'] ?? '';
            $trustScore = $_POST['trust_score'] ?? '';

                $query = "SELECT 
            u.user_id,
            u.username,
            u.user_type,
            u.trust_score,
                    u.category,
            u.created_at,
                    u.updated_at,
            COUNT(DISTINCT p.post_id) as post_count,
            COUNT(DISTINCT c.comment_id) as comment_count,
            COUNT(DISTINCT v.vote_id) as vote_count,
                    COUNT(DISTINCT r.report_id) as report_count,
                    COUNT(DISTINCT cs.session_id) as session_count,
                    COUNT(DISTINCT mp.profile_id) as has_profile
        FROM Users u
        LEFT JOIN Posts p ON u.user_id = p.user_id
        LEFT JOIN Comments c ON u.user_id = c.user_id
        LEFT JOIN Votes v ON u.user_id = v.user_id
        LEFT JOIN Reports r ON u.user_id = r.user_id
                LEFT JOIN CounselingSessions cs ON u.user_id = cs.user_id OR u.user_id = cs.moderator_id
                LEFT JOIN ModeratorProfiles mp ON u.user_id = mp.moderator_id
        WHERE 1=1";

                if ($userType && $userType !== 'all') {
                $query .= " AND u.user_type = ?";
                $params[] = $userType;
                $types .= 's';
            }
                if ($trustScore && $trustScore !== 'all') {
                switch ($trustScore) {
                    case 'high':
                        $query .= " AND u.trust_score >= 75";
                        break;
                    case 'medium':
                        $query .= " AND u.trust_score BETWEEN 25 AND 74";
                        break;
                    case 'low':
                        $query .= " AND u.trust_score < 25";
                        break;
                }
            }
            if ($startDate) {
                $query .= " AND u.created_at >= ?";
                    $params[] = $startDate . ' 00:00:00';
                $types .= 's';
            }
            if ($endDate) {
                $query .= " AND u.created_at <= ?";
                    $params[] = $endDate . ' 23:59:59';
                $types .= 's';
            }

                $query .= " GROUP BY u.user_id, u.username, u.user_type, u.trust_score, u.category, u.created_at, u.updated_at";

            switch ($sortBy) {
                case 'trust_score':
                        $query .= " ORDER BY u.trust_score DESC";
                    break;
                case 'activity':
                    $query .= " ORDER BY (post_count + comment_count + vote_count) DESC";
                    break;
                    case 'sessions':
                        $query .= " ORDER BY session_count DESC";
                        break;
                default: // joined
                        $query .= " ORDER BY u.created_at DESC";
            }
            break;

        case 'counseling_report':
            $sessionStatus = $_POST['session_status'] ?? '';
                $sessionType = $_POST['session_type'] ?? '';

            $query = "SELECT 
                cs.session_id,
                u1.username as user_username,
                u2.username as moderator_username,
                cs.status,
                    cs.created_at,
                    cs.updated_at,
                COUNT(m.message_id) as message_count,
                MIN(m.sent_at) as first_message,
                MAX(m.sent_at) as last_message,
                    TIMESTAMPDIFF(MINUTE, cs.created_at, COALESCE(MAX(m.sent_at), cs.created_at)) as duration_minutes,
                    req.title as request_title,
                    req.amount as session_amount,
                    req.payment_status
            FROM CounselingSessions cs
            LEFT JOIN Users u1 ON cs.user_id = u1.user_id
            LEFT JOIN Users u2 ON cs.moderator_id = u2.user_id
            LEFT JOIN Messages m ON cs.session_id = m.session_id
                LEFT JOIN Requests req ON cs.request_id = req.request_id
            WHERE 1=1";

                if ($sessionStatus && $sessionStatus !== 'all') {
                $query .= " AND cs.status = ?";
                $params[] = $sessionStatus;
                $types .= 's';
            }
                if ($sessionType && $sessionType !== 'all') {
                    if ($sessionType === 'with_moderator') {
                        $query .= " AND cs.moderator_id IS NOT NULL";
                    } else {
                        $query .= " AND cs.moderator_id IS NULL";
                    }
                }
            if ($startDate) {
                $query .= " AND cs.created_at >= ?";
                    $params[] = $startDate . ' 00:00:00';
                $types .= 's';
            }
            if ($endDate) {
                $query .= " AND cs.created_at <= ?";
                    $params[] = $endDate . ' 23:59:59';
                $types .= 's';
            }

                $query .= " GROUP BY cs.session_id, u1.username, u2.username, cs.status, cs.created_at, cs.updated_at, req.title, req.amount, req.payment_status";

            switch ($sortBy) {
                case 'duration':
                    $query .= " ORDER BY duration_minutes DESC";
                    break;
                case 'messages':
                    $query .= " ORDER BY message_count DESC";
                    break;
                    case 'amount':
                        $query .= " ORDER BY session_amount DESC";
                        break;
                default: // latest
                    $query .= " ORDER BY cs.created_at DESC";
            }
            break;

        case 'reports_analysis':
            $reportTypeFilter = $_POST['report_type'] ?? '';
            $reportStatus = $_POST['report_status'] ?? '';

            $query = "SELECT 
                r.report_id,
                r.report_type,
                r.status,
                r.description,
                u.username as reporter_username,
                    u.user_type as reporter_type,
                p.content as reported_content,
                    p.category as post_category,
                r.created_at,
                    r.updated_at,
                    CASE 
                        WHEN r.post_id IS NOT NULL THEN 'Post'
                        ELSE 'Other'
                    END as report_target
            FROM Reports r
            LEFT JOIN Users u ON r.user_id = u.user_id
            LEFT JOIN Posts p ON r.post_id = p.post_id
            WHERE 1=1";

                if ($reportTypeFilter && $reportTypeFilter !== 'all') {
                $query .= " AND r.report_type = ?";
                $params[] = $reportTypeFilter;
                $types .= 's';
            }
                if ($reportStatus && $reportStatus !== 'all') {
                $query .= " AND r.status = ?";
                $params[] = $reportStatus;
                $types .= 's';
            }
            if ($startDate) {
                $query .= " AND r.created_at >= ?";
                    $params[] = $startDate . ' 00:00:00';
                $types .= 's';
            }
            if ($endDate) {
                $query .= " AND r.created_at <= ?";
                    $params[] = $endDate . ' 23:59:59';
                $types .= 's';
            }

            switch ($sortBy) {
                case 'type':
                    $query .= " ORDER BY r.report_type";
                    break;
                case 'status':
                    $query .= " ORDER BY r.status";
                    break;
                    case 'reporter_type':
                        $query .= " ORDER BY u.user_type";
                        break;
                default: // latest
                    $query .= " ORDER BY r.created_at DESC";
            }
            break;

            case 'payments_report':
                $paymentStatus = $_POST['payment_status'] ?? '';
                $paymentType = $_POST['payment_type'] ?? '';

                $query = "SELECT 
                    p.payment_id,
                    p.amount,
                    p.payment_status,
                    p.payment_reference,
                    p.mobile_number,
                    p.waafi_response_code,
                    p.waafi_response_message,
                    p.created_at,
                    p.updated_at,
                    u1.username as user_username,
                    u2.username as moderator_username,
                    req.title as request_title,
                    req.meeting_type,
                    req.status as request_status
                FROM Payments p
                LEFT JOIN Users u1 ON p.user_id = u1.user_id
                LEFT JOIN Users u2 ON p.moderator_id = u2.user_id
                LEFT JOIN Requests req ON p.request_id = req.request_id
                WHERE 1=1";

                if ($paymentStatus && $paymentStatus !== 'all') {
                    $query .= " AND p.payment_status = ?";
                    $params[] = $paymentStatus;
                    $types .= 's';
                }
                if ($paymentType && $paymentType !== 'all') {
                    $query .= " AND req.meeting_type = ?";
                    $params[] = $paymentType;
                    $types .= 's';
                }
                if ($startDate) {
                    $query .= " AND p.created_at >= ?";
                    $params[] = $startDate . ' 00:00:00';
                    $types .= 's';
                }
                if ($endDate) {
                    $query .= " AND p.created_at <= ?";
                    $params[] = $endDate . ' 23:59:59';
                    $types .= 's';
                }

                switch ($sortBy) {
                    case 'amount':
                        $query .= " ORDER BY p.amount DESC";
                        break;
                    case 'status':
                        $query .= " ORDER BY p.payment_status";
                        break;
                    case 'response_code':
                        $query .= " ORDER BY p.waafi_response_code";
                        break;
                    default: // latest
                        $query .= " ORDER BY p.created_at DESC";
                }
                break;

            case 'moderator_report':
                $moderatorStatus = $_POST['moderator_status'] ?? '';
                $educationLevel = $_POST['education_level'] ?? '';

                $query = "SELECT 
                    u.user_id,
                    u.username,
                    u.trust_score,
                    u.category,
                    u.created_at,
                    mp.education_level,
                    mp.bio,
                    mp.price,
                    mp.created_at as profile_created,
                    mp.updated_at as profile_updated,
                    COUNT(DISTINCT cs.session_id) as total_sessions,
                    COUNT(DISTINCT CASE WHEN cs.status = 'active' THEN cs.session_id END) as active_sessions,
                    COUNT(DISTINCT CASE WHEN cs.status = 'closed' THEN cs.session_id END) as completed_sessions,
                    COUNT(DISTINCT ms.schedule_id) as schedule_entries,
                    AVG(p.amount) as avg_payment,
                    SUM(p.amount) as total_earnings
                FROM Users u
                LEFT JOIN ModeratorProfiles mp ON u.user_id = mp.moderator_id
                LEFT JOIN CounselingSessions cs ON u.user_id = cs.moderator_id
                LEFT JOIN ModeratorSchedules ms ON u.user_id = ms.moderator_id
                LEFT JOIN Payments p ON u.user_id = p.moderator_id AND p.payment_status = 'success'
                WHERE u.user_type = 'moderator'";

                if ($moderatorStatus && $moderatorStatus !== 'all') {
                    if ($moderatorStatus === 'with_profile') {
                        $query .= " AND mp.profile_id IS NOT NULL";
                    } else {
                        $query .= " AND mp.profile_id IS NULL";
                    }
                }
                if ($educationLevel && $educationLevel !== 'all') {
                    $query .= " AND mp.education_level = ?";
                    $params[] = $educationLevel;
                    $types .= 's';
                }
                if ($startDate) {
                    $query .= " AND u.created_at >= ?";
                    $params[] = $startDate . ' 00:00:00';
                    $types .= 's';
                }
                if ($endDate) {
                    $query .= " AND u.created_at <= ?";
                    $params[] = $endDate . ' 23:59:59';
                    $types .= 's';
                }

                $query .= " GROUP BY u.user_id, u.username, u.trust_score, u.category, u.created_at, mp.education_level, mp.bio, mp.price, mp.created_at, mp.updated_at";

                switch ($sortBy) {
                    case 'earnings':
                        $query .= " ORDER BY total_earnings DESC";
                        break;
                    case 'sessions':
                        $query .= " ORDER BY total_sessions DESC";
                        break;
                    case 'trust_score':
                        $query .= " ORDER BY u.trust_score DESC";
                        break;
                    case 'price':
                        $query .= " ORDER BY mp.price DESC";
                        break;
                    default: // joined
                        $query .= " ORDER BY u.created_at DESC";
                }
                break;

            case 'notifications_report':
                $notificationType = $_POST['notification_type'] ?? '';
                $readStatus = $_POST['read_status'] ?? '';

                $query = "SELECT 
                    n.notification_id,
                    n.message,
                    n.is_read,
                    n.notification_type,
                    n.related_id,
                    n.created_at,
                    u.username,
                    u.user_type
                FROM Notifications n
                LEFT JOIN Users u ON n.user_id = u.user_id
                WHERE 1=1";

                if ($notificationType && $notificationType !== 'all') {
                    $query .= " AND n.notification_type = ?";
                    $params[] = $notificationType;
                    $types .= 's';
                }
                if ($readStatus && $readStatus !== 'all') {
                    $query .= " AND n.is_read = ?";
                    $params[] = ($readStatus === 'read') ? 1 : 0;
                    $types .= 'i';
                }
                if ($startDate) {
                    $query .= " AND n.created_at >= ?";
                    $params[] = $startDate . ' 00:00:00';
                    $types .= 's';
                }
                if ($endDate) {
                    $query .= " AND n.created_at <= ?";
                    $params[] = $endDate . ' 23:59:59';
                    $types .= 's';
                }

                switch ($sortBy) {
                    case 'type':
                        $query .= " ORDER BY n.notification_type";
                        break;
                    case 'read_status':
                        $query .= " ORDER BY n.is_read";
                        break;
                    case 'user_type':
                        $query .= " ORDER BY u.user_type";
                        break;
                    default: // latest
                        $query .= " ORDER BY n.created_at DESC";
                }
                break;
    }

    // Execute query with parameters if we have a query
    if ($query) {
        if (!empty($params)) {
            $stmt = $conn->prepare($query);
                if ($stmt) {
            $stmt->bind_param($types, ...$params);
            $stmt->execute();
            $result = $stmt->get_result();
                } else {
                    $error = "Failed to prepare query: " . $conn->error;
                }
        } else {
            // No parameters, use simple query
            $result = $conn->query($query);
                if (!$result) {
                    $error = "Failed to execute query: " . $conn->error;
        }
            }
        }
    } catch (Exception $e) {
        $error = "Database error: " . $e->getMessage();
    }
}
?>

<div class="page-wrapper">
    <div class="content container-fluid">
        <!-- Page Header -->
        <div class="page-header">
            <div class="row">
                <div class="col-sm-7 col-auto">
                    <h3 class="page-title">Advanced Analytics Reports</h3>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
                        <li class="breadcrumb-item active">Reports</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Filter Form -->
        <div class="card">
            <div class="card-body">
                <form method="POST" class="needs-validation" novalidate>
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Report Type</label>
                                <select name="reportType" id="reportType" class="form-control" required>
                                    <option value="posts_report" <?php echo $reportType == 'posts_report' ? 'selected' : ''; ?>>Posts Analysis</option>
                                    <option value="users_report" <?php echo $reportType == 'users_report' ? 'selected' : ''; ?>>Users Analysis</option>
                                    <option value="counseling_report" <?php echo $reportType == 'counseling_report' ? 'selected' : ''; ?>>Counseling Sessions</option>
                                    <option value="reports_analysis" <?php echo $reportType == 'reports_analysis' ? 'selected' : ''; ?>>Reports Analysis</option>
                                    <option value="payments_report" <?php echo $reportType == 'payments_report' ? 'selected' : ''; ?>>Payments Analysis</option>
                                    <option value="moderator_report" <?php echo $reportType == 'moderator_report' ? 'selected' : ''; ?>>Moderator Analysis</option>
                                    <option value="notifications_report" <?php echo $reportType == 'notifications_report' ? 'selected' : ''; ?>>Notifications Analysis</option>
                                </select>
                            </div>
                        </div>

                        <!-- Dynamic Filters Section -->
                        <div class="col-md-7" id="dynamicFilters">
                            <!-- Filters will be loaded here based on report type -->
                        </div>

                        <div class="col-md-2">
                            <div class="form-group">
                                <label>&nbsp;</label>
                                <div>
                                    <button type="submit" class="btn btn-primary">Generate</button>
                                    <button type="button" class="btn btn-success"
                                        onclick="exportReport()">Export</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Display Results Section -->
        <div class="card mt-4">
            <div class="card-body">
                <?php if ($error): ?>
                    <div class="alert alert-danger">
                        <strong>Error:</strong> <?php echo htmlspecialchars($error); ?>
                    </div>
                <?php elseif (isset($result) && $result): ?>
                    <?php switch ($reportType):
                        case 'posts_report': ?>
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Post ID</th>
                                        <th>Content</th>
                                        <th>Author</th>
                                        <th>Type</th>
                                        <th>Hashtags</th>
                                        <th>Category</th>
                                        <th>Comments</th>
                                        <th>Votes</th>
                                        <th>Reports</th>
                                        <th>Created</th>
                                        <th>Updated</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($row = $result->fetch_assoc()): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($row['post_id'] ?? 'N/A'); ?></td>
                                            <td>
                                                <?php
                                                $content = $row['content'] ?? '';
                                                echo htmlspecialchars(substr($content, 0, 100)) . (strlen($content) > 100 ? '...' : '');
                                                if ($row['image_url'] ?? false) {
                                                    echo ' <i class="fas fa-image text-info"></i>';
                                                }
                                                ?>
                                            </td>
                                            <td><?php echo htmlspecialchars($row['username'] ?? 'Unknown'); ?></td>
                                            <td>
                                                <span class="badge badge-<?php echo ($row['user_type'] ?? '') == 'moderator' ? 'primary' : 'secondary'; ?>">
                                                    <?php echo ucfirst($row['user_type'] ?? 'user'); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <?php
                                                $hashtags = json_decode($row['hashtags'] ?? '[]', true);
                                                if ($hashtags && is_array($hashtags)) {
                                                    foreach (array_slice($hashtags, 0, 3) as $tag) {
                                                        echo "<span class='badge badge-info mr-1'>" . htmlspecialchars($tag) . "</span>";
                                                    }
                                                    if (count($hashtags) > 3) {
                                                        echo "<span class='badge badge-secondary'>+" . (count($hashtags) - 3) . "</span>";
                                                    }
                                                }
                                                ?>
                                            </td>
                                            <td>
                                                <span class="badge badge-light">
                                                    <?php echo htmlspecialchars($row['category'] ?? 'No Category'); ?>
                                                </span>
                                            </td>
                                            <td><?php echo intval($row['comment_count'] ?? 0); ?></td>
                                            <td>
                                                <span class="text-success">+<?php echo intval($row['upvotes'] ?? 0); ?></span> /
                                                <span class="text-danger">-<?php echo intval($row['downvotes'] ?? 0); ?></span>
                                            </td>
                                            <td>
                                                <?php if (intval($row['report_count'] ?? 0) > 0): ?>
                                                    <span class="badge badge-warning"><?php echo intval($row['report_count']); ?></span>
                                                <?php else: ?>
                                                    <span class="text-muted">0</span>
                                                <?php endif; ?>
                                            </td>
                                            <td><?php echo $row['created_at'] ? date('Y-m-d H:i', strtotime($row['created_at'])) : 'N/A'; ?></td>
                                            <td><?php echo $row['updated_at'] ? date('Y-m-d H:i', strtotime($row['updated_at'])) : 'N/A'; ?></td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>

                            <?php break;
                        case 'users_report': ?>
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Username</th>
                                        <th>Type</th>
                                        <th>Trust Score</th>
                                        <th>Category</th>
                                        <th>Posts</th>
                                        <th>Comments</th>
                                        <th>Votes</th>
                                        <th>Reports</th>
                                        <th>Sessions</th>
                                        <th>Profile</th>
                                        <th>Joined</th>
                                        <th>Updated</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($row = $result->fetch_assoc()): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($row['username'] ?? 'Unknown'); ?></td>
                                            <td>
                                                <span class="badge badge-<?php echo ($row['user_type'] ?? '') == 'moderator' ? 'primary' : 'secondary'; ?>">
                                                    <?php echo ucfirst($row['user_type'] ?? 'user'); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <div class="progress" style="height: 20px;">
                                                    <div class="progress-bar bg-<?php
                                                    $trustScore = intval($row['trust_score'] ?? 0);
                                                    echo $trustScore >= 75 ? 'success' :
                                                        ($trustScore >= 25 ? 'warning' : 'danger');
                                                    ?>" role="progressbar"
                                                        style="width: <?php echo $trustScore; ?>%"
                                                        aria-valuenow="<?php echo $trustScore; ?>" aria-valuemin="0"
                                                        aria-valuemax="100">
                                                        <?php echo $trustScore; ?>%
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="badge badge-light">
                                                    <?php echo htmlspecialchars($row['category'] ?? 'No Category'); ?>
                                                </span>
                                            </td>
                                            <td><?php echo intval($row['post_count'] ?? 0); ?></td>
                                            <td><?php echo intval($row['comment_count'] ?? 0); ?></td>
                                            <td><?php echo intval($row['vote_count'] ?? 0); ?></td>
                                            <td><?php echo intval($row['report_count'] ?? 0); ?></td>
                                            <td><?php echo intval($row['session_count'] ?? 0); ?></td>
                                            <td>
                                                <?php if (intval($row['has_profile'] ?? 0) > 0): ?>
                                                    <span class="badge badge-success">Yes</span>
                                                <?php else: ?>
                                                    <span class="badge badge-secondary">No</span>
                                                <?php endif; ?>
                                            </td>
                                            <td><?php echo $row['created_at'] ? date('Y-m-d', strtotime($row['created_at'])) : 'N/A'; ?></td>
                                            <td><?php echo $row['updated_at'] ? date('Y-m-d', strtotime($row['updated_at'])) : 'N/A'; ?></td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>

                            <?php break;
                        case 'counseling_report': ?>
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Session ID</th>
                                        <th>User</th>
                                        <th>Moderator</th>
                                        <th>Status</th>
                                        <th>Messages</th>
                                        <th>Duration</th>
                                        <th>Created</th>
                                        <th>Last Activity</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($row = $result->fetch_assoc()): ?>
                                        <tr>
                                            <td><?php echo $row['session_id']; ?></td>
                                            <td><?php echo htmlspecialchars($row['user_username']); ?></td>
                                            <td><?php echo $row['moderator_username'] ?? 'Unassigned'; ?></td>
                                            <td>
                                                <span class="badge badge-<?php
                                                echo $row['status'] == 'active' ? 'success' :
                                                    ($row['status'] == 'pending' ? 'warning' : 'secondary');
                                                ?>">
                                                    <?php echo ucfirst($row['status']); ?>
                                                </span>
                                            </td>
                                            <td><?php echo $row['message_count']; ?></td>
                                            <td><?php
                                            if ($row['duration_minutes'] < 60) {
                                                echo $row['duration_minutes'] . ' mins';
                                            } else if ($row['duration_minutes'] < 1440) {
                                                echo round($row['duration_minutes'] / 60, 1) . ' hours';
                                            } else {
                                                echo round($row['duration_minutes'] / 1440, 1) . ' days';
                                            }
                                            ?></td>
                                            <td><?php echo date('Y-m-d H:i', strtotime($row['created_at'])); ?></td>
                                            <td><?php echo date('Y-m-d H:i', strtotime($row['last_message'] ?? $row['created_at'])); ?>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>

                            <?php break;
                        case 'reports_analysis': ?>
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Report ID</th>
                                        <th>Type</th>
                                        <th>Reporter</th>
                                        <th>Reporter Type</th>
                                        <th>Target</th>
                                        <th>Content</th>
                                        <th>Category</th>
                                        <th>Status</th>
                                        <th>Description</th>
                                        <th>Created</th>
                                        <th>Updated</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($row = $result->fetch_assoc()): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($row['report_id'] ?? 'N/A'); ?></td>
                                            <td>
                                                <span class="badge badge-info">
                                                    <?php echo ucfirst($row['report_type'] ?? 'unknown'); ?>
                                                </span>
                                            </td>
                                            <td><?php echo htmlspecialchars($row['reporter_username'] ?? 'Unknown'); ?></td>
                                            <td>
                                                <span class="badge badge-<?php echo ($row['reporter_type'] ?? '') == 'moderator' ? 'primary' : 'secondary'; ?>">
                                                    <?php echo ucfirst($row['reporter_type'] ?? 'user'); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge badge-light">
                                                    <?php echo htmlspecialchars($row['report_target'] ?? 'Unknown'); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <?php 
                                                $content = $row['reported_content'] ?? '';
                                                echo htmlspecialchars(substr($content, 0, 50)) . (strlen($content) > 50 ? '...' : '');
                                                ?>
                                            </td>
                                            <td>
                                                <span class="badge badge-light">
                                                    <?php echo htmlspecialchars($row['post_category'] ?? 'N/A'); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge badge-<?php
                                                $status = $row['status'] ?? '';
                                                echo $status == 'approved' ? 'success' :
                                                    ($status == 'pending' ? 'warning' : 'danger');
                                                ?>">
                                                    <?php echo ucfirst($status); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <?php 
                                                $desc = $row['description'] ?? '';
                                                echo htmlspecialchars(substr($desc, 0, 100)) . (strlen($desc) > 100 ? '...' : '');
                                                ?>
                                            </td>
                                            <td><?php echo $row['created_at'] ? date('Y-m-d H:i', strtotime($row['created_at'])) : 'N/A'; ?></td>
                                            <td><?php echo $row['updated_at'] ? date('Y-m-d H:i', strtotime($row['updated_at'])) : 'N/A'; ?></td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>

                            <?php break;
                        case 'payments_report': ?>
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Payment ID</th>
                                        <th>Amount</th>
                                        <th>Status</th>
                                        <th>Reference</th>
                                        <th>User</th>
                                        <th>Moderator</th>
                                        <th>Request Title</th>
                                        <th>Meeting Type</th>
                                        <th>Request Status</th>
                                        <th>Mobile</th>
                                        <th>Response Code</th>
                                        <th>Created</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($row = $result->fetch_assoc()): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($row['payment_id'] ?? 'N/A'); ?></td>
                                            <td>
                                                <span class="badge badge-<?php echo floatval($row['amount'] ?? 0) > 0 ? 'success' : 'secondary'; ?>">
                                                    $<?php echo number_format(floatval($row['amount'] ?? 0), 2); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge badge-<?php
                                                $status = $row['payment_status'] ?? '';
                                                echo $status == 'success' ? 'success' :
                                                    ($status == 'pending' ? 'warning' : 'danger');
                                                ?>">
                                                    <?php echo ucfirst($status); ?>
                                                </span>
                                            </td>
                                            <td><?php echo htmlspecialchars($row['payment_reference'] ?? 'N/A'); ?></td>
                                            <td><?php echo htmlspecialchars($row['user_username'] ?? 'Unknown'); ?></td>
                                            <td><?php echo htmlspecialchars($row['moderator_username'] ?? 'Unknown'); ?></td>
                                            <td>
                                                <?php 
                                                $title = $row['request_title'] ?? '';
                                                echo htmlspecialchars(substr($title, 0, 30)) . (strlen($title) > 30 ? '...' : '');
                                                ?>
                                            </td>
                                            <td>
                                                <span class="badge badge-<?php echo ($row['meeting_type'] ?? '') == 'online' ? 'info' : 'warning'; ?>">
                                                    <?php echo ucfirst($row['meeting_type'] ?? 'unknown'); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge badge-<?php
                                                $reqStatus = $row['request_status'] ?? '';
                                                echo $reqStatus == 'completed' ? 'success' :
                                                    ($reqStatus == 'scheduled' ? 'info' : 'warning');
                                                ?>">
                                                    <?php echo ucfirst($reqStatus); ?>
                                                </span>
                                            </td>
                                            <td><?php echo htmlspecialchars($row['mobile_number'] ?? 'N/A'); ?></td>
                                            <td>
                                                <span class="badge badge-<?php echo ($row['waafi_response_code'] ?? '') == '200' ? 'success' : 'danger'; ?>">
                                                    <?php echo htmlspecialchars($row['waafi_response_code'] ?? 'N/A'); ?>
                                                </span>
                                            </td>
                                            <td><?php echo $row['created_at'] ? date('Y-m-d H:i', strtotime($row['created_at'])) : 'N/A'; ?></td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>

                            <?php break;
                        case 'moderator_report': ?>
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Username</th>
                                        <th>Trust Score</th>
                                        <th>Category</th>
                                        <th>Education</th>
                                        <th>Price</th>
                                        <th>Total Sessions</th>
                                        <th>Active Sessions</th>
                                        <th>Completed Sessions</th>
                                        <th>Schedule Entries</th>
                                        <th>Avg Payment</th>
                                        <th>Total Earnings</th>
                                        <th>Profile Created</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($row = $result->fetch_assoc()): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($row['username'] ?? 'Unknown'); ?></td>
                                            <td>
                                                <div class="progress" style="height: 20px;">
                                                    <div class="progress-bar bg-<?php
                                                    $trustScore = intval($row['trust_score'] ?? 0);
                                                    echo $trustScore >= 75 ? 'success' :
                                                        ($trustScore >= 25 ? 'warning' : 'danger');
                                                    ?>" role="progressbar"
                                                        style="width: <?php echo $trustScore; ?>%"
                                                        aria-valuenow="<?php echo $trustScore; ?>" aria-valuemin="0"
                                                        aria-valuemax="100">
                                                        <?php echo $trustScore; ?>%
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="badge badge-light">
                                                    <?php echo htmlspecialchars($row['category'] ?? 'No Category'); ?>
                                                </span>
                                            </td>
                                            <td><?php echo htmlspecialchars($row['education_level'] ?? 'N/A'); ?></td>
                                            <td>
                                                <span class="badge badge-success">
                                                    $<?php echo number_format(floatval($row['price'] ?? 0), 2); ?>
                                                </span>
                                            </td>
                                            <td><?php echo intval($row['total_sessions'] ?? 0); ?></td>
                                            <td>
                                                <span class="badge badge-info">
                                                    <?php echo intval($row['active_sessions'] ?? 0); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge badge-success">
                                                    <?php echo intval($row['completed_sessions'] ?? 0); ?>
                                                </span>
                                            </td>
                                            <td><?php echo intval($row['schedule_entries'] ?? 0); ?></td>
                                            <td>
                                                <span class="badge badge-warning">
                                                    $<?php echo number_format(floatval($row['avg_payment'] ?? 0), 2); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge badge-success">
                                                    $<?php echo number_format(floatval($row['total_earnings'] ?? 0), 2); ?>
                                                </span>
                                            </td>
                                            <td><?php echo $row['profile_created'] ? date('Y-m-d', strtotime($row['profile_created'])) : 'N/A'; ?></td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>

                            <?php break;
                        case 'notifications_report': ?>
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Notification ID</th>
                                        <th>Message</th>
                                        <th>Type</th>
                                        <th>Read Status</th>
                                        <th>User</th>
                                        <th>User Type</th>
                                        <th>Related ID</th>
                                        <th>Created</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($row = $result->fetch_assoc()): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($row['notification_id'] ?? 'N/A'); ?></td>
                                            <td>
                                                <?php 
                                                $message = $row['message'] ?? '';
                                                echo htmlspecialchars(substr($message, 0, 100)) . (strlen($message) > 100 ? '...' : '');
                                                ?>
                                            </td>
                                            <td>
                                                <span class="badge badge-info">
                                                    <?php echo ucfirst($row['notification_type'] ?? 'general'); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge badge-<?php echo intval($row['is_read'] ?? 0) ? 'success' : 'warning'; ?>">
                                                    <?php echo intval($row['is_read'] ?? 0) ? 'Read' : 'Unread'; ?>
                                                </span>
                                            </td>
                                            <td><?php echo htmlspecialchars($row['username'] ?? 'Unknown'); ?></td>
                                            <td>
                                                <span class="badge badge-<?php echo ($row['user_type'] ?? '') == 'moderator' ? 'primary' : 'secondary'; ?>">
                                                    <?php echo ucfirst($row['user_type'] ?? 'user'); ?>
                                                </span>
                                            </td>
                                            <td><?php echo htmlspecialchars($row['related_id'] ?? 'N/A'); ?></td>
                                            <td><?php echo $row['created_at'] ? date('Y-m-d H:i', strtotime($row['created_at'])) : 'N/A'; ?></td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>

                            <?php break;
                    endswitch; ?>
                <?php else: ?>
                    <div class="alert alert-info">
                        Select report type and filters, then click Generate to view results.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
    function exportReport() {
        const { jsPDF } = window.jspdf;
        const doc = new jsPDF();

        // Add report title
        doc.setFontSize(16);
        doc.text('Analytics Report: ' + document.querySelector('select[name="reportType"] option:checked').text, 10, 10);

        // Add date range
        doc.setFontSize(12);
        const startDate = document.querySelector('input[name="startDate"]').value || 'All time';
        const endDate = document.querySelector('input[name="endDate"]').value || 'Present';
        doc.text(`Period: ${startDate} to ${endDate}`, 10, 20);

        // Get table data
        const table = document.querySelector('.table');

        if (table) {
            // Convert table to PDF
            doc.autoTable({
                html: table,
                startY: 30,
                styles: { fontSize: 8 },
                columnStyles: { 0: { cellWidth: 20 } },
                headStyles: { fillColor: [41, 128, 185] },
                didDrawPage: function (data) {
                    // Add page number
                    doc.setFontSize(8);
                    doc.text(`Page ${doc.internal.getNumberOfPages()}`, data.settings.margin.left, doc.internal.pageSize.height - 10);
                }
            });

            // Save the PDF
            doc.save(`report-${document.querySelector('select[name="reportType"]').value}-${new Date().toISOString().split('T')[0]}.pdf`);
        } else {
            alert('Please generate a report first before exporting.');
        }
    }

    document.getElementById('reportType').addEventListener('change', function () {
        loadFilters(this.value);
    });

    function loadFilters(reportType) {
        const filterContainer = document.getElementById('dynamicFilters');
        let filterHTML = '';

        // Common date range filter
        const dateFilter = `
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Start Date</label>
                        <input type="date" name="startDate" class="form-control" value="<?php echo $startDate; ?>">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label>End Date</label>
                        <input type="date" name="endDate" class="form-control" value="<?php echo $endDate; ?>">
                    </div>
                </div>
            </div>
        `;

        switch (reportType) {
            case 'posts_report':
                filterHTML = `
                    ${dateFilter}
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Hashtag</label>
                                <input type="text" name="hashtag" class="form-control" placeholder="Enter hashtag" value="<?php echo isset($_POST['hashtag']) ? htmlspecialchars($_POST['hashtag']) : ''; ?>">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Category</label>
                                <select name="category" class="form-control">
                                    <option value="all">All Categories</option>
                                    <option value="MENTAL_HEALTH" <?php echo isset($_POST['category']) && $_POST['category'] == 'MENTAL_HEALTH' ? 'selected' : ''; ?>>Mental Health</option>
                                    <option value="GENDER_BASED_VIOLENCE" <?php echo isset($_POST['category']) && $_POST['category'] == 'GENDER_BASED_VIOLENCE' ? 'selected' : ''; ?>>Gender Based Violence</option>
                                    <option value="FGM_AND_REPRODUCTIVE_HEALTH" <?php echo isset($_POST['category']) && $_POST['category'] == 'FGM_AND_REPRODUCTIVE_HEALTH' ? 'selected' : ''; ?>>FGM & Reproductive Health</option>
                                    <option value="EARLY_MARRIAGE_AND_MOTHERHOOD" <?php echo isset($_POST['category']) && $_POST['category'] == 'EARLY_MARRIAGE_AND_MOTHERHOOD' ? 'selected' : ''; ?>>Early Marriage & Motherhood</option>
                                    <option value="FAMILY_AND_PARENTING" <?php echo isset($_POST['category']) && $_POST['category'] == 'FAMILY_AND_PARENTING' ? 'selected' : ''; ?>>Family & Parenting</option>
                                    <option value="SELF_CONFIDENCE_AND_EMPOWERMENT" <?php echo isset($_POST['category']) && $_POST['category'] == 'SELF_CONFIDENCE_AND_EMPOWERMENT' ? 'selected' : ''; ?>>Self Confidence & Empowerment</option>
                                    <option value="SPIRITUAL_AND_COMMUNITY_SUPPORT" <?php echo isset($_POST['category']) && $_POST['category'] == 'SPIRITUAL_AND_COMMUNITY_SUPPORT' ? 'selected' : ''; ?>>Spiritual & Community Support</option>
                                    <option value="NO_CATEGORY" <?php echo isset($_POST['category']) && $_POST['category'] == 'NO_CATEGORY' ? 'selected' : ''; ?>>No Category</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Sort By</label>
                                <select name="sort_by" class="form-control">
                                    <option value="latest" <?php echo $sortBy == 'latest' ? 'selected' : ''; ?>>Latest</option>
                                    <option value="most_votes" <?php echo $sortBy == 'most_votes' ? 'selected' : ''; ?>>Most Votes</option>
                                    <option value="most_comments" <?php echo $sortBy == 'most_comments' ? 'selected' : ''; ?>>Most Comments</option>
                                    <option value="most_reports" <?php echo $sortBy == 'most_reports' ? 'selected' : ''; ?>>Most Reports</option>
                                </select>
                            </div>
                        </div>
                    </div>
                `;
                break;

            case 'users_report':
                filterHTML = `
                    ${dateFilter}
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>User Type</label>
                                <select name="user_type" class="form-control">
                                    <option value="">All</option>
                                    <option value="user" <?php echo isset($_POST['user_type']) && $_POST['user_type'] == 'user' ? 'selected' : ''; ?>>Users</option>
                                    <option value="moderator" <?php echo isset($_POST['user_type']) && $_POST['user_type'] == 'moderator' ? 'selected' : ''; ?>>Moderators</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Trust Score</label>
                                <select name="trust_score" class="form-control">
                                    <option value="">All</option>
                                    <option value="high" <?php echo isset($_POST['trust_score']) && $_POST['trust_score'] == 'high' ? 'selected' : ''; ?>>High (75-100)</option>
                                    <option value="medium" <?php echo isset($_POST['trust_score']) && $_POST['trust_score'] == 'medium' ? 'selected' : ''; ?>>Medium (25-74)</option>
                                    <option value="low" <?php echo isset($_POST['trust_score']) && $_POST['trust_score'] == 'low' ? 'selected' : ''; ?>>Low (0-24)</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Sort By</label>
                                <select name="sort_by" class="form-control">
                                    <option value="trust_score" <?php echo $sortBy == 'trust_score' ? 'selected' : ''; ?>>Trust Score</option>
                                    <option value="activity" <?php echo $sortBy == 'activity' ? 'selected' : ''; ?>>Activity</option>
                                    <option value="joined" <?php echo $sortBy == 'joined' ? 'selected' : ''; ?>>Join Date</option>
                                </select>
                            </div>
                        </div>
                    </div>
                `;
                break;

            case 'counseling_report':
                filterHTML = `
                    ${dateFilter}
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Status</label>
                                <select name="session_status" class="form-control">
                                    <option value="">All</option>
                                    <option value="pending" <?php echo isset($_POST['session_status']) && $_POST['session_status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                    <option value="active" <?php echo isset($_POST['session_status']) && $_POST['session_status'] == 'active' ? 'selected' : ''; ?>>Active</option>
                                    <option value="closed" <?php echo isset($_POST['session_status']) && $_POST['session_status'] == 'closed' ? 'selected' : ''; ?>>Closed</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Sort By</label>
                                <select name="sort_by" class="form-control">
                                    <option value="latest" <?php echo $sortBy == 'latest' ? 'selected' : ''; ?>>Latest</option>
                                    <option value="duration" <?php echo $sortBy == 'duration' ? 'selected' : ''; ?>>Duration</option>
                                    <option value="messages" <?php echo $sortBy == 'messages' ? 'selected' : ''; ?>>Message Count</option>
                                </select>
                            </div>
                        </div>
                    </div>
                `;
                break;

            case 'reports_analysis':
                filterHTML = `
                    ${dateFilter}
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Report Type</label>
                                <select name="report_type" class="form-control">
                                    <option value="all">All</option>
                                    <option value="fake" <?php echo isset($_POST['report_type']) && $_POST['report_type'] == 'fake' ? 'selected' : ''; ?>>Fake</option>
                                    <option value="harassment" <?php echo isset($_POST['report_type']) && $_POST['report_type'] == 'harassment' ? 'selected' : ''; ?>>Harassment</option>
                                    <option value="spam" <?php echo isset($_POST['report_type']) && $_POST['report_type'] == 'spam' ? 'selected' : ''; ?>>Spam</option>
                                    <option value="other" <?php echo isset($_POST['report_type']) && $_POST['report_type'] == 'other' ? 'selected' : ''; ?>>Other</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Status</label>
                                <select name="report_status" class="form-control">
                                    <option value="all">All</option>
                                    <option value="pending" <?php echo isset($_POST['report_status']) && $_POST['report_status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                    <option value="approved" <?php echo isset($_POST['report_status']) && $_POST['report_status'] == 'approved' ? 'selected' : ''; ?>>Approved</option>
                                    <option value="rejected" <?php echo isset($_POST['report_status']) && $_POST['report_status'] == 'rejected' ? 'selected' : ''; ?>>Rejected</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Sort By</label>
                                <select name="sort_by" class="form-control">
                                    <option value="latest" <?php echo $sortBy == 'latest' ? 'selected' : ''; ?> >Latest</option>
                                    <option value="type" <?php echo $sortBy == 'type' ? 'selected' : ''; ?>>Report Type</option>
                                    <option value="status" <?php echo $sortBy == 'status' ? 'selected' : ''; ?>>Status</option>
                                    <option value="reporter_type" <?php echo $sortBy == 'reporter_type' ? 'selected' : ''; ?>>Reporter Type</option>
                                </select>
                            </div>
                        </div>
                    </div>
                `;
                break;

            case 'payments_report':
                filterHTML = `
                    ${dateFilter}
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Payment Status</label>
                                <select name="payment_status" class="form-control">
                                    <option value="all">All</option>
                                    <option value="pending" <?php echo isset($_POST['payment_status']) && $_POST['payment_status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                    <option value="success" <?php echo isset($_POST['payment_status']) && $_POST['payment_status'] == 'success' ? 'selected' : ''; ?>>Success</option>
                                    <option value="failed" <?php echo isset($_POST['payment_status']) && $_POST['payment_status'] == 'failed' ? 'selected' : ''; ?>>Failed</option>
                                    <option value="cancelled" <?php echo isset($_POST['payment_status']) && $_POST['payment_status'] == 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Meeting Type</label>
                                <select name="payment_type" class="form-control">
                                    <option value="all">All</option>
                                    <option value="online" <?php echo isset($_POST['payment_type']) && $_POST['payment_type'] == 'online' ? 'selected' : ''; ?>>Online</option>
                                    <option value="offline" <?php echo isset($_POST['payment_type']) && $_POST['payment_type'] == 'offline' ? 'selected' : ''; ?>>Offline</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Sort By</label>
                                <select name="sort_by" class="form-control">
                                    <option value="latest" <?php echo $sortBy == 'latest' ? 'selected' : ''; ?>>Latest</option>
                                    <option value="amount" <?php echo $sortBy == 'amount' ? 'selected' : ''; ?>>Amount</option>
                                    <option value="status" <?php echo $sortBy == 'status' ? 'selected' : ''; ?>>Status</option>
                                    <option value="response_code" <?php echo $sortBy == 'response_code' ? 'selected' : ''; ?>>Response Code</option>
                                </select>
                            </div>
                        </div>
                    </div>
                `;
                break;

            case 'moderator_report':
                filterHTML = `
                    ${dateFilter}
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Moderator Status</label>
                                <select name="moderator_status" class="form-control">
                                    <option value="all">All</option>
                                    <option value="with_profile" <?php echo isset($_POST['moderator_status']) && $_POST['moderator_status'] == 'with_profile' ? 'selected' : ''; ?>>With Profile</option>
                                    <option value="without_profile" <?php echo isset($_POST['moderator_status']) && $_POST['moderator_status'] == 'without_profile' ? 'selected' : ''; ?>>Without Profile</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Education Level</label>
                                <select name="education_level" class="form-control">
                                    <option value="all">All</option>
                                    <option value="High School" <?php echo isset($_POST['education_level']) && $_POST['education_level'] == 'High School' ? 'selected' : ''; ?>>High School</option>
                                    <option value="Bachelor's Degree" <?php echo isset($_POST['education_level']) && $_POST['education_level'] == 'Bachelor\'s Degree' ? 'selected' : ''; ?>>Bachelor's Degree</option>
                                    <option value="Master's Degree" <?php echo isset($_POST['education_level']) && $_POST['education_level'] == 'Master\'s Degree' ? 'selected' : ''; ?>>Master's Degree</option>
                                    <option value="PhD" <?php echo isset($_POST['education_level']) && $_POST['education_level'] == 'PhD' ? 'selected' : ''; ?>>PhD</option>
                                    <option value="Other" <?php echo isset($_POST['education_level']) && $_POST['education_level'] == 'Other' ? 'selected' : ''; ?>>Other</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Sort By</label>
                                <select name="sort_by" class="form-control">
                                    <option value="joined" <?php echo $sortBy == 'joined' ? 'selected' : ''; ?>>Join Date</option>
                                    <option value="earnings" <?php echo $sortBy == 'earnings' ? 'selected' : ''; ?>>Total Earnings</option>
                                    <option value="sessions" <?php echo $sortBy == 'sessions' ? 'selected' : ''; ?>>Total Sessions</option>
                                    <option value="trust_score" <?php echo $sortBy == 'trust_score' ? 'selected' : ''; ?>>Trust Score</option>
                                    <option value="price" <?php echo $sortBy == 'price' ? 'selected' : ''; ?>>Session Price</option>
                                </select>
                            </div>
                        </div>
                    </div>
                `;
                break;

            case 'notifications_report':
                filterHTML = `
                    ${dateFilter}
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Notification Type</label>
                                <select name="notification_type" class="form-control">
                                    <option value="all">All</option>
                                    <option value="payment_success" <?php echo isset($_POST['notification_type']) && $_POST['notification_type'] == 'payment_success' ? 'selected' : ''; ?>>Payment Success</option>
                                    <option value="payment_failed" <?php echo isset($_POST['notification_type']) && $_POST['notification_type'] == 'payment_failed' ? 'selected' : ''; ?>>Payment Failed</option>
                                    <option value="new_request" <?php echo isset($_POST['notification_type']) && $_POST['notification_type'] == 'new_request' ? 'selected' : ''; ?>>New Request</option>
                                    <option value="request_scheduled" <?php echo isset($_POST['notification_type']) && $_POST['notification_type'] == 'request_scheduled' ? 'selected' : ''; ?>>Request Scheduled</option>
                                    <option value="request_completed" <?php echo isset($_POST['notification_type']) && $_POST['notification_type'] == 'request_completed' ? 'selected' : ''; ?>>Request Completed</option>
                                    <option value="session_created" <?php echo isset($_POST['notification_type']) && $_POST['notification_type'] == 'session_created' ? 'selected' : ''; ?>>Session Created</option>
                                    <option value="general" <?php echo isset($_POST['notification_type']) && $_POST['notification_type'] == 'general' ? 'selected' : ''; ?>>General</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Read Status</label>
                                <select name="read_status" class="form-control">
                                    <option value="all">All</option>
                                    <option value="read" <?php echo isset($_POST['read_status']) && $_POST['read_status'] == 'read' ? 'selected' : ''; ?>>Read</option>
                                    <option value="unread" <?php echo isset($_POST['read_status']) && $_POST['read_status'] == 'unread' ? 'selected' : ''; ?>>Unread</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Sort By</label>
                                <select name="sort_by" class="form-control">
                                    <option value="latest" <?php echo $sortBy == 'latest' ? 'selected' : ''; ?>>Latest</option>
                                    <option value="type" <?php echo $sortBy == 'type' ? 'selected' : ''; ?>>Notification Type</option>
                                    <option value="read_status" <?php echo $sortBy == 'read_status' ? 'selected' : ''; ?>>Read Status</option>
                                    <option value="user_type" <?php echo $sortBy == 'user_type' ? 'selected' : ''; ?>>User Type</option>
                                </select>
                            </div>
                        </div>
                    </div>
                `;
                break;
        }

        filterContainer.innerHTML = filterHTML;
    }

    // Initialize filters for default selected report type
    document.addEventListener('DOMContentLoaded', function () {
        loadFilters(document.getElementById('reportType').value);
    });
</script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.4.0/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.23/jspdf.plugin.autotable.min.js"></script>
<?php include 'includes/footer.php'; ?>