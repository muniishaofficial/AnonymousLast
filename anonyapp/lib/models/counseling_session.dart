class CounselingSession {
  final int sessionId;
  final int userId;
  final int? moderatorId;
  final String status;
  final String createdAt;
  final String? updatedAt;
  final String userUsername;
  final String? moderatorUsername;
  final int messageCount;

  CounselingSession({
    required this.sessionId,
    required this.userId,
    this.moderatorId,
    required this.status,
    required this.createdAt,
    this.updatedAt,
    required this.userUsername,
    this.moderatorUsername,
    required this.messageCount,
  });

  factory CounselingSession.fromJson(Map<String, dynamic> json) {
    print('Creating CounselingSession from JSON: $json');

    try {
      return CounselingSession(
        sessionId: json['session_id'] as int,
        userId: json['user_id'] as int,
        moderatorId: json['moderator_id'] as int?,
        status: json['status'] as String,
        createdAt: json['created_at'] as String,
        updatedAt: json['updated_at'] as String?,
        userUsername: json['user_username'] as String,
        moderatorUsername: json['moderator_username'] as String?,
        messageCount: (json['message_count'] ?? 0) as int,
      );
    } catch (e, stackTrace) {
      print('Error creating CounselingSession: $e');
      print('Stack trace: $stackTrace');
      print('Problematic JSON: $json');
      rethrow;
    }
  }
}
