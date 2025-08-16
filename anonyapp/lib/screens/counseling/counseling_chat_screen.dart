import 'dart:async';
import 'dart:io';
import 'package:anonyapp/screens/user/user_profile_screen.dart';
import 'package:anonyapp/services/api_service.dart';
import 'package:anonyapp/widgets/drawer.dart';
import 'package:anonyapp/widgets/header.dart';
import 'package:flutter/material.dart';
import 'package:flutter/rendering.dart';
import 'package:flutter/services.dart';

import 'package:shared_preferences/shared_preferences.dart';
import 'package:intl/intl.dart';
import '../../models/counseling_message.dart';
import '../../models/counseling_session.dart';
import '../../services/counseling_service.dart';
import '../../theme/colors.dart';

import '../../widgets/audio_player_widget.dart';

class CounselingChatScreen extends StatefulWidget {
  final CounselingSession session;

  const CounselingChatScreen({Key? key, required this.session})
    : super(key: key);

  @override
  _CounselingChatScreenState createState() => _CounselingChatScreenState();
}

class _CounselingChatScreenState extends State<CounselingChatScreen>
    with WidgetsBindingObserver {
  final CounselingService _counselingService = CounselingService();
  final TextEditingController _messageController = TextEditingController();
  final ScrollController _scrollController = ScrollController();
  final FocusNode _messageFocusNode = FocusNode();
  final GlobalKey<AnimatedListState> _listKey = GlobalKey<AnimatedListState>();
  List<CounselingMessage> _messages = [];
  bool _isLoading = true;
  bool _isModerator = false;
  int _userId = 0;
  bool _isSendingMessage = false;
  Timer? _messageUpdateTimer;
  bool _shouldAutoScroll = true;
  bool _showNewMessagesButton = false;
  double _keyboardHeight = 0;
  bool _isKeyboardVisible = false;
  int _lastMessageCount = 0;

  @override
  void initState() {
    super.initState();
    WidgetsBinding.instance.addObserver(this);
    _loadUserData();
    _loadMessages();
    _startMessageUpdates();
    _scrollController.addListener(_scrollListener);
    _messageFocusNode.addListener(_onFocusChange);
  }

  @override
  void dispose() {
    WidgetsBinding.instance.removeObserver(this);
    _messageController.dispose();
    _scrollController.removeListener(_scrollListener);
    _scrollController.dispose();
    _messageFocusNode.removeListener(_onFocusChange);
    _messageFocusNode.dispose();
    _messageUpdateTimer?.cancel();
    super.dispose();
  }

  @override
  void didChangeMetrics() {
    super.didChangeMetrics();
    final bottomInset = WidgetsBinding.instance.window.viewInsets.bottom;
    final newKeyboardHeight =
        bottomInset / WidgetsBinding.instance.window.devicePixelRatio;

    if (_keyboardHeight != newKeyboardHeight) {
      setState(() {
        _keyboardHeight = newKeyboardHeight;
        _isKeyboardVisible = newKeyboardHeight > 0;
      });

      // Auto-scroll when keyboard appears
      if (_isKeyboardVisible && _shouldAutoScroll) {
        WidgetsBinding.instance.addPostFrameCallback((_) {
          _scrollToBottom(animated: true);
        });
      }
    }
  }

  String _formatMessageTime(String dateTimeStr) {
    final dateTime = DateTime.parse(dateTimeStr);
    final now = DateTime.now();
    final today = DateTime(now.year, now.month, now.day);
    final yesterday = today.subtract(Duration(days: 1));
    final messageDate = DateTime(dateTime.year, dateTime.month, dateTime.day);

    if (messageDate == today) {
      return DateFormat('h:mm a').format(dateTime);
    } else if (messageDate == yesterday) {
      return 'Yesterday ${DateFormat('h:mm a').format(dateTime)}';
    } else if (now.difference(messageDate).inDays < 7) {
      return DateFormat('EEEE h:mm a').format(dateTime);
    } else {
      return DateFormat('MMM d, h:mm a').format(dateTime);
    }
  }

  bool _shouldShowTime(int index) {
    if (index == 0) return true;

    final currentMessage = _messages[index];
    final previousMessage = _messages[index - 1];

    if (currentMessage.senderId != previousMessage.senderId) return true;

    final currentTime = DateTime.parse(currentMessage.sentAt);
    final previousTime = DateTime.parse(previousMessage.sentAt);
    return currentTime.difference(previousTime).inMinutes > 5;
  }

  void _onFocusChange() {
    if (_messageFocusNode.hasFocus && _shouldAutoScroll) {
      // Delay to allow keyboard animation to complete
      Future.delayed(Duration(milliseconds: 300), () {
        if (mounted) {
          _scrollToBottom(animated: true);
        }
      });
    }
  }

  void _scrollListener() {
    if (!_scrollController.hasClients) return;

    final isAtBottom =
        _scrollController.position.pixels >=
        _scrollController.position.maxScrollExtent - 100;

    if (_scrollController.position.userScrollDirection ==
        ScrollDirection.reverse) {
      if (_shouldAutoScroll && !isAtBottom) {
        setState(() {
          _shouldAutoScroll = false;
        });
      }
    }

    if (isAtBottom && !_shouldAutoScroll) {
      setState(() {
        _shouldAutoScroll = true;
        _showNewMessagesButton = false;
      });
    }
  }

  void _startMessageUpdates() {
    _messageUpdateTimer = Timer.periodic(Duration(seconds: 3), (timer) {
      if (mounted && widget.session.status == 'active') {
        _loadMessages();
      }
    });
  }

  Future<void> _loadUserData() async {
    try {
      final prefs = await SharedPreferences.getInstance();
      setState(() {
        _userId = prefs.getInt('user_id') ?? 0;
        _isModerator = prefs.getBool('is_moderator') ?? false;
      });
    } catch (e) {
      _showError(e.toString());
    }
  }

  Future<void> _loadMessages() async {
    if (!mounted) return;

    try {
      final messages = await _counselingService.getSessionMessages(
        widget.session.sessionId,
      );

      if (mounted) {
        final hasNewMessages = messages.length > _messages.length;
        final isFirstLoad = _messages.isEmpty && messages.isNotEmpty;

        setState(() {
          _lastMessageCount = _messages.length;
          _messages = messages;
          _isLoading = false;
        });

        if (isFirstLoad) {
          WidgetsBinding.instance.addPostFrameCallback((_) {
            _scrollToBottom(animated: false);
          });
        } else if (hasNewMessages) {
          if (_shouldAutoScroll) {
            WidgetsBinding.instance.addPostFrameCallback((_) {
              _scrollToBottom(animated: true);
            });
          } else {
            setState(() {
              _showNewMessagesButton = true;
            });
          }
        }
      }
    } catch (e) {
      if (mounted) {
        _showError(e.toString());
        setState(() => _isLoading = false);
      }
    }
  }

  void _scrollToBottom({bool animated = true}) {
    if (_scrollController.hasClients) {
      final maxScroll = _scrollController.position.maxScrollExtent;
      if (animated) {
        _scrollController.animateTo(
          maxScroll,
          duration: Duration(milliseconds: 300),
          curve: Curves.easeOutCubic,
        );
      } else {
        _scrollController.jumpTo(maxScroll);
      }
    }
  }

  void _showError(String message) {
    if (!mounted) return;

    ScaffoldMessenger.of(context).showSnackBar(
      SnackBar(
        content: Text(message),
        backgroundColor: AppColors.error,
        behavior: SnackBarBehavior.floating,
        margin: EdgeInsets.all(16),
        shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(8)),
      ),
    );
  }

  Future<void> _sendMessage() async {
    final text = _messageController.text.trim();
    if (text.isEmpty || _isSendingMessage) return;

    // Provide haptic feedback
    HapticFeedback.lightImpact();

    // Clear input immediately for better UX
    _messageController.clear();

    try {
      setState(() => _isSendingMessage = true);

      final message = await _counselingService.sendMessage(
        widget.session.sessionId,
        _userId,
        text,
      );

      if (mounted) {
        setState(() {
          _messages.add(message);
          _shouldAutoScroll = true;
          _showNewMessagesButton = false;
        });

        // Scroll to bottom after sending
        WidgetsBinding.instance.addPostFrameCallback((_) {
          _scrollToBottom(animated: true);
        });
      }
    } catch (e) {
      // Restore message text if sending failed
      _messageController.text = text;
      _showError(e.toString());
    } finally {
      if (mounted) {
        setState(() => _isSendingMessage = false);
      }
    }
  }

  Future<void> _closeSession() async {
    if (!mounted) return;

    try {
      await _counselingService.closeSession(widget.session.sessionId);
      if (mounted) {
        Navigator.pop(context);
      }
    } catch (e) {
      _showError(e.toString());
    }
  }

  Widget _buildMessageBubble(CounselingMessage message, int index) {
    final isMe = message.senderId == _userId;
    final showTime = _shouldShowTime(index);
    final showAvatar =
        !isMe &&
        (index == 0 || _messages[index - 1].senderId != message.senderId);

    return Column(
      crossAxisAlignment: isMe
          ? CrossAxisAlignment.end
          : CrossAxisAlignment.start,
      children: [
        if (showTime)
          Padding(
            padding: EdgeInsets.symmetric(vertical: 8),
            child: Center(
              child: Container(
                padding: EdgeInsets.symmetric(horizontal: 12, vertical: 4),
                decoration: BoxDecoration(
                  color: AppColors.backgroundLight,
                  borderRadius: BorderRadius.circular(16),
                ),
                child: Text(
                  _formatMessageTime(message.sentAt),
                  style: TextStyle(
                    fontSize: 12,
                    color: AppColors.textSecondary,
                    fontWeight: FontWeight.w500,
                  ),
                ),
              ),
            ),
          ),
        Padding(
          padding: EdgeInsets.only(
            bottom: 4,
            left: isMe ? 80 : 0,
            right: isMe ? 0 : 80,
          ),
          child: Row(
            mainAxisAlignment: isMe
                ? MainAxisAlignment.end
                : MainAxisAlignment.start,
            crossAxisAlignment: CrossAxisAlignment.end,
            children: [
              if (!isMe && showAvatar) ...[
                CircleAvatar(
                  radius: 16,
                  backgroundColor: AppColors.primary,
                  child: Text(
                    message.senderUsername.substring(0, 1).toUpperCase(),
                    style: TextStyle(
                      color: Colors.white,
                      fontSize: 12,
                      fontWeight: FontWeight.bold,
                    ),
                  ),
                ),
                SizedBox(width: 8),
              ] else if (!isMe) ...[
                SizedBox(width: 40),
              ],
              Flexible(
                child: Container(
                  constraints: BoxConstraints(minWidth: 80),
                  padding: EdgeInsets.symmetric(horizontal: 16, vertical: 12),
                  decoration: BoxDecoration(
                    gradient: isMe
                        ? LinearGradient(
                            colors: [
                              AppColors.primary,
                              AppColors.primary.withOpacity(0.8),
                            ],
                            begin: Alignment.topLeft,
                            end: Alignment.bottomRight,
                          )
                        : null,
                    color: isMe ? null : AppColors.cardBackground,
                    borderRadius: BorderRadius.only(
                      topLeft: Radius.circular(20),
                      topRight: Radius.circular(20),
                      bottomLeft: Radius.circular(isMe ? 20 : 6),
                      bottomRight: Radius.circular(isMe ? 6 : 20),
                    ),
                    boxShadow: [
                      BoxShadow(
                        color: Colors.black.withOpacity(0.1),
                        blurRadius: 4,
                        offset: Offset(0, 2),
                      ),
                    ],
                  ),
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      if (message.imageUrl != null &&
                          message.imageUrl!.isNotEmpty)
                        Padding(
                          padding: EdgeInsets.only(
                            bottom: message.messageText.isNotEmpty ? 8 : 0,
                          ),
                          child: ClipRRect(
                            borderRadius: BorderRadius.circular(12),
                            child: Image.network(
                              _buildMediaUrl(message.imageUrl!),
                              width: 200,
                              height: 150,
                              fit: BoxFit.cover,
                              errorBuilder: (context, error, stackTrace) {
                                return Container(
                                  width: 200,
                                  height: 150,
                                  color: AppColors.textSecondary.withOpacity(
                                    0.1,
                                  ),
                                  child: Icon(
                                    Icons.image_not_supported,
                                    color: AppColors.textSecondary,
                                    size: 40,
                                  ),
                                );
                              },
                            ),
                          ),
                        ),
                      if (message.audioUrl != null &&
                          message.audioUrl!.isNotEmpty)
                        Padding(
                          padding: EdgeInsets.only(
                            bottom: message.messageText.isNotEmpty ? 8 : 0,
                          ),
                          child: ClipRRect(
                            borderRadius: BorderRadius.circular(12),
                            child: Container(
                              padding: EdgeInsets.symmetric(
                                horizontal: 12,
                                vertical: 8,
                              ),
                              decoration: BoxDecoration(
                                color: AppColors.backgroundLight,
                                borderRadius: BorderRadius.circular(12),
                              ),
                              child: Row(
                                children: [
                                  Icon(
                                    Icons.volume_up,
                                    color: AppColors.primary,
                                    size: 20,
                                  ),
                                  SizedBox(width: 8),
                                  Expanded(
                                    child: AudioPlayerWidget(
                                      audioUrl: _buildMediaUrl(
                                        message.audioUrl!,
                                      ),
                                    ),
                                  ),
                                ],
                              ),
                            ),
                          ),
                        ),
                      if (message.messageText.isNotEmpty)
                        Text(
                          message.messageText,
                          style: TextStyle(
                            color: isMe ? Colors.white : AppColors.textPrimary,
                            fontSize: 15,
                            height: 1.3,
                          ),
                        ),
                    ],
                  ),
                ),
              ),
            ],
          ),
        ),
      ],
    );
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: AppColors.backgroundDark,
      appBar: CustomAppBar(title: 'Counseling Chat'),
      drawer: CustomDrawer(),
      resizeToAvoidBottomInset: true,
      body: Container(
        decoration: BoxDecoration(
          gradient: LinearGradient(
            begin: Alignment.topCenter,
            end: Alignment.bottomCenter,
            colors: [AppColors.backgroundLight, AppColors.backgroundDark],
          ),
        ),
        child: Column(
          children: [
            // Session Info Header
            Container(
              padding: EdgeInsets.all(16),
              decoration: BoxDecoration(
                color: AppColors.cardBackground,
                border: Border(
                  bottom: BorderSide(color: AppColors.divider, width: 0.5),
                ),
              ),
              child: Row(
                mainAxisAlignment: MainAxisAlignment.spaceBetween,
                children: [
                  Expanded(
                    child: GestureDetector(
                      onTap: () {
                        Navigator.push(
                          context,
                          MaterialPageRoute(
                            builder: (context) => UserProfileScreen(
                              userId: _isModerator
                                  ? widget.session.userId
                                  : widget.session.moderatorId ?? 0,
                            ),
                          ),
                        );
                      },
                      child: Row(
                        children: [
                          CircleAvatar(
                            radius: 20,
                            backgroundColor: AppColors.primary,
                            child: Text(
                              (_isModerator
                                      ? widget.session.userUsername
                                      : widget.session.moderatorUsername ??
                                            "N/A")
                                  .substring(0, 1)
                                  .toUpperCase(),
                              style: TextStyle(
                                color: Colors.white,
                                fontWeight: FontWeight.bold,
                                fontSize: 16,
                              ),
                            ),
                          ),
                          SizedBox(width: 12),
                          Expanded(
                            child: Column(
                              crossAxisAlignment: CrossAxisAlignment.start,
                              children: [
                                Text(
                                  _isModerator
                                      ? widget.session.userUsername
                                      : widget.session.moderatorUsername ??
                                            "Not assigned",
                                  style: TextStyle(
                                    fontWeight: FontWeight.bold,
                                    color: AppColors.textPrimary,
                                    fontSize: 16,
                                  ),
                                ),
                                SizedBox(height: 4),
                                Container(
                                  padding: EdgeInsets.symmetric(
                                    horizontal: 8,
                                    vertical: 4,
                                  ),
                                  decoration: BoxDecoration(
                                    color: _getStatusColor(
                                      widget.session.status,
                                    ).withOpacity(0.15),
                                    borderRadius: BorderRadius.circular(12),
                                  ),
                                  child: Text(
                                    widget.session.status.toUpperCase(),
                                    style: TextStyle(
                                      color: _getStatusColor(
                                        widget.session.status,
                                      ),
                                      fontSize: 11,
                                      fontWeight: FontWeight.w700,
                                      letterSpacing: 0.5,
                                    ),
                                  ),
                                ),
                              ],
                            ),
                          ),
                        ],
                      ),
                    ),
                  ),
                  Column(
                    crossAxisAlignment: CrossAxisAlignment.end,
                    children: [
                      Text(
                        '${_messages.length} messages',
                        style: TextStyle(
                          color: AppColors.textSecondary,
                          fontSize: 12,
                          fontWeight: FontWeight.w500,
                        ),
                      ),
                      if (widget.session.status == 'active')
                        Container(
                          margin: EdgeInsets.only(top: 4),
                          width: 8,
                          height: 8,
                          decoration: BoxDecoration(
                            color: Colors.green,
                            shape: BoxShape.circle,
                          ),
                        ),
                    ],
                  ),
                ],
              ),
            ),
            // Messages Area
            Expanded(
              child: _isLoading
                  ? Center(
                      child: CircularProgressIndicator(
                        valueColor: AlwaysStoppedAnimation<Color>(
                          AppColors.primary,
                        ),
                      ),
                    )
                  : Stack(
                      children: [
                        RefreshIndicator(
                          onRefresh: _loadMessages,
                          child: ListView.builder(
                            controller: _scrollController,
                            padding: EdgeInsets.only(
                              left: 16,
                              right: 16,
                              top: 16,
                              bottom: 16,
                            ),
                            physics: AlwaysScrollableScrollPhysics(),
                            itemCount: _messages.length,
                            itemBuilder: (context, index) {
                              return _buildMessageBubble(
                                _messages[index],
                                index,
                              );
                            },
                          ),
                        ),
                        if (_showNewMessagesButton)
                          Positioned(
                            bottom: 16,
                            left: 16,
                            right: 16,
                            child: Center(
                              child: Container(
                                child: ElevatedButton.icon(
                                  onPressed: () {
                                    setState(() {
                                      _shouldAutoScroll = true;
                                      _showNewMessagesButton = false;
                                    });
                                    _scrollToBottom();
                                  },
                                  icon: Icon(
                                    Icons.keyboard_arrow_down_rounded,
                                    size: 20,
                                  ),
                                  label: Text('New Messages'),
                                  style: ElevatedButton.styleFrom(
                                    backgroundColor: AppColors.primary,
                                    foregroundColor: Colors.white,
                                    padding: EdgeInsets.symmetric(
                                      horizontal: 24,
                                      vertical: 12,
                                    ),
                                    shape: RoundedRectangleBorder(
                                      borderRadius: BorderRadius.circular(24),
                                    ),
                                  ),
                                ),
                              ),
                            ),
                          ),
                      ],
                    ),
            ),
            // Message Input
            Container(
              padding: EdgeInsets.all(16),
              decoration: BoxDecoration(
                color: AppColors.cardBackground,
                border: Border(
                  top: BorderSide(color: AppColors.divider, width: 0.5),
                ),
              ),
              child: Row(
                children: [
                  Expanded(
                    child: TextField(
                      controller: _messageController,
                      focusNode: _messageFocusNode,
                      enabled: !_isSendingMessage,
                      style: TextStyle(
                        color: AppColors.textPrimary,
                        fontSize: 16,
                      ),
                      decoration: InputDecoration(
                        hintText: 'Type your message...',
                        hintStyle: TextStyle(
                          color: AppColors.textSecondary,
                          fontSize: 16,
                        ),
                        border: OutlineInputBorder(
                          borderRadius: BorderRadius.circular(24),
                          borderSide: BorderSide.none,
                        ),
                        filled: true,
                        fillColor: AppColors.backgroundLight,
                        contentPadding: EdgeInsets.symmetric(
                          horizontal: 16,
                          vertical: 12,
                        ),
                      ),
                      maxLines: 1,
                      textCapitalization: TextCapitalization.sentences,
                      textInputAction: TextInputAction.send,
                      onSubmitted: (_) => _sendMessage(),
                    ),
                  ),
                  SizedBox(width: 8),
                  Container(
                    decoration: BoxDecoration(
                      color: AppColors.primary,
                      shape: BoxShape.circle,
                    ),
                    child: IconButton(
                      icon: _isSendingMessage
                          ? SizedBox(
                              width: 20,
                              height: 20,
                              child: CircularProgressIndicator(
                                strokeWidth: 2,
                                valueColor: AlwaysStoppedAnimation<Color>(
                                  Colors.white,
                                ),
                              ),
                            )
                          : Icon(Icons.send, color: Colors.white),
                      onPressed: _isSendingMessage ? null : _sendMessage,
                    ),
                  ),
                ],
              ),
            ),
          ],
        ),
      ),
    );
  }

  String _buildMediaUrl(String relativePath) {
    // Remove any leading slashes or 'uploads/' prefix if it exists
    String cleanPath = relativePath.replaceAll(RegExp(r'^/+'), '');
    if (cleanPath.startsWith('uploads/')) {
      cleanPath = cleanPath.substring(8); // Remove 'uploads/' prefix
    }

    // Construct the full URL using the file serving script
    return '${ApiService.baseUrlWeb}/uploads/index.php?file=$cleanPath';
  }

  Color _getStatusColor(String status) {
    switch (status) {
      case 'pending':
        return Colors.orange;
      case 'active':
        return Colors.green;
      case 'closed':
        return Colors.grey;
      default:
        return Colors.blue;
    }
  }
}
