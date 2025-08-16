<?php
include 'includes/header.php';
?>
<div class="page-wrapper">
    <div class="content container-fluid">
        <!-- Page Header -->
        <div class="page-header">
            <div class="row">
                <div class="col-sm-7 col-auto">
                    <h3 class="page-title">Posts Management</h3>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
                        <li class="breadcrumb-item active">Posts</li>
                    </ul>
                </div>
                <div class="col-sm-5 col">
                    <a href="#Add_Post_details" data-toggle="modal" class="btn btn-primary float-right mt-2">Add
                        Post</a>
                </div>
            </div>
            <div class="row">
                <div class="col-sm-12">
                    <div class="form-group">
                        <label for="searchPost">Search Posts</label>
                        <input type="text" id="searchPost" class="form-control"
                            placeholder="Search by content or hashtags">
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="datatable table table-hover table-center mb-0">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Content</th>
                                        <th>Hashtags</th>
                                        <th>Author</th>
                                        <th>Category</th>
                                        <th>Votes</th>
                                        <th>Comments</th>
                                        <th>Created At</th>
                                        <th class="text-right">Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="postsTable">
                                    <!-- Posts will be populated here -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Post Modal -->
    <div class="modal fade" id="Add_Post_details" aria-hidden="true" role="dialog">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add Post</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="addPostForm">
                        <div class="row form-row">
                            <div class="col-12">
                                <div class="form-group">
                                    <label>Content</label>
                                    <textarea name="content" class="form-control" required></textarea>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-group">
                                    <label>Hashtags (comma separated)</label>
                                    <input type="text" name="hashtags" class="form-control"
                                        placeholder="#example, #test">
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-group">
                                    <label>Category</label>
                                    <select name="category" class="form-control">
                                        <option value="NO_CATEGORY">No Category</option>
                                        <option value="MENTAL_HEALTH">Mental Health</option>
                                        <option value="GENDER_BASED_VIOLENCE">Gender Based Violence</option>
                                        <option value="FGM_AND_REPRODUCTIVE_HEALTH">FGM & Reproductive Health</option>
                                        <option value="EARLY_MARRIAGE_AND_MOTHERHOOD">Early Marriage & Motherhood
                                        </option>
                                        <option value="FAMILY_AND_PARENTING">Family & Parenting</option>
                                        <option value="SELF_CONFIDENCE_AND_EMPOWERMENT">Self Confidence & Empowerment
                                        </option>
                                        <option value="SPIRITUAL_AND_COMMUNITY_SUPPORT">Spiritual & Community Support
                                        </option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-group">
                                    <label>Author</label>
                                    <select name="user_id" class="form-control" required>
                                        <!-- Users will be populated here -->
                                    </select>
                                </div>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary btn-block">Add Post</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Post Modal -->
    <div class="modal fade" id="Edit_Post_details" aria-hidden="true" role="dialog">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Post</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="editPostForm">
                        <input type="hidden" name="post_id" id="editPostId">
                        <div class="row form-row">
                            <div class="col-12">
                                <div class="form-group">
                                    <label>Content</label>
                                    <textarea name="content" id="editContent" class="form-control" required></textarea>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-group">
                                    <label>Hashtags (comma separated)</label>
                                    <input type="text" name="hashtags" id="editHashtags" class="form-control">
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-group">
                                    <label>Category</label>
                                    <select name="category" id="editCategory" class="form-control">
                                        <option value="NO_CATEGORY">No Category</option>
                                        <option value="MENTAL_HEALTH">Mental Health</option>
                                        <option value="GENDER_BASED_VIOLENCE">Gender Based Violence</option>
                                        <option value="FGM_AND_REPRODUCTIVE_HEALTH">FGM & Reproductive Health</option>
                                        <option value="EARLY_MARRIAGE_AND_MOTHERHOOD">Early Marriage & Motherhood
                                        </option>
                                        <option value="FAMILY_AND_PARENTING">Family & Parenting</option>
                                        <option value="SELF_CONFIDENCE_AND_EMPOWERMENT">Self Confidence & Empowerment
                                        </option>
                                        <option value="SPIRITUAL_AND_COMMUNITY_SUPPORT">Spiritual & Community Support
                                        </option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary btn-block">Save Changes</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Fetch and display posts
    function fetchPosts() {
        fetch('../api/posts/getposts.php')
            .then(response => response.json())
            .then(posts => {
                const tableBody = document.getElementById('postsTable');
                tableBody.innerHTML = '';

                posts.forEach(post => {
                    const hashtags = JSON.parse(post.hashtags || '[]')
                        .map(tag => `<span class="badge badge-info">${tag}</span>`)
                        .join(' ');

                    const row = document.createElement('tr');
                    row.innerHTML = `
                    <td>${post.post_id}</td>
                    <td>${post.content.substring(0, 12)}${post.content.length > 12 ? '...' : ''}</td>
                    <td>${hashtags}</td>
                    <td>${post.username}</td>
                    <td><span class="badge badge-info">${post.category || 'No Category'}</span></td>
                    <td>
                        <i class="fa fa-arrow-up text-success"></i> ${post.upvotes}
                        <i class="fa fa-arrow-down text-danger"></i> ${post.downvotes}
                    </td>
                    <td>${post.comment_count}</td>
                    <td>${new Date(post.created_at).toLocaleDateString()}</td>
                    <td class="text-right">
                        <div class="actions">
                            <a href="post-details.php?id=${post.post_id}" class="btn btn-sm btn-info">
                                <i class="fe fe-eye"></i>
                            </a>
                            <button onclick="editPost(${post.post_id})" class="btn btn-sm btn-primary">
                                <i class="fe fe-pencil"></i>
                            </button>
                            <button onclick="deletePost(${post.post_id})" class="btn btn-sm btn-danger">
                                <i class="fe fe-trash"></i>
                            </button>
                        </div>
                    </td>
                `;
                    tableBody.appendChild(row);
                });
            });
    }

    // Load users for the add post form
    function loadUsers() {
        fetch('../api/users/getusers.php')
            .then(response => response.json())
            .then(users => {
                const select = document.querySelector('select[name="user_id"]');
                select.innerHTML = '<option value="">Select Author</option>';
                users.forEach(user => {
                    select.innerHTML += `<option value="${user.user_id}">${user.username}</option>`;
                });
            });
    }

    // Edit post function
    function editPost(postId) {
        fetch(`../api/posts/getpost.php?id=${postId}`)
            .then(response => response.json())
            .then(result => {
                if (result.success) {
                    const post = result.data;
                    document.getElementById('editPostId').value = post.post_id;
                    document.getElementById('editContent').value = post.content;

                    // Properly handle hashtags
                    const hashtags = JSON.parse(post.hashtags || '[]');
                    document.getElementById('editHashtags').value = hashtags.join(', ');
                    document.getElementById('editCategory').value = post.category || 'NO_CATEGORY';

                    $('#Edit_Post_details').modal('show');
                } else {
                    Swal.fire('Error', result.message, 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                Swal.fire('Error', 'Failed to fetch post details', 'error');
            });
    }

    // Delete post function
    function deletePost(postId) {
        Swal.fire({
            title: 'Are you sure?',
            text: "This will delete the post and all associated comments and votes!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch(`../api/posts/deletepost.php?id=${postId}`)
                    .then(response => response.json())
                    .then(result => {
                        if (result.success) {
                            Swal.fire('Deleted!', result.message, 'success');
                            fetchPosts();
                        } else {
                            Swal.fire('Error!', result.message, 'error');
                        }
                    });
            }
        });
    }

    // Event Listeners
    document.addEventListener('DOMContentLoaded', function () {
        fetchPosts();
        loadUsers();

        // Add post form submission
        document.getElementById('addPostForm').addEventListener('submit', function (e) {
            e.preventDefault();
            const formData = new FormData(this);

            // Convert hashtags to array
            const hashtags = formData.get('hashtags')
                .split(',')
                .map(tag => tag.trim())
                .filter(tag => tag);
            formData.set('hashtags', JSON.stringify(hashtags));
            formData.set('category', this.querySelector('[name="category"]').value);

            fetch('../api/posts/addpost.php', {
                method: 'POST',
                body: formData
            })
                .then(response => response.json())
                .then(result => {
                    if (result.success) {
                        $('#Add_Post_details').modal('hide');
                        Swal.fire('Success', result.message, 'success');
                        this.reset();
                        fetchPosts();
                    } else {
                        Swal.fire('Error', result.message, 'error');
                    }
                });
        });

        // Edit post form submission
        document.getElementById('editPostForm').addEventListener('submit', function (e) {
            e.preventDefault();
            const formData = new FormData(this);

            // Convert hashtags to array
            const hashtags = formData.get('hashtags')
                .split(',')
                .map(tag => tag.trim())
                .filter(tag => tag);
            formData.set('hashtags', JSON.stringify(hashtags));
            formData.set('category', document.getElementById('editCategory').value);

            fetch('../api/posts/updatepost.php', {
                method: 'POST',
                body: formData
            })
                .then(response => response.json())
                .then(result => {
                    if (result.success) {
                        $('#Edit_Post_details').modal('hide');
                        Swal.fire('Success', result.message, 'success');
                        fetchPosts();
                    } else {
                        Swal.fire('Error', result.message, 'error');
                    }
                });
        });

        // Search functionality
        document.getElementById('searchPost').addEventListener('input', function (e) {
            const searchTerm = e.target.value.toLowerCase();
            const rows = document.querySelectorAll('#postsTable tr');

            rows.forEach(row => {
                const content = row.cells[1].textContent.toLowerCase();
                const hashtags = row.cells[2].textContent.toLowerCase();
                const visible = content.includes(searchTerm) || hashtags.includes(searchTerm);
                row.style.display = visible ? '' : 'none';
            });
        });
    });
</script>

<?php include 'includes/footer.php'; ?>