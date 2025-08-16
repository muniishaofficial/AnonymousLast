<?php
session_start(); // Start the session

// Check if the user is logged in and is an admin
if (!isset($_SESSION['admin_id']) || !$_SESSION['is_admin']) {
    header("Location: ../index.php?error=not_authorized");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<!-- Mirrored from dreamguys.co.in/demo/doccure/admin/index.html by HTTrack Website Copier/3.x [XR&CO'2014], Sat, 30 Nov 2019 04:12:20 GMT -->

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
    <title>Anynomous App</title>

    <!-- Favicon -->
    <link rel="shortcut icon" type="image/x-icon" href="assets/img/B.jpg">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">

    <!-- Fontawesome CSS -->
    <link rel="stylesheet" href="assets/css/font-awesome.min.css">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0/dist/css/select2.min.css" rel="stylesheet" />

    <!-- Feathericon CSS -->
    <link rel="stylesheet" href="assets/css/feathericon.min.css">

    <link rel="stylesheet" href="assets/plugins/morris/morris.css">

    <!-- Main CSS -->
    <link rel="stylesheet" href="assets/css/style.css">

    <!--[if lt IE 9]>
            <script src="assets/js/html5shiv.min.js"></script>
            <script src="assets/js/respond.min.js"></script>
        <![endif]-->
</head>

<body>

    <!-- Main Wrapper -->
    <div class="main-wrapper">

        <!-- Header -->
        <div class="header">

            <!-- Logo -->
            <div class="header-left">
                <a href="index.php" class="logo">
                    <img src="assets/img/footerlogo.png" alt="Logo">
                </a>
                <a href="index.php" class="logo logo-small">
                    <img src="assets/img/B.jpg" alt="Logo" width="30" height="30">
                </a>
            </div>
            <!-- /Logo -->

            <a href="javascript:void(0);" id="toggle_btn">
                <i class="fe fe-text-align-left"></i>
            </a>
            <!-- Mobile Menu Toggle -->
            <a class="mobile_btn" id="mobile_btn">
                <i class="fa fa-bars"></i>
            </a>
            <!-- /Mobile Menu Toggle -->
            <!-- Header Right Menu -->
            <ul class="nav user-menu">

                <!-- Notifications -->
                <!-- /Notifications -->

                <!-- User Menu -->
                <li class="nav-item dropdown has-arrow">
                    <a href="#" class="dropdown-toggle nav-link" data-toggle="dropdown">
                        <span class="user-img"><img class="rounded-circle" src="assets/img/B.jpg" width="31"
                                alt=""></span>
                    </a>
                    <div class="dropdown-menu">
                        <div class="user-header">
                            <div class="avatar avatar-sm">
                                <img src="assets/img/B.jpg" alt="User Image" class="avatar-img rounded-circle">
                            </div>
                            <div class="user-text">
                                <h6><?php echo htmlspecialchars($_SESSION['username']); ?>
                                </h6>
                                <p class="text-muted mb-0"><?php echo htmlspecialchars($_SESSION['username']); ?>
                                </p>
                            </div>
                        </div>
                        <a class="dropdown-item" href="profile.php">My Profile</a>
                        <a class="dropdown-item" href="javascript:void(0);" onclick="confirmLogout()">Logout</a>
                    </div>
                </li>
                <!-- /User Menu -->

                <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
                <script>
                    function confirmLogout() {
                        Swal.fire({
                            title: 'Are you sure?',
                            text: "You want to logout!",
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonColor: '#d33',
                            cancelButtonColor: '#3085d6',
                            confirmButtonText: 'Yes, logout!',
                            cancelButtonText: 'No, cancel!'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                window.location.href = '../../logout.php'; // Redirect to unified logout page
                            }
                        });
                    }
                </script>

            </ul>
            <!-- /Header Right Menu -->

        </div>
        <!-- /Header -->

        <!-- Sidebar -->
        <div class="sidebar" id="sidebar">
            <div class="sidebar-inner slimscroll">
                <div id="sidebar-menu" class="sidebar-menu">
                    <ul>
                        <!-- Main -->
                        <li class="menu-title">
                            <span>Main</span>
                        </li>
                        <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>">
                            <a href="index.php"><i class="fa fa-home"></i> <span>Dashboard</span></a>
                        </li>

                        <!-- Content Management -->
                        <li class="menu-title">
                            <span>Content Management</span>
                        </li>
                        <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'posts.php' ? 'active' : ''; ?>">
                            <a href="posts.php"><i class="fa fa-comments"></i> <span>Posts</span></a>
                        </li>
                        <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'prompts.php' ? 'active' : ''; ?>">
                            <a href="prompts.php"><i class="fa fa-code"></i> <span>Prompts</span></a>
                        </li>
                        <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'reports.php' ? 'active' : ''; ?>">
                            <a href="reports.php"><i class="fa fa-flag"></i> <span>Post Reports</span></a>
                        </li>

                        <!-- User Management -->
                        <li class="menu-title">
                            <span>User Management</span>
                        </li>
                        <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'users.php' ? 'active' : ''; ?>">
                            <a href="users.php"><i class="fa fa-users"></i> <span>Users</span></a>
                        </li>
                        <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'admins.php' ? 'active' : ''; ?>">
                            <a href="admins.php"><i class="fe fe-user"></i> <span>Admins</span></a>
                        </li>

                        <!-- Monitoring & Support -->
                        <li class="menu-title">
                            <span>Monitoring & Support</span>
                        </li>
                        <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'counseling-sessions.php' ? 'active' : ''; ?>">
                            <a href="counseling-sessions.php">
                                <i class="fas fa-comments"></i>
                                <span>Counseling Sessions</span>
                            </a>
                        </li>
                        <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'counseling-requests.php' ? 'active' : ''; ?>">
                            <a href="counseling-requests.php">
                                <i class="fas fa-handshake"></i>
                                <span>Counseling Requests</span>
                            </a>
                        </li>
                        <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'payments.php' ? 'active' : ''; ?>">
                            <a href="payments.php">
                                <i class="fas fa-credit-card"></i>
                                <span>Payments</span>
                            </a>
                        </li>

                        <!-- <li
                            class="<?php echo basename($_SERVER['PHP_SELF']) == 'emergency-cases.php' ? 'active' : ''; ?>">
                            <a href="emergency-cases.php"><i class="fa fa-exclamation-triangle"></i> <span>Emergency
                                    Cases</span></a>
                        </li> -->
                        <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'reportspage.php' ? 'active' : ''; ?>">
                            <a href="reportspage.php"><i class="fe fe-pie-chart"></i> <span>Reports</span></a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>