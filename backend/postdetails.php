<?php
session_start();
$lang = $_SESSION['lang'] ?? 'en';
$dict = include __DIR__ . "/lang_{$lang}.php";
include 'includes/header.php';
?>


<!-- Breadcrumb -->
<div class="breadcrumb-bar">
    <div class="container-fluid">
        <div class="row align-items-center">
            <div class="col-md-12 col-12">
                <nav aria-label="breadcrumb" class="page-breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.php"><?= $dict['home'] ?></a></li>
                        <li class="breadcrumb-item"><a href="posts.php"><?= $dict['posts'] ?></a></li>
                        <li class="breadcrumb-item active" aria-current="page"><?= $dict['post_details'] ?></li>
                    </ol>
                </nav>
                <h2 class="breadcrumb-title"><?= $dict['post_details'] ?></h2>
            </div>
        </div>
    </div>
</div>
<!-- /Breadcrumb -->




<!-- Page Content -->
<div class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <!-- Post Content -->
                <div id="post-content" class="card mb-4">
                    <!-- Post will be loaded here -->
                </div>

                <!-- Comments Section -->
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title"><?= $dict['comments'] ?></h4>
                    </div>
                    <div class="card-body">
                        <!-- Comments List -->
                        <div id="comments-list">
                            <!-- Comments will be loaded here -->
                        </div>

                        <!-- Add Comment Form -->
                        <div class="add-comment mt-4">
                            <h4><?= $dict['add_comment'] ?></h4>
                            <form id="comment-form">
                                <div class="form-group">
                                    <textarea class="form-control" id="comment-content" rows="3"
                                        placeholder="<?= $dict['write_comment'] ?>"></textarea>
                                </div>
                                <button type="submit" class="btn btn-primary"><?= $dict['post_comment'] ?></button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    let postId = new URLSearchParams(window.location.search).get('id');
    let postDetails = null;

    // Fetch post details
    async function fetchPostDetails() {
        try {
            const response = await fetch(`server/api_flutter/posts/getpost.php?id=${postId}`);
            const data = await response.json();
            if (data.success) {
                postDetails = data.data;
                renderPostDetails();
                renderComments(postDetails.comments);
            } else {
                document.getElementById('post-content').innerHTML = `
                    <div class="alert alert-danger">${data.message || '<?= $dict['post_not_found'] ?>'}</div>
                `;
            }
        } catch (error) {
            console.error('Error fetching post details:', error);
            document.getElementById('post-content').innerHTML = `
                <div class="alert alert-danger"><?= $dict['failed_load_posts'] ?></div>
            `;
        }
    }

    // Render post details
    function renderPostDetails() {
        const postContent = document.getElementById('post-content');
        const post = postDetails;

        postContent.innerHTML = `
        <div class="card-body">
            <div class="post-header d-flex align-items-center mb-3">
                <img src="assets/img/avatars/${post.author.avatar}.png" class="rounded-circle mr-3" width="40" height="40" alt="User Avatar">
                <div>
                    <h5 class="mb-0">${post.author.username}</h5>
                    <small class="text-muted">${new Date(post.created_at).toLocaleDateString()}</small>
                </div>
            </div>
            <span class="badge badge-info mb-2">${post.category || 'No Category'}</span>
            <p class="post-content">${post.content}</p>
            ${post.image_url && post.image_url.trim() !== '' ? `
                <div class="post-image mb-3">
                    <img src="${post.image_url}" alt="Post Image" class="img-fluid rounded" style="max-width: 100%; max-height: 400px; object-fit: cover;">
                </div>
            ` : ''}
            ${post.hashtags && post.hashtags.length > 0 ? `
                <div class="hashtags mb-3">
                    ${post.hashtags.map(tag => `
                        <span class="badge badge-primary mr-2">#${tag}</span>
                    `).join('')}
                </div>
            ` : ''}
            <div class="post-stats d-flex align-items-center">
                <button class="btn btn-link vote-btn ${post.user_vote === 'upvote' ? 'active' : ''}" data-vote-type="upvote">
                    <i class="fas fa-arrow-up"></i> ${post.stats.upvotes}
                </button>
                <button class="btn btn-link vote-btn ${post.user_vote === 'downvote' ? 'active' : ''}" data-vote-type="downvote">
                    <i class="fas fa-arrow-down"></i> ${post.stats.downvotes}
                </button>
                <button class="btn btn-link">
                    <i class="fas fa-comment"></i> ${post.stats.comments}
                </button>
                <button class="btn btn-link report-btn">
                    <i class="fas fa-flag"></i>
                </button>
            </div>
        </div>
    `;
    }

    // Render comments
    function renderComments(comments) {
        const commentsList = document.getElementById('comments-list');
        if (!comments || comments.length === 0) {
            commentsList.innerHTML = '<p class="text-muted"><?= $dict['no_comments_yet'] ?></p>';
            return;
        }

        commentsList.innerHTML = comments.map(comment => `
        <div class="comment-item mb-3">
            <div class="d-flex">
                <img src="assets/img/avatars/${comment.author.avatar}.png" class="rounded-circle mr-3" width="32" height="32" alt="User Avatar">
                <div>
                    <h6 class="mb-0">${comment.author.username}</h6>
                    <small class="text-muted">${new Date(comment.created_at).toLocaleDateString()}</small>
                    <p class="mt-2">${comment.content}</p>
                </div>
            </div>
        </div>
    `).join('');
    }

    // Handle voting
    async function handleVote(voteType) {
        try {
            const formData = new FormData();
            formData.append('post_id', postId);
            formData.append('vote_type', voteType);
            formData.append('user_id', '<?php echo $_SESSION['user_id'] ?? ''; ?>');

            const response = await fetch('server/api_flutter/posts/vote.php', {
                method: 'POST',
                body: formData
            });
            const data = await response.json();
            if (data.success) {
                // Update UI with new vote counts
                const upvoteBtn = document.querySelector('[data-vote-type="upvote"]');
                const downvoteBtn = document.querySelector('[data-vote-type="downvote"]');

                upvoteBtn.classList.toggle('active', data.data.vote_status.user_vote === 'upvote');
                downvoteBtn.classList.toggle('active', data.data.vote_status.user_vote === 'downvote');

                upvoteBtn.innerHTML = `<i class="fas fa-arrow-up"></i> ${data.data.vote_status.upvotes}`;
                downvoteBtn.innerHTML = `<i class="fas fa-arrow-down"></i> ${data.data.vote_status.downvotes}`;
            }
        } catch (error) {
            console.error('Error voting:', error);
        }
    }

    // Handle reporting
    function showReportDialog() {
        Swal.fire({
            title: '<?= $dict['report_post'] ?>',
            html: `
                <select id="report-type" class="form-control mb-3">
                    <option value="fake">Fake</option>
                    <option value="harassment">Harassment</option>
                    <option value="spam">Spam</option>
                    <option value="other">Other</option>
                </select>
                <textarea id="report-description" class="form-control" placeholder="<?= $dict['report_description'] ?>"></textarea>
            `,
            showCancelButton: true,
            confirmButtonText: '<?= $dict['report'] ?>',
            cancelButtonText: '<?= $dict['cancel'] ?>',
            preConfirm: () => {
                return {
                    type: document.getElementById('report-type').value,
                    description: document.getElementById('report-description').value
                }
            }
        }).then((result) => {
            if (result.isConfirmed) {
                submitReport(result.value.type, result.value.description);
            }
        });
    }

    async function submitReport(type, description) {
        try {
            const formData = new FormData();
            formData.append('post_id', postId);
            formData.append('report_type', type);
            formData.append('description', description);
            formData.append('user_id', '<?php echo $_SESSION['user_id'] ?? ''; ?>');

            const response = await fetch('server/api_flutter/reports/reportpost.php', {
                method: 'POST',
                body: formData
            });
            const data = await response.json();
            if (data.success) {
                Swal.fire('<?= $dict['success'] ?>', '<?= $dict['post_reported_success'] ?>', 'success');
            }
        } catch (error) {
            console.error('Error reporting post:', error);
            Swal.fire('<?= $dict['error'] ?>', '<?= $dict['failed_report_post'] ?>', 'error');
        }
    }

    // Handle adding comment
    async function addComment(content) {
        try {
            const formData = new FormData();
            formData.append('post_id', postId);
            formData.append('content', content);
            formData.append('user_id', '<?php echo $_SESSION['user_id'] ?? ''; ?>');

            const response = await fetch('server/api_flutter/comments/addcomment.php', {
                method: 'POST',
                body: formData
            });
            const data = await response.json();
            if (data.success) {
                document.getElementById('comment-content').value = '';
                fetchPostDetails(); // Reload post details
            }
        } catch (error) {
            console.error('Error adding comment:', error);
        }
    }

    // Event Listeners
    document.addEventListener('DOMContentLoaded', () => {
        fetchPostDetails();

        // Vote buttons
        document.addEventListener('click', (e) => {
            if (e.target.closest('.vote-btn')) {
                const btn = e.target.closest('.vote-btn');
                const voteType = btn.dataset.voteType;
                handleVote(voteType);
            }
        });

        // Report button
        document.addEventListener('click', (e) => {
            if (e.target.closest('.report-btn')) {
                showReportDialog();
            }
        });

        // Comment form
        document.getElementById('comment-form').addEventListener('submit', (e) => {
            e.preventDefault();
            const content = document.getElementById('comment-content').value.trim();
            if (content) {
                addComment(content);
            }
        });
    });
</script>

<?php
include 'includes/footer.php';
?>