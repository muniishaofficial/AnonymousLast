<?php
include 'includes/header.php';
?>
<div class="page-wrapper">
    <div class="content container-fluid">
        <!-- Page Header -->
        <div class="page-header">
            <div class="row">
                <div class="col-sm-7 col-auto">
                    <h3 class="page-title">Payment Records Management</h3>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
                        <li class="breadcrumb-item active">Payments</li>
                    </ul>
                </div>
            </div>
            <div class="row">
                <div class="col-sm-12">
                    <div class="form-group">
                        <label for="searchPayment">Search Payments</label>
                        <input type="text" id="searchPayment" class="form-control"
                            placeholder="Search by user, moderator, or payment reference">
                    </div>
                </div>
            </div>
        </div>

        <!-- Payments List -->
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
                                        <th>Request Title</th>
                                        <th>Amount</th>
                                        <th>Payment Status</th>
                                        <th>Payment Reference</th>
                                        <th>Mobile Number</th>
                                        <th>Created At</th>
                                    </tr>
                                </thead>
                                <tbody id="paymentsTable">
                                    <!-- Payments will be populated here -->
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
    // Fetch and display payments
    function fetchPayments() {
        fetch('../api/payments/getpayments.php')
            .then(response => response.json())
            .then(payments => {
                const tableBody = document.getElementById('paymentsTable');
                tableBody.innerHTML = '';

                payments.forEach(payment => {
                    const paymentBadge = getPaymentStatusBadge(payment.payment_status);

                    const row = document.createElement('tr');
                    row.innerHTML = `
                        <td>${payment.payment_id}</td>
                                                 <td>
                             <div class="d-flex align-items-center">
                                 <img src="../../assets/img/avatars/${payment.user_avatar}.png" 
                                      class="rounded-circle mr-2" width="30" height="30">
                                 ${payment.user_username}
                             </div>
                         </td>
                         <td>
                             <div class="d-flex align-items-center">
                                 <img src="../../assets/img/avatars/${payment.moderator_avatar}.png" 
                                      class="rounded-circle mr-2" width="30" height="30">
                                 ${payment.moderator_username}
                             </div>
                         </td>
                        <td>${payment.request_title || 'N/A'}</td>
                        <td>$${payment.amount}</td>
                        <td>${paymentBadge}</td>
                        <td><code>${payment.payment_reference}</code></td>
                        <td>${payment.mobile_number}</td>
                        <td>${new Date(payment.created_at).toLocaleString()}</td>
                    `;
                    tableBody.appendChild(row);
                });
            })
            .catch(error => {
                console.error('Error fetching payments:', error);
                Swal.fire('Error', 'Failed to load payments', 'error');
            });
    }

    function getPaymentStatusBadge(status) {
        const badges = {
            'pending': '<span class="badge badge-warning">Pending</span>',
            'success': '<span class="badge badge-success">Success</span>',
            'failed': '<span class="badge badge-danger">Failed</span>',
            'cancelled': '<span class="badge badge-secondary">Cancelled</span>'
        };
        return badges[status] || status;
    }



    // Event Listeners
    document.addEventListener('DOMContentLoaded', function () {
        fetchPayments();

        // Search functionality
        document.getElementById('searchPayment').addEventListener('input', function (e) {
            const searchTerm = e.target.value.toLowerCase();
            const rows = document.querySelectorAll('#paymentsTable tr');

            rows.forEach(row => {
                const user = row.cells[1].textContent.toLowerCase();
                const moderator = row.cells[2].textContent.toLowerCase();
                const title = row.cells[3].textContent.toLowerCase();
                const reference = row.cells[6].textContent.toLowerCase();
                const visible = user.includes(searchTerm) || moderator.includes(searchTerm) || 
                              title.includes(searchTerm) || reference.includes(searchTerm);
                row.style.display = visible ? '' : 'none';
            });
        });
    });
</script>

<?php include 'includes/footer.php'; ?>
