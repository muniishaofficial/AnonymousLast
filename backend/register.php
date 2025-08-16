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
				<!-- Register Content -->
				<div class="account-content">
					<div class="row align-items-center justify-content-center">
						<div class="col-md-7 col-lg-6 login-left">
							<img src="assets/img/drawer.png" class="img-fluid"
								alt="<?= $dict['register_banner_alt'] ?>">
						</div>
						<div class="col-md-12 col-lg-6 login-right">
							<div class="login-header">
								<h3><?= $dict['create_account'] ?></h3>
								<p class="text-muted"><?= $dict['join_community'] ?></p>
							</div>
							<form id="register-form">
								<!-- Avatar Selection -->
								<div class="form-group">
									<label><?= $dict['choose_avatar'] ?></label>
									<div class="avatar-selection">
										<?php for ($i = 1; $i <= 10; $i++): ?>
											<div class="avatar-option">
												<input type="radio" name="avatar" value="<?php echo $i; ?>"
													id="avatar<?php echo $i; ?>" <?php echo $i === 1 ? 'checked' : ''; ?>>
												<label for="avatar<?php echo $i; ?>">
													<img src="assets/img/avatars/<?php echo $i; ?>.png"
														alt="Avatar <?php echo $i; ?>">
												</label>
											</div>
										<?php endfor; ?>
									</div>
								</div>

								<!-- Username with Generation -->
								<div class="form-group">
									<label><?= $dict['username'] ?></label>
									<div class="input-group">
										<input type="text" class="form-control" name="username" id="username"
											placeholder="<?= $dict['enter_username'] ?>" required>
										<div class="input-group-append">
											<button type="button" class="btn btn-outline-primary" id="generate-btn">
												<i class="fas fa-magic"></i> <?= $dict['generate'] ?>
											</button>
										</div>
									</div>
								</div>

								<!-- Password -->
								<div class="form-group form-focus">
									<input type="password" class="form-control floating" name="password" id="password"
										placeholder="<?= $dict['create_password'] ?>" required>
									<label class="focus-label"><?= $dict['password'] ?></label>
									<div class="password-strength mt-2" id="password-strength"></div>
								</div>

								<!-- Confirm Password -->
								<div class="form-group form-focus">
									<input type="password" class="form-control floating" name="confirm_password" id="confirm_password"
										placeholder="<?= $dict['confirm_your_password'] ?>" required>
									<label class="focus-label"><?= $dict['confirm_password'] ?></label>
									<div class="password-match mt-2" id="password-match"></div>
								</div>

								<!-- Category Selection -->
								<div class="form-group">
									<label><?= $dict['support_category_optional'] ?></label>
									<select class="form-control" name="category">
										<option value=""><?= $dict['select_category'] ?></option>
										<option value="MENTAL_HEALTH"><?= $dict['mental_health'] ?></option>
										<option value="GENDER_BASED_VIOLENCE"><?= $dict['gender_based_violence'] ?>
										</option>
										<option value="FGM_AND_REPRODUCTIVE_HEALTH">
											<?= $dict['fgm_reproductive_health'] ?></option>
										<option value="EARLY_MARRIAGE_AND_MOTHERHOOD">
											<?= $dict['early_marriage_motherhood'] ?></option>
										<option value="FAMILY_AND_PARENTING"><?= $dict['family_parenting'] ?></option>
										<option value="SELF_CONFIDENCE_AND_EMPOWERMENT">
											<?= $dict['self_confidence_empowerment'] ?></option>
										<option value="SPIRITUAL_AND_COMMUNITY_SUPPORT">
											<?= $dict['spiritual_community_support'] ?></option>
									</select>
								</div>

								<button class="btn btn-primary btn-block btn-lg login-btn" type="submit">
									<?= $dict['create_account'] ?>
								</button>
								<div class="text-center dont-have">
									<?= $dict['already_have_account'] ?> <a href="login.php"><?= $dict['login'] ?></a>
								</div>
							</form>
						</div>
					</div>
				</div>
				<!-- /Register Content -->
			</div>
		</div>
	</div>
</div>
<!-- /Page Content -->

<?php
include 'includes/footer.php';
?>

<script>
	$(document).ready(function () {
		let isGenerating = false;

		// Generate username function
		$('#generate-btn').on('click', function () {
			if (isGenerating) return;

			isGenerating = true;
			$(this).html('<i class="fas fa-spinner fa-spin"></i> <?= $dict['generate'] ?>...');
			$(this).prop('disabled', true);

			$.ajax({
				url: 'server/api_flutter/auth/check_username.php',
				method: 'POST',
				contentType: 'application/json',
				data: JSON.stringify({
					action: 'generate_username'
				}),
				success: function (response) {
					if (response.success) {
						$('#username').val(response.data.username);
						Swal.fire({
							icon: 'success',
							title: '<?= $dict['generated'] ?>',
							text: '<?= $dict['generated_username'] ?> ' + response.data.username,
							timer: 2000,
							showConfirmButton: false
						});
					} else {
						Swal.fire({
							icon: 'error',
							title: '<?= $dict['error'] ?>!',
							text: response.message || '<?= $dict['failed_generate_username'] ?>'
						});
					}
				},
				error: function () {
					Swal.fire({
						icon: 'error',
						title: '<?= $dict['error'] ?>!',
						text: '<?= $dict['could_not_connect'] ?>'
					});
				},
				complete: function () {
					isGenerating = false;
					$('#generate-btn').html('<i class="fas fa-magic"></i> <?= $dict['generate'] ?>');
					$('#generate-btn').prop('disabled', false);
				}
			});
		});

		$('#register-form').on('submit', function (e) {
			e.preventDefault();

			const formData = new FormData(this);
			const password = formData.get('password');
			const confirmPassword = formData.get('confirm_password');

			// Validate password strength
			if (!validatePassword(password)) {
				Swal.fire({
					icon: 'error',
					title: '<?= $dict['error'] ?>!',
					text: 'Password does not meet requirements'
				});
				return;
			}

			// Validate passwords match
			if (password !== confirmPassword) {
				Swal.fire({
					icon: 'error',
					title: '<?= $dict['error'] ?>!',
					text: '<?= $dict['passwords_do_not_match'] ?>'
				});
				return;
			}

			// Remove confirm password from form data
			formData.delete('confirm_password');

			$.ajax({
				url: 'server/api_flutter/auth/register.php',
				method: 'POST',
				data: formData,
				processData: false,
				contentType: false,
				dataType: 'json',
				success: function (response) {
					if (response.success) {
						// Store user data in session
						$.post('server/api/set_session.php', {
							user_id: response.data.id,
							username: response.data.username,
							avatar: response.data.avatar,
							trust_score: response.data.trust_score,
							is_moderator: response.data.is_moderator
						}, function () {
							Swal.fire({
								icon: 'success',
								title: '<?= $dict['success'] ?>!',
								text: '<?= $dict['register_success'] ?>',
								timer: 2000,
								showConfirmButton: false
							}).then(() => {
								window.location.href = 'dashboard.php';
							});
						});
					} else {
						Swal.fire({
							icon: 'error',
							title: '<?= $dict['error'] ?>!',
							text: response.message || '<?= $dict['registration_failed'] ?>'
						});
					}
				},
				error: function () {
					Swal.fire({
						icon: 'error',
						title: '<?= $dict['error'] ?>!',
						text: '<?= $dict['could_not_connect'] ?>'
					});
				}
			});
		});

		// Password validation functions
		function validatePassword(password) {
			if (password.length < 8) return false;
			if (!/[A-Z]/.test(password)) return false;
			if (!/[a-z]/.test(password)) return false;
			if (!/[0-9]/.test(password)) return false;
			if (!/[!@#$%^&*(),.?":{}|<>]/.test(password)) return false;
			return true;
		}

		function updatePasswordStrength(password) {
			const strengthDiv = $('#password-strength');
			let strength = 0;
			let message = '';

			if (password.length >= 8) strength++;
			if (/[A-Z]/.test(password)) strength++;
			if (/[a-z]/.test(password)) strength++;
			if (/[0-9]/.test(password)) strength++;
			if (/[!@#$%^&*(),.?":{}|<>]/.test(password)) strength++;

			switch (strength) {
				case 0:
				case 1:
					message = '<span class="text-danger">Very Weak</span>';
					break;
				case 2:
					message = '<span class="text-warning">Weak</span>';
					break;
				case 3:
					message = '<span class="text-info">Fair</span>';
					break;
				case 4:
					message = '<span class="text-primary">Good</span>';
					break;
				case 5:
					message = '<span class="text-success">Strong</span>';
					break;
			}

			strengthDiv.html(message);
		}

		function updatePasswordMatch(password, confirmPassword) {
			const matchDiv = $('#password-match');
			if (confirmPassword === '') {
				matchDiv.html('');
			} else if (password === confirmPassword) {
				matchDiv.html('<span class="text-success">✓ Passwords match</span>');
			} else {
				matchDiv.html('<span class="text-danger">✗ Passwords do not match</span>');
			}
		}

		// Password input event listeners
		$('#password').on('input', function() {
			const password = $(this).val();
			const confirmPassword = $('#confirm_password').val();
			updatePasswordStrength(password);
			updatePasswordMatch(password, confirmPassword);
		});

		$('#confirm_password').on('input', function() {
			const password = $('#password').val();
			const confirmPassword = $(this).val();
			updatePasswordMatch(password, confirmPassword);
		});
	});
</script>

<style>
	.avatar-selection {
		display: flex;
		flex-wrap: wrap;
		gap: 10px;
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
		border: 2px solid transparent;
		border-radius: 50%;
		transition: all 0.3s ease;
	}

	.avatar-option input[type="radio"]:checked+label {
		border-color: #6f42c1;
		box-shadow: 0 0 10px rgba(111, 66, 193, 0.3);
	}

	.avatar-option img {
		width: 50px;
		height: 50px;
		border-radius: 50%;
		object-fit: cover;
	}

	.input-group-append .btn {
		border-radius: 0;
		border-top-right-radius: 0.25rem;
		border-bottom-right-radius: 0.25rem;
	}
</style>