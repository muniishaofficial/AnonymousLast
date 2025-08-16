<?php
session_start();
$lang = $_SESSION['lang'] ?? 'en';
$dict = include __DIR__ . "/lang_{$lang}.php";

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];
$avatar = $_SESSION['avatar'];
$trust_score = $_SESSION['trust_score'];
$is_moderator = $_SESSION['is_moderator'];
?>

<?php include 'includes/header.php'; ?>

<!-- Breadcrumb -->
<div class="breadcrumb-bar">
    <div class="container-fluid">
        <div class="row align-items-center">
            <div class="col-md-12 col-12">
                <nav aria-label="breadcrumb" class="page-breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.php"><?= $dict['home'] ?></a></li>
                        <li class="breadcrumb-item"><a href="dashboard.php"><?= $dict['dashboard'] ?></a></li>
                        <li class="breadcrumb-item active" aria-current="page">
                            <?= $dict['notifications'] ?? 'Notifications' ?>
                        </li>
                    </ol>
                </nav>
                <h2 class="breadcrumb-title">
                    <?= $dict['notifications'] ?? 'Notifications' ?>
                </h2>
            </div>
        </div>
    </div>
</div>

<!-- Page Content -->
<div class="content">
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-5 col-lg-4 col-xl-3 theiaStickySidebar">
                <div class="profile-sidebar">
                    <div class="widget-profile pro-widget-content">
                        <div class="profile-info-widget">
                            <a href="#" class="booking-doc-img">
                                <img src="assets/img/avatars/<?php echo $avatar; ?>.png" alt="User Image">
                            </a>
                            <div class="profile-det-info">
                                <h3><?php echo htmlspecialchars($username); ?></h3>
                                <div class="patient-details">
                                    <h5 class="mb-0">
                                        <?= $is_moderator ? $dict['moderator_dashboard'] : $dict['user_dashboard'] ?>
                                    </h5>
                                    <p><?= $dict['trust_score'] ?>: <?php echo $trust_score; ?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="dashboard-widget">
                        <nav class="dashboard-menu">
                            <ul>
                                <li>
                                    <a href="dashboard.php">
                                        <i class="fas fa-columns"></i>
                                        <span><?= $dict['dashboard'] ?></span>
                                    </a>
                                </li>
                                <?php if (!$is_moderator): ?>
                                    <li>
                                        <a href="user_posts.php">
                                            <i class="fas fa-comments"></i>
                                            <span><?= $dict['my_posts'] ?></span>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="posts.php">
                                            <i class="fas fa-search"></i>
                                            <span><?= $dict['search_posts'] ?></span>
                                        </a>
                                    </li>
                                <?php endif; ?>
                                <li>
                                    <a href="counseling.php">
                                        <i class="fas fa-heart"></i>
                                        <span><?= $dict['counseling'] ?></span>
                                    </a>
                                </li>
                                <?php if (!$is_moderator): ?>
                                    <li>
                                        <a href="user_requests.php">
                                            <i class="fas fa-handshake"></i>
                                            <span><?= $dict['request_counseling'] ?? 'Request Counseling' ?></span>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="user_payments.php">
                                            <i class="fas fa-credit-card"></i>
                                            <span><?= $dict['payment_history'] ?? 'Payment History' ?></span>
                                        </a>
                                    </li>
                                <?php endif; ?>
                                <?php if ($is_moderator): ?>
                                    <li>
                                        <a href="moderator_profile.php">
                                            <i class="fas fa-user-md"></i>
                                            <span><?= $dict['moderator_profile'] ?? 'Moderator Profile' ?></span>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="moderator_schedule.php">
                                            <i class="fas fa-calendar-alt"></i>
                                            <span><?= $dict['moderator_schedule'] ?? 'Moderator Schedule' ?></span>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="moderator_requests.php">
                                            <i class="fas fa-list-alt"></i>
                                            <span><?= $dict['counseling_requests'] ?? 'Counseling Requests' ?></span>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="moderator_payments.php">
                                            <i class="fas fa-credit-card"></i>
                                            <span><?= $dict['payment_history'] ?? 'Payment History' ?></span>
                                        </a>
                                    </li>
                                <?php else: ?>
                                    <li>
                                        <a href="dashboard.php">
                                            <i class="fas fa-user"></i>
                                            <span><?= $dict['profile'] ?></span>
                                        </a>
                                    </li>
                                <?php endif; ?>
                                <li class="active">
                                    <a href="notifications.php">
                                        <i class="fas fa-bell"></i>
                                        <span><?= $dict['notifications'] ?? 'Notifications' ?></span>
                                        <span class="badge badge-danger" id="notification-badge" style="display: none;">0</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="#" onclick="confirmLogout(event)">
                                        <i class="fas fa-sign-out-alt"></i>
                                        <span><?= $dict['logout'] ?></span>
                                    </a>
                                </li>
                            </ul>
                        </nav>
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-md-7 col-lg-8 col-xl-9">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title"><?= $dict['notifications'] ?? 'Notifications' ?></h4>
                        <div class="card-tools">
                            <button class="btn btn-sm btn-primary" onclick="markAllAsRead()">
                                <i class="fas fa-check-double"></i> <?= $dict['mark_all_read'] ?? 'Mark All Read' ?>
                            </button>
                            <button class="btn btn-sm btn-secondary" onclick="loadNotifications()">
                                <i class="fas fa-sync-alt"></i> <?= $dict['refresh'] ?>
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div id="notifications-list">
                            <!-- Notifications will be loaded here -->
                            <div class="text-center">
                                <div class="spinner-border" role="status">
                                    <span class="sr-only">Loading...</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
const dict = <?php echo json_encode($dict); ?>;
let notifications = [];

// Load notifications
function loadNotifications() {
    fetch(`server/api_flutter/notifications/getnotifications.php?user_id=<?php echo $user_id; ?>`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                notifications = data.data.notifications;
                displayNotifications();
                updateNotificationBadge(data.data.unread_count);
            } else {
                console.error('Error loading notifications:', data.message);
                document.getElementById('notifications-list').innerHTML = `
                    <div class="alert alert-danger">
                        ${data.message}
                    </div>
                `;
            }
        })
        .catch(error => {
            console.error('Error:', error);
            document.getElementById('notifications-list').innerHTML = `
                <div class="alert alert-danger">
                    Failed to load notifications. Please try again.
                </div>
            `;
        });
}

// Display notifications
function displayNotifications() {
    const container = document.getElementById('notifications-list');
    
    if (notifications.length === 0) {
        container.innerHTML = `
            <div class="text-center">
                <i class="fas fa-bell fa-3x text-muted mb-3"></i>
                <h5>${dict.no_notifications || 'No notifications'}</h5>
                <p class="text-muted">${dict.no_notifications_message || 'You have no notifications yet.'}</p>
            </div>
        `;
        return;
    }
    
    container.innerHTML = notifications.map(notification => `
        <div class="notification-item card mb-3 ${notification.is_read ? '' : 'border-primary'}" 
             onclick="markAsRead(${notification.notification_id})">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div class="flex-grow-1">
                        <p class="mb-1 ${notification.is_read ? 'text-muted' : 'font-weight-bold'}">
                            ${notification.message}
                        </p>
                        <small class="text-muted">
                            ${new Date(notification.created_at).toLocaleString()}
                        </small>
                    </div>
                    <div class="ml-3">
                        ${!notification.is_read ? '<span class="badge badge-primary">New</span>' : ''}
                    </div>
                </div>
            </div>
        </div>
    `).join('');
}

// Mark notification as read
function markAsRead(notificationId) {
    fetch('server/api_flutter/notifications/markasread.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            user_id: <?php echo $user_id; ?>,
            notification_id: notificationId
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Update the notification in the local array
            const notification = notifications.find(n => n.notification_id === notificationId);
            if (notification) {
                notification.is_read = true;
                displayNotifications();
                // Reload to get updated unread count
                loadNotifications();
            }
        }
    })
    .catch(error => {
        console.error('Error marking notification as read:', error);
    });
}

// Mark all notifications as read
function markAllAsRead() {
    fetch('server/api_flutter/notifications/markasread.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            user_id: <?php echo $user_id; ?>,
            mark_all: true
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Update all notifications in the local array
            notifications.forEach(notification => {
                notification.is_read = true;
            });
            displayNotifications();
            updateNotificationBadge(0);
        }
    })
    .catch(error => {
        console.error('Error marking all notifications as read:', error);
    });
}

// Update notification badge
function updateNotificationBadge(count) {
    const badge = document.getElementById('notification-badge');
    if (count > 0) {
        badge.textContent = count;
        badge.style.display = 'inline';
    } else {
        badge.style.display = 'none';
    }
}

// Confirm logout
function confirmLogout(event) {
    event.preventDefault();
    Swal.fire({
        title: dict.logout || 'Logout',
        text: dict.logout_confirm || 'Are you sure you want to logout?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: dict.yes_logout || 'Yes, logout',
        cancelButtonText: dict.cancel || 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = 'logout.php';
        }
    });
}

// Load notifications when page loads
document.addEventListener('DOMContentLoaded', function() {
    loadNotifications();
});
</script>

<?php include 'includes/footer.php'; ?>
