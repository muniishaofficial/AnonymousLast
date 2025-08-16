import 'package:anonyapp/models/counseling_message.dart';
import 'package:anonyapp/models/counseling_session.dart';
import 'package:anonyapp/models/moderator.dart';
import 'api_service.dart';
import 'dart:io';

class CounselingService {
  final ApiService _api = ApiService();

  // Get available moderators for a user
  Future<List<Moderator>> getAvailableModerators(int userId) async {
    try {
      final response = await _api.get(
        '/counseling/getmoderators.php?user_id=$userId',
      );
      if (!response.containsKey('moderators')) {
        return [];
      }
      return (response['moderators'] as List)
          .map((mod) => Moderator.fromJson(mod))
          .toList();
    } catch (e) {
      print('Error getting moderators: $e');
      rethrow;
    }
  }

  // Create a new counseling session
  Future<CounselingSession> createSession(
    int userId, {
    int? moderatorId,
  }) async {
    print('Creating session for user: $userId with moderator: $moderatorId');
    final response = await _api.postJson('/counseling/createsession.php', {
      'user_id': userId.toString(),
      if (moderatorId != null) 'moderator_id': moderatorId.toString(),
    });
    print('Create session response: $response');

    try {
      final session = CounselingSession.fromJson(response);
      print('Created session: $session');
      return session;
    } catch (e, stackTrace) {
      print('Error creating CounselingSession: $e');
      print('Stack trace: $stackTrace');
      print('Problematic response: $response');
      rethrow;
    }
  }

  // Get all sessions for a user
  Future<List<CounselingSession>> getUserSessions(int userId) async {
    try {
      print('Fetching sessions for user: $userId');
      final response = await _api.get(
        '/counseling/getsessions.php?user_id=$userId&user_type=user',
      );

      print('Raw API Response: $response'); // Debug: Print entire response

      if (response == null) {
        print('Response is null');
        return [];
      }

      if (!response.containsKey('sessions')) {
        print('No sessions key in response');
        return [];
      }

      final sessions = response['sessions'];
      print('Sessions data: $sessions'); // Debug: Print sessions data

      if (sessions == null) {
        print('Sessions is null');
        return [];
      }

      if (sessions is! List) {
        print('Sessions is not a List, type: ${sessions.runtimeType}');
        return [];
      }

      return sessions.map((session) {
        print('Mapping session: $session'); // Debug each session
        return CounselingSession.fromJson(session);
      }).toList();
    } catch (e, stackTrace) {
      print('Error in getUserSessions: $e');
      print('Stack trace: $stackTrace');
      rethrow;
    }
  }

  // Get all sessions for a moderator
  Future<List<CounselingSession>> getModeratorSessions(int moderatorId) async {
    try {
      print('Fetching sessions for moderator: $moderatorId');
      final response = await _api.get(
        '/counseling/getsessions.php?user_id=$moderatorId&user_type=moderator',
      );

      print('Raw API Response: $response'); // Debug: Print entire response

      if (response == null) {
        print('Response is null');
        return [];
      }

      if (!response.containsKey('sessions')) {
        print('No sessions key in response');
        return [];
      }

      final sessions = response['sessions'];
      print('Sessions data: $sessions'); // Debug: Print sessions data

      if (sessions == null) {
        print('Sessions is null');
        return [];
      }

      if (sessions is! List) {
        print('Sessions is not a List, type: ${sessions.runtimeType}');
        return [];
      }

      return sessions.map((session) {
        print('Mapping session: $session'); // Debug each session
        return CounselingSession.fromJson(session);
      }).toList();
    } catch (e, stackTrace) {
      print('Error in getModeratorSessions: $e');
      print('Stack trace: $stackTrace');
      rethrow;
    }
  }

  // Get session details
  Future<CounselingSession> getSessionDetails(int sessionId) async {
    final response = await _api.get(
      '/counseling/getsessiondetails.php?id=$sessionId',
    );
    return CounselingSession.fromJson(response['data']);
  }

  // Get messages for a session
  Future<List<CounselingMessage>> getSessionMessages(int sessionId) async {
    final response = await _api.get(
      '/counseling/getmessages.php?session_id=$sessionId',
    );
    return (response['messages'] as List)
        .map((message) => CounselingMessage.fromJson(message))
        .toList();
  }

  // Upload image for counseling messages
  Future<String> uploadImage(File imageFile) async {
    try {
      final response = await _api.uploadFile(
        '/upload_image.php',
        imageFile,
        fieldName: 'image',
      );

      // The API service already returns the data field, so response is directly the data
      return response['image_url'];
    } catch (e) {
      throw 'Failed to upload image: $e';
    }
  }

  // Upload audio for counseling messages
  Future<String> uploadAudio(File audioFile) async {
    try {
      final response = await _api.uploadFile(
        '/upload_audio.php',
        audioFile,
        fieldName: 'audio',
      );

      // The API service already returns the data field, so response is directly the data
      return response['audio_url'];
    } catch (e) {
      throw 'Failed to upload audio: $e';
    }
  }

  // Send a message in a session
  Future<CounselingMessage> sendMessage(
    int sessionId,
    int senderId,
    String messageText, {
    String? imageUrl,
    String? audioUrl,
  }) async {
    final Map<String, dynamic> messageData = {
      'session_id': sessionId.toString(),
      'sender_id': senderId.toString(),
      'message_text': messageText,
    };

    if (imageUrl != null && imageUrl.isNotEmpty) {
      messageData['image_url'] = imageUrl;
    }

    if (audioUrl != null && audioUrl.isNotEmpty) {
      messageData['audio_url'] = audioUrl;
    }

    final rawResponse = await _api.postJson(
      '/counseling/sendmessage.php',
      messageData,
    );

    // The API service already returns the data field, so rawResponse is the message data
    return CounselingMessage.fromJson(rawResponse);
  }

  // Close a session
  Future<void> closeSession(int sessionId) async {
    await _api.postJson('/counseling/closesession.php', {
      'session_id': sessionId.toString(),
    });
  }

  // Delete a session
  Future<void> deleteSession(int sessionId) async {
    await _api.postJson('/counseling/deletesession.php', {
      'session_id': sessionId.toString(),
    });
  }
}
