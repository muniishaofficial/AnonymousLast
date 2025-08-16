<?php
session_start();
$lang = $_SESSION['lang'] ?? 'en';
$dict = include __DIR__ . "/lang_{$lang}.php";

// Ensure user is logged in and is a moderator
if (!isset($_SESSION['user_id']) || !$_SESSION['is_moderator']) {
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
                            <?= $dict['counseling_requests'] ?? 'Counseling Requests' ?>
                        </li>
                    </ol>
                </nav>
                <h2 class="breadcrumb-title">
                    <?= $dict['counseling_requests'] ?? 'Counseling Requests' ?>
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
                                    <h5 class="mb-0"><?= $dict['moderator_dashboard'] ?></h5>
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
                                <li class="active">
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
                <!-- Requests List -->
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title"><?= $dict['counseling_requests'] ?? 'Counseling Requests' ?></h4>
                            </div>
                            <div class="card-body">
                                <div id="requests-container">
                                    <!-- Requests will be loaded here -->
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
let requests = [];

// Load requests for this moderator
function loadRequests() {
    fetch(`server/api_flutter/requests/getmoderatorrequests.php?moderator_id=<?php echo $user_id; ?>`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                requests = data.data;
                displayRequests();
            } else {
                console.error('Error loading requests:', data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
        });
}

// Display requests in the container
function displayRequests() {
    const container = document.getElementById('requests-container');
    container.innerHTML = '';

    if (requests.length === 0) {
        container.innerHTML = '<div class="alert alert-info">No requests found.</div>';
        return;
    }

    requests.forEach(request => {
        const card = document.createElement('div');
        card.className = 'card mb-3';
        
        const statusClass = getStatusClass(request.status);
        const paymentClass = getPaymentStatusClass(request.payment_status);
        
        card.innerHTML = `
            <div class="card-body">
                <div class="row">
                    <div class="col-md-2 text-center">
                        <img src="assets/img/avatars/${request.user_avatar}.png" alt="User" class="rounded-circle mb-2" style="width: 50px; height: 50px;">
                        <small class="d-block">${request.user_name}</small>
                    </div>
                    <div class="col-md-7">
                        <h6 class="card-title">${request.title}</h6>
                        <p class="card-text">${request.description}</p>
                        <small class="text-muted">
                            <strong>${dict.mobile_number || 'Mobile'}:</strong> ${request.mobile_number}<br>
                            <strong>${dict.meeting_type || 'Meeting Type'}:</strong> ${request.meeting_type}<br>
                            <strong>${dict.amount || 'Amount'}:</strong> $${request.amount}<br>
                            <strong>${dict.created_at || 'Created'}:</strong> ${new Date(request.created_at).toLocaleDateString()}
                        </small>
                    </div>
                    <div class="col-md-3">
                        <div class="mb-2">
                            <span class="badge ${statusClass}">${request.status}</span>
                        </div>
                        <div class="mb-2">
                            <span class="badge ${paymentClass}">${request.payment_status}</span>
                        </div>
                        ${request.status === 'pending' ? `
                            <button class="btn btn-sm btn-success mb-1" onclick="scheduleRequest(${request.request_id})">
                                ${dict.schedule || 'Schedule'}
                            </button>
                        ` : ''}
                        ${request.status === 'scheduled' ? `
                            <button class="btn btn-sm btn-primary mb-1" onclick="updateRequestStatus(${request.request_id}, 'completed')">
                                ${dict.complete || 'Complete'}
                            </button>
                        ` : ''}
                    </div>
                </div>
            </div>
        `;
        
        container.appendChild(card);
    });
}

// Get CSS class for status
function getStatusClass(status) {
    switch(status) {
        case 'pending': return 'badge-warning';
        case 'scheduled': return 'badge-info';
        case 'completed': return 'badge-success';
        default: return 'badge-secondary';
    }
}

// Get CSS class for payment status
function getPaymentStatusClass(paymentStatus) {
    switch(paymentStatus) {
        case 'pending': return 'badge-warning';
        case 'paid': return 'badge-success';
        case 'failed': return 'badge-danger';
        default: return 'badge-secondary';
    }
}

// Schedule request and create counseling session
function scheduleRequest(requestId) {
    Swal.fire({
        title: dict.confirm || 'Confirm',
        text: `${dict.confirm_schedule_request || 'Are you sure you want to schedule this request and create a counseling session?'}`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: dict.yes || 'Yes',
        cancelButtonText: dict.cancel || 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            fetch('server/api_flutter/requests/schedulerequest.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    request_id: requestId
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire({
                        title: dict.success || 'Success',
                        text: data.message,
                        icon: 'success',
                        confirmButtonText: 'OK'
                    });
                    loadRequests(); // Reload the list
                } else {
                    Swal.fire({
                        title: dict.error || 'Error',
                        text: data.message,
                        icon: 'error',
                        confirmButtonText: 'OK'
                    });
                }
            })
            .catch(error => {
                console.error('Error:', error);
                Swal.fire({
                    title: dict.error || 'Error',
                    text: dict.error_scheduling_request || 'An error occurred while scheduling the request.',
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
            });
        }
    });
}

// Update request status (for completing requests)
function updateRequestStatus(requestId, status) {
    const statusText = status === 'scheduled' ? (dict.schedule || 'schedule') : (dict.complete || 'complete');
    
    Swal.fire({
        title: dict.confirm || 'Confirm',
        text: `${dict.confirm_status_update || 'Are you sure you want to'} ${statusText} ${dict.this_request || 'this request'}?`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: dict.yes || 'Yes',
        cancelButtonText: dict.cancel || 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            fetch('server/api_flutter/requests/updaterequeststatus.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    request_id: requestId,
                    status: status
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire({
                        title: dict.success || 'Success',
                        text: data.message,
                        icon: 'success',
                        confirmButtonText: 'OK'
                    });
                    loadRequests(); // Reload the list
                } else {
                    Swal.fire({
                        title: dict.error || 'Error',
                        text: data.message,
                        icon: 'error',
                        confirmButtonText: 'OK'
                    });
                }
            })
            .catch(error => {
                console.error('Error:', error);
                Swal.fire({
                    title: dict.error || 'Error',
                    text: dict.error_updating_status || 'An error occurred while updating the status.',
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
            });
        }
    });
}

// Load requests when page loads
document.addEventListener('DOMContentLoaded', function() {
    loadRequests();
});
</script>

<?php include 'includes/footer.php'; ?>
