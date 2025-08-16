<?php
session_start();

// Ensure user is logged in and is not a moderator
if (!isset($_SESSION['user_id']) || $_SESSION['is_moderator']) {
    header("Location: counseling.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];
?>
<?php include 'includes/header.php'; ?>

<!-- Page Content -->
<div class="content" style="margin-top: 0; padding-top: 0;">
    <div class="container">
        <div class="row">
            <div class="col-md-8 col-lg-8">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">Select a Moderator</h4>
                        <div id="moderators-list">
                            <!-- Moderators will be loaded here -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        loadModerators();
    });

    function loadModerators() {
        fetch(`server/api_flutter/counseling/getmoderators.php?user_id=<?php echo $user_id; ?>`)
            .then(response => response.json())
            .then(data => {
                const moderatorsList = document.getElementById('moderators-list');
                if (data.success && data.moderators && data.moderators.length > 0) {
                    moderatorsList.innerHTML = data.moderators.map(moderator => {
                        const avatar = moderator.avatar || 'assets/img/B.jpg';
                        return `
                        <div class="card mb-3">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <img src="assets/img/avatars/${avatar}.png" 
                                         alt="Moderator" class="rounded-circle mr-3" width="50" height="50">
                                    <div>
                                        <h5 class="mb-1">${moderator.username}</h5>
                                        <p class="mb-1">Category: ${moderator.category || 'Any'}</p>
                                        <p class="mb-0">Trust Score: ${moderator.trust_score}</p>
                                    </div>
                                    <button class="btn btn-primary ml-auto" onclick="createSession(${moderator.user_id})">
                                        Select
                                    </button>
                                </div>
                            </div>
                        </div>
                    `;
                    }).join('');
                } else {
                    moderatorsList.innerHTML = '<div class="text-center p-3">No moderators available</div>';
                }
            })
            .catch(error => {
                console.error('Error loading moderators:', error);
                Swal.fire('Error', 'Failed to load moderators', 'error');
            });
    }

    function createSession(moderatorId) {
        fetch('server/api_flutter/counseling/createsession.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                user_id: <?php echo $user_id; ?>,
                moderator_id: moderatorId
            })
        })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success',
                        text: 'Session created successfully!',
                        showConfirmButton: false,
                        timer: 1500
                    }).then(() => {
                        window.location.href = 'counseling.php';
                    });
                } else {
                    Swal.fire('Error', data.message || 'Failed to create session', 'error');
                }
            })
            .catch(error => {
                console.error('Error creating session:', error);
                Swal.fire('Error', 'Failed to create session', 'error');
            });
    }
</script>