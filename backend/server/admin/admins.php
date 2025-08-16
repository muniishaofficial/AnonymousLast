<?php include 'includes/header.php'; ?>

<div class="page-wrapper">
    <div class="content container-fluid">
        <!-- Page Header -->
        <div class="page-header">
            <div class="row">
                <div class="col-sm-7 col-auto">
                    <h3 class="page-title">Admins Management</h3>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
                        <li class="breadcrumb-item active">Admins</li>
                    </ul>
                </div>
                <div class="col-sm-5 col">
                    <a href="#Add_Admin_Modal" data-toggle="modal" class="btn btn-primary float-right mt-2">
                        Add New Admin
                    </a>
                </div>
            </div>
        </div>

        <!-- Add this after the page header div -->
        <div class="row">
            <div class="col-sm-12">
                <div class="form-group">
                    <label for="searchAdmin">Search Admins</label>
                    <input type="text" id="searchAdmin" class="form-control" placeholder="Search by username">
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
                                        <th>Username</th>
                                        <th>Created At</th>
                                        <th class="text-right">Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="adminsTable">
                                    <!-- Admins will be populated here -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Admin Modal -->
<div class="modal fade" id="Add_Admin_Modal" aria-hidden="true" role="dialog">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add New Admin</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="addAdminForm">
                    <div class="row form-row">
                        <div class="col-12">
                            <div class="form-group">
                                <label>Username</label>
                                <input type="text" name="username" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-group">
                                <label>Password</label>
                                <input type="password" name="password" class="form-control" required>
                            </div>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary btn-block">Add Admin</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Edit Admin Modal -->
<div class="modal fade" id="Edit_Admin_Modal" aria-hidden="true" role="dialog">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Admin</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="editAdminForm">
                    <input type="hidden" id="edit_admin_id" name="admin_id">
                    <div class="row form-row">
                        <div class="col-12">
                            <div class="form-group">
                                <label>Username</label>
                                <input type="text" id="edit_username" name="username" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-group">
                                <label>Password (Leave blank to keep current)</label>
                                <input type="password" name="password" class="form-control">
                            </div>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary btn-block">Update Admin</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    // Fetch and display admins
    function fetchAdmins() {
        fetch('../api/admins/getadmins.php')
            .then(response => response.json())
            .then(admins => {
                const tableBody = document.getElementById('adminsTable');
                const searchTerm = document.getElementById('searchAdmin').value.toLowerCase();

                // Filter admins based on search term
                const filteredAdmins = admins.filter(admin =>
                    admin.username.toLowerCase().includes(searchTerm)
                );

                tableBody.innerHTML = '';
                filteredAdmins.forEach(admin => {
                    const row = document.createElement('tr');
                    row.innerHTML = `
                        <td>${admin.id}</td>
                        <td>${admin.username}</td>
                        <td>${new Date(admin.created_at).toLocaleString()}</td>
                        <td class="text-right">
                            <button onclick="editAdmin(${admin.id}, '${admin.username}')" 
                                class="btn btn-sm btn-info mr-2">
                                <i class="fe fe-edit"></i>
                            </button>
                            <button onclick="deleteAdmin(${admin.id})" 
                                class="btn btn-sm btn-danger">
                                <i class="fe fe-trash"></i>
                            </button>
                        </td>
                    `;
                    tableBody.appendChild(row);
                });
            });
    }

    // Edit admin function
    function editAdmin(adminId, username) {
        document.getElementById('edit_admin_id').value = adminId;
        document.getElementById('edit_username').value = username;
        $('#Edit_Admin_Modal').modal('show');
    }

    // Update admin form submission
    document.getElementById('editAdminForm').addEventListener('submit', function (e) {
        e.preventDefault();
        const formData = new FormData(this);

        fetch('../api/admins/updateadmin.php', {
            method: 'POST',
            body: formData
        })
            .then(response => response.json())
            .then(result => {
                if (result.success) {
                    $('#Edit_Admin_Modal').modal('hide');
                    Swal.fire({
                        icon: 'success',
                        title: 'Success',
                        text: result.message,
                        showConfirmButton: false,
                        timer: 1500
                    });
                    fetchAdmins();
                } else {
                    Swal.fire('Error', result.message, 'error');
                }
            });
    });

    // Add search event listener
    document.getElementById('searchAdmin').addEventListener('input', fetchAdmins);

    // Add new admin
    document.getElementById('addAdminForm').addEventListener('submit', function (e) {
        e.preventDefault();
        const formData = new FormData(this);

        fetch('../api/admins/addadmin.php', {
            method: 'POST',
            body: formData
        })
            .then(response => response.json())
            .then(result => {
                if (result.success) {
                    $('#Add_Admin_Modal').modal('hide');
                    this.reset();
                    Swal.fire('Success', result.message, 'success');
                    fetchAdmins();
                } else {
                    Swal.fire('Error', result.message, 'error');
                }
            });
    });

    // Delete admin
    function deleteAdmin(adminId) {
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
                fetch(`../api/admins/deleteadmin.php?id=${adminId}`)
                    .then(response => response.json())
                    .then(result => {
                        if (result.success) {
                            Swal.fire('Deleted!', result.message, 'success');
                            fetchAdmins();
                        } else {
                            Swal.fire('Error!', result.message, 'error');
                        }
                    });
            }
        });
    }

    // Initial load
    document.addEventListener('DOMContentLoaded', fetchAdmins);
</script>

<?php include 'includes/footer.php'; ?>