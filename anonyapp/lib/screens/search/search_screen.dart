import 'package:anonyapp/widgets/header.dart';
import 'package:flutter/material.dart';
import 'package:shared_preferences/shared_preferences.dart';
import '../../theme/colors.dart';
import '../../services/search_service.dart';
import '../user/user_profile_screen.dart';
import '../post/post_details_screen.dart';
import '../../widgets/post_card.dart';
import '../../widgets/drawer.dart';

class SearchScreen extends StatefulWidget {
  final String? initialQuery;

  const SearchScreen({Key? key, this.initialQuery}) : super(key: key);

  @override
  _SearchScreenState createState() => _SearchScreenState();
}

class _SearchScreenState extends State<SearchScreen>
    with SingleTickerProviderStateMixin {
  final _searchController = TextEditingController();
  final _searchService = SearchService();
  late TabController _tabController;
  bool _isLoading = false;
  List<Map<String, dynamic>> _users = [];
  List<Map<String, dynamic>> _posts = [];
  List<String> _recentSearches = [];

  @override
  void initState() {
    super.initState();
    _tabController = TabController(length: 2, vsync: this);
    _loadRecentSearches();
    if (widget.initialQuery != null) {
      _searchController.text = widget.initialQuery!;
      _performSearch();
    }
  }

  Future<void> _loadRecentSearches() async {
    // Load from SharedPreferences
    final prefs = await SharedPreferences.getInstance();
    setState(() {
      _recentSearches = prefs.getStringList('recent_searches') ?? [];
    });
  }

  Future<void> _saveSearch(String query) async {
    if (query.isEmpty) return;

    final prefs = await SharedPreferences.getInstance();
    var searches = prefs.getStringList('recent_searches') ?? [];
    searches.remove(query);
    searches.insert(0, query);
    if (searches.length > 10) searches = searches.sublist(0, 10);

    await prefs.setStringList('recent_searches', searches);
    _loadRecentSearches();
  }

  Future<void> _performSearch() async {
    final query = _searchController.text.trim();
    if (query.isEmpty) return;

    setState(() => _isLoading = true);
    try {
      final results = await Future.wait([
        _searchService.searchUsers(query),
        _searchService.searchPosts(query),
      ]);

      setState(() {
        _users = results[0];
        _posts = results[1];
        _isLoading = false;
      });

      _saveSearch(query);
    } catch (e) {
      setState(() => _isLoading = false);
      _showError(e.toString());
    }
  }

  void _showError(String message) {
    ScaffoldMessenger.of(context).showSnackBar(
      SnackBar(
        content: Text(message),
        backgroundColor: AppColors.error,
        behavior: SnackBarBehavior.floating,
        margin: EdgeInsets.only(top: 20),
      ),
    );
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: CustomAppBar(title: 'Search'),
      drawer: CustomDrawer(),
      backgroundColor: AppColors.backgroundDark,
      body: Column(
        children: [
          _buildSearchBar(),
          _buildTabBar(),
          Expanded(
            child: TabBarView(
              controller: _tabController,
              children: [
                _buildUsersTab(),
                _buildPostsTab(),
              ],
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildSearchBar() {
    return Container(
      color: AppColors.cardBackground,
      padding: EdgeInsets.symmetric(horizontal: 16, vertical: 8),
      child: TextField(
        style: TextStyle(color: AppColors.textPrimary),
        controller: _searchController,
        decoration: InputDecoration(
          hintText: 'Search users or posts...',
          fillColor: AppColors.backgroundDark,
          filled: true,
          border: OutlineInputBorder(
            borderRadius: BorderRadius.circular(8),
            borderSide: BorderSide.none,
          ),
          hintStyle: TextStyle(color: AppColors.textSecondary),
          contentPadding: EdgeInsets.symmetric(horizontal: 16),
          suffixIcon: _isLoading
              ? SizedBox(
                  width: 20,
                  height: 20,
                  child: CircularProgressIndicator(
                    strokeWidth: 2,
                    valueColor:
                        AlwaysStoppedAnimation<Color>(AppColors.primary),
                  ),
                )
              : IconButton(
                  icon: Icon(Icons.search, color: AppColors.textPrimary),
                  onPressed: _performSearch,
                ),
        ),
        onSubmitted: (_) => _performSearch(),
      ),
    );
  }

  Widget _buildTabBar() {
    return Container(
      color: AppColors.cardBackground,
      child: TabBar(
        controller: _tabController,
        indicatorColor: AppColors.primary,
        labelColor: AppColors.primary,
        unselectedLabelColor: AppColors.textSecondary,
        tabs: [
          Tab(text: 'Users'),
          Tab(text: 'Posts'),
        ],
      ),
    );
  }

  Widget _buildUsersTab() {
    if (_searchController.text.isEmpty) {
      return _buildRecentSearches();
    }

    if (_isLoading) {
      return Center(
        child: CircularProgressIndicator(
          valueColor: AlwaysStoppedAnimation<Color>(AppColors.primary),
        ),
      );
    }

    if (_users.isEmpty) {
      return _buildEmptyState(
        icon: Icons.person_search,
        title: 'No Users Found',
        message: 'Try searching with different keywords',
      );
    }

    return ListView.builder(
      itemCount: _users.length,
      itemBuilder: (context, index) {
        final user = _users[index];
        return ListTile(
          leading: CircleAvatar(
            backgroundImage: AssetImage('assets/avatars/${user['avatar']}.png'),
          ),
          title: Text(user['username'],
              style: TextStyle(color: AppColors.textPrimary)),
          subtitle: Text('Trust Score: ${user['trust_score']}',
              style: TextStyle(color: AppColors.textSecondary)),
          onTap: () {
            Navigator.push(
              context,
              MaterialPageRoute(
                builder: (context) => UserProfileScreen(userId: user['id']),
              ),
            );
          },
        );
      },
    );
  }

  Widget _buildPostsTab() {
    if (_searchController.text.isEmpty) {
      return _buildRecentSearches();
    }

    if (_isLoading) {
      return Center(
        child: CircularProgressIndicator(
          valueColor: AlwaysStoppedAnimation<Color>(AppColors.primary),
        ),
      );
    }

    if (_posts.isEmpty) {
      return _buildEmptyState(
        icon: Icons.article_outlined,
        title: 'No Posts Found',
        message: 'Try searching with different keywords',
      );
    }

    return ListView.builder(
      itemCount: _posts.length,
      itemBuilder: (context, index) {
        final post = _posts[index];
        return PostCard(
          post: post,
          onTap: () {
            Navigator.push(
              context,
              MaterialPageRoute(
                builder: (context) => PostDetailsScreen(post: post),
              ),
            );
          },
          onAvatarTap: () {
            Navigator.push(
              context,
              MaterialPageRoute(
                builder: (context) => UserProfileScreen(
                  userId: post['author']['id'],
                ),
              ),
            );
          },
          // Add category display in PostCard if not present
        );
      },
    );
  }

  Widget _buildRecentSearches() {
    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        Padding(
          padding: EdgeInsets.all(16),
          child: Text(
            'Recent Searches',
            style: TextStyle(
              fontSize: 18,
              fontWeight: FontWeight.bold,
              color: AppColors.textPrimary,
            ),
          ),
        ),
        Expanded(
          child: ListView.builder(
            itemCount: _recentSearches.length,
            itemBuilder: (context, index) {
              return ListTile(
                leading: Icon(Icons.history, color: AppColors.textSecondary),
                title: Text(
                  _recentSearches[index],
                  style: TextStyle(color: AppColors.textPrimary),
                ),
                onTap: () {
                  _searchController.text = _recentSearches[index];
                  _performSearch();
                },
                trailing: IconButton(
                  icon: Icon(Icons.close, color: AppColors.textSecondary),
                  onPressed: () async {
                    final prefs = await SharedPreferences.getInstance();
                    final searches =
                        prefs.getStringList('recent_searches') ?? [];
                    searches.removeAt(index);
                    await prefs.setStringList('recent_searches', searches);
                    _loadRecentSearches();
                  },
                ),
              );
            },
          ),
        ),
      ],
    );
  }

  Widget _buildEmptyState({
    required IconData icon,
    required String title,
    required String message,
  }) {
    return Center(
      child: Column(
        mainAxisAlignment: MainAxisAlignment.center,
        children: [
          Icon(
            icon,
            size: 64,
            color: AppColors.textSecondary,
          ),
          SizedBox(height: 16),
          Text(
            title,
            style: TextStyle(
              fontSize: 20,
              fontWeight: FontWeight.bold,
              color: AppColors.textPrimary,
            ),
          ),
          SizedBox(height: 8),
          Text(
            message,
            style: TextStyle(
              color: AppColors.textSecondary,
            ),
            textAlign: TextAlign.center,
          ),
          SizedBox(height: 24),
          if (_searchController.text.isNotEmpty)
            TextButton.icon(
              onPressed: () {
                _searchController.clear();
                setState(() {
                  _users = [];
                  _posts = [];
                });
              },
              icon: Icon(Icons.refresh, color: AppColors.primary),
              label: Text(
                'Clear Search',
                style: TextStyle(color: AppColors.primary),
              ),
            ),
        ],
      ),
    );
  }
}
