import 'package:flutter/material.dart';
import 'package:shared_preferences/shared_preferences.dart';
import '../../services/auth_service.dart';
import '../../theme/colors.dart';
import '../../widgets/post_card.dart';
import '../../widgets/update_profile_form.dart';
import '../../screens/post/post_details_screen.dart';

class ProfileScreen extends StatefulWidget {
  @override
  _ProfileScreenState createState() => _ProfileScreenState();
}

class _ProfileScreenState extends State<ProfileScreen> {
  final _authService = AuthService();
  final _formKey = GlobalKey<FormState>();
  final _usernameController = TextEditingController();
  final _passwordController = TextEditingController();

  bool _isLoading = true;
  bool _isUpdating = false;
  int _selectedAvatar = 1;
  Map<String, dynamic>? _profile;
  List<Map<String, dynamic>> _userPosts = [];
  int _userId = 0;

  @override
  void initState() {
    super.initState();
    _loadProfile();
  }

  Future<void> _loadProfile() async {
    try {
      final prefs = await SharedPreferences.getInstance();
      _userId = prefs.getInt('user_id') ?? 0;

      if (_userId == 0) {
        throw 'User not found';
      }

      final profile = await _authService.getProfile(_userId);

      // Load posts and handle empty response
      try {
        final posts = await _authService.getUserPosts(_userId);
        _userPosts = posts;
      } catch (e) {
        _userPosts = []; // Set empty list if posts fail to load
      }

      setState(() {
        _profile = profile;
        _selectedAvatar = profile['avatar'];
        _usernameController.text = profile['username'];
        _isLoading = false;
      });
    } catch (e) {
      print('Error loading profile: $e');
      _showError(e.toString());
    }
  }

  Future<void> _handleRefresh() async {
    await _loadProfile();
    return Future.value();
  }

  void _showUpdateProfileModal() {
    showModalBottomSheet(
      context: context,
      isScrollControlled: true,
      backgroundColor: Colors.transparent,
      builder: (context) => Container(
        height: MediaQuery.of(context).size.height * 0.85,
        decoration: BoxDecoration(
          color: AppColors.backgroundLight,
          borderRadius: BorderRadius.vertical(top: Radius.circular(20)),
        ),
        child: UpdateProfileForm(
          profile: _profile!,
          onUpdate: _handleProfileUpdate,
        ),
      ),
    );
  }

  Future<void> _handleProfileUpdate(Map<String, dynamic> updatedData) async {
    try {
      setState(() => _isUpdating = true);

      final response = await _authService.updateProfile(
        _userId,
        username: updatedData['username'],
        password: updatedData['password'],
        avatar: updatedData['avatar'],
      );

      // Refresh profile data
      await _loadProfile();

      Navigator.pop(context); // Close modal

      _showSuccess('Profile updated successfully!');
    } catch (e) {
      Navigator.pop(context); // Close modal before showing error

      _showError(e.toString());
    } finally {
      setState(() => _isUpdating = false);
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

  void _showSuccess(String message) {
    ScaffoldMessenger.of(context).showSnackBar(
      SnackBar(
        content: Text(message),
        backgroundColor: AppColors.success,
        behavior: SnackBarBehavior.floating,
        margin: EdgeInsets.only(top: 20),
      ),
    );
  }

  @override
  Widget build(BuildContext context) {
    if (_isLoading) {
      return Scaffold(
        body: Center(
          child: CircularProgressIndicator(
            valueColor: AlwaysStoppedAnimation<Color>(AppColors.primary),
          ),
        ),
      );
    }

    return Scaffold(
      body: Container(
        decoration: BoxDecoration(
          gradient: LinearGradient(
            begin: Alignment.topCenter,
            end: Alignment.bottomCenter,
            colors: [AppColors.backgroundLight, AppColors.backgroundDark],
          ),
        ),
        child: RefreshIndicator(
          onRefresh: _handleRefresh,
          color: AppColors.primary,
          child: SafeArea(
            child: CustomScrollView(
              physics: AlwaysScrollableScrollPhysics(),
              slivers: [
                // Profile Header
                SliverToBoxAdapter(
                  child: Container(
                    padding: EdgeInsets.all(24),
                    child: Column(
                      children: [
                        // Avatar
                        Container(
                          width: 120,
                          height: 120,
                          decoration: BoxDecoration(
                            shape: BoxShape.circle,
                            border: Border.all(
                              color: AppColors.primary,
                              width: 3,
                            ),
                            boxShadow: [
                              BoxShadow(
                                color: AppColors.primary.withOpacity(0.3),
                                blurRadius: 15,
                                spreadRadius: 5,
                              ),
                            ],
                          ),
                          child: CircleAvatar(
                            backgroundImage: AssetImage(
                              'assets/avatars/${_profile!['avatar']}.png',
                            ),
                          ),
                        ),
                        SizedBox(height: 16),

                        // Username
                        Text(
                          _profile!['username'],
                          style: TextStyle(
                            fontSize: 24,
                            fontWeight: FontWeight.bold,
                            color: AppColors.textPrimary,
                          ),
                        ),
                        SizedBox(height: 8),

                        // Trust Score
                        Container(
                          padding: EdgeInsets.symmetric(
                            horizontal: 12,
                            vertical: 6,
                          ),
                          decoration: BoxDecoration(
                            color: AppColors.primary.withOpacity(0.2),
                            borderRadius: BorderRadius.circular(20),
                          ),
                          child: Text(
                            'Trust Score: ${_profile!['trust_score']}',
                            style: TextStyle(
                              color: AppColors.primary,
                              fontWeight: FontWeight.w600,
                            ),
                          ),
                        ),
                        SizedBox(height: 16),

                        // Stats Row
                        Row(
                          mainAxisAlignment: MainAxisAlignment.spaceEvenly,
                          children: [
                            _buildStatItem(
                              'Posts',
                              _profile!['stats']['posts'].toString(),
                            ),
                            _buildStatItem(
                              'Comments',
                              _profile!['stats']['comments'].toString(),
                            ),
                          ],
                        ),
                        SizedBox(height: 24),

                        // Edit Profile Button
                        ElevatedButton(
                          onPressed: _showUpdateProfileModal,
                          style: ElevatedButton.styleFrom(
                            backgroundColor: AppColors.primary,
                            padding: EdgeInsets.symmetric(
                              horizontal: 32,
                              vertical: 12,
                            ),
                            shape: RoundedRectangleBorder(
                              borderRadius: BorderRadius.circular(16),
                            ),
                          ),
                          child: Text(
                            'Edit Profile',
                            style: TextStyle(color: AppColors.textPrimary),
                          ),
                        ),
                      ],
                    ),
                  ),
                ),

                // Posts Header
                SliverToBoxAdapter(
                  child: Padding(
                    padding: EdgeInsets.all(16),
                    child: Text(
                      'Your Posts',
                      style: TextStyle(
                        fontSize: 20,
                        fontWeight: FontWeight.bold,
                        color: AppColors.textPrimary,
                      ),
                    ),
                  ),
                ),

                // Posts List
                SliverList(
                  delegate: SliverChildBuilderDelegate((context, index) {
                    final post = _userPosts[index];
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
                      // Add category display in PostCard if not present
                    );
                  }, childCount: _userPosts.length),
                ),
              ],
            ),
          ),
        ),
      ),
    );
  }

  Widget _buildStatItem(String label, String value) {
    return Container(
      padding: EdgeInsets.symmetric(horizontal: 24, vertical: 12),
      decoration: BoxDecoration(
        color: AppColors.cardBackground,
        borderRadius: BorderRadius.circular(16),
      ),
      child: Column(
        children: [
          Text(
            value,
            style: TextStyle(
              fontSize: 20,
              fontWeight: FontWeight.bold,
              color: AppColors.textPrimary,
            ),
          ),
          SizedBox(height: 4),
          Text(label, style: TextStyle(color: AppColors.textSecondary)),
        ],
      ),
    );
  }
}
