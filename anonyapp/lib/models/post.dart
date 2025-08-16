import 'user.dart';

class Post {
  final int id;
  final String content;
  final String? imageUrl;
  final List<String> hashtags;
  final User author;
  int upvotes;
  int downvotes;
  final int commentCount;
  String userVote;
  final DateTime createdAt;

  Post({
    required this.id,
    required this.content,
    this.imageUrl,
    required this.hashtags,
    required this.author,
    required this.upvotes,
    required this.downvotes,
    required this.commentCount,
    required this.userVote,
    required this.createdAt,
  });

  void updateVoteStatus(Map<String, dynamic> voteStatus) {
    upvotes = voteStatus['upvotes'];
    downvotes = voteStatus['downvotes'];
    userVote = voteStatus['user_vote'];
  }

  factory Post.fromJson(Map<String, dynamic> json) {
    return Post(
      id: json['id'],
      content: json['content'],
      imageUrl: json['image_url'],
      hashtags: List<String>.from(json['hashtags'] ?? []),
      author: User.fromJson(json['author']),
      upvotes: json['stats']['upvotes'],
      downvotes: json['stats']['downvotes'],
      commentCount: json['stats']['comments'],
      userVote: json['user_vote'] ?? 'none',
      createdAt: DateTime.parse(json['created_at']),
    );
  }
}
