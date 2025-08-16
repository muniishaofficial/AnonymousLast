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
$category = $_SESSION['category'] ?? null;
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
                        <li class="breadcrumb-item active" aria-current="page"><?= $dict['moderator_profile'] ?? 'Moderator Profile' ?></li>
                    </ol>
                </nav>
                <h2 class="breadcrumb-title"><?= $dict['moderator_profile'] ?? 'Moderator Profile' ?></h2>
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
                                    <h5 class="mb-0"><?= $dict['moderator'] ?? 'Moderator' ?></h5>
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
                                <li class="active">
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
                        <h4 class="card-title"><?= $dict['moderator_profile'] ?? 'Moderator Profile' ?></h4>
                    </div>
                    <div class="card-body">
                        <div id="profile-content">
                            <!-- Profile content will be loaded here -->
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

<!-- Profile Form Section -->
<div id="profile-form-section" style="display: none;">
    <div class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-7 col-lg-8">
                    <div class="card">
                        <div class="card-body">
                            <form id="profileForm">
                                <div class="info-widget">
                                    <h4 class="card-title" id="profileFormTitle"><?= $dict['create_profile'] ?? 'Create Profile' ?></h4>
                                    <div class="row">
                                        <!-- Education Level -->
                                        <div class="col-md-12 col-sm-12">
                                            <div class="form-group card-label">
                                                <label><?= $dict['education_level'] ?? 'Education Level' ?> *</label>
                                                <select class="form-control" id="education_level" name="education_level" required>
                                                    <option value=""><?= $dict['select_education'] ?? 'Select Education Level' ?></option>
                                                    <option value="High School"><?= $dict['high_school'] ?? 'High School' ?></option>
                                                    <option value="Associate's Degree"><?= $dict['associates_degree'] ?? 'Associate\'s Degree' ?></option>
                                                    <option value="Bachelor's Degree"><?= $dict['bachelors_degree'] ?? 'Bachelor\'s Degree' ?></option>
                                                    <option value="Master's Degree"><?= $dict['masters_degree'] ?? 'Master\'s Degree' ?></option>
                                                    <option value="Doctorate"><?= $dict['doctorate'] ?? 'Doctorate' ?></option>
                                                    <option value="Professional Certification"><?= $dict['professional_certification'] ?? 'Professional Certification' ?></option>
                                                </select>
                                            </div>
                                        </div>

                                        <!-- Bio -->
                                        <div class="col-md-12 col-sm-12">
                                            <div class="form-group card-label">
                                                <label><?= $dict['bio'] ?? 'Bio' ?> *</label>
                                                <textarea class="form-control" id="bio" name="bio" rows="4" placeholder="<?= $dict['bio_placeholder'] ?? 'Tell us about your background, experience, and expertise...' ?>" required></textarea>
                                            </div>
                                        </div>

                                        <!-- Session Price -->
                                        <div class="col-md-12 col-sm-12">
                                            <div class="form-group card-label">
                                                <label><?= $dict['session_price'] ?? 'Session Price ($)' ?> *</label>
                                                <input type="number" class="form-control" id="price" name="price" min="0" step="0.01" placeholder="0.00" required>
                                                <small class="form-text text-muted"><?= $dict['price_help'] ?? 'Set your hourly rate for counseling sessions' ?></small>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="submit-section">
                                    <button type="submit" class="btn btn-primary submit-btn"><?= $dict['save'] ?? 'Save Profile' ?></button>
                                    <button type="button" class="btn btn-secondary" onclick="cancelProfileForm()"><?= $dict['cancel'] ?? 'Cancel' ?></button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

<script>
let currentProfile = null;

function loadModeratorProfile() {
    fetch(`server/api_flutter/moderator/getprofile.php?moderator_id=<?php echo $user_id; ?>`)
        .then(response => response.json())
        .then(data => {
            const profileContent = document.getElementById('profile-content');
            
            if (data.success) {
                if (data.data) {
                    // Profile exists - show profile info
                    currentProfile = data.data;
                    displayProfile(data.data);
                } else {
                    // No profile - show create profile option
                    displayNoProfile();
                }
            } else {
                profileContent.innerHTML = `
                    <div class="alert alert-danger">
                        ${data.message}
                    </div>
                `;
            }
        })
        .catch(error => {
            console.error('Error loading profile:', error);
            document.getElementById('profile-content').innerHTML = `
                <div class="alert alert-danger">
                    Failed to load profile. Please try again.
                </div>
            `;
        });
}

function displayProfile(profile) {
    const profileContent = document.getElementById('profile-content');
    profileContent.innerHTML = `
        <div class="row">
            <div class="col-md-12">
                <div class="profile-info">
                    <div class="row">
                        <div class="col-md-6">
                            <h5><i class="fas fa-graduation-cap"></i> <?= $dict['education_level'] ?? 'Education Level' ?></h5>
                            <p class="text-muted">${profile.education_level}</p>
                        </div>
                        <div class="col-md-6">
                            <h5><i class="fas fa-dollar-sign"></i> <?= $dict['session_price'] ?? 'Session Price' ?></h5>
                            <p class="text-muted">$${parseFloat(profile.price).toFixed(2)} <?= $dict['per_hour'] ?? 'per hour' ?></p>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-md-12">
                            <h5><i class="fas fa-user"></i> <?= $dict['bio'] ?? 'Bio' ?></h5>
                            <p class="text-muted">${profile.bio}</p>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-md-6">
                            <h5><i class="fas fa-calendar"></i> <?= $dict['created'] ?? 'Created' ?></h5>
                            <p class="text-muted">${new Date(profile.created_at).toLocaleDateString()}</p>
                        </div>
                        <div class="col-md-6">
                            <h5><i class="fas fa-edit"></i> <?= $dict['last_updated'] ?? 'Last Updated' ?></h5>
                            <p class="text-muted">${new Date(profile.updated_at).toLocaleDateString()}</p>
                        </div>
                    </div>
                </div>
                <div class="mt-4">
                    <button class="btn btn-primary" onclick="editProfile()">
                        <i class="fas fa-edit"></i> <?= $dict['edit_profile'] ?? 'Edit Profile' ?>
                    </button>
                </div>
            </div>
        </div>
    `;
}

function displayNoProfile() {
    const profileContent = document.getElementById('profile-content');
    profileContent.innerHTML = `
        <div class="text-center">
            <div class="mb-4">
                <i class="fas fa-user-md fa-4x text-muted"></i>
            </div>
            <h4><?= $dict['no_profile_found'] ?? 'No Profile Found' ?></h4>
            <p class="text-muted mb-4"><?= $dict['create_profile_message'] ?? 'You don\'t have a profile yet. Create one to showcase your expertise and set your counseling rates.' ?></p>
            <button class="btn btn-primary btn-lg" onclick="createProfile()">
                <i class="fas fa-plus"></i> <?= $dict['create_profile'] ?? 'Create Profile' ?>
            </button>
        </div>
    `;
}

function createProfile() {
    // Reset form
    document.getElementById('profileForm').reset();
    document.getElementById('profileFormTitle').textContent = '<?= $dict['create_profile'] ?? 'Create Profile' ?>';
    
    // Hide profile content and show form
    document.querySelector('.content').style.display = 'none';
    document.getElementById('profile-form-section').style.display = 'block';
}

function editProfile() {
    if (currentProfile) {
        // Populate form with current data
        document.getElementById('education_level').value = currentProfile.education_level;
        document.getElementById('bio').value = currentProfile.bio;
        document.getElementById('price').value = currentProfile.price;
        document.getElementById('profileFormTitle').textContent = '<?= $dict['edit_profile'] ?? 'Edit Profile' ?>';
        
        // Hide profile content and show form
        document.querySelector('.content').style.display = 'none';
        document.getElementById('profile-form-section').style.display = 'block';
    }
}

function cancelProfileForm() {
    // Hide form and show profile content
    document.getElementById('profile-form-section').style.display = 'none';
    document.querySelector('.content').style.display = 'block';
}

// Handle form submission
document.getElementById('profileForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData();
    formData.append('moderator_id', '<?php echo $user_id; ?>');
    formData.append('education_level', document.getElementById('education_level').value);
    formData.append('bio', document.getElementById('bio').value);
    formData.append('price', document.getElementById('price').value);
    
    fetch('server/api_flutter/moderator/createprofile.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Hide form and show profile content
            document.getElementById('profile-form-section').style.display = 'none';
            document.querySelector('.content').style.display = 'block';
            
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: data.message
            }).then(() => {
                loadModeratorProfile(); // Reload profile
            });
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: data.message
            });
        }
    })
    .catch(error => {
        console.error('Error saving profile:', error);
        Swal.fire({
            icon: 'error',
            title: 'Error!',
            text: 'Failed to save profile. Please try again.'
        });
    });
});

// Load profile when page loads
document.addEventListener('DOMContentLoaded', function() {
    loadModeratorProfile();
});

// Confirm logout
function confirmLogout(event) {
    event.preventDefault();
    Swal.fire({
        title: '<?= $dict['logout'] ?? 'Logout' ?>',
        text: '<?= $dict['logout_confirm'] ?? 'Are you sure you want to logout?' ?>',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: '<?= $dict['yes_logout'] ?? 'Yes, logout' ?>',
        cancelButtonText: '<?= $dict['cancel'] ?? 'Cancel' ?>'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = 'logout.php';
        }
    });
}
</script>
