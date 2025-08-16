import 'api_service.dart';
import 'package:shared_preferences/shared_preferences.dart';
import 'dart:io';

class PostsService {
  final ApiService _api = ApiService();

  Future<List<Map<String, dynamic>>> getUserPosts(int userId,
      {int page = 1}) async {
    final response =
        await _api.get('/user/getuserposts.php?user_id=$userId&page=$page');

    if (!response.containsKey('posts')) {
      return []; // Return empty list if no posts found
    }

    return List<Map<String, dynamic>>.from(response['posts']);
  }

  Future<Map<String, dynamic>> getPostDetails(int postId) async {
    final response = await _api.get('/posts/getpost.php?id=$postId');

    return response;
  }

  Future<Map<String, dynamic>> votePost(int postId, String voteType) async {
    // Get user_id from SharedPreferences
    final prefs = await SharedPreferences.getInstance();
    final userId = prefs.getInt('user_id');

    if (userId == null) {
      throw 'User not authenticated';
    }

    final response = await _api.post('/posts/vote.php', {
      'post_id': postId.toString(),
      'vote_type': voteType,
      'user_id': userId.toString(),
    });

    if (!response.containsKey('vote_status')) {
      throw 'Invalid vote response';
    }

    return response['vote_status'];
  }

  Future<Map<String, dynamic>> addComment(int postId, String content) async {
    final prefs = await SharedPreferences.getInstance();
    final userId = prefs.getInt('user_id');

    if (userId == null) {
      throw 'User not authenticated';
    }

    final response = await _api.post('/comments/addcomment.php', {
      'post_id': postId.toString(),
      'user_id': userId.toString(),
      'content': content,
    });

    return response;
  }

  Future<void> reportPost(
      int postId, String reportType, String description) async {
    final prefs = await SharedPreferences.getInstance();
    final userId = prefs.getInt('user_id');

    if (userId == null) {
      throw 'User not authenticated';
    }

    // Use postRaw instead of post to get the full response
    final response = await _api.postRaw('/reports/reportpost.php', {
      'post_id': postId.toString(),
      'user_id': userId.toString(),
      'report_type': reportType,
      'description': description ?? '',
    });

    // Check success flag directly
    if (!response['success']) {
      throw response['message'] ?? 'Failed to report post';
    }
  }

  Future<List<Map<String, dynamic>>> getPosts({int page = 1}) async {
    final response = await _api.get('/posts/getposts.php?page=$page');

    if (!response.containsKey('posts')) {
      return []; // Return empty list if no posts found
    }

    return List<Map<String, dynamic>>.from(response['posts']);
  }

  Future<String> uploadImage(File imageFile) async {
    try {
      final response = await _api.uploadFile('/upload_image.php', imageFile);

      // The API service already returns the data field, so response is directly the data
      return response['image_url'];
    } catch (e) {
      throw 'Failed to upload image: $e';
    }
  }

  Future<Map<String, dynamic>> createPost(String content, String hashtags,
      {String? imageUrl, String category = 'NO_CATEGORY'}) async {
    final prefs = await SharedPreferences.getInstance();
    final userId = prefs.getInt('user_id');

    if (userId == null) {
      throw 'User not authenticated';
    }

    final Map<String, String> postData = {
      'content': content,
      'hashtags': hashtags,
      'user_id': userId.toString(),
      'category': category,
    };

    if (imageUrl != null && imageUrl.isNotEmpty) {
      postData['image_url'] = imageUrl;
    }

    final response = await _api.post('/posts/addpost.php', postData);

    if (!response.containsKey('post')) {
      throw 'Invalid create post response';
    }

    return response['post'];
  }
}
