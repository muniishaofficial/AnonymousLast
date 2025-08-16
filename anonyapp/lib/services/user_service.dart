import 'package:shared_preferences/shared_preferences.dart';
import 'api_service.dart';

class UserService {
  final ApiService _api = ApiService();

  Future<Map<String, dynamic>> getUserProfile(int userId) async {
    final response = await _api.get('/user/getuser.php?user_id=$userId');

    if (!response.containsKey('user')) {
      throw 'Invalid user profile response';
    }

    return response['user'];
  }

  Future<void> giveTrustScore(int targetUserId) async {
    final prefs = await SharedPreferences.getInstance();
    final userId = prefs.getInt('user_id');

    if (userId == null) {
      throw 'User not authenticated';
    }

    await _api.post('/user/trustscore.php', {
      'user_id': userId.toString(),
      'target_user_id': targetUserId.toString(),
    });
  }

  // Get user payment history
  Future<List<Map<String, dynamic>>> getUserPayments(int userId) async {
    try {
      final response = await _api.getRaw(
        '/payments/getuserpayments.php?user_id=$userId',
      );

      if (response['success'] == true && response['data'] != null) {
        final data = response['data'];
        if (data is List) {
          return data.cast<Map<String, dynamic>>();
        }
      }
      return [];
    } catch (e) {
      return [];
    }
  }

  // Get user requests
  Future<List<Map<String, dynamic>>> getUserRequests(int userId) async {
    try {
      final response = await _api.getRaw(
        '/requests/getuserrequests.php?user_id=$userId',
      );

      if (response['success'] == true && response['data'] != null) {
        final data = response['data'];
        if (data is List) {
          return data.cast<Map<String, dynamic>>();
        }
      }
      return [];
    } catch (e) {
      return [];
    }
  }

  // Get all moderators
  Future<List<Map<String, dynamic>>> getAllModerators() async {
    try {
      final response = await _api.getRaw('/moderator/getallmoderators.php');

      if (response['success'] == true && response['data'] != null) {
        final data = response['data'];
        if (data is List) {
          return data.cast<Map<String, dynamic>>();
        }
      }
      return [];
    } catch (e) {
      return [];
    }
  }

  // Process payment and create request
  Future<Map<String, dynamic>> processPayment({
    required int moderatorId,
    required int userId,
    required String title,
    required String description,
    required String meetingType,
    required String mobileNumber,
  }) async {
    final response = await _api.postJsonRaw('/requests/processpayment.php', {
      'moderator_id': moderatorId,
      'user_id': userId,
      'title': title,
      'description': description,
      'meeting_type': meetingType,
      'mobile_number': mobileNumber,
    });

    if (response['success'] == true) {
      return response['data'] ?? {'message': response['message']};
    }
    throw response['message'] ?? 'Failed to process payment';
  }
}
