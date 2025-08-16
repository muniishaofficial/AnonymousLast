<?php
include 'includes/header.php';
?>
<div class="page-wrapper">
    <div class="content container-fluid">
        <!-- Page Header -->
        <div class="page-header">
            <div class="row">
                <div class="col-sm-7 col-auto">
                    <h3 class="page-title">Counseling Sessions Management</h3>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
                        <li class="breadcrumb-item active">Counseling Sessions</li>
                    </ul>
                </div>
                <div class="col-sm-5 col">
                    <div class="alert alert-info float-right mt-2">
                        <i class="fas fa-info-circle"></i>
                        <strong>Premium Counseling:</strong> Sessions are now created through the request and payment system.
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-sm-12">
                    <div class="form-group">
                        <label for="searchSession">Search Sessions</label>
                        <input type="text" id="searchSession" class="form-control"
                            placeholder="Search by user or moderator">
                    </div>
                </div>
            </div>
        </div>

        <!-- Sessions List -->
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover table-center mb-0">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>User</th>
                                        <th>Moderator</th>
                                        <th>Status</th>
                                        <th>Messages</th>
                                        <th>Created At</th>
                                        <th>Last Updated</th>
                                        <th class="text-right">Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="sessionsTable">
                                    <!-- Sessions will be populated here -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


</div>

<script>
    // Fetch and display sessions
    function fetchSessions() {
        fetch('../api/counseling/getsessions.php')
            .then(response => response.json())
            .then(sessions => {
                const tableBody = document.getElementById('sessionsTable');
                tableBody.innerHTML = '';

                sessions.forEach(session => {
                    const statusBadge = getStatusBadge(session.status);

                    const row = document.createElement('tr');
                    row.innerHTML = `
                        <td>${session.session_id}</td>
                        <td>${session.user_username}</td>
                        <td>${session.moderator_username || '<span class="text-muted">Not Assigned</span>'}</td>
                        <td>${statusBadge}</td>
                        <td>${session.message_count || 0}</td>
                        <td>${new Date(session.created_at).toLocaleString()}</td>
                        <td>${new Date(session.updated_at).toLocaleString()}</td>
                        <td class="text-right">
                            <div class="actions">
                                <a href="counseling-session-details.php?id=${session.session_id}" 
                                   class="btn btn-sm btn-info">
                                    <i class="fe fe-eye"></i>
                                </a>
                                <button onclick="deleteSession(${session.session_id})" 
                                        class="btn btn-sm btn-danger">
                                    <i class="fe fe-trash"></i>
                                </button>
                            </div>
                        </td>
                    `;
                    tableBody.appendChild(row);
                });
            });
    }

    function getStatusBadge(status) {
        const badges = {
            'pending': '<span class="badge badge-warning">Pending</span>',
            'active': '<span class="badge badge-success">Active</span>',
            'closed': '<span class="badge badge-secondary">Closed</span>'
        };
        return badges[status] || status;
    }



    // Event Listeners
    document.addEventListener('DOMContentLoaded', function () {
        fetchSessions();

        // Search functionality
        document.getElementById('searchSession').addEventListener('input', function (e) {
            const searchTerm = e.target.value.toLowerCase();
            const rows = document.querySelectorAll('#sessionsTable tr');

            rows.forEach(row => {
                const user = row.cells[1].textContent.toLowerCase();
                const moderator = row.cells[2].textContent.toLowerCase();
                const visible = user.includes(searchTerm) || moderator.includes(searchTerm);
                row.style.display = visible ? '' : 'none';
            });
        });
    });

    // Delete session
    function deleteSession(sessionId) {
        Swal.fire({
            title: 'Delete Session?',
            text: "This will delete all messages in this session. This action cannot be undone!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch('../api/counseling/deletesession.php', {
                    method: 'POST',
                    body: JSON.stringify({ session_id: sessionId }),
                    headers: {
                        'Content-Type': 'application/json'
                    }
                })
                    .then(response => response.json())
                    .then(result => {
                        if (result.success) {
                            Swal.fire('Deleted!', result.message, 'success');
                            fetchSessions();
                        } else {
                            Swal.fire('Error', result.message, 'error');
                        }
                    });
            }
        });
    }


</script>

<?php include 'includes/footer.php'; ?>