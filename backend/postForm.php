<?php
// Start the session if it's not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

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
                        <li class="breadcrumb-item active" aria-current="page"><?= $dict['create_post'] ?></li>
                    </ol>
                </nav>
                <h2 class="breadcrumb-title"><?= $dict['create_post'] ?></h2>
            </div>
        </div>
    </div>
</div>

<!-- Page Content -->
<div class="content">
    <div class="container">
        <div class="row">
            <div class="col-md-7 col-lg-8">
                <div class="card">
                    <div class="card-body">
                        <!-- Post Creation Form -->
                        <form id="create-post-form">
                            <div class="info-widget">
                                <h4 class="card-title"><?= $dict['create_new_post'] ?></h4>
                                <div class="row">
                                    <!-- Post Content -->
                                    <div class="col-md-12 col-sm-12">
                                        <div class="form-group card-label">
                                            <label><?= $dict['content'] ?></label>
                                            <textarea id="post-content" class="form-control" rows="6"
                                                required></textarea>
                                            <small class="form-text text-muted">
                                                <?= $dict['content_placeholder'] ?>
                                            </small>
                                        </div>
                                    </div>

                                    <!-- Hashtags -->
                                    <div class="col-md-12 col-sm-12">
                                        <div class="form-group card-label">
                                            <label><?= $dict['hashtags'] ?></label>
                                            <input type="text" id="post-hashtags" class="form-control"
                                                placeholder="<?= $dict['hashtags_placeholder'] ?>">
                                            <small class="form-text text-muted">
                                                <?= $dict['hashtags_help'] ?>
                                            </small>
                                        </div>
                                    </div>

                                    <!-- Category -->
                                    <div class="col-md-12 col-sm-12">
                                        <div class="form-group card-label">
                                            <label><?= $dict['category'] ?? 'Category' ?></label>
                                            <select id="post-category" class="form-control">
                                                <option value="NO_CATEGORY" selected>
                                                    <?= $dict['no_category'] ?? 'No Category' ?></option>
                                                <option value="MENTAL_HEALTH">Mental Health</option>
                                                <option value="GENDER_BASED_VIOLENCE">Gender Based Violence</option>
                                                <option value="FGM_AND_REPRODUCTIVE_HEALTH">FGM & Reproductive Health
                                                </option>
                                                <option value="EARLY_MARRIAGE_AND_MOTHERHOOD">Early Marriage &
                                                    Motherhood</option>
                                                <option value="FAMILY_AND_PARENTING">Family & Parenting</option>
                                                <option value="SELF_CONFIDENCE_AND_EMPOWERMENT">Self Confidence &
                                                    Empowerment</option>
                                                <option value="SPIRITUAL_AND_COMMUNITY_SUPPORT">Spiritual & Community
                                                    Support</option>
                                            </select>
                                        </div>
                                    </div>

                                    <!-- Image Upload -->
                                    <div class="col-md-12 col-sm-12">
                                        <div class="form-group card-label">
                                            <label><?= $dict['attach_image'] ?></label>
                                            <input type="file" id="post-image-upload" accept="image/*"
                                                style="display: none;" onchange="handlePostImageUpload(event)">
                                            <button type="button" class="btn btn-outline-secondary"
                                                onclick="document.getElementById('post-image-upload').click()">
                                                <i class="fas fa-image"></i> <?= $dict['select_image'] ?>
                                            </button>
                                            <div id="post-image-preview-container"
                                                style="margin-top: 8px; display: none;">
                                                <img id="post-image-preview" src="" alt="Image Preview"
                                                    style="max-width: 200px; max-height: 150px; border-radius: 8px;" />
                                                <button type="button" class="btn btn-sm btn-danger ml-2"
                                                    onclick="removePostImagePreview()"><?= $dict['remove'] ?></button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="submit-section">
                                <button type="submit"
                                    class="btn btn-primary submit-btn"><?= $dict['create_post'] ?></button>
                                <a href="posts.php" class="btn btn-secondary"><?= $dict['cancel'] ?></a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    let postImageUrl = null;

    function handlePostImageUpload(event) {
        const file = event.target.files[0];
        if (!file) return;

        const formData = new FormData();
        formData.append('image', file);

        Swal.fire({
            title: '<?= $dict['uploading_image'] ?>',
            allowOutsideClick: false,
            allowEscapeKey: false,
            onBeforeOpen: () => {
                Swal.showLoading();
            }
        });

        fetch('server/api_flutter/upload_image.php', {
            method: 'POST',
            body: formData
        })
            .then(response => response.json())
            .then(data => {
                Swal.close();
                if (data.success && data.data && data.data.image_url) {
                    postImageUrl = data.data.image_url;
                    document.getElementById('post-image-preview').src = postImageUrl;
                    document.getElementById('post-image-preview-container').style.display = 'block';
                } else {
                    Swal.fire('<?= $dict['error'] ?>', data.message || '<?= $dict['failed_upload_image'] ?>', 'error');
                }
            })
            .catch(error => {
                Swal.close();
                Swal.fire('<?= $dict['error'] ?>', '<?= $dict['failed_upload_image'] ?>', 'error');
            });
    }

    function removePostImagePreview() {
        postImageUrl = null;
        document.getElementById('post-image-upload').value = '';
        document.getElementById('post-image-preview').src = '';
        document.getElementById('post-image-preview-container').style.display = 'none';
    }

    document.addEventListener('DOMContentLoaded', function () {
        const form = document.getElementById('create-post-form');
        const contentInput = document.getElementById('post-content');
        const hashtagsInput = document.getElementById('post-hashtags');

        form.addEventListener('submit', async function (e) {
            e.preventDefault();

            const content = contentInput.value.trim();
            const hashtags = hashtagsInput.value.trim();

            if (!content) {
                Swal.fire({
                    icon: 'error',
                    title: '<?= $dict['error'] ?>',
                    text: '<?= $dict['post_content_empty'] ?>'
                });
                return;
            }

            try {
                const formData = new FormData();
                formData.append('content', content);
                formData.append('hashtags', hashtags);
                formData.append('user_id', '<?php echo $_SESSION['user_id']; ?>');
                formData.append('category', document.getElementById('post-category').value);
                if (postImageUrl) {
                    formData.append('image_url', postImageUrl);
                }

                const response = await fetch('server/api_flutter/posts/addpost.php', {
                    method: 'POST',
                    body: formData
                });

                const data = await response.json();

                if (data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: '<?= $dict['success'] ?>',
                        text: '<?= $dict['post_created_success'] ?>',
                        showConfirmButton: false,
                        timer: 1500
                    }).then(() => {
                        window.location.href = 'posts.php';
                    });
                } else {
                    throw new Error(data.message || '<?= $dict['failed_create_post'] ?>');
                }
            } catch (error) {
                Swal.fire({
                    icon: 'error',
                    title: '<?= $dict['error'] ?>',
                    text: error.message || '<?= $dict['failed_create_post'] ?>'
                });
            }
        });

        // Validate hashtags format
        hashtagsInput.addEventListener('input', function (e) {
            const hashtags = e.target.value.split(',').map(tag => tag.trim());
            const invalidTags = hashtags.filter(tag => tag && !tag.startsWith('#'));

            if (invalidTags.length > 0) {
                e.target.setCustomValidity('All hashtags must start with #');
            } else if (hashtags.length > 5) {
                e.target.setCustomValidity('Maximum 5 hashtags allowed');
            } else {
                e.target.setCustomValidity('');
            }
        });
    });
</script>