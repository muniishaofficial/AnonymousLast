import 'package:anonyapp/services/api_service.dart';
import 'package:anonyapp/widgets/drawer.dart';
import 'package:anonyapp/widgets/header.dart';
import 'package:flutter/material.dart';
import 'package:timeago/timeago.dart' as timeago;
import '../../services/posts_service.dart';
import '../../theme/colors.dart';
import '../user/user_profile_screen.dart';

class PostDetailsScreen extends StatefulWidget {
  final Map<String, dynamic> post;

  const PostDetailsScreen({
    Key? key,
    required this.post,
  }) : super(key: key);

  @override
  _PostDetailsScreenState createState() => _PostDetailsScreenState();
}

class _PostDetailsScreenState extends State<PostDetailsScreen> {
  final _postsService = PostsService();
  final _commentController = TextEditingController();
  bool _isLoading = true;
  Map<String, dynamic>? _postDetails;
  bool _isVoting = false;
  bool _isAddingComment = false;

  @override
  void initState() {
    super.initState();
    _loadPostDetails();
  }

  Future<void> _loadPostDetails() async {
    try {
      final postDetails = await _postsService.getPostDetails(widget.post['id']);
      setState(() {
        _postDetails = postDetails;
        _isLoading = false;
      });
    } catch (e) {
      _showError(e.toString());
    }
  }

  Future<void> _handleVote(String voteType) async {
    if (_isVoting) return;

    try {
      setState(() => _isVoting = true);

      final voteStatus =
          await _postsService.votePost(widget.post['id'], voteType);

      setState(() {
        _postDetails!['user_vote'] = voteStatus['user_vote'];
        _postDetails!['stats']['upvotes'] = voteStatus['upvotes'];
        _postDetails!['stats']['downvotes'] = voteStatus['downvotes'];
      });
    } catch (e) {
      _showError(e.toString());
    } finally {
      setState(() => _isVoting = false);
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

  void _showReportDialog() {
    String selectedType = 'fake';
    String description = '';

    showDialog(
      context: context,
      builder: (context) => AlertDialog(
        backgroundColor: AppColors.backgroundLight,
        title: Text(
          'Report Post',
          style: TextStyle(color: AppColors.textPrimary),
        ),
        content: Column(
          mainAxisSize: MainAxisSize.min,
          children: [
            DropdownButtonFormField<String>(
              value: selectedType,
              dropdownColor: AppColors.backgroundLight,
              decoration: InputDecoration(
                labelText: 'Report Type',
                labelStyle: TextStyle(color: AppColors.textSecondary),
                border: OutlineInputBorder(),
              ),
              items: ['fake', 'harassment', 'spam', 'other']
                  .map((type) => DropdownMenuItem(
                        value: type,
                        child: Text(
                          type.toUpperCase(),
                          style: TextStyle(color: AppColors.textPrimary),
                        ),
                      ))
                  .toList(),
              onChanged: (value) => selectedType = value!,
            ),
            SizedBox(height: 16),
            TextField(
              decoration: InputDecoration(
                labelText: 'Description (optional)',
                labelStyle: TextStyle(color: AppColors.textSecondary),
                border: OutlineInputBorder(),
              ),
              style: TextStyle(color: AppColors.textPrimary),
              maxLines: 3,
              onChanged: (value) => description = value,
            ),
          ],
        ),
        actions: [
          TextButton(
            onPressed: () => Navigator.pop(context),
            child: Text('Cancel'),
          ),
          ElevatedButton(
            onPressed: () async {
              try {
                await _postsService.reportPost(
                  widget.post['id'],
                  selectedType,
                  description,
                );
                Navigator.pop(context);
                _showSuccess('Post reported successfully');
              } catch (e) {
                _showError(e.toString());
              }
            },
            style: ElevatedButton.styleFrom(
              backgroundColor: AppColors.primary,
            ),
            child:
                Text('Report', style: TextStyle(color: AppColors.textPrimary)),
          ),
        ],
      ),
    );
  }

  Future<void> _handleAddComment() async {
    if (_commentController.text.trim().isEmpty) return;

    setState(() => _isAddingComment = true);

    try {
      final comment = await _postsService.addComment(
        widget.post['id'],
        _commentController.text.trim(),
      );

      setState(() {
        _postDetails!['comments'].insert(0, comment);
        _postDetails!['stats']['comments']++;
        _commentController.clear();
      });
    } catch (e) {
      _showError(e.toString());
    } finally {
      setState(() => _isAddingComment = false);
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: AppColors.backgroundDark,
      appBar: CustomAppBar(title: 'Post Details'),
      drawer: CustomDrawer(),
      body: _isLoading
          ? Center(
              child: CircularProgressIndicator(
                valueColor: AlwaysStoppedAnimation<Color>(AppColors.primary),
              ),
            )
          : Column(
              children: [
                Expanded(
                  child: SingleChildScrollView(
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        // Post Content
                        Container(
                          padding: EdgeInsets.all(16),
                          color: AppColors.cardBackground,
                          child: Column(
                            crossAxisAlignment: CrossAxisAlignment.start,
                            children: [
                              // Author Info
                              Row(
                                children: [
                                  GestureDetector(
                                    onTap: () {
                                      Navigator.push(
                                        context,
                                        MaterialPageRoute(
                                          builder: (context) =>
                                              UserProfileScreen(
                                            userId: _postDetails!['author']
                                                ['id'],
                                          ),
                                        ),
                                      );
                                    },
                                    child: CircleAvatar(
                                      backgroundImage: AssetImage(
                                        'assets/avatars/${_postDetails!['author']['avatar']}.png',
                                      ),
                                    ),
                                  ),
                                  SizedBox(width: 12),
                                  Expanded(
                                    child: Column(
                                      crossAxisAlignment:
                                          CrossAxisAlignment.start,
                                      children: [
                                        Text(
                                          _postDetails!['author']['username'],
                                          style: TextStyle(
                                            fontWeight: FontWeight.bold,
                                            color: AppColors.textPrimary,
                                          ),
                                        ),
                                        Text(
                                          timeago.format(
                                            DateTime.parse(
                                              _postDetails!['created_at'],
                                            ),
                                          ),
                                          style: TextStyle(
                                            fontSize: 12,
                                            color: AppColors.textSecondary,
                                          ),
                                        ),
                                      ],
                                    ),
                                  ),
                                ],
                              ),
                              SizedBox(height: 16),
                              // Post Content
                              if (_postDetails!['category'] != null &&
                                  _postDetails!['category'] != 'NO_CATEGORY')
                                Container(
                                  margin: EdgeInsets.only(bottom: 8),
                                  padding: EdgeInsets.symmetric(
                                      horizontal: 10, vertical: 4),
                                  decoration: BoxDecoration(
                                    color: AppColors.primary.withOpacity(0.15),
                                    borderRadius: BorderRadius.circular(12),
                                  ),
                                  child: Text(
                                    _postDetails!['category']
                                        .toString()
                                        .replaceAll('_', ' '),
                                    style: TextStyle(
                                      color: AppColors.primary,
                                      fontWeight: FontWeight.bold,
                                      fontSize: 12,
                                    ),
                                  ),
                                ),
                              Text(
                                _postDetails!['content'],
                                style: TextStyle(
                                  fontSize: 16,
                                  color: AppColors.textPrimary,
                                ),
                              ),
                              // Post Image
                              if (_postDetails!['image_url'] != null &&
                                  _postDetails!['image_url'].isNotEmpty)
                                Padding(
                                  padding: EdgeInsets.all(16),
                                  child: ClipRRect(
                                    borderRadius: BorderRadius.circular(12),
                                    child: Image.network(
                                      '${ApiService.baseUrlMobile}/${_postDetails!['image_url']}',
                                      width: double.infinity,
                                      height: 200,
                                      fit: BoxFit.cover,
                                      errorBuilder:
                                          (context, error, stackTrace) {
                                        return Container(
                                          width: double.infinity,
                                          height: 200,
                                          color: AppColors.textSecondary
                                              .withOpacity(0.1),
                                          child: Icon(
                                            Icons.image_not_supported,
                                            color: AppColors.textSecondary,
                                            size: 50,
                                          ),
                                        );
                                      },
                                    ),
                                  ),
                                ),

                              // Hashtags
                              if (_postDetails!['hashtags'] != null)
                                Padding(
                                  padding: EdgeInsets.only(top: 16),
                                  child: Wrap(
                                    spacing: 8,
                                    children: (_postDetails!['hashtags']
                                            as List)
                                        .map((tag) => Container(
                                              padding: EdgeInsets.symmetric(
                                                horizontal: 12,
                                                vertical: 4,
                                              ),
                                              decoration: BoxDecoration(
                                                color: AppColors.primary
                                                    .withOpacity(0.1),
                                                borderRadius:
                                                    BorderRadius.circular(16),
                                              ),
                                              child: Text(
                                                '#$tag',
                                                style: TextStyle(
                                                  color: AppColors.primary,
                                                  fontSize: 12,
                                                ),
                                              ),
                                            ))
                                        .toList(),
                                  ),
                                ),
                              // Post Stats
                              Padding(
                                padding: EdgeInsets.only(top: 16),
                                child: Row(
                                  children: [
                                    _buildVoteButton(
                                      icon: Icons.arrow_upward,
                                      count: _postDetails!['stats']['upvotes'],
                                      voteType: 'upvote',
                                      isActive: _postDetails!['user_vote'] ==
                                          'upvote',
                                    ),
                                    SizedBox(width: 16),
                                    _buildVoteButton(
                                      icon: Icons.arrow_downward,
                                      count: _postDetails!['stats']
                                          ['downvotes'],
                                      voteType: 'downvote',
                                      isActive: _postDetails!['user_vote'] ==
                                          'downvote',
                                    ),
                                    SizedBox(width: 16),
                                    _buildStatButton(
                                      icon: Icons.comment_outlined,
                                      count: _postDetails!['stats']['comments'],
                                    ),
                                    SizedBox(width: 16),
                                    IconButton(
                                      icon: Icon(Icons.flag_outlined),
                                      color: AppColors.error,
                                      onPressed: _showReportDialog,
                                    ),
                                  ],
                                ),
                              ),
                            ],
                          ),
                        ),
                        // Comments Section
                        Padding(
                          padding: EdgeInsets.all(16),
                          child: Text(
                            'Comments',
                            style: TextStyle(
                              fontSize: 20,
                              fontWeight: FontWeight.bold,
                              color: AppColors.textPrimary,
                            ),
                          ),
                        ),
                        ..._buildComments(),
                      ],
                    ),
                  ),
                ),
                // Comment Input
                Container(
                  padding: EdgeInsets.all(16),
                  color: AppColors.cardBackground,
                  child: Row(
                    children: [
                      Expanded(
                        child: TextField(
                          controller: _commentController,
                          style: TextStyle(color: AppColors.textPrimary),
                          decoration: InputDecoration(
                            hintText: 'Add a comment...',
                            hintStyle:
                                TextStyle(color: AppColors.textSecondary),
                            border: OutlineInputBorder(
                              borderRadius: BorderRadius.circular(24),
                              borderSide: BorderSide.none,
                            ),
                            filled: true,
                            fillColor: AppColors.backgroundLight,
                            contentPadding: EdgeInsets.symmetric(
                              horizontal: 16,
                              vertical: 8,
                            ),
                          ),
                        ),
                      ),
                      SizedBox(width: 8),
                      IconButton(
                        icon: Icon(Icons.send_rounded),
                        color: AppColors.primary,
                        onPressed: _isAddingComment ? null : _handleAddComment,
                      ),
                    ],
                  ),
                ),
              ],
            ),
    );
  }

  Widget _buildVoteButton({
    required IconData icon,
    required int count,
    required String voteType,
    bool isActive = false,
  }) {
    final isProcessing = _isVoting;

    return InkWell(
      onTap: isProcessing ? null : () => _handleVote(voteType),
      borderRadius: BorderRadius.circular(20),
      child: Container(
        padding: EdgeInsets.symmetric(horizontal: 12, vertical: 6),
        child: Row(
          children: [
            isProcessing
                ? SizedBox(
                    width: 20,
                    height: 20,
                    child: CircularProgressIndicator(
                      strokeWidth: 2,
                      valueColor: AlwaysStoppedAnimation<Color>(
                        isActive ? AppColors.primary : AppColors.textSecondary,
                      ),
                    ),
                  )
                : Icon(
                    icon,
                    color:
                        isActive ? AppColors.primary : AppColors.textSecondary,
                    size: 20,
                  ),
            SizedBox(width: 4),
            Text(
              count.toString(),
              style: TextStyle(
                color: isActive ? AppColors.primary : AppColors.textSecondary,
              ),
            ),
          ],
        ),
      ),
    );
  }

  Widget _buildStatButton({
    required IconData icon,
    required int count,
  }) {
    return Row(
      children: [
        Icon(
          icon,
          color: AppColors.textSecondary,
          size: 20,
        ),
        SizedBox(width: 4),
        Text(
          count.toString(),
          style: TextStyle(
            color: AppColors.textSecondary,
          ),
        ),
      ],
    );
  }

  List<Widget> _buildComments() {
    return (_postDetails!['comments'] as List).map<Widget>((comment) {
      return Container(
        padding: EdgeInsets.all(16),
        margin: EdgeInsets.symmetric(horizontal: 16, vertical: 8),
        decoration: BoxDecoration(
          color: AppColors.cardBackground,
          borderRadius: BorderRadius.circular(16),
        ),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Row(
              children: [
                GestureDetector(
                  onTap: () {
                    Navigator.push(
                      context,
                      MaterialPageRoute(
                        builder: (context) => UserProfileScreen(
                          userId: comment['author']['id'],
                        ),
                      ),
                    );
                  },
                  child: CircleAvatar(
                    backgroundImage: AssetImage(
                      'assets/avatars/${comment['author']['avatar']}.png',
                    ),
                  ),
                ),
                SizedBox(width: 8),
                Expanded(
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      Text(
                        comment['author']['username'],
                        style: TextStyle(
                          fontWeight: FontWeight.bold,
                          color: AppColors.textPrimary,
                        ),
                      ),
                      Text(
                        timeago.format(
                          DateTime.parse(comment['created_at']),
                        ),
                        style: TextStyle(
                          fontSize: 12,
                          color: AppColors.textSecondary,
                        ),
                      ),
                    ],
                  ),
                ),
              ],
            ),
            SizedBox(height: 8),
            Text(
              comment['content'],
              style: TextStyle(
                color: AppColors.textPrimary,
              ),
            ),
          ],
        ),
      );
    }).toList();
  }
}
