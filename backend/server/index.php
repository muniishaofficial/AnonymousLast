<?php
session_start();

// Check if admin is already logged in
if (isset($_SESSION['admin_id'])) {
	header("Location: admin/");
	exit;
}

// Check if user is logged in
if (isset($_SESSION['user_id']) && !isset($_SESSION['admin_id'])) {
	header("Location: ../dashboard.php");
	exit;
}

// Redirect to unified login page
header("Location: ../login.php");
exit;
?>
<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
	<title>Anony - Admin Login</title>

	<!-- Favicon -->
	<link rel="shortcut icon" type="image/x-icon" href="admin/assets/img/B.jpg">

	<!-- Bootstrap CSS -->
	<link rel="stylesheet" href="admin/assets/css/bootstrap.min.css">

	<!-- Fontawesome CSS -->
	<link rel="stylesheet" href="admin/assets/css/font-awesome.min.css">

	<!-- Main CSS -->
	<link rel="stylesheet" href="admin/assets/css/style.css">

	<!-- SweetAlert2 CSS -->
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

	<!-- SweetAlert2 JS -->
	<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>

	<!-- Main Wrapper -->
	<div class="main-wrapper login-body">
		<div class="login-wrapper">
			<div class="container">
				<div class="loginbox">
					<div class="login-left">
						<img class="img-fluid" src="admin/assets/img/footerlogo.png" alt="Logo">
					</div>
					<div class="login-right">
						<div class="login-right-wrap">
							<h1>Admin Login</h1>
							<p class="account-subtitle">Access to Admin Dashboard</p>

							<!-- Form -->
							<form id="loginForm">
								<div class="form-group">
									<input class="form-control" type="text" name="username" placeholder="Admin Username"
										required>
								</div>
								<div class="form-group">
									<input class="form-control" type="password" name="password" placeholder="Password"
										required>
								</div>
								<div class="form-group">
									<button class="btn btn-primary btn-block" type="submit">Login</button>
								</div>
							</form>
							<div class="text-center">
								<a href="../index.php">Back to Main Site</a>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- /Main Wrapper -->

	<!-- jQuery -->
	<script src="admin/assets/js/jquery-3.2.1.min.js"></script>

	<!-- Bootstrap Core JS -->
	<script src="admin/assets/js/popper.min.js"></script>
	<script src="admin/assets/js/bootstrap.min.js"></script>

	<!-- Custom JS -->
	<script src="admin/assets/js/script.js"></script>

	<script>
		// Check if user is logged in
		const isUserLoggedIn = <?php echo json_encode($isUserLoggedIn); ?>;

		if (isUserLoggedIn) {
			Swal.fire({
				icon: 'warning',
				title: 'Already Logged In',
				text: 'You are currently logged in as a user. Please logout first to access admin panel.',
				confirmButtonText: 'Go Back',
				allowOutsideClick: false
			}).then((result) => {
				window.location.href = '../dashboard.php';
			});
		}

		document.getElementById('loginForm').addEventListener('submit', function (event) {
			event.preventDefault();

			const formData = new FormData(this);

			fetch('api/login.php', {
				method: 'POST',
				body: formData
			})
				.then(response => response.json())
				.then(result => {
					if (result.success) {
						// Store admin session
						sessionStorage.setItem('admin_id', result.admin_id);
						sessionStorage.setItem('username', result.username);

						// Redirect to admin dashboard
						window.location.href = 'admin/';
					} else {
						// Show error message using SweetAlert
						Swal.fire({
							icon: 'error',
							title: 'Error',
							text: result.error || 'Invalid admin credentials'
						});
					}
				})
				.catch(error => {
					console.error('Error during login:', error);
					Swal.fire({
						icon: 'error',
						title: 'Error',
						text: 'An error occurred. Please try again.'
					});
				});
		});
	</script>

</body>

</html>