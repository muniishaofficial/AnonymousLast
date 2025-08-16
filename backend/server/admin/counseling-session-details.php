improve the responsiveness of this screen
<?php
include 'includes/header.php';
include '../includes/db.php';

$sessionId = isset($_GET['id']) ? intval($_GET['id']) : 0;

if (!$sessionId) {
    header("Location: counseling-sessions.php");
    exit;
}

// Fetch session details
$query = "SELECT cs.*, u1.username as user_username, u2.username as moderator_username
          FROM CounselingSessions cs
          LEFT JOIN Users u1 ON cs.user_id = u1.user_id
          LEFT JOIN Users u2 ON cs.moderator_id = u2.user_id
          WHERE cs.session_id = ?";

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $sessionId);
$stmt->execute();
$session = $stmt->get_result()->fetch_assoc();

if (!$session) {
    header("Location: counseling-sessions.php");
    exit;
}

// Helper functions
function getStatusClass($status)
{
    switch ($status) {
        case 'pending':
            return 'warning';
        case 'active':
            return 'success';
        case 'closed':
            return 'secondary';
        default:
            return 'primary';
    }
}

function calculateDuration($startTime)
{
    $start = new DateTime($startTime);
    $now = new DateTime();
    $interval = $start->diff($now);

    if ($interval->days > 0) {
        return $interval->format('%d days, %h hours');
    } elseif ($interval->h > 0) {
        return $interval->format('%h hours, %i minutes');
    } else {
        return $interval->format('%i minutes');
    }
}
?>

<div class="page-wrapper">
    <div class="content container-fluid">
        <div class="row">
            <div class="col-xl-12">
                <div class="chat-window">
                    <!-- Session Info Sidebar -->
                    <div class="chat-cont-left">
                        <div class="chat-header">
                            <h4>Session Information</h4>
                        </div>
                        <div class="chat-body">
                            <div class="card-body">
                                <div class="session-info" id="sessionInfo">
                                    <!-- Session info will be loaded here -->
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Chat Area -->
                    <div class="chat-cont-right">
                        <div class="chat-header">
                            <div class="media">
                                <div class="media-body">
                                    <h5>Counseling Session #<?php echo $sessionId; ?></h5>
                                </div>
                            </div>
                        </div>
                        <div class="chat-body" id="messagesList">
                            <!-- Messages will be loaded here -->
                        </div>

                        <div class="chat-footer">
                            <form id="sendMessageForm">
                                <input type="hidden" name="session_id" value="<?php echo $sessionId; ?>">
                                <div class="form-group">
                                    <select name="sender_id" class="form-control" required>
                                        <option value="">Select Sender</option>
                                        <!-- Sender options will be loaded here -->
                                    </select>
                                </div>
                                <div class="input-group">
                                    <textarea class="form-control" name="message_text" placeholder="Type message..."
                                        required></textarea>
                                    <div class="input-group-append">
                                        <button class="btn btn-primary" type="submit">
                                            <i class="fa fa-paper-plane"></i>
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Edit Message Modal -->
<div class="modal fade" id="Edit_Message_Modal" aria-hidden="true" role="dialog">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Message</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="editMessageForm">
                    <input type="hidden" name="message_id" id="editMessageId">
                    <div class="form-group">
                        <label>Message</label>
                        <textarea name="message_text" class="form-control" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary btn-block">Update Message</button>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
    .chat-window {
        display: flex;
        height: calc(100vh - 100px);
        background: #fff;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        margin: 20px;
        border-radius: 10px;
        overflow: hidden;
    }

    .chat-cont-left {
        width: 300px;
        border-right: 1px solid #e5e5e5;
        display: flex;
        flex-direction: column;
        position: sticky;
        top: 0;
        height: 100%;
    }

    .chat-cont-right {
        flex: 1;
        display: flex;
        flex-direction: column;
        height: 100%;
    }

    .chat-header {
        padding: 15px;
        border-bottom: 1px solid #e5e5e5;
        background: #fff;
        position: sticky;
        top: 0;
        z-index: 1;
    }

    .chat-body {
        flex: 1;
        overflow-y: auto;
        padding: 15px;
        height: calc(100vh - 250px);
    }

    .chat-footer {
        padding: 15px;
        border-top: 1px solid #e5e5e5;
        background: #fff;
        position: sticky;
        bottom: 0;
    }

    /* Message Styling */
    .message {
        margin-bottom: 20px;
        display: flex;
        flex-direction: column;
        max-width: 80%;
    }

    .message.sent {
        align-self: flex-end;
    }

    .message.received {
        align-self: flex-start;
    }

    .message-content {
        padding: 12px 15px;
        border-radius: 15px;
        position: relative;
        margin-bottom: 5px;
    }

    .sent .message-content {
        background: #007bff;
        color: #fff;
        border-bottom-right-radius: 5px;
    }

    .received .message-content {
        background: #f5f5f5;
        color: #333;
        border-bottom-left-radius: 5px;
    }

    .message-info {
        font-size: 12px;
        color: #888;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .message-actions {
        display: none;
        margin-left: 10px;
    }

    .message:hover .message-actions {
        display: flex;
        gap: 10px;
    }

    .message-actions a {
        color: #888;
        padding: 3px 6px;
        border-radius: 4px;
        transition: all 0.2s;
    }

    .message-actions a:hover {
        background: #f0f0f0;
        color: #007bff;
    }

    /* Session Info Styling */
    .session-info {
        padding: 15px;
    }

    .session-info p {
        margin-bottom: 15px;
        padding-bottom: 10px;
        border-bottom: 1px solid #eee;
    }

    /* Chat Date Separator */
    .chat-date {
        text-align: center;
        margin: 20px 0;
        position: relative;
    }

    .chat-date span {
        background: #fff;
        padding: 0 15px;
        color: #888;
        font-size: 12px;
        position: relative;
        z-index: 1;
    }

    .chat-date:after {
        content: '';
        position: absolute;
        left: 0;
        right: 0;
        top: 50%;
        height: 1px;
        background: #e5e5e5;
        z-index: 0;
    }
</style>

<script>
    let sessionData = null;

    // Helper functions
    function getStatusClass(status) {
        const classes = {
            'pending': 'warning',
            'active': 'success',
            'closed': 'secondary'
        };
        return classes[status] || 'primary';
    }

    function calculateDuration(startTime) {
        const start = new Date(startTime);
        const now = new Date();
        const diff = now - start;

        const days = Math.floor(diff / (1000 * 60 * 60 * 24));
        const hours = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        const minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));

        if (days > 0) {
            return `${days} days, ${hours} hours`;
        } else if (hours > 0) {
            return `${hours} hours, ${minutes} minutes`;
        } else {
            return `${minutes} minutes`;
        }
    }

    // API functions
    async function loadSessionDetails() {
        try {
            const response = await fetch(`../api/counseling/getsessiondetails.php?id=<?php echo $sessionId; ?>`);
            const result = await response.json();

            if (result.success) {
                sessionData = result.data;
                updateSessionInfo(result.data);
                updateSenderOptions(result.data);
            } else {
                console.error('Error loading session:', result.message);
            }
        } catch (error) {
            console.error('Error:', error);
        }
    }

    async function loadMessages() {
        try {
            const response = await fetch(`../api/counseling/getmessages.php?session_id=<?php echo $sessionId; ?>`);
            const messages = await response.json();

            const messagesList = document.getElementById('messagesList');
            messagesList.innerHTML = '';

            let currentDate = '';
            messages.forEach(message => {
                const messageDate = new Date(message.sent_at).toLocaleDateString();

                if (messageDate !== currentDate) {
                    currentDate = messageDate;
                    messagesList.innerHTML += `
                        <div class="chat-date text-center">
                            <span>${messageDate}</span>
                        </div>
                    `;
                }

                messagesList.innerHTML += `
                    <div class="message ${message.sender_id == sessionData?.user_id ? 'received' : 'sent'}">
                        <div class="message-content">
                            <p>${message.message_text}</p>
                        </div>
                        <div class="message-info">
                            ${message.sender_username} • ${new Date(message.sent_at).toLocaleTimeString()}
                            <div class="message-actions">
                                <a href="#" onclick="editMessage(${message.message_id}, '${message.message_text.replace(/'/g, "\\'")}')">
                                    <i class="fe fe-edit"></i>
                                </a>
                                <a href="#" onclick="deleteMessage(${message.message_id})" class="text-danger">
                                    <i class="fe fe-trash"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                `;
            });

            messagesList.scrollTop = messagesList.scrollHeight;
        } catch (error) {
            console.error('Error:', error);
            Swal.fire('Error', 'Failed to load messages', 'error');
        }
    }

    function updateSessionInfo(session) {
        const statusClass = getStatusClass(session.status);
        document.getElementById('sessionInfo').innerHTML = `
            <p><strong>User:</strong> ${session.user_username}</p>
            <p><strong>Moderator:</strong> ${session.moderator_username || 'Not Assigned'}</p>
            <p><strong>Status:</strong> 
                <span class="badge badge-${statusClass}">${session.status}</span>
            </p>
            <p><strong>Created:</strong> ${new Date(session.created_at).toLocaleString()}</p>
            <p><strong>Duration:</strong> ${calculateDuration(session.created_at)}</p>
        `;
    }

    function updateSenderOptions(session) {
        const select = document.querySelector('select[name="sender_id"]');
        select.innerHTML = '<option value="">Select Sender</option>';

        // Add user option
        select.innerHTML += `<option value="${session.user_id}">${session.user_username} (User)</option>`;

        // Add moderator option if assigned
        if (session.moderator_id) {
            select.innerHTML += `<option value="${session.moderator_id}">${session.moderator_username} (Moderator)</option>`;
        }
    }

    // Event handlers
    document.getElementById('sendMessageForm').addEventListener('submit', async function (e) {
        e.preventDefault();
        const formData = new FormData(this);

        try {
            const response = await fetch('../api/counseling/sendmessage.php', {
                method: 'POST',
                body: formData
            });
            const result = await response.json();

            if (result.success) {
                this.reset();
                await loadMessages();
            } else {
                Swal.fire('Error', result.message, 'error');
            }
        } catch (error) {
            console.error('Error:', error);
            Swal.fire('Error', 'Failed to send message', 'error');
        }
    });

    async function editMessage(messageId, messageText) {
        const form = document.getElementById('editMessageForm');
        form.querySelector('input[name="message_id"]').value = messageId;
        form.querySelector('textarea[name="message_text"]').value = messageText;
        $('#Edit_Message_Modal').modal('show');
    }

    async function deleteMessage(messageId) {
        const result = await Swal.fire({
            title: 'Delete Message?',
            text: "This action cannot be undone",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!'
        });

        if (result.isConfirmed) {
            try {
                const response = await fetch('../api/counseling/deletemessage.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ message_id: messageId })
                });

                const data = await response.json();

                if (data.success) {
                    await loadMessages(); // Reload messages after deletion
                    Swal.fire(
                        'Deleted!',
                        'Message has been deleted.',
                        'success'
                    );
                } else {
                    Swal.fire(
                        'Error',
                        data.message || 'Failed to delete message',
                        'error'
                    );
                }
            } catch (error) {
                console.error('Error:', error);
                Swal.fire(
                    'Error',
                    'Something went wrong while deleting the message',
                    'error'
                );
            }
        }
    }

    // Update the edit message form submission
    document.getElementById('editMessageForm').addEventListener('submit', async function (e) {
        e.preventDefault();
        const formData = new FormData(this);

        try {
            const response = await fetch('../api/counseling/updatemessage.php', {
                method: 'POST',
                body: formData
            });
            const result = await response.json();

            if (result.success) {
                $('#Edit_Message_Modal').modal('hide');
                await loadMessages();
                Swal.fire('Success', 'Message updated successfully', 'success');
            } else {
                Swal.fire('Error', result.message, 'error');
            }
        } catch (error) {
            console.error('Error:', error);
            Swal.fire('Error', 'Failed to update message', 'error');
        }
    });

    // Initialize
    document.addEventListener('DOMContentLoaded', async function () {
        console.log('Loading session details and messages...');
        await loadSessionDetails();
        await loadMessages();
    });

    // Auto-refresh
    // setInterval(async () => {
    //     await loadSessionDetails();
    //     await loadMessages();
    // }, 80000);
</script>

<?php include 'includes/footer.php'; ?>