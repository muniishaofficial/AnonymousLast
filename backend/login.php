<?php
session_start();

// Redirect if already logged in
if (isset($_SESSION['admin_id']) && $_SESSION['is_admin']) {
    header("Location: server/admin/");
    exit;
} elseif (isset($_SESSION['user_id']) && !isset($_SESSION['admin_id'])) {
    header("Location: dashboard.php");
    exit;
}

$lang = $_SESSION['lang'] ?? 'en';
$dict = include __DIR__ . "/lang_{$lang}.php";
include 'includes/header.php';
?>

<!-- Page Content -->
<div class="content">
	<div class="container-fluid">
		<div class="row">
			<div class="col-md-8 offset-md-2">
				<!-- Login Content -->
				<div class="account-content">
					<div class="row align-items-center justify-content-center">
						<div class="col-md-7 col-lg-6 login-left">
							<img src="assets/img/login-banner.png" class="img-fluid"
								alt="<?= $dict['login_banner_alt'] ?>">
						</div>
						<div class="col-md-12 col-lg-6 login-right">
							<div class="login-header">
								<h3><?= $dict['welcome'] ?> to <span>Anony</span></h3>
								<p class="text-muted"><?= $dict['sign_in'] ?> <?= $dict['join_community'] ?></p>
							</div>
							<form id="login-form">
								<!-- User Type Selection -->
								<div class="form-group">
									<label class="form-label"><?= $dict['login_as'] ?? 'Login as' ?></label>
									<div class="user-type-selection">
										<div class="form-check form-check-inline">
											<input class="form-check-input" type="radio" name="user_type" id="user_type_user" value="user" checked>
											<label class="form-check-label" for="user_type_user">
												<i class="fas fa-user"></i> <?= $dict['user'] ?? 'User' ?>
											</label>
										</div>
										<div class="form-check form-check-inline">
											<input class="form-check-input" type="radio" name="user_type" id="user_type_admin" value="admin">
											<label class="form-check-label" for="user_type_admin">
												<i class="fas fa-user-shield"></i> <?= $dict['admin'] ?? 'Admin' ?>
											</label>
										</div>
									</div>
								</div>
								<div class="form-group form-focus">
									<input type="text" class="form-control floating" name="username"
										placeholder="<?= $dict['enter_username'] ?>" required>
									<label class="focus-label"><?= $dict['username'] ?></label>
								</div>
								<div class="form-group form-focus">
									<input type="password" class="form-control floating" name="password"
										placeholder="<?= $dict['enter_password'] ?>" required>
									<label class="focus-label"><?= $dict['password'] ?></label>
								</div>
								<button class="btn btn-primary btn-block btn-lg login-btn" type="submit">
									<?= $dict['sign_in'] ?>
								</button>
								<div class="text-center dont-have">
									<?= $dict['dont_have_account'] ?> <a
										href="register.php"><?= $dict['register'] ?></a>
								</div>
							</form>
						</div>
					</div>
				</div>
				<!-- /Login Content -->
			</div>
		</div>
	</div>
</div>
<!-- /Page Content -->

<style>
.user-type-selection {
    background: #f8f9fa;
    padding: 15px;
    border-radius: 8px;
    margin-bottom: 20px;
}

.form-check-inline {
    margin-right: 20px;
}

.form-check-input:checked + .form-check-label {
    color: #007bff;
    font-weight: 600;
}

.form-check-label i {
    margin-right: 5px;
}
</style>

<?php
include 'includes/footer.php';
?>

<script>
	$(document).ready(function () {
		$('#login-form').on('submit', function (e) {
			e.preventDefault();
			const formData = new FormData(this);
			const userType = formData.get('user_type');
			
			// Show loading state
			const submitBtn = $(this).find('button[type="submit"]');
			const originalText = submitBtn.text();
			submitBtn.prop('disabled', true).text('<?= $dict['logging_in'] ?? 'Logging in...' ?>');
			
			// Determine API endpoint based on user type
			const apiUrl = userType === 'admin' ? 'server/api/login.php' : 'server/api_flutter/auth/login.php';
			
			$.ajax({
				url: apiUrl,
				method: 'POST',
				data: formData,
				processData: false,
				contentType: false,
				dataType: 'json',
				success: function (response) {
					if (response.success) {
						if (userType === 'admin') {
							// Admin login success
							Swal.fire({
								icon: 'success',
								title: '<?= $dict['success'] ?? 'Success' ?>!',
								text: '<?= $dict['admin_login_success'] ?? 'Admin login successful' ?>',
								timer: 1500,
								showConfirmButton: false
							}).then(() => {
								window.location.href = 'server/admin/';
							});
						} else {
							// User/Moderator login success
							$.ajax({
								url: 'server/api_flutter/auth/getprofile.php',
								method: 'GET',
								data: { user_id: response.data.id },
								success: function (profileResponse) {
									if (profileResponse.success) {
										// Store session data
										$.post('server/api/set_session.php', {
											user_id: response.data.id,
											username: response.data.username,
											avatar: response.data.avatar,
											trust_score: response.data.trust_score,
											is_moderator: response.data.is_moderator,
											category: profileResponse.data.category || null
										}, function () {
											Swal.fire({
												icon: 'success',
												title: '<?= $dict['success'] ?? 'Success' ?>!',
												text: '<?= $dict['login_success'] ?? 'Login successful' ?>',
												timer: 1500,
												showConfirmButton: false
											}).then(() => {
												window.location.href = 'dashboard.php';
											});
										});
									}
								}
							});
						}
					} else {
						Swal.fire({
							icon: 'error',
							title: '<?= $dict['error'] ?>!',
							text: response.message || response.error || '<?= $dict['invalid_username_password'] ?>'
						});
					}
				},
				error: function (xhr, status, error) {
					console.error('Login error:', error);
					Swal.fire({
						icon: 'error',
						title: '<?= $dict['error'] ?>!',
						text: '<?= $dict['could_not_connect'] ?>'
					});
				},
				complete: function () {
					// Reset button state
					submitBtn.prop('disabled', false).text(originalText);
				}
			});
		});
		
		// Update form labels based on user type selection
		$('input[name="user_type"]').on('change', function() {
			const userType = $(this).val();
			const usernamePlaceholder = userType === 'admin' ? 
				'<?= $dict['enter_admin_username'] ?? 'Enter admin username' ?>' : 
				'<?= $dict['enter_username'] ?>';
			const passwordPlaceholder = userType === 'admin' ? 
				'<?= $dict['enter_admin_password'] ?? 'Enter admin password' ?>' : 
				'<?= $dict['enter_password'] ?>';
			
			$('input[name="username"]').attr('placeholder', usernamePlaceholder);
			$('input[name="password"]').attr('placeholder', passwordPlaceholder);
		});
	});
</script>