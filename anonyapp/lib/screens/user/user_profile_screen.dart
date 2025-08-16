import 'package:flutter/material.dart';
import '../../services/user_service.dart';
import '../../theme/colors.dart';
import '../../services/posts_service.dart';
import '../post/post_details_screen.dart';
import '../../widgets/post_card.dart';

class UserProfileScreen extends StatefulWidget {
  final int userId;

  const UserProfileScreen({Key? key, required this.userId}) : super(key: key);

  @override
  _UserProfileScreenState createState() => _UserProfileScreenState();
}

class _UserProfileScreenState extends State<UserProfileScreen> {
  final _userService = UserService();
  final _postsService = PostsService();
  bool _isLoading = true;
  bool _isGivingTrust = false;
  Map<String, dynamic>? _userProfile;
  List<Map<String, dynamic>> _userPosts = [];

  @override
  void initState() {
    super.initState();
    _loadUserProfile();
  }

  Future<void> _loadUserProfile() async {
    try {
      setState(() => _isLoading = true);

      final profile = await _userService.getUserProfile(widget.userId);
      final posts = await _postsService.getUserPosts(widget.userId);

      setState(() {
        _userProfile = profile;
        _userPosts = posts;
        _isLoading = false;
      });
    } catch (e) {
      setState(() => _isLoading = false);
      _showError(e.toString());
    }
  }

  Future<void> _handleGiveTrust() async {
    if (_isGivingTrust) return;

    try {
      setState(() => _isGivingTrust = true);
      await _userService.giveTrustScore(widget.userId);
      await _loadUserProfile(); // Reload to get updated trust score
      _showSuccess('Trust score given successfully!');
    } catch (e) {
      _showError(e.toString());
    } finally {
      setState(() => _isGivingTrust = false);
    }
  }

  void _showError(String message) {
    ScaffoldMessenger.of(context).showSnackBar(
      SnackBar(
        content: Text(message),
        backgroundColor: AppColors.error,
        behavior: SnackBarBehavior.floating,
        margin: EdgeInsets.all(16),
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
      appBar: AppBar(
        title: Text(_userProfile!['username']),
        backgroundColor: AppColors.backgroundDark,
      ),
      body: Container(
        decoration: BoxDecoration(
          gradient: LinearGradient(
            begin: Alignment.topCenter,
            end: Alignment.bottomCenter,
            colors: [
              AppColors.backgroundLight,
              AppColors.backgroundDark,
            ],
          ),
        ),
        child: RefreshIndicator(
          onRefresh: _loadUserProfile,
          color: AppColors.primary,
          child: CustomScrollView(
            slivers: [
              SliverToBoxAdapter(
                child: Padding(
                  padding: EdgeInsets.all(16),
                  child: Column(
                    children: [
                      // Avatar and Trust Score
                      Stack(
                        children: [
                          Container(
                            width: 120,
                            height: 120,
                            decoration: BoxDecoration(
                              shape: BoxShape.circle,
                              border: Border.all(
                                color: AppColors.primary,
                                width: 3,
                              ),
                            ),
                            child: CircleAvatar(
                              backgroundImage: AssetImage(
                                'assets/avatars/${_userProfile!['avatar']}.png',
                              ),
                            ),
                          ),
                          Positioned(
                            bottom: 0,
                            right: 0,
                            child: Container(
                              padding: EdgeInsets.symmetric(
                                horizontal: 12,
                                vertical: 6,
                              ),
                              decoration: BoxDecoration(
                                color: AppColors.primary,
                                borderRadius: BorderRadius.circular(20),
                              ),
                              child: Text(
                                'Trust: ${_userProfile!['trust_score']}',
                                style: TextStyle(
                                  color: Colors.white,
                                  fontWeight: FontWeight.bold,
                                ),
                              ),
                            ),
                          ),
                        ],
                      ),
                      SizedBox(height: 16),

                      // Give Trust Button
                      ElevatedButton.icon(
                        onPressed: _isGivingTrust ? null : _handleGiveTrust,
                        style: ElevatedButton.styleFrom(
                          backgroundColor: AppColors.primary,
                          padding: EdgeInsets.symmetric(
                            horizontal: 24,
                            vertical: 12,
                          ),
                        ),
                        icon: _isGivingTrust
                            ? SizedBox(
                                width: 20,
                                height: 20,
                                child: CircularProgressIndicator(
                                  strokeWidth: 2,
                                  valueColor: AlwaysStoppedAnimation<Color>(
                                      AppColors.accent),
                                ),
                              )
                            : Icon(Icons.favorite, color: AppColors.accent),
                        label: Text('Give Trust',
                            style: TextStyle(color: AppColors.textPrimary)),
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
                    'Users Posts',
                    style: TextStyle(
                      fontSize: 20,
                      fontWeight: FontWeight.bold,
                      color: AppColors.textPrimary,
                    ),
                  ),
                ),
              ),

              // User's Posts
              _userPosts.isEmpty
                  ? SliverToBoxAdapter(
                      child: Padding(
                        padding: EdgeInsets.all(16),
                        child: Text(
                          'This user has not posted anything yet.',
                          style: TextStyle(
                            fontSize: 16,
                            color: AppColors.textSecondary,
                            fontStyle: FontStyle.italic,
                          ),
                        ),
                      ),
                    )
                  : SliverList(
                      delegate: SliverChildBuilderDelegate(
                        (context, index) {
                          final post = _userPosts[index];
                          return PostCard(
                            post: post,
                            onTap: () {
                              Navigator.push(
                                context,
                                MaterialPageRoute(
                                  builder: (context) =>
                                      PostDetailsScreen(post: post),
                                ),
                              );
                            },
                            // Add category display in PostCard if not present
                          );
                        },
                        childCount: _userPosts.length,
                      ),
                    ),
            ],
          ),
        ),
      ),
    );
  }
}
