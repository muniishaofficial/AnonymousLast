<?php
include 'includes/header.php';
?>
<div class="page-wrapper">

    <div class="content container-fluid">

        <!-- Page Header -->
        <div class="page-header">
            <div class="row">
                <div class="col-sm-7 col-auto">
                    <h3 class="page-title">Users</h3>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
                        <li class="breadcrumb-item active">Users</li>
                    </ul>
                </div>
                <div class="col-sm-5 col">
                    <a href="#Add_User_details" data-toggle="modal" class="btn btn-primary float-right mt-2">Add</a>
                </div>
            </div>
            <div class="row">
                <div class="col-sm-12">
                    <div class="form-group">
                        <label for="searchUser">Search Users</label>
                        <input type="text" id="searchUser" class="form-control" placeholder="Search by username">
                    </div>
                </div>
            </div>
        </div>
        <!-- /Page Header -->

        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="datatable table table-hover table-center mb-0">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Username</th>
                                        <th>Trust Score</th>
                                        <th>User Type</th>
                                        <th>Created At</th>
                                        <th class="text-right">Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="usersTable">
                                    <!-- Users will be populated here by JavaScript -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Add User Modal -->
    <div class="modal fade" id="Add_User_details" aria-hidden="true" role="dialog">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add User</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="addUserForm" method="POST">
                        <div class="row form-row">
                            <div class="col-12">
                                <div class="form-group">
                                    <label>Username</label>
                                    <input type="text" class="form-control" name="username" required>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-group">
                                    <label>Password</label>
                                    <input type="password" class="form-control" name="password" required>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-group">
                                    <label>User Type</label>
                                    <select class="form-control" name="user_type" required>
                                        <option value="user">User</option>
                                        <option value="moderator">Moderator</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-group">
                                    <label>Category (Optional)</label>
                                    <select class="form-control" name="category">
                                        <option value="">None</option>
                                        <option value="MENTAL_HEALTH">Mental Health</option>
                                        <option value="GENDER_BASED_VIOLENCE">Gender-Based Violence (GBV)</option>
                                        <option value="FGM_AND_REPRODUCTIVE_HEALTH">FGM & Reproductive Health</option>
                                        <option value="EARLY_MARRIAGE_AND_MOTHERHOOD">Early Marriage & Motherhood
                                        </option>
                                        <option value="FAMILY_AND_PARENTING">Family & Parenting</option>
                                        <option value="SELF_CONFIDENCE_AND_EMPOWERMENT">Self-Confidence & Empowerment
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
    <!-- /Add User Modal -->

    <!-- Update User Modal -->
    <div class="modal fade" id="Update_User_details" aria-hidden="true" role="dialog">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Update User</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="updateUserForm">
                        <input type="hidden" id="updateUserId" name="user_id">
                        <div class="row form-row">
                            <div class="col-12">
                                <div class="form-group">
                                    <label>Username</label>
                                    <input type="text" id="updateUsername" name="username" class="form-control"
                                        required>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-group">
                                    <label>Password (Leave blank to keep current)</label>
                                    <input type="password" id="updatePassword" name="password" class="form-control">
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-group">
                                    <label>Trust Score</label>
                                    <input type="number" id="updateTrustScore" name="trust_score" class="form-control"
                                        min="0" max="100">
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-group">
                                    <label>User Type</label>
                                    <select id="updateUserType" name="user_type" class="form-control">
                                        <option value="user">User</option>
                                        <option value="moderator">Moderator</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-group">
                                    <label>Category (Optional)</label>
                                    <select id="updateCategory" name="category" class="form-control">
                                        <option value="">None</option>
                                        <option value="MENTAL_HEALTH">Mental Health</option>
                                        <option value="GENDER_BASED_VIOLENCE">Gender-Based Violence (GBV)</option>
                                        <option value="FGM_AND_REPRODUCTIVE_HEALTH">FGM & Reproductive Health</option>
                                        <option value="EARLY_MARRIAGE_AND_MOTHERHOOD">Early Marriage & Motherhood
                                        </option>
                                        <option value="FAMILY_AND_PARENTING">Family & Parenting</option>
                                        <option value="SELF_CONFIDENCE_AND_EMPOWERMENT">Self-Confidence & Empowerment
                                        </option>
                                        <option value="SPIRITUAL_AND_COMMUNITY_SUPPORT">Spiritual & Community Support
                                        </option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary btn-block">Update Changes</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- /Update User Modal -->


</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Fetch users from the API
        fetchUsers();

        // Search functionality
        document.getElementById('searchUser').addEventListener('input', function () {
            const searchTerm = this.value.toLowerCase();
            fetchUsers();
        });
    });

    function fetchUsers() {
        fetch('../api/users/getusers.php')
            .then(response => response.json())
            .then(data => {
                const tableBody = document.querySelector('#usersTable');

                function renderUsers(users) {
                    tableBody.innerHTML = '';
                    users.forEach(user => {
                        const row = document.createElement('tr');
                        const userTypeClass = user.user_type === 'moderator' ? 'badge-success' : 'badge-primary';
                        row.innerHTML = `
                            <td>${user.user_id}</td>
                            <td>${user.username}</td>
                            <td>${user.trust_score}</td>
                            <td>
                                <span class="badge ${userTypeClass} user-type-badge" 
                                      onclick="toggleUserType(${user.user_id}, '${user.user_type}')">
                                    ${user.user_type}
                                </span>
                            </td>
                            <td>${new Date(user.created_at).toLocaleDateString()}</td>
                            <td>
                                <div class="form-button-action">
                                    <button class="btn btn-sm bg-info-light" onclick="editUser(${user.user_id})">
                                        <i class="fe fe-pencil"></i> Update
                                    </button>
                                    <a class="btn btn-sm bg-danger-light" onclick="deleteUser(${user.user_id})">
                                        <i class="fe fe-trash"></i> Delete
                                    </a>
                                </div>
                            </td>
                        `;
                        tableBody.appendChild(row);
                    });
                }

                const searchTerm = document.getElementById('searchUser').value.toLowerCase();
                const filteredUsers = data.filter(user => {
                    return user.username.toLowerCase().includes(searchTerm);
                });
                renderUsers(filteredUsers);
            })
            .catch(error => console.error('Error fetching users:', error));
    }
    function editUser(userId) {
        fetch('../api/users/getusers.php')
            .then(response => response.json())
            .then(users => {
                const user = users.find(u => u.user_id == userId);
                if (user) {
                    document.getElementById('updateUserId').value = user.user_id;
                    document.getElementById('updateUsername').value = user.username;
                    document.getElementById('updateTrustScore').value = user.trust_score;
                    document.getElementById('updateUserType').value = user.user_type;
                    document.getElementById('updateCategory').value = user.category || '';
                    document.getElementById('updatePassword').value = '';
                    $('#Update_User_details').modal('show');
                } else {
                    console.error('User not found');
                    alert('User not found!');
                }
            })
            .catch(error => {
                console.error('Error fetching users:', error);
            });
    }


    function toggleUserType(userId, currentType) {
        const newType = currentType === 'user' ? 'moderator' : 'user';

        Swal.fire({
            title: 'Confirm Type Change',
            text: `Are you sure you want to change this user to ${newType}?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, change it!'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch('../api/users/updateuser.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        user_id: userId,
                        user_type: newType,
                        type_toggle: true
                    })
                })
                    .then(response => response.json())
                    .then(result => {
                        if (result.success) {
                            fetchUsers(); // Refresh the table
                            Swal.fire({
                                icon: 'success',
                                title: 'Success',
                                text: `User type updated to ${newType}`,
                                timer: 1500,
                                showConfirmButton: false
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: result.message
                            });
                        }
                    });
            }
        });
    }

    // Add form submission handler
    document.getElementById('addUserForm').addEventListener('submit', function (event) {
        event.preventDefault();
        const formData = new FormData(this);

        fetch('../api/users/adduser.php', {
            method: 'POST',
            body: formData
        })
            .then(response => response.json())
            .then(result => {
                if (result.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'User Added',
                        text: result.message
                    }).then(() => location.reload());
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: result.message
                    });
                }
            });
    });

    // Update form submission handler
    document.getElementById('updateUserForm').addEventListener('submit', function (event) {
        event.preventDefault();
        const formData = new FormData(this);

        fetch('../api/users/updateuser.php', {
            method: 'POST',
            body: formData
        })
            .then(response => response.json())
            .then(result => {
                if (result.success) {
                    $('#Update_User_details').modal('hide');
                    Swal.fire({
                        icon: 'success',
                        title: 'Success',
                        text: result.message
                    }).then(() => {
                        fetchUsers(); // Refresh the table
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: result.message
                    });
                }
            });
    });

    function deleteUser(userId) {
        Swal.fire({
            title: 'Are you sure?',
            text: "This action cannot be undone!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch(`../api/users/deleteuser.php?user_id=${userId}`)
                    .then(response => response.json())
                    .then(result => {
                        if (result.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Deleted!',
                                text: result.message
                            }).then(() => location.reload());
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: result.message
                            });
                        }
                    });
            }
        });
    }
</script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>

<?php
include 'includes/footer.php';
?>