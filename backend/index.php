<?php
session_start();
$lang = $_SESSION['lang'] ?? 'en';
$dict = include __DIR__ . "/lang_{$lang}.php";
ob_start(); // Start output buffering
include 'includes/header.php';

?>

<!-- Home Banner -->
<section class="modern-header">
	<div class="modern-header__container">
		<div class="modern-header__content">
			<h1 class="modern-header__title"><?= $dict['welcome'] ?> to Anony App</h1>
			<p class="modern-header__subtitle"><?= $dict['project_overview_desc'] ?></p>
		</div>
		<div class="modern-header__action">
			<?php if (isset($_SESSION['admin_id'])): ?>
				<a href="server/admin/" class="modern-header__button"><?= $dict['admin_dashboard'] ?></a>
			<?php elseif (isset($_SESSION['user_id'])): ?>
				<a href="dashboard.php" class="modern-header__button"><?= $dict['dashboard'] ?></a>
			<?php else: ?>
				<a href="register.php" class="modern-header__button"><?= $dict['register'] ?></a>
				<a href="login.php" class="modern-header__button"
					style="background: transparent; border: 2px solid #fff; margin-left: 15px;">
					<?= $dict['login'] ?>
				</a>
			<?php endif; ?>
		</div>
	</div>
</section>

<section id="about" class="about-section">
	<div class="about-container">
		<div class="about-content">
			<h2 class="about-title"><?= $dict['project_overview'] ?></h2>
			<p class="about-description">
				<?= $dict['project_overview_desc'] ?>
			</p>
			<p class="about-mission">
				<?= $dict['project_mission'] ?>
			</p>
		</div>
		<div class="about-image-wrapper">
			<img src="assets/img/B.jpg" alt="About Us Image" class="about-image" />
		</div>
	</div>
</section>

<section id="features" class="section section-specialities">
	<div class="container-fluid">
		<div class="section-header text-center">
			<h2><?= $dict['key_features'] ?></h2>
			<p class="sub-title"><?= $dict['key_features_sub'] ?></p>
		</div>
		<div class="row justify-content-center">
			<div class="col-md-9">
				<div class="specialities-slider slider">
					<?php if (!isset($_SESSION['is_moderator']) || !$_SESSION['is_moderator']): ?>
						<!-- Feature: Anonymous Posting -->
						<div class="speicality-item text-center">
							<div class="speicality-img">
								<i class="fa fa-user-secret fa-4x" aria-hidden="true"></i>
								<span><i class="fa fa-circle" aria-hidden="true"></i></span>
							</div>
							<p><?= $dict['feature_anonymous_posting'] ?></p>
						</div>
					<?php endif; ?>

					<!-- Feature: Trust Score -->
					<div class="speicality-item text-center">
						<div class="speicality-img">
							<i class="fa fa-star fa-4x" aria-hidden="true"></i>
							<span><i class="fa fa-circle" aria-hidden="true"></i></span>
						</div>
						<p><?= $dict['feature_trust_score'] ?></p>
					</div>

					<!-- Feature: Real-time Chat -->
					<div class="speicality-item text-center">
						<div class="speicality-img">
							<i class="fa fa-comments fa-4x" aria-hidden="true"></i>
							<span><i class="fa fa-circle" aria-hidden="true"></i></span>
						</div>
						<p><?= $dict['feature_realtime_chat'] ?></p>
					</div>

					<!-- Feature: Counseling -->
					<div class="speicality-item text-center">
						<div class="speicality-img">
							<i class="fa fa-heart fa-4x" aria-hidden="true"></i>
							<span><i class="fa fa-circle" aria-hidden="true"></i></span>
						</div>
						<p><?= $dict['feature_counseling'] ?></p>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<section id="team" class="section section-doctor">
	<div class="container-fluid">
		<div class="row">
			<div class="col-lg-4">
				<div class="section-header">
					<h2><?= $dict['team_title'] ?></h2>
					<p><?= $dict['team_subtitle'] ?></p>
				</div>
				<div class="about-content">
					<p><?= $dict['team_desc'] ?></p>
					<p><?= $dict['team_desc2'] ?></p>
				</div>
			</div>
			<div class="col-lg-8">
				<div class="doctor-slider slider">
					<!-- Team Member - Muniira -->
					<div class="profile-widget">
						<div class="doc-img">
							<a href="#">
								<img class="img-fluid" alt="User Image" src="assets/img/B.jpg">
							</a>
						</div>
						<div class="pro-content">
							<h3 class="title">
								<a href="#">Muniira Abdinur Ahmed</a>
								<i class="fas fa-check-circle verified"></i>
							</h3>
							<p class="speciality"><?= $dict['team_lead'] ?></p>
							<ul class="available-info">
								<li>
									<i class="fas fa-id-card"></i> <?= $dict['student_id'] ?>: C119825
								</li>
							</ul>
						</div>
					</div>

					<!-- Team Member - Fadumo -->
					<div class="profile-widget">
						<div class="doc-img">
							<a href="#">
								<img class="img-fluid" alt="User Image" src="assets/img/B.jpg">
							</a>
						</div>
						<div class="pro-content">
							<h3 class="title">
								<a href="#">Fadumo Abdirahiim Farah</a>
								<i class="fas fa-check-circle verified"></i>
							</h3>
							<p class="speciality"><?= $dict['backend_dev'] ?></p>
							<ul class="available-info">
								<li>
									<i class="fas fa-id-card"></i> <?= $dict['student_id'] ?>: C119456
								</li>
							</ul>
						</div>
					</div>

					<!-- Team Member - Hamdi -->
					<div class="profile-widget">
						<div class="doc-img">
							<a href="#">
								<img class="img-fluid" alt="User Image" src="assets/img/B.jpg">
							</a>
						</div>
						<div class="pro-content">
							<h3 class="title">
								<a href="#">Hamdi Dahir Keynan</a>
								<i class="fas fa-check-circle verified"></i>
							</h3>
							<p class="speciality"><?= $dict['frontend_dev'] ?></p>
							<ul class="available-info">
								<li>
									<i class="fas fa-id-card"></i> <?= $dict['student_id'] ?>: C119789
								</li>
							</ul>
						</div>
					</div>

					<!-- Team Member - Shukri -->
					<div class="profile-widget">
						<div class="doc-img">
							<a href="#">
								<img class="img-fluid" alt="User Image" src="assets/img/B.jpg">
							</a>
						</div>
						<div class="pro-content">
							<h3 class="title">
								<a href="#">Shukri Ali Ahmed</a>
								<i class="fas fa-check-circle verified"></i>
							</h3>
							<p class="speciality"><?= $dict['uiux_designer'] ?></p>
							<ul class="available-info">
								<li>
									<i class="fas fa-id-card"></i> <?= $dict['student_id'] ?>: C119234
								</li>
							</ul>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>


<?php
include 'includes/footer.php';
?>