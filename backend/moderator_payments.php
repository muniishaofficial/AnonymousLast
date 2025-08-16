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
$category = $_SESSION['category'] ?? null;



// Only moderators can access this page
if (!$is_moderator) {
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
                        <li class="breadcrumb-item active" aria-current="page"><?= $dict['payment_history'] ?? 'Payment History' ?></li>
                    </ol>
                </nav>
                <h2 class="breadcrumb-title"><?= $dict['payment_history'] ?? 'Payment History' ?></h2>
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
                                    <h5 class="mb-0"><?= $dict['moderator_dashboard'] ?></h5>
                                    <p><?= $dict['trust_score'] ?>: <?php echo $trust_score; ?></p>
                                    <?php if ($category): ?>
                                        <p><?= $dict['category'] ?>: <?php echo htmlspecialchars($category); ?></p>
                                    <?php endif; ?>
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
                                    <a href="counseling.php">
                                        <i class="fas fa-heart"></i>
                                        <span><?= $dict['counseling'] ?></span>
                                    </a>
                                </li>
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
                                <li class="active">
                                    <a href="moderator_payments.php">
                                        <i class="fas fa-credit-card"></i>
                                        <span><?= $dict['payment_history'] ?? 'Payment History' ?></span>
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
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title"><?= $dict['payment_history'] ?? 'Payment History' ?></h4>
                        <div class="card-tools">
                            <button class="btn btn-sm btn-primary" onclick="loadPayments()">
                                <i class="fas fa-sync-alt"></i> <?= $dict['refresh'] ?>
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div id="payments-list">
                            <!-- Payments will be loaded here -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

<script>
const dict = <?php echo json_encode($dict); ?>;

function loadPayments() {
    fetch(`server/api_flutter/payments/getmoderatorpayments.php?moderator_id=<?php echo $user_id; ?>`)
        .then(response => response.json())
        .then(data => {
            const paymentsContainer = document.getElementById('payments-list');
            
            if (data.success && data.data && data.data.length > 0) {
                paymentsContainer.innerHTML = data.data.map(payment => {
                    const statusClass = payment.payment_status === 'success' ? 'badge-success' : 
                                      payment.payment_status === 'failed' ? 'badge-danger' : 
                                      payment.payment_status === 'cancelled' ? 'badge-warning' : 'badge-secondary';
                    
                    return `
                    <div class="payment-item card mb-3">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-8">
                                    <h5 class="card-title">${payment.request_title}</h5>
                                    <p class="text-muted mb-2">${payment.request_description}</p>
                                    <div class="payment-details">
                                        <small class="text-muted">
                                            <strong>${dict.user || 'User'}:</strong> ${payment.user_name}<br>
                                            <strong>${dict.amount || 'Amount'}:</strong> $${payment.amount}<br>
                                            <strong>${dict.meeting_type || 'Meeting Type'}:</strong> ${payment.meeting_type}<br>
                                            <strong>${dict.payment_reference || 'Payment Reference'}:</strong> ${payment.payment_reference}<br>
                                            <strong>${dict.mobile_number || 'Mobile Number'}:</strong> ${payment.mobile_number}<br>
                                            <strong>${dict.created_at || 'Date'}:</strong> ${new Date(payment.created_at).toLocaleDateString()}
                                        </small>
                                    </div>
                                </div>
                                <div class="col-md-4 text-right">
                                    <span class="badge ${statusClass} mb-2">${payment.payment_status}</span>
                                    <br>
                                    <img src="assets/img/avatars/${payment.user_avatar}.png" class="rounded-circle" width="50" height="50" alt="User Avatar">
                                </div>
                            </div>
                        </div>
                    </div>
                    `;
                }).join('');
            } else {
                paymentsContainer.innerHTML = `
                <div class="alert alert-info text-center">
                    ${dict.no_payments_found || 'No payment history found.'}
                </div>
                `;
            }
        })
        .catch(error => {
            console.error('Error loading payments:', error);
            document.getElementById('payments-list').innerHTML = `
            <div class="alert alert-danger text-center">
                ${dict.error_loading_payments || 'Failed to load payment history.'}
            </div>
            `;
        });
}

// Load payments when page loads
document.addEventListener('DOMContentLoaded', function() {
    loadPayments();
});

// Confirm logout
function confirmLogout(event) {
    event.preventDefault();
    Swal.fire({
        title: dict.logout || 'Logout',
        text: dict.confirm_logout || 'Are you sure you want to logout?',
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
</script>
