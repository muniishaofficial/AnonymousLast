import 'category.dart';

class User {
  final int id;
  String username;
  int avatar;
  final int trustScore;
  final bool isModerator;
  final String? category;

  User({
    required this.id,
    required this.username,
    required this.avatar,
    required this.trustScore,
    required this.isModerator,
    this.category,
  });

  factory User.fromJson(Map<String, dynamic> json) {
    return User(
      id: json['id'],
      username: json['username'],
      avatar: int.parse(json['avatar'].toString()),
      trustScore: int.parse(json['trust_score'].toString()),
      isModerator: json['is_moderator'] ?? false,
      category: json['category'],
    );
  }

  User copyWith({
    String? username,
    int? avatar,
    String? category,
  }) {
    return User(
      id: id,
      username: username ?? this.username,
      avatar: avatar ?? this.avatar,
      trustScore: trustScore,
      isModerator: isModerator,
      category: category ?? this.category,
    );
  }
}
