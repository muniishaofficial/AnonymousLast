<?php
session_start();
$lang = $_SESSION['lang'] ?? 'en';
$dict = include __DIR__ . "/lang_{$lang}.php";

$categories = [
    'NO_CATEGORY' => $dict['no_category'] ?? 'No Category',
    'MENTAL_HEALTH' => 'Mental Health',
    'GENDER_BASED_VIOLENCE' => 'Gender Based Violence',
    'FGM_AND_REPRODUCTIVE_HEALTH' => 'FGM & Reproductive Health',
    'EARLY_MARRIAGE_AND_MOTHERHOOD' => 'Early Marriage & Motherhood',
    'FAMILY_AND_PARENTING' => 'Family & Parenting',
    'SELF_CONFIDENCE_AND_EMPOWERMENT' => 'Self Confidence & Empowerment',
    'SPIRITUAL_AND_COMMUNITY_SUPPORT' => 'Spiritual & Community Support',
];
$selectedCategory = $_GET['category'] ?? '';

$is_logged_in = isset($_SESSION['user_id']);

// Redirect moderators away from posts page
if (isset($_SESSION['is_moderator']) && $_SESSION['is_moderator']) {
    header('Location: dashboard.php');
    exit();
}

include 'includes/header.php';
?>

<!-- Category Filter Bar -->
<div class="container mb-3">
    <ul class="nav nav-pills justify-content-center">
        <li class="nav-item">
            <a class="nav-link<?= $selectedCategory === '' ? ' active' : '' ?>" href="posts.php">All</a>
        </li>
        <?php foreach ($categories as $key => $label): ?>
            <li class="nav-item">
                <a class="nav-link<?= $selectedCategory === $key ? ' active' : '' ?>"
                    href="posts.php?category=<?= $key ?>"><?= htmlspecialchars($label) ?></a>
            </li>
        <?php endforeach; ?>
    </ul>
</div>

<!-- Breadcrumb -->
<div class="breadcrumb-bar">
    <div class="container-fluid">
        <div class="row align-items-center">
            <div class="col-md-12 col-12">
                <nav aria-label="breadcrumb" class="page-breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.php"><?= $dict['home'] ?></a></li>
                        <li class="breadcrumb-item active" aria-current="page"><?= $dict['posts'] ?></li>
                    </ol>
                </nav>
                <h2 class="breadcrumb-title"><?= $dict['posts'] ?></h2>
            </div>
        </div>
    </div>
</div>

<!-- Page Content -->
<div class="content">
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-12 col-lg-4 col-xl-3 theiaStickySidebar">
                <div class="card search-filter">
                    <div class="card-header">
                        <h4 class="card-title mb-0"><?= $dict['search_posts'] ?></h4>
                    </div>
                    <div class="card-body">
                        <input type="text" id="search-input" placeholder="<?= $dict['search_posts_placeholder'] ?>"
                            class="form-control mb-3">
                        <div class="btn-search">
                            <button type="button" class="btn btn-block"
                                id="search-button"><?= $dict['search'] ?></button>
                        </div>
                    </div>
                </div>

                <!-- Create Post Button -->
                <div class="card mb-4">
                    <div class="card-body">
                        <?php if ($is_logged_in): ?>
                            <a href="postForm.php" class="btn btn-primary btn-block">
                                <i class="fas fa-plus"></i> <?= $dict['create_post'] ?>
                            </a>
                        <?php else: ?>
                            <a href="login.php" class="btn btn-outline-secondary btn-block">
                                <i class="fas fa-sign-in-alt"></i> <?= $dict['login_to_post'] ?? 'Login to Post' ?>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-md-12 col-lg-8 col-xl-9">
                <div id="posts-list" class="card">
                    <div class="card-body">
                        <div class="row" id="posts-container"></div>
                    </div>
                </div>

                <div class="load-more text-center">
                    <button class="btn btn-primary btn-sm" id="load-more"><?= $dict['load_more'] ?></button>
                    <button class="btn btn-secondary btn-sm" id="load-previous"
                        style="display: none;"><?= $dict['load_previous'] ?></button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    const IS_LOGGED_IN = <?= $is_logged_in ? 'true' : 'false' ?>;
    let currentPage = 1;
    let isLoading = false;
    let hasMorePosts = true;
    let allPosts = [];

    async function fetchPosts(page = 1) {
        try {
            let url = `server/api_flutter/posts/getposts.php?page=${page}`;
            const selectedCategory = "<?= $selectedCategory ?>";
            if (selectedCategory) {
                url += `&category=${encodeURIComponent(selectedCategory)}`;
            }
            const response = await fetch(url);
            const data = await response.json();
            return {
                posts: data.data?.posts || [],
                hasMore: data.data?.posts.length === data.data?.pagination.limit
            };
        } catch (error) {
            console.error('Error fetching posts:', error);
            return { posts: [], hasMore: false };
        }
    }

    function renderPosts(posts, append = false) {
        const postsContainer = document.getElementById('posts-container');
        if (!append) postsContainer.innerHTML = '';

        if (!posts.length) {
            if (!append) {
                postsContainer.innerHTML = `<div class="col-md-12"><div class="alert alert-info text-center"><?= $dict['no_posts_found'] ?></div></div>`;
            }
            return;
        }

        posts.forEach(post => {
            const postCard = document.createElement('div');
            postCard.className = 'col-md-12 mb-4';
            postCard.innerHTML = `
                <div class="card post-card" style="cursor: pointer;" onclick="window.location.href='postdetails.php?id=${post.id}'">
                    <div class="card-body">
                        <div class="post-header d-flex align-items-center mb-3">
                            <img src="assets/img/avatars/${post.author.avatar}.png" class="rounded-circle mr-3" width="40" height="40" alt="Avatar">
                            <div>
                                <h5 class="mb-0">${post.author.username}</h5>
                                <small class="text-muted">${new Date(post.created_at).toLocaleDateString()}</small>
                            </div>
                        </div>
                        <span class="badge badge-info mb-2">${post.category || 'No Category'}</span>
                        <p class="post-content">${post.content}</p>
                        ${post.hashtags?.length ? `
                            <div class="hashtags mb-3">
                                ${post.hashtags.map(tag => `<span class="badge badge-primary mr-2">#${tag}</span>`).join('')}
                            </div>` : ''}
                        <div class="post-stats d-flex align-items-center">
                            <button class="btn btn-link vote-btn ${post.user_vote === 'upvote' ? 'active' : ''}" data-post-id="${post.id}" data-vote-type="upvote" onclick="event.stopPropagation(); handleVote(${post.id}, 'upvote')">
                                <i class="fas fa-arrow-up"></i> ${post.stats.upvotes}
                            </button>
                            <button class="btn btn-link vote-btn ${post.user_vote === 'downvote' ? 'active' : ''}" data-post-id="${post.id}" data-vote-type="downvote" onclick="event.stopPropagation(); handleVote(${post.id}, 'downvote')">
                                <i class="fas fa-arrow-down"></i> ${post.stats.downvotes}
                            </button>
                            <span class="btn btn-link" onclick="event.stopPropagation();">
                                <i class="fas fa-comment"></i> ${post.stats.comments}
                            </span>
                            <button class="btn btn-link report-btn" onclick="event.stopPropagation(); showReportDialog(${post.id})">
                                <i class="fas fa-flag"></i>
                            </button>
                        </div>
                    </div>
                </div>`;
            postsContainer.appendChild(postCard);
        });
    }

    function updatePaginationButtons() {
        document.getElementById('load-more').style.display = hasMorePosts ? 'inline-block' : 'none';
        document.getElementById('load-previous').style.display = currentPage > 1 ? 'inline-block' : 'none';
    }

    async function handleVote(postId, voteType) {
        if (!IS_LOGGED_IN) {
            window.location.href = 'login.php';
            return;
        }

        try {
            const formData = new FormData();
            formData.append('post_id', postId);
            formData.append('vote_type', voteType);
            formData.append('user_id', '<?= $_SESSION['user_id'] ?? '' ?>');

            const response = await fetch('server/api_flutter/posts/vote.php', {
                method: 'POST',
                body: formData
            });

            const data = await response.json();
            if (data.success) {
                // Update UI if needed
            }
        } catch (error) {
            console.error('Error voting:', error);
        }
    }

    function showReportDialog(postId) {
        if (!IS_LOGGED_IN) {
            window.location.href = 'login.php';
            return;
        }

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
            preConfirm: () => ({
                type: document.getElementById('report-type').value,
                description: document.getElementById('report-description').value
            })
        }).then((result) => {
            if (result.isConfirmed) {
                submitReport(postId, result.value.type, result.value.description);
            }
        });
    }

    async function submitReport(postId, type, description) {
        try {
            const formData = new FormData();
            formData.append('post_id', postId);
            formData.append('report_type', type);
            formData.append('description', description);
            formData.append('user_id', '<?= $_SESSION['user_id'] ?? '' ?>');

            const response = await fetch('server/api_flutter/reports/reportpost.php', {
                method: 'POST',
                body: formData
            });
            const data = await response.json();

            if (data.success) {
                Swal.fire('<?= $dict['success'] ?>', '<?= $dict['post_reported_success'] ?>', 'success');
            }
        } catch (error) {
            Swal.fire('<?= $dict['error'] ?>', '<?= $dict['failed_report_post'] ?>', 'error');
        }
    }

    document.addEventListener('DOMContentLoaded', async () => {
        const result = await fetchPosts(currentPage);
        allPosts = result.posts;
        renderPosts(result.posts);
        hasMorePosts = result.hasMore;
        updatePaginationButtons();

        document.getElementById('load-more').addEventListener('click', async () => {
            if (isLoading) return;
            isLoading = true;
            currentPage++;
            const result = await fetchPosts(currentPage);
            renderPosts(result.posts, true);
            hasMorePosts = result.hasMore;
            updatePaginationButtons();
            isLoading = false;
        });

        document.getElementById('load-previous').addEventListener('click', async () => {
            if (isLoading || currentPage <= 1) return;
            isLoading = true;
            currentPage--;
            const result = await fetchPosts(currentPage);
            renderPosts(result.posts);
            hasMorePosts = result.hasMore;
            updatePaginationButtons();
            isLoading = false;
        });

        document.getElementById('search-button').addEventListener('click', () => {
            const searchTerm = document.getElementById('search-input').value.toLowerCase();
            const filtered = allPosts.filter(p =>
                p.content.toLowerCase().includes(searchTerm) ||
                (p.hashtags || []).some(tag => tag.toLowerCase().includes(searchTerm))
            );
            renderPosts(filtered);
        });
    });
</script>

<?php include 'includes/footer.php'; ?>