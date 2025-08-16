import 'package:shared_preferences/shared_preferences.dart';
import 'api_service.dart';

class SearchService {
  final ApiService _api = ApiService();

  Future<List<Map<String, dynamic>>> searchUsers(String query,
      {int page = 1}) async {
    final response =
        await _api.get('/search/search_users.php?query=$query&page=$page');

    if (!response.containsKey('users')) {
      return []; // Return empty list if no users found
    }

    return List<Map<String, dynamic>>.from(response['users']);
  }

  Future<List<Map<String, dynamic>>> searchPosts(String query,
      {int page = 1}) async {
    final response =
        await _api.get('/search/search_posts.php?query=$query&page=$page');

    if (!response.containsKey('posts')) {
      return []; // Return empty list if no posts found
    }

    return List<Map<String, dynamic>>.from(response['posts']);
  }

  Future<List<String>> getRecentSearches() async {
    final prefs = await SharedPreferences.getInstance();
    return prefs.getStringList('recent_searches') ?? [];
  }

  Future<void> saveRecentSearch(String query) async {
    if (query.isEmpty) return;

    final prefs = await SharedPreferences.getInstance();
    var searches = prefs.getStringList('recent_searches') ?? [];

    // Remove if exists and add to front
    searches.remove(query);
    searches.insert(0, query);

    // Keep only last 10 searches
    if (searches.length > 10) {
      searches = searches.sublist(0, 10);
    }

    await prefs.setStringList('recent_searches', searches);
  }

  Future<void> clearRecentSearches() async {
    final prefs = await SharedPreferences.getInstance();
    await prefs.remove('recent_searches');
  }

  Future<void> removeRecentSearch(String query) async {
    final prefs = await SharedPreferences.getInstance();
    var searches = prefs.getStringList('recent_searches') ?? [];
    searches.remove(query);
    await prefs.setStringList('recent_searches', searches);
  }
}
