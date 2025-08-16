import 'api_service.dart';
import 'package:shared_preferences/shared_preferences.dart';

class ModeratorService {
  final ApiService _api = ApiService();

  // Get moderator profile
  Future<Map<String, dynamic>?> getModeratorProfile(int moderatorId) async {
    try {
      final response = await _api.getRaw(
        '/moderator/getprofile.php?moderator_id=$moderatorId',
      );

      if (response['success'] == true && response['data'] != null) {
        return response['data'];
      }
      return null;
    } catch (e) {
      // If there's an error, it might mean no profile exists
      return null;
    }
  }

  // Create or update moderator profile
  Future<Map<String, dynamic>> createModeratorProfile({
    required int moderatorId,
    required String educationLevel,
    required String bio,
    required double price,
  }) async {
    final response = await _api.postRaw('/moderator/createprofile.php', {
      'moderator_id': moderatorId.toString(),
      'education_level': educationLevel,
      'bio': bio,
      'price': price.toString(),
    });

    if (response['success'] == true) {
      return response['data'] ?? {'message': response['message']};
    }
    throw response['message'] ?? 'Failed to create profile';
  }

  // Get moderator schedules
  Future<List<Map<String, dynamic>>> getModeratorSchedules(
    int moderatorId,
  ) async {
    try {
      // Use getRaw to get the full response
      final response = await _api.getRaw(
        '/moderator/getschedules.php?moderator_id=$moderatorId',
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

  // Create or update schedule
  Future<Map<String, dynamic>> createSchedule({
    required int moderatorId,
    required String dayOfWeek,
    required String startTime,
    required String endTime,
    int? scheduleId,
  }) async {
    final Map<String, String> data = {
      'moderator_id': moderatorId.toString(),
      'day_of_week': dayOfWeek,
      'start_time': startTime,
      'end_time': endTime,
    };

    if (scheduleId != null) {
      data['schedule_id'] = scheduleId.toString();
    }

    final response = await _api.postRaw('/moderator/createschedule.php', data);

    if (response['success'] == true) {
      return response['data'] ?? {'message': response['message']};
    }
    throw response['message'] ?? 'Failed to create schedule';
  }

  // Delete schedule
  Future<Map<String, dynamic>> deleteSchedule({
    required int moderatorId,
    required int scheduleId,
  }) async {
    final response = await _api.postRaw('/moderator/deleteschedule.php', {
      'moderator_id': moderatorId.toString(),
      'schedule_id': scheduleId.toString(),
    });

    if (response['success'] == true) {
      return response['data'] ?? {'message': response['message']};
    }
    throw response['message'] ?? 'Failed to delete schedule';
  }

  // Get moderator payment history
  Future<List<Map<String, dynamic>>> getModeratorPayments(
    int moderatorId,
  ) async {
    try {
      // Use getRaw to get the full response
      final response = await _api.getRaw(
        '/payments/getmoderatorpayments.php?moderator_id=$moderatorId',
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

  // Get moderator requests
  Future<List<Map<String, dynamic>>> getModeratorRequests(
    int moderatorId,
  ) async {
    try {
      // Use getRaw to get the full response
      final response = await _api.getRaw(
        '/requests/getmoderatorrequests.php?moderator_id=$moderatorId',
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

  // Schedule a request (create counseling session)
  Future<Map<String, dynamic>> scheduleRequest(int requestId) async {
    final response = await _api.postJsonRaw('/requests/schedulerequest.php', {
      'request_id': requestId.toString(),
    });

    if (response['success'] == true) {
      return response['data'] ?? {'message': response['message']};
    }
    throw response['message'] ?? 'Failed to schedule request';
  }

  // Update request status
  Future<Map<String, dynamic>> updateRequestStatus({
    required int requestId,
    required String status,
  }) async {
    final response = await _api.postJsonRaw(
      '/requests/updaterequeststatus.php',
      {'request_id': requestId.toString(), 'status': status},
    );

    if (response['success'] == true) {
      return response['data'] ?? {'message': response['message']};
    }
    throw response['message'] ?? 'Failed to update request status';
  }
}
