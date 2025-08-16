import 'package:flutter/material.dart';
import 'package:shared_preferences/shared_preferences.dart';
import '../services/notification_service.dart';
import '../theme/colors.dart';
import '../widgets/drawer.dart';
import '../widgets/header.dart';

class NotificationsScreen extends StatefulWidget {
  @override
  _NotificationsScreenState createState() => _NotificationsScreenState();
}

class _NotificationsScreenState extends State<NotificationsScreen> {
  final NotificationService _notificationService = NotificationService();

  bool _isLoading = true;
  int _userId = 0;
  List<Map<String, dynamic>> _notifications = [];
  int _unreadCount = 0;

  @override
  void initState() {
    super.initState();
    _loadUserData();
  }

  Future<void> _loadUserData() async {
    try {
      final prefs = await SharedPreferences.getInstance();
      _userId = prefs.getInt('user_id') ?? 0;
      await _loadNotifications();
    } catch (e) {
      _showError(e.toString());
    }
  }

  Future<void> _loadNotifications() async {
    try {
      setState(() => _isLoading = true);
      final data = await _notificationService.getNotifications(_userId);
      setState(() {
        _notifications = List<Map<String, dynamic>>.from(
          data['notifications'] ?? [],
        );
        _unreadCount = data['unread_count'] ?? 0;
      });
    } catch (e) {
      _showError(e.toString());
    } finally {
      setState(() => _isLoading = false);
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
        margin: EdgeInsets.all(16),
      ),
    );
  }

  Future<void> _markAsRead(int notificationId) async {
    try {
      final success = await _notificationService.markAsRead(
        userId: _userId,
        notificationId: notificationId,
      );

      if (success) {
        // Update local state
        setState(() {
          final notification = _notifications.firstWhere(
            (n) => n['notification_id'] == notificationId,
            orElse: () => {},
          );
          if (notification.isNotEmpty) {
            notification['is_read'] = true;
            _unreadCount = _unreadCount > 0 ? _unreadCount - 1 : 0;
          }
        });
      }
    } catch (e) {
      _showError('Failed to mark notification as read');
    }
  }

  Future<void> _markAllAsRead() async {
    try {
      final success = await _notificationService.markAsRead(
        userId: _userId,
        markAll: true,
      );

      if (success) {
        setState(() {
          for (var notification in _notifications) {
            notification['is_read'] = true;
          }
          _unreadCount = 0;
        });
        _showSuccess('All notifications marked as read');
      }
    } catch (e) {
      _showError('Failed to mark all notifications as read');
    }
  }

  String _formatDate(String dateString) {
    try {
      final date = DateTime.parse(dateString);
      return '${date.day}/${date.month}/${date.year} ${date.hour}:${date.minute.toString().padLeft(2, '0')}';
    } catch (e) {
      return dateString;
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: AppColors.backgroundDark,
      appBar: CustomAppBar(
        title: 'Notifications',
        actions: [
          if (_unreadCount > 0)
            IconButton(
              icon: Icon(Icons.done_all, color: AppColors.primary),
              onPressed: _markAllAsRead,
              tooltip: 'Mark all as read',
            ),
        ],
      ),
      drawer: CustomDrawer(),
      body: _isLoading
          ? Center(
              child: CircularProgressIndicator(
                valueColor: AlwaysStoppedAnimation<Color>(AppColors.primary),
              ),
            )
          : _notifications.isEmpty
          ? _buildEmptyState()
          : _buildNotificationsList(),
    );
  }

  Widget _buildEmptyState() {
    return Center(
      child: Column(
        mainAxisAlignment: MainAxisAlignment.center,
        children: [
          Icon(
            Icons.notifications_none,
            size: 64,
            color: AppColors.textSecondary,
          ),
          SizedBox(height: 16),
          Text(
            'No Notifications',
            style: TextStyle(
              color: AppColors.textPrimary,
              fontSize: 20,
              fontWeight: FontWeight.bold,
            ),
          ),
          SizedBox(height: 8),
          Text(
            'You have no notifications yet.',
            style: TextStyle(color: AppColors.textSecondary, fontSize: 16),
            textAlign: TextAlign.center,
          ),
        ],
      ),
    );
  }

  Widget _buildNotificationsList() {
    return RefreshIndicator(
      onRefresh: _loadNotifications,
      color: AppColors.primary,
      child: ListView.builder(
        padding: EdgeInsets.all(16),
        itemCount: _notifications.length,
        itemBuilder: (context, index) {
          final notification = _notifications[index];
          final isRead = notification['is_read'] == true;

          return Card(
            margin: EdgeInsets.only(bottom: 12),
            color: AppColors.cardBackground,
            shape: RoundedRectangleBorder(
              borderRadius: BorderRadius.circular(12),
              side: isRead
                  ? BorderSide.none
                  : BorderSide(
                      color: AppColors.primary.withOpacity(0.3),
                      width: 1,
                    ),
            ),
            child: InkWell(
              onTap: () => _markAsRead(notification['notification_id']),
              borderRadius: BorderRadius.circular(12),
              child: Padding(
                padding: EdgeInsets.all(16),
                child: Row(
                  children: [
                    // Notification icon
                    Container(
                      width: 40,
                      height: 40,
                      decoration: BoxDecoration(
                        color: isRead
                            ? AppColors.textSecondary.withOpacity(0.1)
                            : AppColors.primary.withOpacity(0.1),
                        shape: BoxShape.circle,
                      ),
                      child: Icon(
                        _getNotificationIcon(notification['notification_type']),
                        color: isRead
                            ? AppColors.textSecondary
                            : AppColors.primary,
                        size: 20,
                      ),
                    ),
                    SizedBox(width: 16),
                    // Notification content
                    Expanded(
                      child: Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          Text(
                            notification['message'] ?? 'No message',
                            style: TextStyle(
                              color: isRead
                                  ? AppColors.textSecondary
                                  : AppColors.textPrimary,
                              fontSize: 14,
                              fontWeight: isRead
                                  ? FontWeight.normal
                                  : FontWeight.w500,
                            ),
                          ),
                          SizedBox(height: 4),
                          Text(
                            _formatDate(notification['created_at']),
                            style: TextStyle(
                              color: AppColors.textSecondary,
                              fontSize: 12,
                            ),
                          ),
                        ],
                      ),
                    ),
                    // Unread indicator
                    if (!isRead)
                      Container(
                        width: 8,
                        height: 8,
                        decoration: BoxDecoration(
                          color: AppColors.primary,
                          shape: BoxShape.circle,
                        ),
                      ),
                  ],
                ),
              ),
            ),
          );
        },
      ),
    );
  }

  IconData _getNotificationIcon(String? type) {
    switch (type) {
      case 'payment_success':
        return Icons.payment;
      case 'payment_failed':
        return Icons.error;
      case 'new_request':
        return Icons.notification_important;
      case 'request_scheduled':
        return Icons.schedule;
      case 'request_completed':
        return Icons.check_circle;
      case 'session_created':
        return Icons.chat;
      default:
        return Icons.notifications;
    }
  }
}
