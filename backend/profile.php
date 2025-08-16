<?php
session_start();
$lang = $_SESSION['lang'] ?? 'en';
$dict = include __DIR__ . "/lang_{$lang}.php";

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Redirect admin to admin dashboard
if (isset($_SESSION['admin_id']) && $_SESSION['is_admin']) {
    header("Location: server/admin/");
    exit;
}

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];
$avatar = $_SESSION['avatar'];
$trust_score = $_SESSION['trust_score'];
$is_moderator = $_SESSION['is_moderator'];
$category = $_SESSION['category'] ?? null;

// Handle form submission - will be handled by JavaScript
$update_success = '';
$update_error = '';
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
                        <li class="breadcrumb-item active" aria-current="page"><?= $dict['profile'] ?></li>
                    </ol>
                </nav>
                <h2 class="breadcrumb-title"><?= $dict['profile'] ?></h2>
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
                                    <?php if ($is_moderator && $category): ?>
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
                                    <li class="active">
                                        <a href="profile.php">
                                            <i class="fas fa-user"></i>
                                            <span><?= $dict['profile'] ?></span>
                                        </a>
                                    </li>
                                <?php endif; ?>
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
                        <h4 class="card-title"><?= $dict['update_profile'] ?? 'Update Profile' ?></h4>
                    </div>
                    <div class="card-body">
                        <form id="profile-form">
                            <!-- Avatar Selection -->
                            <div class="form-group">
                                <label><?= $dict['choose_avatar'] ?? 'Choose Avatar' ?></label>
                                <div class="avatar-selection">
                                    <?php for ($i = 1; $i <= 10; $i++): ?>
                                        <div class="avatar-option">
                                            <input type="radio" name="avatar" value="<?php echo $i; ?>"
                                                   id="avatar<?php echo $i; ?>" <?php echo $avatar == $i ? 'checked' : ''; ?>>
                                            <label for="avatar<?php echo $i; ?>">
                                                <img src="assets/img/avatars/<?php echo $i; ?>.png"
                                                     alt="Avatar <?php echo $i; ?>">
                                            </label>
                                        </div>
                                    <?php endfor; ?>
                                </div>
                            </div>

                            <!-- Username -->
                            <div class="form-group">
                                <label><?= $dict['username'] ?></label>
                                <input type="text" class="form-control" name="username" id="username"
                                       value="<?php echo htmlspecialchars($username); ?>" required>
                                <small class="form-text text-muted">Username must be 3-20 characters, letters, numbers, and underscores only</small>
                            </div>

                            <!-- Password -->
                            <div class="form-group">
                                <label><?= $dict['new_password'] ?? 'New Password (Optional)' ?></label>
                                <input type="password" class="form-control" name="password" id="password"
                                       placeholder="<?= $dict['enter_new_password'] ?? 'Enter new password' ?>">
                                <small class="form-text text-muted">Leave blank to keep current password. Must be at least 8 characters with uppercase, lowercase, number, and special character.</small>
                            </div>

                            <!-- Confirm Password -->
                            <div class="form-group">
                                <label><?= $dict['confirm_password'] ?></label>
                                <input type="password" class="form-control" name="confirm_password" id="confirm_password"
                                       placeholder="<?= $dict['confirm_your_password'] ?>">
                            </div>

                            <!-- Submit Button -->
                            <div class="form-group">
                                <button type="submit" class="btn btn-primary btn-block">
                                    <i class="fas fa-save"></i> <?= $dict['update_profile'] ?? 'Update Profile' ?>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.avatar-selection {
    display: flex;
    flex-wrap: wrap;
    gap: 15px;
    margin-top: 10px;
}

.avatar-option {
    position: relative;
}

.avatar-option input[type="radio"] {
    display: none;
}

.avatar-option label {
    display: block;
    cursor: pointer;
    border: 3px solid transparent;
    border-radius: 50%;
    transition: all 0.3s ease;
    padding: 2px;
}

.avatar-option input[type="radio"]:checked + label {
    border-color: #6f42c1;
    box-shadow: 0 0 15px rgba(111, 66, 193, 0.3);
}

.avatar-option img {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    object-fit: cover;
}

.form-group {
    margin-bottom: 1.5rem;
}

.form-control {
    border-radius: 8px;
    border: 2px solid #e9ecef;
    padding: 12px 15px;
    transition: border-color 0.3s ease;
}

.form-control:focus {
    border-color: #6f42c1;
    box-shadow: 0 0 0 0.2rem rgba(111, 66, 193, 0.25);
}

.btn-primary {
    background: linear-gradient(135deg, #6f42c1 0%, #e83e8c 100%);
    border: none;
    border-radius: 8px;
    padding: 12px 30px;
    font-weight: bold;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(111, 66, 193, 0.4);
}

.alert {
    border-radius: 8px;
    border: none;
    padding: 15px 20px;
    margin-bottom: 20px;
}

.alert-success {
    background: #d4edda;
    color: #155724;
}

.alert-danger {
    background: #f8d7da;
    color: #721c24;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('profile-form');
    const password = document.getElementById('password');
    const confirmPassword = document.getElementById('confirm_password');
    const username = document.getElementById('username');

    // Username validation
    username.addEventListener('input', function() {
        const value = this.value;
        const isValid = /^[a-zA-Z0-9_]{3,20}$/.test(value) && /[a-zA-Z]/.test(value);
        
        if (value.length > 0) {
            if (isValid) {
                this.classList.remove('is-invalid');
                this.classList.add('is-valid');
            } else {
                this.classList.remove('is-valid');
                this.classList.add('is-invalid');
            }
        } else {
            this.classList.remove('is-valid', 'is-invalid');
        }
    });

    // Password validation
    password.addEventListener('input', function() {
        const value = this.value;
        if (value.length > 0) {
            const hasUpperCase = /[A-Z]/.test(value);
            const hasLowerCase = /[a-z]/.test(value);
            const hasNumbers = /\d/.test(value);
            const hasSpecialChar = /[!@#$%^&*(),.?":{}|<>]/.test(value);
            const isLongEnough = value.length >= 8;
            
            const isValid = hasUpperCase && hasLowerCase && hasNumbers && hasSpecialChar && isLongEnough;
            
            if (isValid) {
                this.classList.remove('is-invalid');
                this.classList.add('is-valid');
            } else {
                this.classList.remove('is-valid');
                this.classList.add('is-invalid');
            }
        } else {
            this.classList.remove('is-valid', 'is-invalid');
        }
    });

    // Confirm password validation
    confirmPassword.addEventListener('input', function() {
        const passwordValue = password.value;
        const confirmValue = this.value;
        
        if (confirmValue.length > 0) {
            if (passwordValue === confirmValue) {
                this.classList.remove('is-invalid');
                this.classList.add('is-valid');
            } else {
                this.classList.remove('is-valid');
                this.classList.add('is-invalid');
            }
        } else {
            this.classList.remove('is-valid', 'is-invalid');
        }
    });

    // Form submission
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Validate passwords match
        if (password.value && password.value !== confirmPassword.value) {
            Swal.fire('Error', 'Passwords do not match', 'error');
            return;
        }
        
        // Validate password strength if provided
        if (password.value) {
            const hasUpperCase = /[A-Z]/.test(password.value);
            const hasLowerCase = /[a-z]/.test(password.value);
            const hasNumbers = /\d/.test(password.value);
            const hasSpecialChar = /[!@#$%^&*(),.?":{}|<>]/.test(password.value);
            const isLongEnough = password.value.length >= 8;
            
            if (!hasUpperCase || !hasLowerCase || !hasNumbers || !hasSpecialChar || !isLongEnough) {
                Swal.fire('Error', 'Password does not meet requirements', 'error');
                return;
            }
        }
        
        // Prepare form data
        const formData = new FormData();
        formData.append('user_id', '<?php echo $user_id; ?>');
        formData.append('username', username.value.trim());
        formData.append('avatar', document.querySelector('input[name="avatar"]:checked').value);
        
        if (password.value) {
            formData.append('password', password.value);
        }
        
        // Show loading state
        const submitBtn = form.querySelector('button[type="submit"]');
        const originalText = submitBtn.innerHTML;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Updating...';
        submitBtn.disabled = true;
        
        // Make API call
        fetch('server/api_flutter/user/update_profile.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                Swal.fire({
                    icon: 'success',
                    title: 'Success!',
                    text: 'Profile updated successfully!'
                }).then(() => {
                    // Reload page to reflect changes
                    window.location.reload();
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: data.message || 'Failed to update profile'
                });
            }
        })
        .catch(error => {
            console.error('Error updating profile:', error);
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: 'Failed to update profile. Please try again.'
            });
        })
        .finally(() => {
            // Reset button state
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
        });
    });
});

// Confirm logout
function confirmLogout(event) {
    event.preventDefault();
    Swal.fire({
        title: 'Logout',
        text: 'Are you sure you want to logout?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Yes, logout',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = 'logout.php';
        }
    });
}
</script>

<?php include 'includes/footer.php'; ?>
