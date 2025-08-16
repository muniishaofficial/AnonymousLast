<?php include 'includes/header.php'; ?>

<div class="page-wrapper">
    <div class="content container-fluid">
        <!-- Page Header -->
        <div class="page-header">
            <div class="row">
                <div class="col-sm-7 col-auto">
                    <h3 class="page-title">Prompts Management</h3>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
                        <li class="breadcrumb-item active">Prompts</li>
                    </ul>
                </div>
                <div class="col-sm-5 col">
                    <a href="#Add_Prompt_Modal" data-toggle="modal" class="btn btn-primary float-right mt-2">
                        Add New Prompt
                    </a>
                </div>
            </div>
        </div>

        <!-- Add this after the page header div -->
        <div class="row">
            <div class="col-sm-12">
                <div class="form-group">
                    <label for="searchPrompt">Search Prompts</label>
                    <input type="text" id="searchPrompt" class="form-control" placeholder="Search by content">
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
                                        <th>Content</th>
                                        <th>Created By</th>
                                        <th>Scheduled At</th>
                                        <th>Created At</th>
                                        <th class="text-right">Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="promptsTable">
                                    <!-- Prompts will be populated here -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Prompt Modal -->
<div class="modal fade" id="Add_Prompt_Modal" aria-hidden="true" role="dialog">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add New Prompt</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="addPromptForm">
                    <div class="row form-row">
                        <div class="col-12">
                            <div class="form-group">
                                <label>Content</label>
                                <textarea name="content" class="form-control" rows="4" required></textarea>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-group">
                                <label>Schedule Date & Time</label>
                                <input type="datetime-local" name="scheduled_at" class="form-control" required>
                            </div>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary btn-block">Add Prompt</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Edit Prompt Modal -->
<div class="modal fade" id="Edit_Prompt_Modal" aria-hidden="true" role="dialog">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Prompt</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="editPromptForm">
                    <input type="hidden" name="prompt_id" id="edit_prompt_id">
                    <div class="row form-row">
                        <div class="col-12">
                            <div class="form-group">
                                <label>Content</label>
                                <textarea name="content" id="edit_content" class="form-control" rows="4"
                                    required></textarea>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-group">
                                <label>Schedule Date & Time</label>
                                <input type="datetime-local" name="scheduled_at" id="edit_scheduled_at"
                                    class="form-control" required>
                            </div>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary btn-block">Update Prompt</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    // Fetch and display prompts
    function fetchPrompts() {
        fetch('../api/prompts/getprompts.php')
            .then(response => response.json())
            .then(prompts => {
                const tableBody = document.getElementById('promptsTable');
                const searchTerm = document.getElementById('searchPrompt').value.toLowerCase();

                // Filter prompts based on search term
                const filteredPrompts = prompts.filter(prompt =>
                    prompt.content.toLowerCase().includes(searchTerm)
                );

                tableBody.innerHTML = '';
                filteredPrompts.forEach(prompt => {
                    const row = document.createElement('tr');
                    row.innerHTML = `
                        <td>${prompt.prompt_id}</td>
                        <td>${prompt.content.substring(0, 50)}...</td>
                        <td>${prompt.admin_username}</td>
                        <td>${new Date(prompt.scheduled_at).toLocaleString()}</td>
                        <td>${new Date(prompt.created_at).toLocaleString()}</td>
                        <td class="text-right">
                            <button onclick="editPrompt(${JSON.stringify(prompt).replace(/"/g, '&quot;')})" 
                                class="btn btn-sm btn-info">
                                <i class="fe fe-edit"></i>
                            </button>
                            <button onclick="deletePrompt(${prompt.prompt_id})" 
                                class="btn btn-sm btn-danger">
                                <i class="fe fe-trash"></i>
                            </button>
                        </td>
                    `;
                    tableBody.appendChild(row);
                });
            });
    }

    // Add new prompt
    document.getElementById('addPromptForm').addEventListener('submit', function (e) {
        e.preventDefault();
        const formData = new FormData(this);

        fetch('../api/prompts/addprompt.php', {
            method: 'POST',
            body: formData
        })
            .then(response => response.json())
            .then(result => {
                if (result.success) {
                    $('#Add_Prompt_Modal').modal('hide');
                    this.reset();
                    Swal.fire('Success', result.message, 'success');
                    fetchPrompts();
                } else {
                    Swal.fire('Error', result.message, 'error');
                }
            });
    });

    // Edit prompt
    function editPrompt(prompt) {
        document.getElementById('edit_prompt_id').value = prompt.prompt_id;
        document.getElementById('edit_content').value = prompt.content;
        document.getElementById('edit_scheduled_at').value = prompt.scheduled_at.slice(0, 16);
        $('#Edit_Prompt_Modal').modal('show');
    }

    // Update prompt
    document.getElementById('editPromptForm').addEventListener('submit', function (e) {
        e.preventDefault();
        const formData = new FormData(this);

        fetch('../api/prompts/updateprompt.php', {
            method: 'POST',
            body: formData
        })
            .then(response => response.json())
            .then(result => {
                if (result.success) {
                    $('#Edit_Prompt_Modal').modal('hide');
                    Swal.fire('Success', result.message, 'success');
                    fetchPrompts();
                } else {
                    Swal.fire('Error', result.message, 'error');
                }
            });
    });

    // Delete prompt
    function deletePrompt(promptId) {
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
                fetch(`../api/prompts/deleteprompt.php?id=${promptId}`)
                    .then(response => response.json())
                    .then(result => {
                        if (result.success) {
                            Swal.fire('Deleted!', result.message, 'success');
                            fetchPrompts();
                        } else {
                            Swal.fire('Error!', result.message, 'error');
                        }
                    });
            }
        });
    }

    // Add search event listener
    document.getElementById('searchPrompt').addEventListener('input', fetchPrompts);

    // Initial load
    document.addEventListener('DOMContentLoaded', fetchPrompts);
</script>

<?php include 'includes/footer.php'; ?>