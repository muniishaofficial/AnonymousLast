import 'api_service.dart';

class NotificationService {
  final ApiService _api = ApiService();

  // Get notifications for a user
  Future<Map<String, dynamic>> getNotifications(int userId) async {
    try {
      final response = await _api.getRaw(
        '/notifications/getnotifications.php?user_id=$userId',
      );

      if (response['success'] == true && response['data'] != null) {
        return response['data'];
      }
      return {'notifications': [], 'unread_count': 0};
    } catch (e) {
      return {'notifications': [], 'unread_count': 0};
    }
  }

  // Mark notification as read
  Future<bool> markAsRead({
    required int userId,
    int? notificationId,
    bool markAll = false,
  }) async {
    try {
      final payload = {
        'user_id': userId.toString(),
      };

      if (markAll) {
        payload['mark_all'] = 'true';
      } else if (notificationId != null) {
        payload['notification_id'] = notificationId.toString();
      }

      final response = await _api.postJsonRaw('/notifications/markasread.php', payload);

      return response['success'] == true;
    } catch (e) {
      return false;
    }
  }
}
