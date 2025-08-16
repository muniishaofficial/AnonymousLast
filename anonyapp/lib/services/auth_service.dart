import 'api_service.dart';

class AuthService {
  final ApiService _api = ApiService();

  Future<Map<String, dynamic>> login(String username, String password) async {
    final response = await _api.post('/auth/login.php', {
      'username': username,
      'password': password,
    });

    // Validate required fields
    _api.validateFields(response, [
      'id',
      'username',
      'avatar',
      'trust_score',
      'is_moderator',
    ]);
    print(response);

    return response;
  }

  Future<Map<String, dynamic>> register(
    String username,
    String password,
    int avatar, {
    String? category,
  }) async {
    final response = await _api.post('/auth/register.php', {
      'username': username,
      'password': password,
      'avatar': avatar.toString(),
      if (category != null) 'category': category,
    });

    // Remove the ['user'] since the response data is directly in the data field
    _api.validateFields(response, [
      'id',
      'username',
      'avatar',
      'trust_score',
      'is_moderator',
    ]);

    return response;
  }

  Future<Map<String, dynamic>> generateUsername() async {
    final response = await _api.postJsonRaw('/auth/check_username.php', {
      'action': 'generate_username',
    });

    return response;
  }

  Future<Map<String, dynamic>> getProfile(int userId) async {
    final response = await _api.get('/auth/getprofile.php?user_id=$userId');

    // Validate required fields for profile
    _api.validateFields(response, [
      'id',
      'username',
      'avatar',
      'trust_score',
      'is_moderator',
      'stats',
      'dates',
    ]);

    return response;
  }

  Future<List<Map<String, dynamic>>> getUserPosts(
    int userId, {
    int page = 1,
  }) async {
    final response = await _api.get(
      '/user/getuserposts.php?user_id=$userId&page=$page',
    );

    if (!response.containsKey('posts')) {
      return []; // Return empty list if no posts found
    }

    return List<Map<String, dynamic>>.from(response['posts']);
  }

  Future<Map<String, dynamic>> updateProfile(
    int userId, {
    String? username,
    String? password,
    int? avatar,
    String? category,
  }) async {
    final Map<String, dynamic> data = {
      'user_id': userId.toString(),
      if (username != null) 'username': username,
      if (password != null) 'password': password,
      if (avatar != null) 'avatar': avatar.toString(),
      if (category != null) 'category': category,
    };

    final response = await _api.post('/user/update_profile.php', data);

    // Validate the response fields
    _api.validateFields(response, [
      'id',
      'username',
      'avatar',
      'trust_score',
      'is_moderator',
    ]);

    return response;
  }
}
