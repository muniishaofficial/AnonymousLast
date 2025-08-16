import 'package:anonyapp/services/api_service.dart';
import 'package:flutter/material.dart';
import 'package:timeago/timeago.dart' as timeago;
import '../theme/colors.dart';

class PostCard extends StatelessWidget {
  final Map<String, dynamic> post;
  final VoidCallback? onTap;
  final VoidCallback? onAvatarTap;

  const PostCard({
    Key? key,
    required this.post,
    this.onTap,
    this.onAvatarTap,
  }) : super(key: key);

  @override
  Widget build(BuildContext context) {
    return GestureDetector(
      onTap: onTap,
      child: Container(
        margin: EdgeInsets.symmetric(horizontal: 16, vertical: 8),
        decoration: BoxDecoration(
          color: AppColors.cardBackground,
          borderRadius: BorderRadius.circular(16),
          boxShadow: [
            BoxShadow(
              color: Colors.black.withOpacity(0.1),
              blurRadius: 10,
              offset: Offset(0, 4),
            ),
          ],
        ),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            if (post['category'] != null && post['category'] != 'NO_CATEGORY')
              Container(
                margin: EdgeInsets.only(top: 8, left: 8, right: 8, bottom: 4),
                padding: EdgeInsets.symmetric(horizontal: 10, vertical: 4),
                decoration: BoxDecoration(
                  color: AppColors.primary.withOpacity(0.15),
                  borderRadius: BorderRadius.circular(12),
                ),
                child: Text(
                  post['category'].toString().replaceAll('_', ' '),
                  style: TextStyle(
                    color: AppColors.primary,
                    fontWeight: FontWeight.bold,
                    fontSize: 12,
                  ),
                ),
              ),
            // Post Header
            Padding(
              padding: EdgeInsets.all(16),
              child: Row(
                children: [
                  GestureDetector(
                    onTap: onAvatarTap,
                    child: CircleAvatar(
                      backgroundImage: AssetImage(
                        'assets/avatars/${post['author']['avatar']}.png',
                      ),
                    ),
                  ),
                  SizedBox(width: 12),
                  Expanded(
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        Text(
                          post['author']['username'],
                          style: TextStyle(
                            fontWeight: FontWeight.bold,
                            color: AppColors.textPrimary,
                          ),
                        ),
                        Text(
                          timeago.format(DateTime.parse(post['created_at'])),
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
            ),

            // Post Content
            Padding(
              padding: EdgeInsets.symmetric(horizontal: 16),
              child: Text(
                post['content'].split(' ').take(15).join(' '),
                style: TextStyle(
                  fontSize: 16,
                  color: AppColors.textPrimary,
                ),
              ),
            ),

            // Post Image
            if (post['image_url'] != null && post['image_url'].isNotEmpty)
              Padding(
                padding: EdgeInsets.all(16),
                child: ClipRRect(
                  borderRadius: BorderRadius.circular(12),
                  child: Image.network(
                    '${ApiService.baseUrlMobile}/${post['image_url']}',
                    width: double.infinity,
                    height: 200,
                    fit: BoxFit.cover,
                    errorBuilder: (context, error, stackTrace) {
                      return Container(
                        width: double.infinity,
                        height: 200,
                        color: AppColors.textSecondary.withOpacity(0.1),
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
            if (post['hashtags'] != null &&
                (post['hashtags'] as List).isNotEmpty)
              Padding(
                padding: EdgeInsets.all(16),
                child: Wrap(
                  spacing: 8,
                  children: (post['hashtags'] as List).map((tag) {
                    return Container(
                      padding: EdgeInsets.symmetric(
                        horizontal: 12,
                        vertical: 4,
                      ),
                      decoration: BoxDecoration(
                        color: AppColors.primary.withOpacity(0.1),
                        borderRadius: BorderRadius.circular(16),
                      ),
                      child: Text(
                        '$tag',
                        style: TextStyle(
                          color: AppColors.primary,
                          fontSize: 12,
                        ),
                      ),
                    );
                  }).toList(),
                ),
              ),

            // Post Stats
            Padding(
              padding: EdgeInsets.all(16),
              child: Row(
                mainAxisAlignment: MainAxisAlignment.spaceBetween,
                children: [
                  Row(
                    children: [
                      Icon(Icons.arrow_upward,
                          color: AppColors.textSecondary, size: 20),
                      SizedBox(width: 4),
                      Text(
                        post['stats']['upvotes'].toString(),
                        style: TextStyle(color: AppColors.textSecondary),
                      ),
                      SizedBox(width: 16),
                      Icon(Icons.arrow_downward,
                          color: AppColors.textSecondary, size: 20),
                      SizedBox(width: 4),
                      Text(
                        post['stats']['downvotes'].toString(),
                        style: TextStyle(color: AppColors.textSecondary),
                      ),
                    ],
                  ),
                  Row(
                    children: [
                      Icon(Icons.comment_outlined,
                          color: AppColors.textSecondary, size: 20),
                      SizedBox(width: 4),
                      Text(
                        post['stats']['comments'].toString(),
                        style: TextStyle(color: AppColors.textSecondary),
                      ),
                    ],
                  ),
                ],
              ),
            ),
          ],
        ),
      ),
    );
  }
}
