<?php
include 'includes/header.php';
?>
<div class="page-wrapper">
    <div class="content container-fluid">
        <!-- Page Header -->
        <div class="page-header">
            <div class="row">
                <div class="col-sm-7 col-auto">
                    <h3 class="page-title">Emergency Cases Management</h3>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
                        <li class="breadcrumb-item active">Emergency Cases</li>
                    </ul>
                </div>
                <div class="col-sm-5 col">
                    <a href="#Add_Case_details" data-toggle="modal" class="btn btn-primary float-right mt-2">
                        Add Emergency Case
                    </a>
                </div>
            </div>
            <div class="row">
                <div class="col-sm-12">
                    <div class="form-group">
                        <label for="searchCase">Search Cases</label>
                        <input type="text" id="searchCase" class="form-control"
                            placeholder="Search by title or description">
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
                                        <th>Title</th>
                                        <th>Reported By</th>
                                        <th>Location</th>
                                        <th>Actions Taken</th>
                                        <th>Created At</th>
                                        <th class="text-right">Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="casesTable">
                                    <!-- Cases will be populated here -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Case Modal -->
    <div class="modal fade" id="Add_Case_details" aria-hidden="true" role="dialog">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add Emergency Case</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="addCaseForm">
                        <div class="row form-row">
                            <div class="col-12">
                                <div class="form-group">
                                    <label>Title</label>
                                    <input type="text" name="title" class="form-control" required>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-group">
                                    <label>Description</label>
                                    <textarea name="description" class="form-control" required></textarea>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-group">
                                    <label>Location Details</label>
                                    <input type="text" name="location_details" class="form-control">
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-group">
                                    <label>Image URL</label>
                                    <input type="url" name="image_url" class="form-control">
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-group">
                                    <label>Reported By</label>
                                    <select name="user_id" class="form-control" required>
                                        <!-- Users will be populated here -->
                                    </select>
                                </div>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary btn-block">Add Case</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Case Modal -->
    <div class="modal fade" id="Edit_Case_details" aria-hidden="true" role="dialog">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Emergency Case</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="editCaseForm">
                        <input type="hidden" name="case_id" id="editCaseId">
                        <div class="row form-row">
                            <div class="col-12">
                                <div class="form-group">
                                    <label>Title</label>
                                    <input type="text" name="title" id="editTitle" class="form-control" required>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-group">
                                    <label>Description</label>
                                    <textarea name="description" id="editDescription" class="form-control"
                                        required></textarea>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-group">
                                    <label>Location Details</label>
                                    <input type="text" name="location_details" id="editLocation" class="form-control">
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-group">
                                    <label>Image URL</label>
                                    <input type="url" name="image_url" id="editImageUrl" class="form-control">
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
    // Fetch and display emergency cases
    function fetchCases() {
        fetch('../api/emergency_cases/getemergencycases.php')
            .then(response => response.json())
            .then(cases => {
                const tableBody = document.getElementById('casesTable');
                tableBody.innerHTML = '';

                cases.forEach(case_ => {
                    const row = document.createElement('tr');
                    row.innerHTML = `
                        <td>${case_.id}</td>
                        <td>${case_.title}</td>
                        <td>${case_.username}</td>
                        <td>${case_.location_details || 'N/A'}</td>
                        <td>${case_.action_count || 0}</td>
                        <td>${new Date(case_.created_at).toLocaleDateString()}</td>
                        <td class="text-right">
                            <div class="actions">
                                <a href="case-details.php?id=${case_.id}" class="btn btn-sm btn-info">
                                    <i class="fe fe-eye"></i>
                                </a>
                                <button onclick="editCase(${case_.id})" class="btn btn-sm btn-primary">
                                    <i class="fe fe-pencil"></i>
                                </button>
                                <button onclick="deleteCase(${case_.id})" class="btn btn-sm btn-danger">
                                    <i class="fe fe-trash"></i>
                                </button>
                            </div>
                        </td>
                    `;
                    tableBody.appendChild(row);
                });
            });
    }

    // Load users for the add case form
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

    // Edit case function
    function editCase(caseId) {
        fetch(`../api/emergency_cases/getemergencycase.php?id=${caseId}`)
            .then(response => response.json())
            .then(result => {
                if (result.success) {
                    const case_ = result.data;
                    document.getElementById('editCaseId').value = case_.id;
                    document.getElementById('editTitle').value = case_.title;
                    document.getElementById('editDescription').value = case_.description;
                    document.getElementById('editLocation').value = case_.location_details || '';
                    document.getElementById('editImageUrl').value = case_.image_url || '';

                    $('#Edit_Case_details').modal('show');
                } else {
                    Swal.fire('Error', result.message, 'error');
                }
            });
    }

    // Delete case function
    function deleteCase(caseId) {
        Swal.fire({
            title: 'Are you sure?',
            text: "This will delete the case and all associated actions!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch(`../api/emergency_cases/deleteemergencycase.php?id=${caseId}`)
                    .then(response => response.json())
                    .then(result => {
                        if (result.success) {
                            Swal.fire('Deleted!', result.message, 'success');
                            fetchCases();
                        } else {
                            Swal.fire('Error!', result.message, 'error');
                        }
                    });
            }
        });
    }

    // Event Listeners
    document.addEventListener('DOMContentLoaded', function () {
        fetchCases();
        loadUsers();

        // Add case form submission
        document.getElementById('addCaseForm').addEventListener('submit', function (e) {
            e.preventDefault();
            const formData = new FormData(this);

            fetch('../api/emergency_cases/addemergencycase.php', {
                method: 'POST',
                body: formData
            })
                .then(response => response.json())
                .then(result => {
                    if (result.success) {
                        $('#Add_Case_details').modal('hide');
                        this.reset();
                        Swal.fire('Success', result.message, 'success');
                        fetchCases();
                    } else {
                        Swal.fire('Error', result.message, 'error');
                    }
                });
        });

        // Edit case form submission
        document.getElementById('editCaseForm').addEventListener('submit', function (e) {
            e.preventDefault();
            const formData = new FormData(this);

            fetch('../api/emergency_cases/updateemergencycase.php', {
                method: 'POST',
                body: formData
            })
                .then(response => response.json())
                .then(result => {
                    if (result.success) {
                        $('#Edit_Case_details').modal('hide');
                        Swal.fire('Success', result.message, 'success');
                        fetchCases();
                    } else {
                        Swal.fire('Error', result.message, 'error');
                    }
                });
        });

        // Search functionality
        document.getElementById('searchCase').addEventListener('input', function (e) {
            const searchTerm = e.target.value.toLowerCase();
            const rows = document.querySelectorAll('#casesTable tr');

            rows.forEach(row => {
                const title = row.cells[1].textContent.toLowerCase();
                const location = row.cells[3].textContent.toLowerCase();
                const visible = title.includes(searchTerm) || location.includes(searchTerm);
                row.style.display = visible ? '' : 'none';
            });
        });
    });
</script>

<?php include 'includes/footer.php'; ?>