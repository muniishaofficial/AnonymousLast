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
                        <li class="breadcrumb-item active" aria-current="page"><?= $dict['moderator_schedule'] ?? 'Moderator Schedule' ?></li>
                    </ol>
                </nav>
                <h2 class="breadcrumb-title"><?= $dict['moderator_schedule'] ?? 'Moderator Schedule' ?></h2>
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
                                <li>
                                    <a href="moderator_profile.php">
                                        <i class="fas fa-user-md"></i>
                                        <span><?= $dict['moderator_profile'] ?? 'Moderator Profile' ?></span>
                                    </a>
                                </li>
                                <li class="active">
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
                        <h4 class="card-title"><?= $dict['moderator_schedule'] ?? 'Moderator Schedule' ?></h4>
                        <div class="card-tools">
                            <button class="btn btn-sm btn-primary" onclick="showAddScheduleForm()">
                                <i class="fas fa-plus"></i> <?= $dict['add_schedule'] ?? 'Add Schedule' ?>
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div id="schedules-content">
                            <!-- Schedules will be loaded here -->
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

<!-- Schedule Form Section -->
<div id="schedule-form-section" style="display: none;">
    <div class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-7 col-lg-8">
                    <div class="card">
                        <div class="card-body">
                            <form id="scheduleForm">
                                <div class="info-widget">
                                    <h4 class="card-title" id="scheduleFormTitle"><?= $dict['add_schedule'] ?? 'Add Schedule' ?></h4>
                                    <div class="row">
                                        <!-- Day of Week -->
                                        <div class="col-md-12 col-sm-12">
                                            <div class="form-group card-label">
                                                <label><?= $dict['day_of_week'] ?? 'Day of Week' ?> *</label>
                                                <select class="form-control" id="day_of_week" name="day_of_week" required>
                                                    <option value=""><?= $dict['select_day'] ?? 'Select Day' ?></option>
                                                    <option value="Monday"><?= $dict['monday'] ?? 'Monday' ?></option>
                                                    <option value="Tuesday"><?= $dict['tuesday'] ?? 'Tuesday' ?></option>
                                                    <option value="Wednesday"><?= $dict['wednesday'] ?? 'Wednesday' ?></option>
                                                    <option value="Thursday"><?= $dict['thursday'] ?? 'Thursday' ?></option>
                                                    <option value="Friday"><?= $dict['friday'] ?? 'Friday' ?></option>
                                                    <option value="Saturday"><?= $dict['saturday'] ?? 'Saturday' ?></option>
                                                    <option value="Sunday"><?= $dict['sunday'] ?? 'Sunday' ?></option>
                                                </select>
                                            </div>
                                        </div>

                                        <!-- Start Time -->
                                        <div class="col-md-6 col-sm-12">
                                            <div class="form-group card-label">
                                                <label><?= $dict['start_time'] ?? 'Start Time' ?> *</label>
                                                <input type="time" class="form-control" id="start_time" name="start_time" required>
                                            </div>
                                        </div>

                                        <!-- End Time -->
                                        <div class="col-md-6 col-sm-12">
                                            <div class="form-group card-label">
                                                <label><?= $dict['end_time'] ?? 'End Time' ?> *</label>
                                                <input type="time" class="form-control" id="end_time" name="end_time" required>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="submit-section">
                                    <button type="submit" class="btn btn-primary submit-btn"><?= $dict['save'] ?? 'Save Schedule' ?></button>
                                    <button type="button" class="btn btn-secondary" onclick="cancelScheduleForm()"><?= $dict['cancel'] ?? 'Cancel' ?></button>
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
let currentSchedules = [];
let editingScheduleId = null;

function loadModeratorSchedules() {
    fetch(`server/api_flutter/moderator/getschedules.php?moderator_id=<?php echo $user_id; ?>`)
        .then(response => response.json())
        .then(data => {
            const schedulesContent = document.getElementById('schedules-content');
            
            if (data.success) {
                currentSchedules = data.data || [];
                displaySchedules(currentSchedules);
            } else {
                schedulesContent.innerHTML = `
                    <div class="alert alert-danger">
                        ${data.message}
                    </div>
                `;
            }
        })
        .catch(error => {
            console.error('Error loading schedules:', error);
            document.getElementById('schedules-content').innerHTML = `
                <div class="alert alert-danger">
                    Failed to load schedules. Please try again.
                </div>
            `;
        });
}

function displaySchedules(schedules) {
    const schedulesContent = document.getElementById('schedules-content');
    
    if (schedules.length === 0) {
        schedulesContent.innerHTML = `
            <div class="text-center">
                <div class="mb-4">
                    <i class="fas fa-calendar-alt fa-4x text-muted"></i>
                </div>
                <h4><?= $dict['no_schedules_found'] ?? 'No Schedules Found' ?></h4>
                <p class="text-muted mb-4"><?= $dict['no_schedules_message'] ?? 'You haven\'t set any availability schedules yet. Add your available times to help users book counseling sessions.' ?></p>
                <button class="btn btn-primary btn-lg" onclick="showAddScheduleForm()">
                    <i class="fas fa-plus"></i> <?= $dict['add_schedule'] ?? 'Add Schedule' ?>
                </button>
            </div>
        `;
        return;
    }
    
    schedulesContent.innerHTML = `
        <div class="row">
            <div class="col-md-12">
                <div class="schedules-list">
                    ${schedules.map(schedule => `
                        <div class="schedule-item card mb-3">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="schedule-info">
                                        <h5 class="mb-1">
                                            <i class="fas fa-calendar-day"></i> ${schedule.day_of_week}
                                        </h5>
                                        <p class="mb-0 text-muted">
                                            <i class="fas fa-clock"></i> ${schedule.start_time.substring(0, 5)} - ${schedule.end_time.substring(0, 5)}
                                        </p>
                                    </div>
                                    <div class="schedule-actions">
                                        <button class="btn btn-sm btn-outline-primary mr-2" onclick="editSchedule(${schedule.schedule_id})">
                                            <i class="fas fa-edit"></i> <?= $dict['edit'] ?? 'Edit' ?>
                                        </button>
                                        <button class="btn btn-sm btn-outline-danger" onclick="deleteSchedule(${schedule.schedule_id})">
                                            <i class="fas fa-trash"></i> <?= $dict['delete'] ?? 'Delete' ?>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `).join('')}
                </div>
            </div>
        </div>
    `;
}

function showAddScheduleForm() {
    // Reset form
    document.getElementById('scheduleForm').reset();
    document.getElementById('scheduleFormTitle').textContent = '<?= $dict['add_schedule'] ?? 'Add Schedule' ?>';
    editingScheduleId = null;
    
    // Hide schedules content and show form
    document.querySelector('.content').style.display = 'none';
    document.getElementById('schedule-form-section').style.display = 'block';
}

function editSchedule(scheduleId) {
    const schedule = currentSchedules.find(s => s.schedule_id == scheduleId);
    if (schedule) {
        // Populate form with current data
        document.getElementById('day_of_week').value = schedule.day_of_week;
        document.getElementById('start_time').value = schedule.start_time.substring(0, 5);
        document.getElementById('end_time').value = schedule.end_time.substring(0, 5);
        document.getElementById('scheduleFormTitle').textContent = '<?= $dict['edit_schedule'] ?? 'Edit Schedule' ?>';
        editingScheduleId = scheduleId;
        
        // Hide schedules content and show form
        document.querySelector('.content').style.display = 'none';
        document.getElementById('schedule-form-section').style.display = 'block';
    }
}

function cancelScheduleForm() {
    // Hide form and show schedules content
    document.getElementById('schedule-form-section').style.display = 'none';
    document.querySelector('.content').style.display = 'block';
}

function deleteSchedule(scheduleId) {
    Swal.fire({
        title: '<?= $dict['confirm_delete'] ?? 'Confirm Delete' ?>',
        text: '<?= $dict['delete_schedule_confirm'] ?? 'Are you sure you want to delete this schedule?' ?>',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: '<?= $dict['yes_delete'] ?? 'Yes, delete' ?>',
        cancelButtonText: '<?= $dict['cancel'] ?? 'Cancel' ?>'
    }).then((result) => {
        if (result.isConfirmed) {
            const formData = new FormData();
            formData.append('moderator_id', '<?php echo $user_id; ?>');
            formData.append('schedule_id', scheduleId);
            
            fetch('server/api_flutter/moderator/deleteschedule.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: data.message
                    }).then(() => {
                        loadModeratorSchedules(); // Reload schedules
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
                console.error('Error deleting schedule:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'Failed to delete schedule. Please try again.'
                });
            });
        }
    });
}

// Handle form submission
document.getElementById('scheduleForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData();
    formData.append('moderator_id', '<?php echo $user_id; ?>');
    formData.append('day_of_week', document.getElementById('day_of_week').value);
    formData.append('start_time', document.getElementById('start_time').value + ':00');
    formData.append('end_time', document.getElementById('end_time').value + ':00');
    
    if (editingScheduleId) {
        formData.append('schedule_id', editingScheduleId);
    }
    
    fetch('server/api_flutter/moderator/createschedule.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Hide form and show schedules content
            document.getElementById('schedule-form-section').style.display = 'none';
            document.querySelector('.content').style.display = 'block';
            
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: data.message
            }).then(() => {
                loadModeratorSchedules(); // Reload schedules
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
        console.error('Error saving schedule:', error);
        Swal.fire({
            icon: 'error',
            title: 'Error!',
            text: 'Failed to save schedule. Please try again.'
        });
    });
});

// Load schedules when page loads
document.addEventListener('DOMContentLoaded', function() {
    loadModeratorSchedules();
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
