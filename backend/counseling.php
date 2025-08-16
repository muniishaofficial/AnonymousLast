<?php
session_start();

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
	header("Location: login.php");
	exit;
}

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];
$avatar = $_SESSION['avatar'];
$trust_score = $_SESSION['trust_score'];
$is_moderator = $_SESSION['is_moderator'];
?>
<?php include 'includes/header.php'; ?>
<style>
	.content {
		margin-top: 0 !important;
		padding-top: 0 !important;
	}

	.chat-window {
		margin-top: 0 !important;
	}
</style>
<!-- Page Content -->
<div class="content" style="margin-top: 0; padding-top: 0;">
	<div class="container-fluid" style="padding-top: 0;">
		<div class="row">
			<div class="col-xl-12">
				<div class="chat-window" style="margin-top: 0;">
					<!-- Chat Left - Sessions List -->
					<div class="chat-cont-left">
						<div class="chat-header">
							<span>Counseling Sessions</span>
						</div>
						<div class="chat-users-list">
							<div class="chat-scroll" id="sessions-list">
								<!-- Sessions will be loaded here -->
							</div>
						</div>
					</div>

					<!-- Chat Right - Chat Interface -->
					<div class="chat-cont-right">
						<div class="chat-header">
							<a id="back_user_list" href="javascript:void(0)" class="back-user-list">
								<i class="material-icons">chevron_left</i>
							</a>
							<div class="media" id="chat-header-info">
								<!-- Chat header info will be loaded here -->
							</div>
						</div>
						<div class="chat-body">
							<div class="chat-scroll" id="chat-messages">
								<!-- Messages will be loaded here -->
							</div>
						</div>
						<div class="chat-footer">
							<div class="input-group">
								<input type="file" id="image-upload" accept="image/*" style="display: none;"
									onchange="handleImageUpload(event)">
								<button type="button" class="btn btn-outline-secondary"
									onclick="document.getElementById('image-upload').click()">
									<i class="fas fa-image"></i>
								</button>
								<button type="button" class="btn btn-outline-secondary" id="audio-record-btn"
									onclick="toggleAudioRecording()">
									<i class="fas fa-microphone"></i>
								</button>
								<input type="text" class="input-msg-send form-control" id="message-input"
									placeholder="Type your message...">
								<div class="input-group-append">
									<button type="button" class="btn msg-send-btn" onclick="sendMessage()">
										<i class="fab fa-telegram-plane"></i>
									</button>
								</div>
							</div>
							<div id="image-preview-container" style="margin-top: 8px; display: none;">
								<img id="image-preview" src="" alt="Image Preview"
									style="max-width: 200px; max-height: 150px; border-radius: 8px;" />
								<button type="button" class="btn btn-sm btn-danger ml-2"
									onclick="removeImagePreview()">Remove</button>
							</div>
							<div id="audio-preview-container" style="margin-top: 8px; display: none;">
								<audio id="audio-preview" controls style="max-width: 300px;">
									Your browser does not support the audio element.
								</audio>
								<button type="button" class="btn btn-sm btn-danger ml-2"
									onclick="removeAudioPreview()">Remove</button>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<!-- Moderator Selection Modal -->
<div class="modal fade" id="moderatorModal" tabindex="-1" role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-dialog-centered" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title">Select a Moderator</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">
				<div id="moderators-list">
					<!-- Moderators will be loaded here -->
				</div>
			</div>
		</div>
	</div>
</div>


<script>
	let currentSessionId = null;
	let messageUpdateInterval = null;
	let uploadedImageUrl = null;
	let uploadedAudioUrl = null;
	let mediaRecorder = null;
	let audioChunks = [];
	let isRecording = false;

	// Load sessions
	function loadSessions() {
		fetch(`server/api_flutter/counseling/getsessions.php?user_id=<?php echo $user_id; ?>&user_type=<?php echo $is_moderator ? 'moderator' : 'user'; ?>`)
			.then(response => response.json())
			.then(data => {
				const sessionsList = document.getElementById('sessions-list');
				if (data.success && data.sessions && data.sessions.length > 0) {
					sessionsList.innerHTML = data.sessions.map(session => {
						const username = session.<?php echo $is_moderator ? 'user_username' : 'moderator_username'; ?> || 'Not assigned';
						const avatar = session.<?php echo $is_moderator ? 'user_avatar' : 'moderator_avatar'; ?> || 'assets/img/B.jpg';
						return `
							<a href="javascript:void(0);" class="media ${session.session_id === currentSessionId ? 'active' : ''}" 
							   onclick="loadChat(${session.session_id})">
								<div class="media-img-wrap">
									<div class="avatar ${session.status === 'active' ? 'avatar-online' : 'avatar-away'}">
										<img src="assets/img/avatars/${avatar}.png" 
											 alt="User Image" class="avatar-img rounded-circle">
												</div>
											</div>
								<div class="media-body">
												<div>
										<div class="user-name">${username}</div>
										<div class="user-last-chat">${session.status}</div>
															</div>
									<div>
										<div class="last-chat-time block">${new Date(session.updated_at).toLocaleDateString()}</div>
										<div class="badge badge-success badge-pill">${session.message_count}</div>
												</div>
											</div>
							</a>
						`;
					}).join('');
				} else {
					sessionsList.innerHTML = '<div class="text-center p-3">No sessions found</div>';
				}
			})
			.catch(error => {
				console.error('Error loading sessions:', error);
				Swal.fire('Error', 'Failed to load sessions', 'error');
			});
	}

	// Load chat messages
	function loadChat(sessionId) {
		currentSessionId = sessionId;
		loadSessions();

		fetch(`server/api_flutter/counseling/getsessiondetails.php?id=${sessionId}`)
			.then(response => response.json())
			.then(data => {
				if (data.success) {
					const session = data.data;
					const username = session.<?php echo $is_moderator ? 'user_username' : 'moderator_username'; ?> || 'Not assigned';
					const avatar = session.<?php echo $is_moderator ? 'user_avatar' : 'moderator_avatar'; ?> || 'assets/img/B.jpg';
					document.getElementById('chat-header-info').innerHTML = `
						<div class="media-img-wrap">
							<div class="avatar avatar-online">
								<img src="assets/img/avatars/${avatar}.png" 
									 alt="User Image" class="avatar-img rounded-circle">
														</div>
													</div>
						<div class="media-body">
							<div class="user-name">${username}</div>
							<div class="user-status">${session.status}</div>
															</div>
					`;
				}
			});

		fetch(`server/api_flutter/counseling/getmessages.php?session_id=${sessionId}`)
			.then(response => response.json())
			.then(data => {
				const messagesContainer = document.getElementById('chat-messages');
				if (data.success && data.messages) {
					messagesContainer.innerHTML = data.messages.map(message => {
						const avatar = message.sender_avatar || 'assets/img/B.jpg';
						const imageHtml = message.image_url && message.image_url.trim() !== '' ?
							`<div class="message-image mb-2">
								<img src="${message.image_url}" alt="Message Image" class="img-fluid rounded" style="max-width: 200px; max-height: 150px; object-fit: cover;">
							</div>` : '';
						const audioHtml = message.audio_url && message.audio_url.trim() !== '' ?
							`<div class="message-audio mb-2">
								<audio controls style="max-width: 250px; height: 40px;">
									<source src="${message.audio_url}" type="audio/wav">
									Your browser does not support the audio element.
								</audio>
							</div>` : '';

						return `
							<li class="media ${message.sender_id == <?php echo $user_id; ?> ? 'sent' : 'received'}">
								${message.sender_id != <?php echo $user_id; ?> ? `
										<div class="avatar">
										<img src="assets/img/avatars/${avatar}.png" 
											 alt="User Image" class="avatar-img rounded-circle">
										</div>
								` : ''}
										<div class="media-body">
											<div class="msg-box">
												<div>
													${imageHtml}
													${audioHtml}
													${message.message_text ? `<p>${message.message_text}</p>` : ''}
													<ul class="chat-msg-info">
														<li>
															<div class="chat-time">
														<span>${new Date(message.sent_at).toLocaleTimeString()}</span>
															</div>
														</li>
													</ul>
												</div>
											</div>
										</div>
									</li>
						`;
					}).join('');
					messagesContainer.scrollTop = messagesContainer.scrollHeight;
				}
			});

		if (messageUpdateInterval) {
			clearInterval(messageUpdateInterval);
		}
		messageUpdateInterval = setInterval(() => {
			if (currentSessionId === sessionId) {
				loadChat(sessionId);
			}
		}, 3000);
	}

	// Show moderator selection modal
	function showModeratorSelection() {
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
				$('#moderatorModal').modal('show');
			})
			.catch(error => {
				console.error('Error loading moderators:', error);
				Swal.fire('Error', 'Failed to load moderators', 'error');
			});
	}

	// Create new session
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
					$('#moderatorModal').modal('hide');
					loadSessions();
					loadChat(data.data.session_id);
				} else {
					Swal.fire('Error', data.message || 'Failed to create session', 'error');
				}
			})
			.catch(error => {
				console.error('Error creating session:', error);
				Swal.fire('Error', 'Failed to create session', 'error');
			});
	}

	// Handle image upload
	function handleImageUpload(event) {
		const file = event.target.files[0];
		if (!file) return;

		const formData = new FormData();
		formData.append('image', file);

		Swal.fire({
			title: 'Uploading image...',
			allowOutsideClick: false,
			allowEscapeKey: false,
			onBeforeOpen: () => {
				Swal.showLoading();
			}
		});

		fetch('server/api_flutter/upload_image.php', {
			method: 'POST',
			body: formData
		})
			.then(response => response.json())
			.then(data => {
				Swal.close();
				if (data.success && data.data && data.data.image_url) {
					uploadedImageUrl = data.data.image_url;
					document.getElementById('image-preview').src = uploadedImageUrl;
					document.getElementById('image-preview-container').style.display = 'block';
				} else {
					Swal.fire('Error', data.message || 'Failed to upload image', 'error');
				}
			})
			.catch(error => {
				Swal.close();
				Swal.fire('Error', 'Failed to upload image', 'error');
			});
	}

	function removeImagePreview() {
		uploadedImageUrl = null;
		document.getElementById('image-upload').value = '';
		document.getElementById('image-preview').src = '';
		document.getElementById('image-preview-container').style.display = 'none';
	}

	// Toggle audio recording
	function toggleAudioRecording() {
		if (!isRecording) {
			startAudioRecording();
		} else {
			stopAudioRecording();
		}
	}

	// Start audio recording
	function startAudioRecording() {
		navigator.mediaDevices.getUserMedia({ 
			audio: {
				echoCancellation: true,
				noiseSuppression: true,
				autoGainControl: true
			}
		})
			.then(stream => {
				// Try to use the best available audio format
				const mimeTypes = [
					'audio/webm;codecs=opus',
					'audio/webm',
					'audio/mp4',
					'audio/ogg;codecs=opus',
					'audio/wav'
				];
				
				let selectedMimeType = null;
				for (const mimeType of mimeTypes) {
					if (MediaRecorder.isTypeSupported(mimeType)) {
						selectedMimeType = mimeType;
						break;
					}
				}
				
				// If no audio-specific format is supported, use default
				if (!selectedMimeType) {
					mediaRecorder = new MediaRecorder(stream);
				} else {
					mediaRecorder = new MediaRecorder(stream, { mimeType: selectedMimeType });
				}
				audioChunks = [];
				
				mediaRecorder.ondataavailable = event => {
					audioChunks.push(event.data);
				};
				
				mediaRecorder.onstop = () => {
					// Use the actual MIME type from MediaRecorder
					let mimeType = mediaRecorder.mimeType || 'audio/webm';
					
					// If we get video/webm for audio-only recording, treat it as audio/webm
					if (mimeType === 'video/webm') {
						mimeType = 'audio/webm';
					}
					
					const audioBlob = new Blob(audioChunks, { type: mimeType });
					console.log('Recording completed, MIME type:', mimeType);
					uploadAudioFile(audioBlob);
				};
				
				mediaRecorder.start();
				isRecording = true;
				
				// Update button appearance
				const btn = document.getElementById('audio-record-btn');
				btn.innerHTML = '<i class="fas fa-stop"></i>';
				btn.classList.remove('btn-outline-secondary');
				btn.classList.add('btn-danger');
				
				// Stop recording after 60 seconds max
				setTimeout(() => {
					if (isRecording) {
						stopAudioRecording();
					}
				}, 60000);
			})
			.catch(error => {
				console.error('Error accessing microphone:', error);
				Swal.fire('Error', 'Unable to access microphone. Please check permissions.', 'error');
			});
	}

	// Stop audio recording
	function stopAudioRecording() {
		if (mediaRecorder && isRecording) {
			mediaRecorder.stop();
			mediaRecorder.stream.getTracks().forEach(track => track.stop());
			isRecording = false;
			
			// Update button appearance
			const btn = document.getElementById('audio-record-btn');
			btn.innerHTML = '<i class="fas fa-microphone"></i>';
			btn.classList.remove('btn-danger');
			btn.classList.add('btn-outline-secondary');
		}
	}

	// Upload audio file
	function uploadAudioFile(audioBlob) {
		const formData = new FormData();
		// Use the correct extension based on the blob type
		let extension = 'wav'; // default
		if (audioBlob.type.includes('webm')) {
			extension = 'webm';
		} else if (audioBlob.type.includes('mp4')) {
			extension = 'mp4';
		} else if (audioBlob.type.includes('ogg')) {
			extension = 'ogg';
		} else if (audioBlob.type.includes('mp3')) {
			extension = 'mp3';
		}
		formData.append('audio', audioBlob, `recording.${extension}`);
		
		console.log('Uploading audio file:', {
			type: audioBlob.type,
			size: audioBlob.size,
			extension: extension
		});

		Swal.fire({
			title: 'Uploading audio...',
			allowOutsideClick: false,
			allowEscapeKey: false,
			onBeforeOpen: () => {
				Swal.showLoading();
			}
		});

		fetch('server/api_flutter/upload_audio.php', {
			method: 'POST',
			body: formData
		})
			.then(response => response.json())
			.then(data => {
				Swal.close();
				if (data.success && data.data && data.data.audio_url) {
					uploadedAudioUrl = data.data.audio_url;
					document.getElementById('audio-preview').src = uploadedAudioUrl;
					document.getElementById('audio-preview-container').style.display = 'block';
				} else {
					Swal.fire('Error', data.message || 'Failed to upload audio', 'error');
				}
			})
			.catch(error => {
				Swal.close();
				Swal.fire('Error', 'Failed to upload audio', 'error');
			});
	}

	function removeAudioPreview() {
		uploadedAudioUrl = null;
		document.getElementById('audio-preview').src = '';
		document.getElementById('audio-preview-container').style.display = 'none';
	}

	// Send message
	function sendMessage() {
		const messageInput = document.getElementById('message-input');
		const message = messageInput.value.trim();

		if (!message && !uploadedImageUrl && !uploadedAudioUrl) return;
		if (!currentSessionId) return;

		const payload = {
			session_id: currentSessionId,
			sender_id: <?php echo $user_id; ?>,
			message_text: message,
		};
		if (uploadedImageUrl) {
			payload.image_url = uploadedImageUrl;
		}
		if (uploadedAudioUrl) {
			payload.audio_url = uploadedAudioUrl;
		}

		fetch('server/api_flutter/counseling/sendmessage.php', {
			method: 'POST',
			headers: {
				'Content-Type': 'application/json',
			},
			body: JSON.stringify(payload)
		})
			.then(response => response.json())
			.then(data => {
				if (data.success) {
					messageInput.value = '';
					removeImagePreview();
					removeAudioPreview();
					loadChat(currentSessionId);
				} else {
					Swal.fire('Error', data.message || 'Failed to send message', 'error');
				}
			})
			.catch(error => {
				Swal.fire('Error', 'Failed to send message', 'error');
			});
	}

	// Handle enter key in message input
	document.getElementById('message-input').addEventListener('keypress', function (e) {
		if (e.key === 'Enter') {
			sendMessage();
		}
	});

	// Check if there's a session to open from dashboard
	function checkForSessionToOpen() {
		const sessionId = sessionStorage.getItem('openSessionId');
		if (sessionId) {
			sessionStorage.removeItem('openSessionId');
			loadChat(parseInt(sessionId));
		}
	}

	// Initial load
	document.addEventListener('DOMContentLoaded', function () {
		loadSessions();
		// Check for session to open after a short delay to ensure sessions are loaded
		setTimeout(checkForSessionToOpen, 500);
	});
</script>