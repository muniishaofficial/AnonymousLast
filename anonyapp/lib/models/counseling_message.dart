class CounselingMessage {
  final int messageId;
  final int sessionId;
  final int senderId;
  final String messageText;
  final String? imageUrl;
  final String? audioUrl;
  final String sentAt;
  final String senderUsername;

  CounselingMessage({
    required this.messageId,
    required this.sessionId,
    required this.senderId,
    required this.messageText,
    this.imageUrl,
    this.audioUrl,
    required this.sentAt,
    required this.senderUsername,
  });

  factory CounselingMessage.fromJson(Map<String, dynamic> json) {
    return CounselingMessage(
      messageId: json['message_id'],
      sessionId: json['session_id'],
      senderId: json['sender_id'],
      messageText: json['message_text'],
      imageUrl: json['image_url'],
      audioUrl: json['audio_url'],
      sentAt: json['sent_at'],
      senderUsername: json['sender_username'],
    );
  }
}
