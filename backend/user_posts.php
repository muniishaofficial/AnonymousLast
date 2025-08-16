<?php
session_start();

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];
$avatar = $_SESSION['avatar'];
$trust_score = $_SESSION['trust_score'];
$is_moderator = $_SESSION['is_moderator'];
?>

<?php include 'includes/header.php'; ?>


<!-- Breadcrumb -->
<div class="breadcrumb-bar">
    <div class="container-fluid">
        <div class="row align-items-center">
            <div class="col-md-12 col-12">
                <nav aria-label="breadcrumb" class="page-breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                        <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">My Posts</li>
                    </ol>
                </nav>
                <h2 class="breadcrumb-title">My Posts</h2>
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
                                    <h5 class="mb-0"><?php echo $is_moderator ? 'Moderator' : 'User'; ?> Dashboard</h5>
                                    <p>Trust Score: <?php echo $trust_score; ?></p>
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
                                        <span>Dashboard</span>
                                    </a>
                                </li>
                                <li class="active">
                                    <a href="user_posts.php">
                                        <i class="fas fa-comments"></i>
                                        <span>My Posts</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="posts.php">
                                        <i class="fas fa-search"></i>
                                        <span>Search</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="counseling.php">
                                        <i class="fas fa-heart"></i>
                                        <span>Counseling</span>
                                    </a>
                                </li>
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
                                <li>
                                    <a href="dashboard.php">
                                        <i class="fas fa-user"></i>
                                        <span>Profile</span>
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
                                        <span>Logout</span>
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
                        <h4 class="card-title">My Posts</h4>
                    </div>
                    <div class="card-body">
                        <div id="user-posts">
                            <!-- Posts will be loaded here -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

<script>
    // Load user posts
    function loadUserPosts() {
        fetch(`server/api_flutter/user/getuserposts.php?user_id=<?php echo $user_id; ?>`)
            .then(response => response.json())
            .then(data => {
                const postsContainer = document.getElementById('user-posts');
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
                document.getElementById('user-posts').innerHTML = `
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

    // Load data when page loads
    document.addEventListener('DOMContentLoaded', function () {
        loadUserPosts();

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
</script>