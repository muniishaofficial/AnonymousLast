class Moderator {
  final int userId;
  final String username;
  final String? category;
  final int trustScore;
  final int activeSessions;

  Moderator({
    required this.userId,
    required this.username,
    this.category,
    required this.trustScore,
    required this.activeSessions,
  });

  factory Moderator.fromJson(Map<String, dynamic> json) {
    return Moderator(
      userId: json['user_id'] as int,
      username: json['username'] as String,
      category: json['category'] as String?,
      trustScore: json['trust_score'] as int,
      activeSessions: json['active_sessions'] as int,
    );
  }
}
