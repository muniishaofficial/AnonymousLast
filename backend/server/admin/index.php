<?php
include '../includes/db.php';

// Fetch user statistics
$user_count_query = $conn->query("SELECT COUNT(*) as count FROM Users");
$user_count = $user_count_query->fetch_assoc()['count'];

$moderator_count_query = $conn->query("SELECT COUNT(*) as count FROM Users WHERE user_type = 'moderator'");
$moderator_count = $moderator_count_query->fetch_assoc()['count'];

$post_count_query = $conn->query("SELECT COUNT(*) as count FROM Posts");
$post_count = $post_count_query->fetch_assoc()['count'];

$comment_count_query = $conn->query("SELECT COUNT(*) as count FROM Comments");
$comment_count = $comment_count_query->fetch_assoc()['count'];

// Fetch report statistics
$pending_reports_query = $conn->query("SELECT COUNT(*) as count FROM Reports WHERE status = 'pending'");
$pending_reports = $pending_reports_query->fetch_assoc()['count'];

$resolved_reports_query = $conn->query("SELECT COUNT(*) as count FROM Reports WHERE status = 'approved'");
$resolved_reports = $resolved_reports_query->fetch_assoc()['count'];

// Fetch emergency cases statistics
$emergency_cases_query = $conn->query("SELECT COUNT(*) as count FROM emergency_cases");
$emergency_cases = $emergency_cases_query->fetch_assoc()['count'];

// Fetch counseling requests statistics
$requests_query = $conn->query("SELECT COUNT(*) as count FROM Requests");
$total_requests = $requests_query->fetch_assoc()['count'];

$pending_requests_query = $conn->query("SELECT COUNT(*) as count FROM Requests WHERE status = 'pending'");
$pending_requests = $pending_requests_query->fetch_assoc()['count'];

$completed_requests_query = $conn->query("SELECT COUNT(*) as count FROM Requests WHERE status = 'completed'");
$completed_requests = $completed_requests_query->fetch_assoc()['count'];

// Fetch payment statistics
$payments_query = $conn->query("SELECT COUNT(*) as count FROM Payments");
$total_payments = $payments_query->fetch_assoc()['count'];

$successful_payments_query = $conn->query("SELECT COUNT(*) as count FROM Payments WHERE payment_status = 'success'");
$successful_payments = $successful_payments_query->fetch_assoc()['count'];

$total_revenue_query = $conn->query("SELECT SUM(amount) as total FROM Payments WHERE payment_status = 'success'");
$total_revenue = $total_revenue_query->fetch_assoc()['total'] ?? 0;

// Fetch counseling sessions statistics
$sessions_query = $conn->query("SELECT COUNT(*) as count FROM CounselingSessions");
$total_sessions = $sessions_query->fetch_assoc()['count'];

$active_sessions_query = $conn->query("SELECT COUNT(*) as count FROM CounselingSessions WHERE status = 'active'");
$active_sessions = $active_sessions_query->fetch_assoc()['count'];

// Fetch monthly post data for the chart
$monthly_posts_query = "SELECT DATE(created_at) AS date, COUNT(*) AS post_count
                        FROM Posts
                        GROUP BY DATE(created_at)
                        ORDER BY date";
$monthly_posts_result = $conn->query($monthly_posts_query);
$monthly_posts_data = [];
while ($row = $monthly_posts_result->fetch_assoc()) {
	$monthly_posts_data[] = [
		'date' => $row['date'],
		'post_count' => (int) $row['post_count']
	];
}

// Convert to JSON for JavaScript use
$monthly_posts_json = json_encode($monthly_posts_data);
?>

<?php include 'includes/header.php'; ?>
<!-- Page Wrapper -->
<div class="page-wrapper">
	<div class="content container-fluid">
		<!-- Page Header -->
		<div class="page-header">
			<div class="row">
				<div class="col-sm-12">
					<h3 class="page-title">Welcome <?php echo htmlspecialchars($_SESSION['username']); ?>!</h3>
					<ul class="breadcrumb">
						<li class="breadcrumb-item active">Admin Dashboard</li>
					</ul>
				</div>
			</div>
		</div>
		<!-- /Page Header -->

		<div class="row">
			<!-- Users Card -->
			<div class="col-xl-3 col-sm-6 col-12">
				<div class="card clickable-card" onclick="window.location.href='users.php'">
					<div class="card-body">
						<div class="dash-widget-header">
							<span class="dash-widget-icon text-primary border-primary">
								<i class="fe fe-users"></i>
							</span>
							<div class="dash-count">
								<h3><?php echo $user_count; ?></h3>
							</div>
						</div>
						<div class="dash-widget-info">
							<h6 class="text-muted">Users</h6>
							<div class="progress progress-sm">
								<div class="progress-bar bg-primary w-50"></div>
							</div>
						</div>
					</div>
				</div>
			</div>

			<!-- Moderators Card -->
			<div class="col-xl-3 col-sm-6 col-12">
				<div class="card clickable-card" onclick="window.location.href='users.php?filter=moderators'">
					<div class="card-body">
						<div class="dash-widget-header">
							<span class="dash-widget-icon text-success">
								<i class="fe fe-shield"></i>
							</span>
							<div class="dash-count">
								<h3><?php echo $moderator_count; ?></h3>
							</div>
						</div>
						<div class="dash-widget-info">
							<h6 class="text-muted">Moderators</h6>
							<div class="progress progress-sm">
								<div class="progress-bar bg-success w-50"></div>
							</div>
						</div>
					</div>
				</div>
			</div>

			<!-- Posts Card -->
			<div class="col-xl-3 col-sm-6 col-12">
				<div class="card clickable-card" onclick="window.location.href='posts.php'">
					<div class="card-body">
						<div class="dash-widget-header">
							<span class="dash-widget-icon text-danger border-danger">
								<i class="fa fa-comments"></i>
							</span>
							<div class="dash-count">
								<h3><?php echo $post_count; ?></h3>
							</div>
						</div>
						<div class="dash-widget-info">
							<h6 class="text-muted">Posts</h6>
							<div class="progress progress-sm">
								<div class="progress-bar bg-danger w-50"></div>
							</div>
						</div>
					</div>
				</div>
			</div>

			<!-- Comments Card -->
			<div class="col-xl-3 col-sm-6 col-12">
				<div class="card clickable-card" onclick="window.location.href='posts.php?view=comments'">
					<div class="card-body">
						<div class="dash-widget-header">
							<span class="dash-widget-icon text-warning border-warning">
								<i class="fa fa-code"></i>
							</span>
							<div class="dash-count">
								<h3><?php echo $comment_count; ?></h3>
							</div>
						</div>
						<div class="dash-widget-info">
							<h6 class="text-muted">Comments</h6>
							<div class="progress progress-sm">
								<div class="progress-bar bg-warning w-50"></div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>

		<!-- Second Row - Premium Features -->
		<div class="row">
			<!-- Counseling Requests Card -->
			<div class="col-xl-3 col-sm-6 col-12">
				<div class="card clickable-card" onclick="window.location.href='counseling-requests.php'">
					<div class="card-body">
						<div class="dash-widget-header">
							<span class="dash-widget-icon text-primary border-primary">
								<i class="fas fa-handshake"></i>
							</span>
							<div class="dash-count">
								<h3><?php echo $total_requests; ?></h3>
							</div>
						</div>
						<div class="dash-widget-info">
							<h6 class="text-muted">Counseling Requests</h6>
							<div class="progress progress-sm">
								<div class="progress-bar bg-primary w-50"></div>
							</div>
						</div>
					</div>
				</div>
			</div>

			<!-- Active Sessions Card -->
			<div class="col-xl-3 col-sm-6 col-12">
				<div class="card clickable-card" onclick="window.location.href='counseling-sessions.php'">
					<div class="card-body">
						<div class="dash-widget-header">
							<span class="dash-widget-icon text-success border-success">
								<i class="fas fa-comments"></i>
							</span>
							<div class="dash-count">
								<h3><?php echo $active_sessions; ?></h3>
							</div>
						</div>
						<div class="dash-widget-info">
							<h6 class="text-muted">Active Sessions</h6>
							<div class="progress progress-sm">
								<div class="progress-bar bg-success w-50"></div>
							</div>
						</div>
					</div>
				</div>
			</div>

			<!-- Total Payments Card -->
			<div class="col-xl-3 col-sm-6 col-12">
				<div class="card clickable-card" onclick="window.location.href='payments.php'">
					<div class="card-body">
						<div class="dash-widget-header">
							<span class="dash-widget-icon text-info border-info">
								<i class="fas fa-credit-card"></i>
							</span>
							<div class="dash-count">
								<h3><?php echo $total_payments; ?></h3>
							</div>
						</div>
						<div class="dash-widget-info">
							<h6 class="text-muted">Total Payments</h6>
							<div class="progress progress-sm">
								<div class="progress-bar bg-info w-50"></div>
							</div>
						</div>
					</div>
				</div>
			</div>

			<!-- Total Revenue Card -->
			<div class="col-xl-3 col-sm-6 col-12">
				<div class="card clickable-card" onclick="window.location.href='payments.php'">
					<div class="card-body">
						<div class="dash-widget-header">
							<span class="dash-widget-icon text-success border-success">
								<i class="fas fa-dollar-sign"></i>
							</span>
							<div class="dash-count">
								<h3>$<?php echo number_format($total_revenue, 2); ?></h3>
							</div>
						</div>
						<div class="dash-widget-info">
							<h6 class="text-muted">Total Revenue</h6>
							<div class="progress progress-sm">
								<div class="progress-bar bg-success w-50"></div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>

		<!-- Charts Section -->
		<div class="row">
			<!-- Monthly Posts Chart -->
			<div class="col-md-12 col-lg-4">
				<div class="card card-chart">
					<div class="card-header">
						<h4 class="card-title">Monthly Posts</h4>
					</div>
					<div class="card-body">
						<canvas id="monthlyPostsChart" width="400" height="200"></canvas>
					</div>
				</div>
			</div>

			<!-- Reports Chart -->
			<div class="col-md-12 col-lg-4">
				<div class="card card-chart">
					<div class="card-header">
						<h4 class="card-title">Reports Overview</h4>
					</div>
					<div class="card-body">
						<canvas id="reportsChart" width="400" height="200"></canvas>
					</div>
				</div>
			</div>

			<!-- Payment Status Chart -->
			<div class="col-md-12 col-lg-4">
				<div class="card card-chart">
					<div class="card-header">
						<h4 class="card-title">Payment Status</h4>
					</div>
					<div class="card-body">
						<canvas id="paymentChart" width="400" height="200"></canvas>
					</div>
				</div>
			</div>
		</div>
		<!-- /Charts Section -->
	</div>
</div>
<!-- /Page Wrapper -->

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
	// Monthly Posts Data
	const monthlyPostsData = <?php echo $monthly_posts_json; ?>;

	// Initialize Charts
	function initializeCharts() {
		// Monthly Posts Chart
		const postsCtx = document.getElementById('monthlyPostsChart').getContext('2d');
		new Chart(postsCtx, {
			type: 'line',
			data: {
				labels: monthlyPostsData.map(item => item.date),
				datasets: [{
					label: 'Posts',
					data: monthlyPostsData.map(item => item.post_count),
					borderColor: 'rgb(75, 192, 192)',
					tension: 0.1
				}]
			},
			options: {
				responsive: true,
				scales: {
					y: {
						beginAtZero: true
					}
				}
			}
		});

		// Reports Chart
		const reportsCtx = document.getElementById('reportsChart').getContext('2d');
		new Chart(reportsCtx, {
			type: 'bar',
			data: {
				labels: ['Pending', 'Resolved'],
				datasets: [{
					label: 'Reports',
					data: [<?php echo $pending_reports; ?>, <?php echo $resolved_reports; ?>],
					backgroundColor: [
						'rgba(255, 99, 132, 0.6)',
						'rgba(75, 192, 192, 0.6)'
					]
				}]
			},
			options: {
				responsive: true,
				scales: {
					y: {
						beginAtZero: true
					}
				}
			}
		});

		// Payment Status Chart
		const paymentCtx = document.getElementById('paymentChart').getContext('2d');
		new Chart(paymentCtx, {
			type: 'doughnut',
			data: {
				labels: ['Successful', 'Failed', 'Pending'],
				datasets: [{
					data: [<?php echo $successful_payments; ?>, <?php echo ($total_payments - $successful_payments); ?>, <?php echo $pending_requests; ?>],
					backgroundColor: [
						'rgba(75, 192, 192, 0.8)',
						'rgba(255, 99, 132, 0.8)',
						'rgba(255, 205, 86, 0.8)'
					],
					borderWidth: 2,
					borderColor: '#fff'
				}]
			},
			options: {
				responsive: true,
				plugins: {
					legend: {
						position: 'bottom'
					}
				}
			}
		});
	}

	document.addEventListener('DOMContentLoaded', initializeCharts);
</script>

<style>
.clickable-card {
    cursor: pointer;
    transition: all 0.3s ease;
}

.clickable-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.15);
}

.clickable-card:active {
    transform: translateY(-2px);
}
</style>

<?php include 'includes/footer.php'; ?>