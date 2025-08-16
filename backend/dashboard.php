<?php
session_start();
$lang = $_SESSION['lang'] ?? 'en';
$dict = include __DIR__ . "/lang_{$lang}.php";

// Ensure user is logged in and not admin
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
                        <li class="breadcrumb-item active" aria-current="page">
                            <?= $is_moderator ? $dict['moderator_dashboard'] : $dict['user_dashboard'] ?>
                        </li>
                    </ol>
                </nav>
                <h2 class="breadcrumb-title">
                    <?= $is_moderator ? $dict['moderator_dashboard'] : $dict['user_dashboard'] ?>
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
                                <li class="active">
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
                                    <li>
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
                <!-- Stats Cards -->
                <div class="row">
                    <?php if ($is_moderator): ?>
                        <div class="col-md-4">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title"><?= $dict['active_sessions'] ?></h5>
                                    <h2 id="active-sessions-count">0</h2>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title"><?= $dict['total_sessions'] ?></h5>
                                    <h2 id="total-sessions-count">0</h2>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title"><?= $dict['trust_score'] ?></h5>
                                    <h2><?php echo $trust_score; ?></h2>
                                </div>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="col-md-4">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title"><?= $dict['posts'] ?></h5>
                                    <h2 id="post-count">0</h2>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title"><?= $dict['comments'] ?></h5>
                                    <h2 id="comment-count">0</h2>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title"><?= $dict['trust_score'] ?></h5>
                                    <h2><?php echo $trust_score; ?></h2>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>

                <?php if ($is_moderator): ?>
                    <!-- Moderator Dashboard - Counseling Sessions -->
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title"><?= $dict['counseling_sessions'] ?></h4>
                            <div class="card-tools">
                                <button class="btn btn-sm btn-primary" onclick="refreshSessions()">
                                    <i class="fas fa-sync-alt"></i> <?= $dict['refresh'] ?>
                                </button>
                            </div>
                        </div>
                        <div class="card-body">
                            <!-- Filters -->
                            <div class="row mb-3">
                                <div class="col-md-3">
                                    <select id="category-filter" class="form-control">
                                        <option value=""><?= $dict['all_categories'] ?></option>
                                        <option value="MENTAL_HEALTH"><?= $dict['mental_health'] ?></option>
                                        <option value="GENDER_BASED_VIOLENCE"><?= $dict['gender_based_violence'] ?></option>
                                        <option value="FGM_AND_REPRODUCTIVE_HEALTH"><?= $dict['fgm_reproductive_health'] ?>
                                        </option>
                                        <option value="EARLY_MARRIAGE_AND_MOTHERHOOD">
                                            <?= $dict['early_marriage_motherhood'] ?></option>
                                        <option value="FAMILY_AND_PARENTING"><?= $dict['family_parenting'] ?></option>
                                        <option value="SELF_CONFIDENCE_AND_EMPOWERMENT">
                                            <?= $dict['self_confidence_empowerment'] ?></option>
                                        <option value="SPIRITUAL_AND_COMMUNITY_SUPPORT">
                                            <?= $dict['spiritual_community_support'] ?></option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <input type="text" id="username-search" class="form-control"
                                        placeholder="<?= $dict['search_by_username'] ?>">
                                </div>
                                <div class="col-md-3">
                                    <select id="date-filter" class="form-control">
                                        <option value=""><?= $dict['all_time'] ?></option>
                                        <option value="today"><?= $dict['today'] ?></option>
                                        <option value="this_month"><?= $dict['this_month'] ?></option>
                                        <option value="custom"><?= $dict['custom_range'] ?></option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <div id="custom-date-range" style="display: none;">
                                        <input type="date" id="start-date" class="form-control mb-2">
                                        <input type="date" id="end-date" class="form-control">
                                    </div>
                                </div>
                            </div>
                            <div id="sessions-list">
                                <!-- Sessions will be loaded here -->
                            </div>
                        </div>
                    </div>
                <?php else: ?>
                    <!-- User Dashboard - Recent Posts -->
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title"><?= $dict['recent_posts'] ?></h4>
                        </div>
                        <div class="card-body">
                            <div id="recent-posts">
                                <!-- Posts will be loaded here -->
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

<script>
    let allSessions = [];
    let filteredSessions = [];

    <?php if ($is_moderator): ?>
        // Load moderator sessions
        function loadModeratorSessions() {
            fetch(`server/api_flutter/counseling/getsessions.php?user_id=<?php echo $user_id; ?>&user_type=moderator`)
                .then(response => response.json())
                .then(data => {
                    if (data.success && data.sessions) {
                        allSessions = data.sessions;
                        filteredSessions = [...allSessions];
                        updateSessionStats();
                        renderSessions();
                    } else {
                        document.getElementById('sessions-list').innerHTML = '<div class="alert alert-info">No sessions found</div>';
                    }
                })
                .catch(error => {
                    console.error('Error loading sessions:', error);
                    document.getElementById('sessions-list').innerHTML = '<div class="alert alert-danger">Failed to load sessions</div>';
                });
        }

        function updateSessionStats() {
            const activeSessions = allSessions.filter(s => s.status === 'active').length;
            const totalSessions = allSessions.length;

            document.getElementById('active-sessions-count').textContent = activeSessions;
            document.getElementById('total-sessions-count').textContent = totalSessions;
        }

        function renderSessions() {
            const sessionsContainer = document.getElementById('sessions-list');

            if (filteredSessions.length === 0) {
                sessionsContainer.innerHTML = '<div class="alert alert-info">No sessions match your filters</div>';
                return;
            }

            sessionsContainer.innerHTML = filteredSessions.map(session => {
                const username = session.user_username || 'Not assigned';
                const avatar = session.user_avatar || '1';
                const statusClass = session.status === 'active' ? 'badge-success' : session.status === 'pending' ? 'badge-warning' : 'badge-secondary';

                return `
                <div class="session-item card mb-3" style="cursor: pointer;" onclick="openSession(${session.session_id})">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <img src="assets/img/avatars/${avatar}.png" class="rounded-circle mr-3" width="50" height="50" alt="User Avatar">
                            <div class="flex-grow-1">
                                <h5 class="mb-1">${username}</h5>
                                <p class="mb-1 text-muted">Session ID: ${session.session_id}</p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="badge ${statusClass}">${session.status}</span>
                                    <small class="text-muted">${new Date(session.updated_at).toLocaleDateString()}</small>
                                </div>
                            </div>
                            <div class="ml-3">
                                <i class="fas fa-chevron-right text-muted"></i>
                            </div>
                        </div>
                    </div>
                </div>
            `;
            }).join('');
        }

        function applyFilters() {
            const categoryFilter = document.getElementById('category-filter').value;
            const usernameSearch = document.getElementById('username-search').value.toLowerCase();
            const dateFilter = document.getElementById('date-filter').value;
            const startDate = document.getElementById('start-date').value;
            const endDate = document.getElementById('end-date').value;

            filteredSessions = allSessions.filter(session => {
                // Category filter
                if (categoryFilter && session.category !== categoryFilter) return false;

                // Username search
                if (usernameSearch && !session.user_username.toLowerCase().includes(usernameSearch)) return false;

                // Date filter
                if (dateFilter) {
                    const sessionDate = new Date(session.created_at);
                    const today = new Date();

                    switch (dateFilter) {
                        case 'today':
                            if (sessionDate.toDateString() !== today.toDateString()) return false;
                            break;
                        case 'this_month':
                            if (sessionDate.getMonth() !== today.getMonth() || sessionDate.getFullYear() !== today.getFullYear()) return false;
                            break;
                        case 'custom':
                            if (startDate && sessionDate < new Date(startDate)) return false;
                            if (endDate && sessionDate > new Date(endDate)) return false;
                            break;
                    }
                }

                return true;
            });

            renderSessions();
        }

        function openSession(sessionId) {
            // Store session ID in sessionStorage and redirect to counseling page
            sessionStorage.setItem('openSessionId', sessionId);
            window.location.href = 'counseling.php';
        }

        function refreshSessions() {
            loadModeratorSessions();
        }

        // Event listeners for filters
        document.addEventListener('DOMContentLoaded', function () {
            loadModeratorSessions();

            document.getElementById('category-filter').addEventListener('change', applyFilters);
            document.getElementById('username-search').addEventListener('input', applyFilters);
            document.getElementById('date-filter').addEventListener('change', function () {
                const customRange = document.getElementById('custom-date-range');
                if (this.value === 'custom') {
                    customRange.style.display = 'block';
                } else {
                    customRange.style.display = 'none';
                    applyFilters();
                }
            });

            document.getElementById('start-date').addEventListener('change', applyFilters);
            document.getElementById('end-date').addEventListener('change', applyFilters);
        });

    <?php else: ?>
        // Load user stats and posts
        function loadUserStats() {
            fetch(`server/api_flutter/auth/getprofile.php?user_id=<?php echo $user_id; ?>`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        document.getElementById('post-count').textContent = data.data.stats.posts;
                        document.getElementById('comment-count').textContent = data.data.stats.comments;
                    }
                })
                .catch(error => console.error('Error loading stats:', error));
        }

        function loadRecentPosts() {
            fetch(`server/api_flutter/user/getuserposts.php?user_id=<?php echo $user_id; ?>`)
                .then(response => response.json())
                .then(data => {
                    const postsContainer = document.getElementById('recent-posts');
                    if (data.success && data.data && data.data.posts && data.data.posts.length > 0) {
                        postsContainer.innerHTML = data.data.posts.map(post => `
                        <div class="post-item mb-4">
                            <div class="card post-card" style="cursor: pointer;" onclick="window.location.href='postdetails.php?id=${post.id}'">
                                <div class="card-body">
                                    <div class="post-header d-flex align-items-center mb-3">
                                        <img src="assets/img/avatars/${post.author.avatar}.png" class="rounded-circle mr-3" width="40" height="40" alt="User Avatar">
                                        <div>
                                            <h5 class="mb-0">${post.author.username}</h5>
                                            <small class="text-muted">${new Date(post.created_at).toLocaleDateString()}</small>
                                        </div>
                                    </div>
                                    <p class="post-content">${post.content}</p>
                                    ${post.hashtags && post.hashtags.length > 0 ? `
                                        <div class="hashtags mb-3">
                                            ${post.hashtags.map(tag => `
                                                <span class="badge badge-primary mr-2">#${tag}</span>
                                            `).join('')}
                                        </div>
                                    ` : ''}
                                    <div class="post-stats d-flex align-items-center">
                                        <button class="btn btn-link vote-btn ${post.user_vote === 'upvote' ? 'active' : ''}" data-post-id="${post.id}" data-vote-type="upvote" onclick="event.stopPropagation();">
                                            <i class="fas fa-arrow-up"></i> ${post.stats.upvotes}
                                        </button>
                                        <button class="btn btn-link vote-btn ${post.user_vote === 'downvote' ? 'active' : ''}" data-post-id="${post.id}" data-vote-type="downvote" onclick="event.stopPropagation();">
                                            <i class="fas fa-arrow-down"></i> ${post.stats.downvotes}
                                        </button>
                                        <span class="btn btn-link" onclick="event.stopPropagation();">
                                            <i class="fas fa-comment"></i> ${post.stats.comments}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `).join('');
                    } else {
                        postsContainer.innerHTML = `
                        <div class="alert alert-info text-center" role="alert">
                            No posts yet. Start sharing your thoughts!
                        </div>
                    `;
                    }
                })
                .catch(error => {
                    console.error('Error loading posts:', error);
                    document.getElementById('recent-posts').innerHTML = `
                    <div class="alert alert-danger text-center" role="alert">
                        Failed to load posts. Please try again later.
                    </div>
                `;
                });
        }

        // Handle voting
        async function handleVote(postId, voteType) {
            try {
                const formData = new FormData();
                formData.append('post_id', postId);
                formData.append('vote_type', voteType);
                formData.append('user_id', '<?php echo $user_id; ?>');

                const response = await fetch('server/api_flutter/posts/vote.php', {
                    method: 'POST',
                    body: formData
                });
                const data = await response.json();
                if (data.success) {
                    // Update UI with new vote counts
                    const postElement = document.querySelector(`[data-post-id="${postId}"]`).closest('.card');
                    const upvoteBtn = postElement.querySelector('[data-vote-type="upvote"]');
                    const downvoteBtn = postElement.querySelector('[data-vote-type="downvote"]');

                    upvoteBtn.classList.toggle('active', data.data.vote_status.user_vote === 'upvote');
                    downvoteBtn.classList.toggle('active', data.data.vote_status.user_vote === 'downvote');

                    upvoteBtn.innerHTML = `<i class="fas fa-arrow-up"></i> ${data.data.vote_status.upvotes}`;
                    downvoteBtn.innerHTML = `<i class="fas fa-arrow-down"></i> ${data.data.vote_status.downvotes}`;
                }
            } catch (error) {
                console.error('Error voting:', error);
                Swal.fire('Error', 'Failed to process vote', 'error');
            }
        }

        // Load data when page loads
        document.addEventListener('DOMContentLoaded', function () {
            loadUserStats();
            loadRecentPosts();
            loadNotificationBadge();

            // Add vote button event listeners
            document.addEventListener('click', (e) => {
                if (e.target.closest('.vote-btn')) {
                    const btn = e.target.closest('.vote-btn');
                    const postId = btn.dataset.postId;
                    const voteType = btn.dataset.voteType;
                    handleVote(postId, voteType);
                }
            });
        });
        
        // Load notification badge
        function loadNotificationBadge() {
            fetch(`server/api_flutter/notifications/getnotifications.php?user_id=<?php echo $user_id; ?>&limit=1`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const badge = document.getElementById('notification-badge');
                        if (badge && data.data.unread_count > 0) {
                            badge.textContent = data.data.unread_count;
                            badge.style.display = 'inline';
                        }
                    }
                })
                .catch(error => {
                    console.error('Error loading notification badge:', error);
                });
        }
    <?php endif; ?>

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