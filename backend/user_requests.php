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

// Only allow regular users to access this page
if ($is_moderator) {
    header("Location: dashboard.php");
    exit;
}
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
                            <?= $dict['request_counseling'] ?? 'Request Counseling' ?>
                        </li>
                    </ol>
                </nav>
                <h2 class="breadcrumb-title">
                    <?= $dict['request_counseling'] ?? 'Request Counseling' ?>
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
                                    <h5 class="mb-0"><?= $dict['user_dashboard'] ?></h5>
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
                                <li>
                                    <a href="counseling.php">
                                        <i class="fas fa-heart"></i>
                                        <span><?= $dict['counseling'] ?></span>
                                    </a>
                                </li>
                                <li class="active">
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
                                <li>
                                    <a href="dashboard.php">
                                        <i class="fas fa-user"></i>
                                        <span><?= $dict['profile'] ?></span>
                                    </a>
                                </li>
                                <li>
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
                <!-- Moderators List -->
                <div class="row" id="moderators-container">
                    <!-- Moderators will be loaded here -->
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Pass PHP dictionary to JavaScript
const dict = <?php echo json_encode($dict); ?>;
let moderators = [];

// Load all moderators
function loadModerators() {
    fetch('server/api_flutter/moderator/getallmoderators.php')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                moderators = data.data;
                displayModerators();
            } else {
                console.error('Error loading moderators:', data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
        });
}

// Display moderators in the container
function displayModerators() {
    const container = document.getElementById('moderators-container');
    container.innerHTML = '';

    if (moderators.length === 0) {
        container.innerHTML = '<div class="col-12"><div class="alert alert-info">No moderators available.</div></div>';
        return;
    }

    moderators.forEach(moderator => {
        const card = document.createElement('div');
        card.className = 'col-md-6 col-lg-4 mb-4';
        
        const hasProfile = moderator.education_level && moderator.bio && moderator.price;
        const price = hasProfile ? moderator.price : 'Not set';
        
        card.innerHTML = `
            <div class="card">
                <div class="card-body text-center">
                    <img src="assets/img/avatars/${moderator.avatar}.png" alt="Moderator" class="rounded-circle mb-3" style="width: 80px; height: 80px;">
                    <h5 class="card-title">${moderator.username}</h5>
                    <p class="card-text">
                        <strong>${dict.trust_score || 'Trust Score'}:</strong> ${moderator.trust_score}<br>
                        <strong>${dict.category || 'Category'}:</strong> ${moderator.category || 'Not specified'}
                    </p>
                    ${hasProfile ? `
                        <p class="card-text">
                            <strong>${dict.education_level || 'Education'}:</strong> ${moderator.education_level}<br>
                            <strong>${dict.session_price || 'Price'}:</strong> $${price}
                        </p>
                    ` : '<p class="text-muted">No profile available</p>'}
                    <a href="moderator_details.php?id=${moderator.user_id}" class="btn btn-primary">
                        ${dict.select_moderator || 'Select Moderator'}
                    </a>
                </div>
            </div>
        `;
        
        container.appendChild(card);
    });
}

// Load moderators when page loads
document.addEventListener('DOMContentLoaded', function() {
    loadModerators();
    loadNotificationBadge();
});

// Load notification badge
function loadNotificationBadge() {
    fetch(`server/api_flutter/notifications/getnotifications.php?user_id=<?php echo $user_id; ?>&limit=1`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const badge = document.getElementById('notification-badge');
                if (badge && data.data.unread_count > 0) {
                    badge.textContent = data.data.unread_count;
                    badge.style.display = 'inline';
                }
            }
        })
        .catch(error => {
            console.error('Error loading notification badge:', error);
        });
}
</script>

<?php include 'includes/footer.php'; ?>
