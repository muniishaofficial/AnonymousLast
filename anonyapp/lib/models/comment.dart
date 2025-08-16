import 'user.dart';

class Comment {
  final int id;
  final String content;
  final User author;
  final DateTime createdAt;

  Comment({
    required this.id,
    required this.content,
    required this.author,
    required this.createdAt,
  });

  factory Comment.fromJson(Map<String, dynamic> json) {
    return Comment(
      id: json['id'],
      content: json['content'],
      author: User.fromJson(json['author']),
      createdAt: DateTime.parse(json['created_at']),
    );
  }
}
