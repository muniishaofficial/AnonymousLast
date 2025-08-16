<?php
include 'includes/header.php';

// Retrieve admin details from the session
$admin_id = $_SESSION['admin_id'];
$username = $_SESSION['username'];
?>

<!-- Page Wrapper -->
<div class="page-wrapper">
    <div class="content container-fluid">
        <div class="page-header">
            <div class="row">
                <div class="col">
                    <h3 class="page-title">Profile</h3>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item active">Profile</li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title d-flex justify-content-between">
                            <span>Admin Information</span>
                            <button type="button" class="btn btn-primary" data-toggle="modal"
                                data-target="#editProfileModal">
                                Edit
                            </button>
                        </h5>

                        <!-- Display Admin Info -->
                        <div class="row form-row">
                            <div class="col-12">
                                <div class="form-group">
                                    <label>Username</label>
                                    <input type="text" class="form-control" value="<?php echo $username; ?>" disabled>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-group">
                                    <label>Admin ID</label>
                                    <input type="text" class="form-control" value="<?php echo $admin_id; ?>" disabled>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal to Edit Profile -->
<div class="modal fade" id="editProfileModal" tabindex="-1" role="dialog" aria-labelledby="editProfileModalLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editProfileModalLabel">Edit Profile</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="updateProfileForm">
                    <input type="hidden" id="admin_id" value="<?php echo $admin_id; ?>">
                    <div class="form-group">
                        <label>Username</label>
                        <input type="text" id="username" class="form-control" value="<?php echo $username; ?>" required>
                    </div>
                    <div class="form-group">
                        <label>New Password (optional)</label>
                        <input type="password" id="new_password" class="form-control" minlength="6">
                        <small class="form-text text-muted">Leave blank if you don't want to change your
                            password</small>
                    </div>
                    <button type="submit" class="btn btn-primary btn-block">Update Profile</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

<script>
    document.getElementById('updateProfileForm').addEventListener('submit', function (event) {
        event.preventDefault();

        const formData = new FormData();
        formData.append('admin_id', document.getElementById('admin_id').value);
        formData.append('username', document.getElementById('username').value);
        formData.append('password', document.getElementById('new_password').value);

        // Send updated profile data to the API
        fetch('../api/admins/updateadmin.php', {
            method: 'POST',
            body: formData
        })
            .then(response => response.json())
            .then(result => {
                if (result.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Profile Updated',
                        text: result.message,
                    }).then(() => {
                        location.reload();
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: result.message,
                    });
                }
            })
            .catch(error => {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'An unexpected error occurred while updating your profile.',
                });
                console.error('Error updating profile:', error);
            });
    });
</script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>