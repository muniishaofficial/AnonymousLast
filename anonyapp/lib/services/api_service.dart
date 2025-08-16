import 'dart:convert';
import 'dart:io';
import 'package:http/http.dart' as http;
import 'package:flutter/foundation.dart' show kIsWeb;

class ApiService {
  // Base URL that can be accessed from other components
  static const String baseUrlWeb = 'http://localhost/Anonymous/backend';
  static const String baseUrlMobile = 'http://192.168.100.6/Anonymous/backend';

  static String get baseUrl {
    if (kIsWeb) {
      // For web platform, use localhost
      return baseUrlWeb + '/server/api_flutter';
    } else {
      // For mobile platforms, use the local network IP
      return baseUrlMobile + '/server/api_flutter';
    }
  }

  static const Duration timeoutDuration = Duration(seconds: 60);

  // Generic POST request handler
  Future<Map<String, dynamic>> post(
    String endpoint,
    Map<String, dynamic> body,
  ) async {
    try {
      final response = await http
          .post(Uri.parse('$baseUrl$endpoint'), body: body)
          .timeout(
            timeoutDuration,
            onTimeout: () {
              throw 'Connection timeout. Please check your internet connection.';
            },
          );

      return _handleResponse(response);
    } on SocketException {
      throw 'No internet connection';
    } on FormatException {
      throw 'Invalid response format';
    } catch (e) {
      if (e is String) throw e;
      throw e.toString();
    }
  }

  // File upload handler
  Future<Map<String, dynamic>> uploadFile(
    String endpoint,
    File file, {
    String fieldName = 'image',
  }) async {
    try {
      var request = http.MultipartRequest(
        'POST',
        Uri.parse('$baseUrl$endpoint'),
      );

      request.files.add(
        await http.MultipartFile.fromPath(fieldName, file.path),
      );

      final streamedResponse = await request.send().timeout(
        timeoutDuration,
        onTimeout: () {
          throw 'Connection timeout. Please check your internet connection.';
        },
      );

      final response = await http.Response.fromStream(streamedResponse);
      return _handleResponse(response);
    } on SocketException {
      throw 'No internet connection';
    } on FormatException {
      throw 'Invalid response format';
    } catch (e) {
      if (e is String) throw e;
      throw e.toString();
    }
  }

  // Generic GET request handler
  Future<Map<String, dynamic>> get(String endpoint) async {
    try {
      final response = await http
          .get(Uri.parse('$baseUrl$endpoint'))
          .timeout(
            timeoutDuration,
            onTimeout: () {
              throw 'Connection timeout. Please check your internet connection.';
            },
          );

      return _handleResponse(response);
    } on SocketException {
      throw 'No internet connection';
    } on FormatException {
      throw 'Invalid response format';
    } catch (e) {
      if (e is String) throw e;
      throw e.toString();
    }
  }

  // Response handler
  Map<String, dynamic> _handleResponse(http.Response response) {
    print('Response status code: ${response.statusCode}');
    print('Response body: ${response.body}');

    if (response.statusCode != 200) {
      throw 'Server error: ${response.statusCode}';
    }

    try {
      final data = json.decode(response.body);
      print('Parsed JSON data: $data');

      if (data == null) {
        throw 'Invalid server response: null data';
      }

      if (!data.containsKey('success')) {
        throw 'Invalid server response: missing success field';
      }

      if (data['success']) {
        if (!data.containsKey('data')) {
          print(
            'Warning: Response missing data field, returning full response',
          );
          return data;
        }
        return data['data'];
      } else {
        throw data['message'] ?? 'Operation failed';
      }
    } catch (e) {
      print('Error parsing response: $e');
      throw e.toString();
    }
  }

  // Validate required fields in response
  void validateFields(Map<String, dynamic> data, List<String> requiredFields) {
    for (var field in requiredFields) {
      if (!data.containsKey(field)) {
        throw 'Missing required field: $field';
      }
    }
  }

  // New method that returns the raw response without expecting data
  Future<Map<String, dynamic>> postRaw(
    String endpoint,
    Map<String, dynamic> body,
  ) async {
    try {
      final response = await http
          .post(Uri.parse('$baseUrl$endpoint'), body: body)
          .timeout(
            timeoutDuration,
            onTimeout: () {
              throw 'Connection timeout. Please check your internet connection.';
            },
          );

      if (response.statusCode != 200) {
        throw 'Server error: ${response.statusCode}';
      }

      final data = json.decode(response.body);

      if (!data.containsKey('success')) {
        throw 'Invalid server response';
      }

      return data;
    } on SocketException {
      throw 'No internet connection';
    } on FormatException {
      throw 'Invalid response format';
    } catch (e) {
      if (e is String) throw e;
      throw 'An unexpected error occurred';
    }
  }

  // New method that returns the raw response for GET requests
  Future<Map<String, dynamic>> getRaw(String endpoint) async {
    try {
      final response = await http
          .get(Uri.parse('$baseUrl$endpoint'))
          .timeout(
            timeoutDuration,
            onTimeout: () {
              throw 'Connection timeout. Please check your internet connection.';
            },
          );

      if (response.statusCode != 200) {
        throw 'Server error: ${response.statusCode}';
      }

      final data = json.decode(response.body);

      if (!data.containsKey('success')) {
        throw 'Invalid server response';
      }

      return data;
    } on SocketException {
      throw 'No internet connection';
    } on FormatException {
      throw 'Invalid response format';
    } catch (e) {
      if (e is String) throw e;
      throw 'An unexpected error occurred';
    }
  }

  // New method that sends JSON and returns raw response
  Future<Map<String, dynamic>> postJsonRaw(
    String endpoint,
    Map<String, dynamic> body,
  ) async {
    try {
      final response = await http
          .post(
            Uri.parse('$baseUrl$endpoint'),
            headers: {'Content-Type': 'application/json'},
            body: jsonEncode(body),
          )
          .timeout(
            timeoutDuration,
            onTimeout: () {
              throw 'Connection timeout. Please check your internet connection.';
            },
          );

      if (response.statusCode != 200) {
        throw 'Server error: ${response.statusCode}';
      }

      final data = json.decode(response.body);

      if (!data.containsKey('success')) {
        throw 'Invalid server response';
      }

      return data;
    } on SocketException {
      throw 'No internet connection';
    } on FormatException {
      throw 'Invalid response format';
    } catch (e) {
      if (e is String) throw e;
      throw 'An unexpected error occurred';
    }
  }

  Future<Map<String, dynamic>> postJson(
    String endpoint,
    Map<String, dynamic> body,
  ) async {
    try {
      final response = await http
          .post(
            Uri.parse('$baseUrl$endpoint'),
            headers: {
              'Content-Type': 'application/json', // 👈 Required for JSON
            },
            body: jsonEncode(body), // 👈 Encode to JSON
          )
          .timeout(
            timeoutDuration,
            onTimeout: () {
              throw 'Connection timeout. Please check your internet connection.';
            },
          );

      return _handleResponse(response);
    } on SocketException {
      throw 'No internet connection';
    } on FormatException {
      throw 'Invalid response format';
    } catch (e) {
      if (e is String) throw e;
      throw e.toString();
    }
  }
}
