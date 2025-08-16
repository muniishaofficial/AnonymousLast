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

// Get moderator ID from URL
$moderator_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$moderator_id) {
    header("Location: user_requests.php");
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
                        <li class="breadcrumb-item"><a href="user_requests.php"><?= $dict['request_counseling'] ?? 'Request Counseling' ?></a></li>
                        <li class="breadcrumb-item active" aria-current="page">
                            <?= $dict['moderator_details'] ?? 'Moderator Details' ?>
                        </li>
                    </ol>
                </nav>
                <h2 class="breadcrumb-title">
                    <?= $dict['moderator_details'] ?? 'Moderator Details' ?>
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
                <div class="row">
                    <!-- Moderator Information -->
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title"><?= $dict['moderator_info'] ?? 'Moderator Information' ?></h4>
                            </div>
                            <div class="card-body">
                                <div id="moderator-info">
                                    <!-- Moderator info will be loaded here -->
                                    <div class="text-center">
                                        <div class="spinner-border" role="status">
                                            <span class="sr-only">Loading...</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Request Form -->
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title"><?= $dict['request_counseling'] ?? 'Request Counseling' ?></h4>
                            </div>
                            <div class="card-body">
                                <form id="requestForm">
                                    <div class="form-group">
                                        <label for="requestTitle"><?= $dict['title'] ?? 'Title' ?> *</label>
                                        <input type="text" class="form-control" id="requestTitle" name="title" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="requestDescription"><?= $dict['description'] ?? 'Description' ?> *</label>
                                        <textarea class="form-control" id="requestDescription" name="description" rows="4" required></textarea>
                                    </div>
                                    <div class="form-group">
                                        <label for="meetingType"><?= $dict['meeting_type'] ?? 'Meeting Type' ?> *</label>
                                        <select class="form-control" id="meetingType" name="meeting_type" required>
                                            <option value="online"><?= $dict['online'] ?? 'Online' ?></option>
                                            <option value="offline"><?= $dict['offline'] ?? 'Offline' ?></option>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label for="mobileNumber"><?= $dict['mobile_number'] ?? 'Mobile Number' ?> *</label>
                                        <input type="text" class="form-control" id="mobileNumber" name="mobile_number" placeholder="e.g., 612995362 or 0612995362" required>
                                        <small class="form-text text-muted">Enter your mobile number for WaafiPay payment. Supports formats: 612995362, 0612995362, or 252612995362</small>
                                    </div>
                                    <div class="form-group">
                                        <label><?= $dict['session_price'] ?? 'Session Price' ?></label>
                                        <div class="price-display" id="sessionPrice">-</div>
                                    </div>
                                    <input type="hidden" id="moderatorId" name="moderator_id" value="<?php echo $moderator_id; ?>">
                                    <button type="submit" class="btn btn-primary btn-block">
                                        <?= $dict['submit_request'] ?? 'Submit Request' ?>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Pass PHP dictionary to JavaScript
const dict = <?php echo json_encode($dict); ?>;
let moderator = null;

// Load moderator details
function loadModeratorDetails() {
    const moderatorId = <?php echo $moderator_id; ?>;
    
    fetch('server/api_flutter/moderator/getallmoderators.php')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                moderator = data.data.find(m => m.user_id == moderatorId);
                if (moderator) {
                    displayModeratorInfo();
                } else {
                    Swal.fire({
                        title: 'Error',
                        text: 'Moderator not found',
                        icon: 'error',
                        confirmButtonText: 'OK'
                    }).then(() => {
                        window.location.href = 'user_requests.php';
                    });
                }
            } else {
                console.error('Error loading moderators:', data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
        });
}

// Display moderator information
function displayModeratorInfo() {
    const infoDiv = document.getElementById('moderator-info');
    const hasProfile = moderator.education_level && moderator.bio && moderator.price;
    
    infoDiv.innerHTML = `
        <div class="text-center mb-3">
            <img src="assets/img/avatars/${moderator.avatar}.png" alt="Moderator" class="rounded-circle" style="width: 80px; height: 80px;">
            <h5>${moderator.username}</h5>
        </div>
        <div class="moderator-details">
            <p><strong>${dict.trust_score || 'Trust Score'}:</strong> ${moderator.trust_score}</p>
            <p><strong>${dict.category || 'Category'}:</strong> ${moderator.category || 'Not specified'}</p>
            ${hasProfile ? `
                <p><strong>${dict.education_level || 'Education'}:</strong> ${moderator.education_level}</p>
                <p><strong>${dict.bio || 'Bio'}:</strong> ${moderator.bio}</p>
                <p><strong>${dict.session_price || 'Price'}:</strong> $${moderator.price}</p>
            ` : '<p class="text-muted">No profile available</p>'}
        </div>
        <div class="mt-3">
            <h6>${dict.availability || 'Availability'}:</h6>
            ${moderator.schedules && moderator.schedules.length > 0 ? 
                moderator.schedules.map(schedule => 
                    `<small class="d-block">${schedule.day_of_week}: ${schedule.start_time} - ${schedule.end_time}</small>`
                ).join('') : 
                '<small class="text-muted">No schedule available</small>'
            }
        </div>
    `;

    // Set session price
    document.getElementById('sessionPrice').textContent = hasProfile ? `$${moderator.price}` : 'Not set';
}

// Handle form submission
document.getElementById('requestForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    // Show loading state
    const submitButton = document.querySelector('#requestForm button[type="submit"]');
    const originalText = submitButton.innerHTML;
    submitButton.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing Payment...';
    submitButton.disabled = true;
    
    const formData = {
        moderator_id: document.getElementById('moderatorId').value,
        user_id: <?php echo $user_id; ?>,
        title: document.getElementById('requestTitle').value,
        description: document.getElementById('requestDescription').value,
        meeting_type: document.getElementById('meetingType').value,
        mobile_number: document.getElementById('mobileNumber').value
    };

    fetch('server/api_flutter/requests/processpayment.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify(formData)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Show payment success information
            Swal.fire({
                title: dict.payment_successful || 'Payment Successful!',
                html: `
                    <p><strong>${dict.amount_paid || 'Amount Paid'}:</strong> $${data.data.amount}</p>
                    <p><strong>${dict.payment_reference || 'Payment Reference'}:</strong> ${data.data.payment_reference}</p>
                    <p><strong>${dict.request_id || 'Request ID'}:</strong> ${data.data.request_id}</p>
                    <p>${dict.payment_processed || 'Your counseling request has been created and payment processed successfully!'}</p>
                `,
                icon: 'success',
                confirmButtonText: 'OK'
            }).then(() => {
                // Redirect back to requests page
                window.location.href = 'user_requests.php';
            });
        } else {
            // Check if it's a payment error and show appropriate message
            let errorTitle = dict.error || 'Error';
            let errorMessage = data.message;
            
            // Map common payment errors to localized messages
            if (data.message.includes('Insufficient balance')) {
                errorMessage = dict.insufficient_balance || 'Insufficient balance';
            } else if (data.message.includes('Payment cancelled')) {
                errorMessage = dict.payment_cancelled || 'Payment cancelled by user';
            } else if (data.message.includes('Payment timeout')) {
                errorMessage = dict.payment_timeout || 'Payment timeout';
            } else if (data.message.includes('Payment rejected')) {
                errorMessage = dict.payment_rejected || 'Payment rejected by user';
            } else if (data.message.includes('Incorrect PIN')) {
                errorMessage = dict.incorrect_pin || 'Incorrect PIN entered';
            } else if (data.message.includes('Transaction limit exceeded')) {
                errorMessage = dict.transaction_limit_exceeded || 'Transaction limit exceeded';
            } else if (data.message.includes('Account not found')) {
                errorMessage = dict.account_not_found || 'Account not found';
            } else if (data.message.includes('Account inactive')) {
                errorMessage = dict.account_inactive || 'Account inactive';
            } else if (data.message.includes('Account blocked')) {
                errorMessage = dict.account_blocked || 'Account blocked';
            } else if (data.message.includes('Network error')) {
                errorMessage = dict.network_error || 'Network error';
            } else if (data.message.includes('Service temporarily unavailable')) {
                errorMessage = dict.service_unavailable || 'Service temporarily unavailable';
            }
            
            Swal.fire({
                title: errorTitle,
                text: errorMessage,
                icon: 'error',
                confirmButtonText: 'OK'
            });
        }
    })
    .catch(error => {
        console.error('Error:', error);
        Swal.fire({
            title: 'Error',
            text: 'An error occurred while processing the payment.',
            icon: 'error',
            confirmButtonText: 'OK'
        });
    })
    .finally(() => {
        // Reset button state
        submitButton.innerHTML = originalText;
        submitButton.disabled = false;
    });
});

// Load moderator details when page loads
document.addEventListener('DOMContentLoaded', function() {
    loadModeratorDetails();
});
</script>

<?php include 'includes/footer.php'; ?>
