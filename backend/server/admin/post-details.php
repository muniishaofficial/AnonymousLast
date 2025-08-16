<?php
include 'includes/header.php';
include '../includes/db.php';

$postId = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Fetch post details with votes and user info
$query = "SELECT 
    p.*,
    u.username,
    (SELECT COUNT(*) FROM Comments WHERE post_id = p.post_id) as comment_count,
    (SELECT COUNT(*) FROM Votes WHERE post_id = p.post_id AND vote_type = 'upvote') as upvotes,
    (SELECT COUNT(*) FROM Votes WHERE post_id = p.post_id AND vote_type = 'downvote') as downvotes
FROM Posts p
LEFT JOIN Users u ON p.user_id = u.user_id
WHERE p.post_id = ?";

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $postId);
$stmt->execute();
$post = $stmt->get_result()->fetch_assoc();

if (!$post) {
    header("Location: posts.php");
    exit;
}
?>

<div class="page-wrapper">
    <div class="content container-fluid">
        <!-- Page Header -->
        <div class="page-header">
            <div class="row">
                <div class="col-sm-7 col-auto">
                    <h3 class="page-title">Post Details</h3>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="posts.php">Posts</a></li>
                        <li class="breadcrumb-item active">Post Details</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Post Details -->
        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-body">
                        <h4>Post Content</h4>
                        <span
                            class="badge badge-info mb-2"><?php echo htmlspecialchars($post['category'] ?? 'No Category'); ?></span>
                        <p><?php echo htmlspecialchars($post['content']); ?></p>

                        <div class="hashtags mb-3">
                            <?php
                            $hashtags = json_decode($post['hashtags'] ?? '[]', true);
                            foreach ($hashtags as $tag) {
                                echo "<span class='badge badge-info mr-1'>{$tag}</span>";
                            }
                            ?>
                        </div>

                        <div class="post-meta">
                            <p>
                                <strong>Author:</strong> <?php echo htmlspecialchars($post['username']); ?><br>
                                <strong>Created:</strong>
                                <?php echo date('Y-m-d H:i:s', strtotime($post['created_at'])); ?><br>
                                <strong>Last Updated:</strong>
                                <?php echo date('Y-m-d H:i:s', strtotime($post['updated_at'])); ?>
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <h4>Engagement Statistics</h4>
                        <div class="stats">
                            <p>
                                <i class="fe fe-thumbs-up text-success"></i> Upvotes:
                                <?php echo $post['upvotes']; ?><br>
                                <i class="fe fe-thumbs-down text-danger"></i> Downvotes:
                                <?php echo $post['downvotes']; ?><br>
                                <i class="fe fe-message-square"></i> Comments: <?php echo $post['comment_count']; ?>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Comments Section -->
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Comments</h4>
                        <button class="btn btn-primary float-right" onclick="addComment()">Add Comment</button>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>User</th>
                                        <th>Comment</th>
                                        <th>Created At</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="commentsTable">
                                    <!-- Comments will be loaded here -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Comment Modal -->
<div class="modal fade" id="Add_Comment_Modal" aria-hidden="true" role="dialog">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Comment</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="addCommentForm">
                    <input type="hidden" name="post_id" value="<?php echo $postId; ?>">
                    <div class="form-group">
                        <label>User</label>
                        <select name="user_id" class="form-control" required>
                            <!-- Users will be populated here -->
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Comment</label>
                        <textarea name="content" class="form-control" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary btn-block">Add Comment</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Edit Comment Modal -->
<div class="modal fade" id="Edit_Comment_Modal" aria-hidden="true" role="dialog">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Comment</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="editCommentForm">
                    <input type="hidden" name="comment_id" id="editCommentId">
                    <div class="form-group">
                        <label>Comment</label>
                        <textarea name="content" id="editCommentContent" class="form-control" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary btn-block">Save Changes</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    // Load comments
    function loadComments() {
        fetch(`../api/comments/getcomments.php?post_id=<?php echo $postId; ?>`)
            .then(response => response.json())
            .then(comments => {
                const tableBody = document.getElementById('commentsTable');
                tableBody.innerHTML = '';

                comments.forEach(comment => {
                    const row = document.createElement('tr');
                    row.innerHTML = `
                    <td>${comment.username}</td>
                    <td>${comment.content}</td>
                    <td>${new Date(comment.created_at).toLocaleString()}</td>
                    <td>
                        <button onclick="editComment(${comment.comment_id})" class="btn btn-sm btn-primary">
                            <i class="fe fe-edit"></i>
                        </button>
                        <button onclick="deleteComment(${comment.comment_id})" class="btn btn-sm btn-danger">
                            <i class="fe fe-trash"></i>
                        </button>
                    </td>
                `;
                    tableBody.appendChild(row);
                });
            });
    }

    // Load users for comment form
    function loadUsers() {
        fetch('../api/users/getusers.php')
            .then(response => response.json())
            .then(users => {
                const select = document.querySelector('select[name="user_id"]');
                select.innerHTML = '<option value="">Select User</option>';
                users.forEach(user => {
                    select.innerHTML += `<option value="${user.user_id}">${user.username}</option>`;
                });
            });
    }

    // Add comment
    function addComment() {
        loadUsers();
        $('#Add_Comment_Modal').modal('show');
    }

    // Edit comment
    function editComment(commentId) {
        fetch(`../api/comments/getcomment.php?id=${commentId}`)
            .then(response => response.json())
            .then(comment => {
                document.getElementById('editCommentId').value = comment.comment_id;
                document.getElementById('editCommentContent').value = comment.content;
                $('#Edit_Comment_Modal').modal('show');
            });
    }

    // Delete comment
    function deleteComment(commentId) {
        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch(`../api/comments/deletecomment.php?id=${commentId}`)
                    .then(response => response.json())
                    .then(result => {
                        if (result.success) {
                            Swal.fire('Deleted!', result.message, 'success');
                            loadComments();
                        } else {
                            Swal.fire('Error!', result.message, 'error');
                        }
                    });
            }
        });
    }

    // Event Listeners
    document.addEventListener('DOMContentLoaded', function () {
        loadComments();

        // Add comment form submission
        document.getElementById('addCommentForm').addEventListener('submit', function (e) {
            e.preventDefault();
            const formData = new FormData(this);

            fetch('../api/comments/addcomment.php', {
                method: 'POST',
                body: formData
            })
                .then(response => response.json())
                .then(result => {
                    if (result.success) {
                        $('#Add_Comment_Modal').modal('hide');
                        this.reset();
                        Swal.fire('Success', result.message, 'success');
                        loadComments();
                    } else {
                        Swal.fire('Error', result.message, 'error');
                    }
                });
        });

        // Edit comment form submission
        document.getElementById('editCommentForm').addEventListener('submit', function (e) {
            e.preventDefault();
            const formData = new FormData(this);

            fetch('../api/comments/updatecomment.php', {
                method: 'POST',
                body: formData
            })
                .then(response => response.json())
                .then(result => {
                    if (result.success) {
                        $('#Edit_Comment_Modal').modal('hide');
                        Swal.fire('Success', result.message, 'success');
                        loadComments();
                    } else {
                        Swal.fire('Error', result.message, 'error');
                    }
                });
        });
    });
</script>

<?php include 'includes/footer.php'; ?>