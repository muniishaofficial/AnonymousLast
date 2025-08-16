<?php
include 'includes/header.php';
include '../includes/db.php';

$caseId = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Fetch case details
$query = "SELECT 
    e.*,
    u.username,
    (SELECT COUNT(*) FROM case_actions WHERE emergency_case_id = e.id) as action_count
FROM emergency_cases e
LEFT JOIN Users u ON e.user_id = u.user_id
WHERE e.id = ?";

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $caseId);
$stmt->execute();
$case = $stmt->get_result()->fetch_assoc();

if (!$case) {
    header("Location: emergency-cases.php");
    exit;
}
?>

<div class="page-wrapper">
    <div class="content container-fluid">
        <!-- Page Header -->
        <div class="page-header">
            <div class="row">
                <div class="col-sm-7 col-auto">
                    <h3 class="page-title">Emergency Case Details</h3>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="emergency-cases.php">Emergency Cases</a></li>
                        <li class="breadcrumb-item active">Case Details</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Case Details -->
        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-body">
                        <h4><?php echo htmlspecialchars($case['title']); ?></h4>
                        <div class="case-meta mb-3">
                            <p>
                                <strong>Reported By:</strong> <?php echo htmlspecialchars($case['username']); ?><br>
                                <strong>Location:</strong>
                                <?php echo htmlspecialchars($case['location_details'] ?? 'N/A'); ?><br>
                                <strong>Created:</strong>
                                <?php echo date('Y-m-d H:i:s', strtotime($case['created_at'])); ?>
                            </p>
                        </div>

                        <div class="case-description mb-4">
                            <h5>Description</h5>
                            <p><?php echo nl2br(htmlspecialchars($case['description'])); ?></p>
                        </div>

                        <?php if ($case['image_url']): ?>
                            <div class="case-image mb-4">
                                <h5>Image</h5>
                                <img src="<?php echo htmlspecialchars($case['image_url']); ?>" alt="Case Image"
                                    class="img-fluid rounded">
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <h4>Case Actions</h4>
                        <p>Total Actions: <?php echo $case['action_count']; ?></p>
                        <button class="btn btn-primary btn-block" onclick="addAction()">
                            Add Action
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Actions List -->
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Action History</h4>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Moderator</th>
                                        <th>Action/Comment</th>
                                        <th>Created At</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="actionsTable">
                                    <!-- Actions will be loaded here -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Action Modal -->
<div class="modal fade" id="Add_Action_Modal" aria-hidden="true" role="dialog">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Action</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="addActionForm">
                    <input type="hidden" name="emergency_case_id" value="<?php echo $caseId; ?>">
                    <div class="form-group">
                        <label>Moderator</label>
                        <select name="moderator_id" class="form-control" required>
                            <!-- Moderators will be populated here -->
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Comment</label>
                        <textarea name="comment" class="form-control" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary btn-block">Add Action</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Edit Action Modal -->
<div class="modal fade" id="Edit_Action_Modal" aria-hidden="true" role="dialog">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Action</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="editActionForm">
                    <input type="hidden" name="action_id" id="editActionId">
                    <div class="form-group">
                        <label>Comment</label>
                        <textarea name="comment" id="editActionComment" class="form-control" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary btn-block">Save Changes</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    // Load case actions
    function loadActions() {
        fetch(`../api/case_actions/getcaseactions.php?case_id=<?php echo $caseId; ?>`)
            .then(response => response.json())
            .then(actions => {
                const tableBody = document.getElementById('actionsTable');
                tableBody.innerHTML = '';

                actions.forEach(action => {
                    const row = document.createElement('tr');
                    row.innerHTML = `
                        <td>${action.username}</td>
                        <td>${action.comment}</td>
                        <td>${new Date(action.created_at).toLocaleString()}</td>
                        <td>
                            <button onclick="editAction(${action.id})" class="btn btn-sm btn-primary">
                                <i class="fe fe-edit"></i>
                            </button>
                            <button onclick="deleteAction(${action.id})" class="btn btn-sm btn-danger">
                                <i class="fe fe-trash"></i>
                            </button>
                        </td>
                    `;
                    tableBody.appendChild(row);
                });
            });
    }

    // Load moderators
    function loadModerators() {
        fetch('../api/users/getmoderators.php')
            .then(response => response.json())
            .then(moderators => {
                const select = document.querySelector('select[name="moderator_id"]');
                select.innerHTML = '<option value="">Select Moderator</option>';
                moderators.forEach(mod => {
                    select.innerHTML += `<option value="${mod.user_id}">${mod.username}</option>`;
                });
            });
    }

    // Add action
    function addAction() {
        loadModerators();
        $('#Add_Action_Modal').modal('show');
    }

    // Edit action
    function editAction(actionId) {
        fetch(`../api/case_actions/getcaseaction.php?id=${actionId}`)
            .then(response => response.json())
            .then(result => {
                if (result.success) {
                    const action = result.data;
                    document.getElementById('editActionId').value = action.id;
                    document.getElementById('editActionComment').value = action.comment;
                    $('#Edit_Action_Modal').modal('show');
                } else {
                    Swal.fire('Error', result.message, 'error');
                }
            });
    }

    // Delete action
    function deleteAction(actionId) {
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
                fetch(`../api/case_actions/deletecaseaction.php?id=${actionId}`)
                    .then(response => response.json())
                    .then(result => {
                        if (result.success) {
                            Swal.fire('Deleted!', result.message, 'success');
                            loadActions();
                        } else {
                            Swal.fire('Error!', result.message, 'error');
                        }
                    });
            }
        });
    }

    // Event Listeners
    document.addEventListener('DOMContentLoaded', function () {
        loadActions();

        // Add action form submission
        document.getElementById('addActionForm').addEventListener('submit', function (e) {
            e.preventDefault();
            const formData = new FormData(this);

            fetch('../api/case_actions/addcaseaction.php', {
                method: 'POST',
                body: formData
            })
                .then(response => response.json())
                .then(result => {
                    if (result.success) {
                        $('#Add_Action_Modal').modal('hide');
                        this.reset();
                        Swal.fire('Success', result.message, 'success');
                        loadActions();
                    } else {
                        Swal.fire('Error', result.message, 'error');
                    }
                });
        });

        // Edit action form submission
        document.getElementById('editActionForm').addEventListener('submit', function (e) {
            e.preventDefault();
            const formData = new FormData(this);

            fetch('../api/case_actions/updatecaseaction.php', {
                method: 'POST',
                body: formData
            })
                .then(response => response.json())
                .then(result => {
                    if (result.success) {
                        $('#Edit_Action_Modal').modal('hide');
                        Swal.fire('Success', result.message, 'success');
                        loadActions();
                    } else {
                        Swal.fire('Error', result.message, 'error');
                    }
                });
        });
    });
</script>

<?php include 'includes/footer.php'; ?>