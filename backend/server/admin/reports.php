<?php include 'includes/header.php'; ?>
<div class="page-wrapper">
    <div class="content container-fluid">
        <!-- Page Header -->
        <div class="page-header">
            <div class="row">
                <div class="col-sm-7 col-auto">
                    <h3 class="page-title">Reports Management</h3>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
                        <li class="breadcrumb-item active">Reports</li>
                    </ul>
                </div>
            </div>
            <div class="row">
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Filter by Status</label>
                                        <select id="statusFilter" class="form-control">
                                            <option value="">All Reports</option>
                                            <option value="pending">Pending</option>
                                            <option value="approved">Approved</option>
                                            <option value="rejected">Rejected</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Filter by Type</label>
                                        <select id="typeFilter" class="form-control">
                                            <option value="">All Types</option>
                                            <option value="fake">Fake Content</option>
                                            <option value="harassment">Harassment</option>
                                            <option value="spam">Spam</option>
                                            <option value="other">Other</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Search Reports</label>
                                        <input type="text" id="searchReport" class="form-control"
                                            placeholder="Search by description">
                                    </div>
                                </div>
                            </div>
                        </div>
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
                                        <th>Type</th>
                                        <th>Reporter</th>
                                        <th>Description</th>
                                        <th>Status</th>
                                        <th>Created At</th>
                                        <th class="text-right">Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="reportsTable">
                                    <!-- Reports will be populated here -->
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
    // Fetch and display reports
    function fetchReports() {
        const statusFilter = document.getElementById('statusFilter').value;
        const typeFilter = document.getElementById('typeFilter').value;
        const searchTerm = document.getElementById('searchReport').value;

        fetch(`../api/reports/getreports.php?status=${statusFilter}&type=${typeFilter}&search=${searchTerm}`)
            .then(response => response.json())
            .then(reports => {
                const tableBody = document.getElementById('reportsTable');
                tableBody.innerHTML = '';

                reports.forEach(report => {
                    const row = document.createElement('tr');
                    row.innerHTML = `
                        <td>${report.report_id}</td>
                        <td><span class="badge badge-${getTypeColor(report.report_type)}">${report.report_type}</span></td>
                        <td>${report.username}</td>
                        <td>${report.description.substring(0, 50)}...</td>
                        <td>
                            <select onchange="updateStatus(${report.report_id}, this.value)" 
                                class="form-control status-select">
                                <option value="pending" ${report.status === 'pending' ? 'selected' : ''}>Pending</option>
                                <option value="approved" ${report.status === 'approved' ? 'selected' : ''}>Approved</option>
                                <option value="rejected" ${report.status === 'rejected' ? 'selected' : ''}>Rejected</option>
                            </select>
                        </td>
                        <td>${new Date(report.created_at).toLocaleString()}</td>
                        <td class="text-right">
                            <a href="report-details.php?id=${report.report_id}" 
                                class="btn btn-sm btn-info">
                                <i class="fe fe-eye"></i>
                            </a>
                            <button onclick="deleteReport(${report.report_id})" 
                                class="btn btn-sm btn-danger">
                                <i class="fe fe-trash"></i>
                            </button>
                        </td>
                    `;
                    tableBody.appendChild(row);
                });
            });
    }

    // Update report status
    function updateStatus(reportId, newStatus) {
        fetch('../api/reports/updatestatus.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                report_id: reportId,
                status: newStatus
            })
        })
            .then(response => response.json())
            .then(result => {
                if (result.success) {
                    Swal.fire('Success', result.message, 'success');
                } else {
                    Swal.fire('Error', result.message, 'error');
                    fetchReports(); // Refresh to revert any UI changes
                }
            });
    }

    // Delete report
    function deleteReport(reportId) {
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
                fetch(`../api/reports/deletereport.php?id=${reportId}`)
                    .then(response => response.json())
                    .then(result => {
                        if (result.success) {
                            Swal.fire('Deleted!', result.message, 'success');
                            fetchReports();
                        } else {
                            Swal.fire('Error!', result.message, 'error');
                        }
                    });
            }
        });
    }

    // Helper function for report type badge colors
    function getTypeColor(type) {
        const colors = {
            'fake': 'warning',
            'harassment': 'danger',
            'spam': 'info',
            'other': 'secondary'
        };
        return colors[type] || 'secondary';
    }

    // Event Listeners
    document.addEventListener('DOMContentLoaded', function () {
        fetchReports();

        // Filter change listeners
        document.getElementById('statusFilter').addEventListener('change', fetchReports);
        document.getElementById('typeFilter').addEventListener('change', fetchReports);
        document.getElementById('searchReport').addEventListener('input', fetchReports);
    });
</script>

<?php include 'includes/footer.php'; ?>