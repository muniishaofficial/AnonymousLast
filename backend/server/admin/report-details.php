<?php
include 'includes/header.php';
include '../includes/db.php';

$reportId = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Fetch report details with user and post info
$query = "SELECT 
    r.*,
    u.username as reporter_username,
    p.content as post_content,
    p.hashtags as post_hashtags,
    pu.username as post_author
FROM Reports r
LEFT JOIN Users u ON r.user_id = u.user_id
LEFT JOIN Posts p ON r.post_id = p.post_id
LEFT JOIN Users pu ON p.user_id = pu.user_id
WHERE r.report_id = ?";

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $reportId);
$stmt->execute();
$report = $stmt->get_result()->fetch_assoc();

if (!$report) {
    header("Location: reports.php");
    exit;
}
?>

<div class="page-wrapper">
    <div class="content container-fluid">
        <!-- Page Header -->
        <div class="page-header">
            <div class="row">
                <div class="col-sm-7 col-auto">
                    <h3 class="page-title">Report Details</h3>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="reports.php">Reports</a></li>
                        <li class="breadcrumb-item active">Report Details</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Report Details -->
        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-body">
                        <h4>Report Information</h4>
                        <div class="report-meta">
                            <p>
                                <strong>Report Type:</strong>
                                <span class="badge badge-<?php echo getTypeColor($report['report_type']); ?>">
                                    <?php echo htmlspecialchars($report['report_type']); ?>
                                </span><br>
                                <strong>Reported By:</strong>
                                <?php echo htmlspecialchars($report['reporter_username']); ?><br>
                                <strong>Status:</strong>
                                <span class="badge badge-<?php echo getStatusColor($report['status']); ?>">
                                    <?php echo htmlspecialchars($report['status']); ?>
                                </span><br>
                                <strong>Created:</strong>
                                <?php echo date('Y-m-d H:i:s', strtotime($report['created_at'])); ?><br>
                                <strong>Last Updated:</strong>
                                <?php echo date('Y-m-d H:i:s', strtotime($report['updated_at'])); ?>
                            </p>
                        </div>

                        <div class="report-description mb-4">
                            <h5>Description</h5>
                            <p><?php echo nl2br(htmlspecialchars($report['description'])); ?></p>
                        </div>

                        <div class="reported-content">
                            <h5>Reported Post</h5>
                            <div class="card bg-light">
                                <div class="card-body">
                                    <p class="mb-1">
                                        <strong>Author:</strong>
                                        <?php echo htmlspecialchars($report['post_author']); ?>
                                    </p>
                                    <span
                                        class="badge badge-info mb-2"><?php echo htmlspecialchars($report['category'] ?? 'No Category'); ?></span>
                                    <p class="mb-2"><?php echo htmlspecialchars($report['post_content']); ?></p>
                                    <div class="hashtags">
                                        <?php
                                        $hashtags = json_decode($report['post_hashtags'] ?? '[]', true);
                                        foreach ($hashtags as $tag) {
                                            echo "<span class='badge badge-info mr-1'>{$tag}</span>";
                                        }
                                        ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <h4>Actions</h4>
                        <form id="updateStatusForm" class="mb-3">
                            <input type="hidden" name="report_id" value="<?php echo $reportId; ?>">
                            <div class="form-group">
                                <label>Update Status</label>
                                <select name="status" class="form-control">
                                    <option value="pending" <?php echo $report['status'] === 'pending' ? 'selected' : ''; ?>>
                                        Pending
                                    </option>
                                    <option value="approved" <?php echo $report['status'] === 'approved' ? 'selected' : ''; ?>>
                                        Approved
                                    </option>
                                    <option value="rejected" <?php echo $report['status'] === 'rejected' ? 'selected' : ''; ?>>
                                        Rejected
                                    </option>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-primary btn-block">Update Status</button>
                        </form>

                        <button onclick="deletePost(<?php echo $report['post_id']; ?>)"
                            class="btn btn-danger btn-block mb-2">
                            Delete Reported Post
                        </button>

                        <button onclick="deleteReport(<?php echo $reportId; ?>)" class="btn btn-warning btn-block">
                            Delete Report
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Update report status
    document.getElementById('updateStatusForm').addEventListener('submit', function (e) {
        e.preventDefault();
        const formData = new FormData(this);

        fetch('../api/reports/updatestatus.php', {
            method: 'POST',
            body: formData
        })
            .then(response => response.json())
            .then(result => {
                if (result.success) {
                    Swal.fire('Success', result.message, 'success');
                } else {
                    Swal.fire('Error', result.message, 'error');
                }
            });
    });

    // Delete reported post
    function deletePost(postId) {
        Swal.fire({
            title: 'Delete Post?',
            text: "This will permanently delete the reported post!",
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
                            Swal.fire('Deleted!', 'Post has been deleted.', 'success')
                                .then(() => {
                                    window.location.href = 'reports.php';
                                });
                        } else {
                            Swal.fire('Error!', result.message, 'error');
                        }
                    });
            }
        });
    }

    // Delete report
    function deleteReport(reportId) {
        Swal.fire({
            title: 'Delete Report?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch(`../api/reports/deletereport.php?id=${reportId}`)
                    .then(response => response.json())
                    .then(result => {
                        if (result.success) {
                            Swal.fire('Deleted!', result.message, 'success')
                                .then(() => {
                                    window.location.href = 'reports.php';
                                });
                        } else {
                            Swal.fire('Error!', result.message, 'error');
                        }
                    });
            }
        });
    }
</script>

<?php
function getTypeColor($type)
{
    $colors = [
        'fake' => 'warning',
        'harassment' => 'danger',
        'spam' => 'info',
        'other' => 'secondary'
    ];
    return $colors[$type] ?? 'secondary';
}

function getStatusColor($status)
{
    $colors = [
        'pending' => 'warning',
        'approved' => 'success',
        'rejected' => 'danger'
    ];
    return $colors[$status] ?? 'secondary';
}
?>

<?php include 'includes/footer.php'; ?>