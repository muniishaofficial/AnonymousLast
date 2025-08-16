import 'user.dart';

class LoginResponse {
  final User user;
  final String sessionId;

  LoginResponse({
    required this.user,
    required this.sessionId,
  });

  factory LoginResponse.fromJson(Map<String, dynamic> json) {
    return LoginResponse(
      user: User.fromJson(json['user']),
      sessionId: json['session_id'],
    );
  }
}
