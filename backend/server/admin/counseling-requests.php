<?php
include 'includes/header.php';
?>
<div class="page-wrapper">
    <div class="content container-fluid">
        <!-- Page Header -->
        <div class="page-header">
            <div class="row">
                <div class="col-sm-7 col-auto">
                    <h3 class="page-title">Counseling Requests Management</h3>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
                        <li class="breadcrumb-item active">Counseling Requests</li>
                    </ul>
                </div>
            </div>
            <div class="row">
                <div class="col-sm-12">
                    <div class="form-group">
                        <label for="searchRequest">Search Requests</label>
                        <input type="text" id="searchRequest" class="form-control"
                            placeholder="Search by user, moderator, or title">
                    </div>
                </div>
            </div>
        </div>

        <!-- Requests List -->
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
                                        <th>Title</th>
                                        <th>Meeting Type</th>
                                        <th>Status</th>
                                        <th>Payment Status</th>
                                        <th>Amount</th>
                                        <th>Created At</th>
                                    </tr>
                                </thead>
                                <tbody id="requestsTable">
                                    <!-- Requests will be populated here -->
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
    // Fetch and display requests
    function fetchRequests() {
        fetch('../api/requests/getrequests.php')
            .then(response => response.json())
            .then(requests => {
                const tableBody = document.getElementById('requestsTable');
                tableBody.innerHTML = '';

                requests.forEach(request => {
                    const statusBadge = getStatusBadge(request.status);
                    const paymentBadge = getPaymentStatusBadge(request.payment_status);

                    const row = document.createElement('tr');
                    row.innerHTML = `
                        <td>${request.request_id}</td>
                                                 <td>
                             <div class="d-flex align-items-center">
                                 <img src="../../assets/img/avatars/${request.user_avatar}.png" 
                                      class="rounded-circle mr-2" width="30" height="30">
                                 ${request.user_username}
                             </div>
                         </td>
                         <td>
                             <div class="d-flex align-items-center">
                                 <img src="../../assets/img/avatars/${request.moderator_avatar}.png" 
                                      class="rounded-circle mr-2" width="30" height="30">
                                 ${request.moderator_username || '<span class="text-muted">Not Assigned</span>'}
                             </div>
                         </td>
                        <td>${request.title}</td>
                        <td><span class="badge badge-info">${request.meeting_type}</span></td>
                        <td>${statusBadge}</td>
                        <td>${paymentBadge}</td>
                        <td>$${request.amount}</td>
                        <td>${new Date(request.created_at).toLocaleString()}</td>
                    `;
                    tableBody.appendChild(row);
                });
            })
            .catch(error => {
                console.error('Error fetching requests:', error);
                Swal.fire('Error', 'Failed to load requests', 'error');
            });
    }

    function getStatusBadge(status) {
        const badges = {
            'pending': '<span class="badge badge-warning">Pending</span>',
            'scheduled': '<span class="badge badge-info">Scheduled</span>',
            'completed': '<span class="badge badge-success">Completed</span>'
        };
        return badges[status] || status;
    }

    function getPaymentStatusBadge(status) {
        const badges = {
            'pending': '<span class="badge badge-warning">Pending</span>',
            'paid': '<span class="badge badge-success">Paid</span>',
            'failed': '<span class="badge badge-danger">Failed</span>'
        };
        return badges[status] || status;
    }



    // Event Listeners
    document.addEventListener('DOMContentLoaded', function () {
        fetchRequests();

        // Search functionality
        document.getElementById('searchRequest').addEventListener('input', function (e) {
            const searchTerm = e.target.value.toLowerCase();
            const rows = document.querySelectorAll('#requestsTable tr');

            rows.forEach(row => {
                const user = row.cells[1].textContent.toLowerCase();
                const moderator = row.cells[2].textContent.toLowerCase();
                const title = row.cells[3].textContent.toLowerCase();
                const visible = user.includes(searchTerm) || moderator.includes(searchTerm) || title.includes(searchTerm);
                row.style.display = visible ? '' : 'none';
            });
        });
    });
</script>

<?php include 'includes/footer.php'; ?>
