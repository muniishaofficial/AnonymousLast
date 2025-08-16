import 'package:anonyapp/screens/about/about_screen.dart';
import 'package:anonyapp/screens/counseling/counseling_sessions_screen.dart';
import 'package:anonyapp/screens/home/dashScreen.dart';
import 'package:anonyapp/screens/moderator/moderator_profile_screen.dart';
import 'package:anonyapp/screens/moderator/moderator_schedule_screen.dart';
import 'package:anonyapp/screens/moderator/moderator_payments_screen.dart';
import 'package:anonyapp/screens/moderator/moderator_requests_screen.dart';
import 'package:anonyapp/screens/user/user_payments_screen.dart';
import 'package:anonyapp/screens/user/user_requests_screen.dart';
import 'package:anonyapp/screens/notifications_screen.dart';
import 'package:anonyapp/screens/profile/profile_screen.dart';
import 'package:anonyapp/screens/welcomeScreen.dart';
import 'package:flutter/material.dart';
import 'package:shared_preferences/shared_preferences.dart';
import 'package:flutter_svg/flutter_svg.dart';
import '../theme/colors.dart';

class CustomDrawer extends StatefulWidget {
  const CustomDrawer({Key? key}) : super(key: key);

  @override
  State<CustomDrawer> createState() => _CustomDrawerState();
}

class _CustomDrawerState extends State<CustomDrawer> {
  String _username = 'N/A';
  int _avatar = 1;
  int _trustScore = 0;
  bool _isModerator = false;

  @override
  void initState() {
    super.initState();
    _loadUserData();
  }

  Future<void> _loadUserData() async {
    final prefs = await SharedPreferences.getInstance();
    setState(() {
      _username = prefs.getString('username') ?? 'N/A';
      _avatar = prefs.getInt('avatar') ?? 1;
      _trustScore = prefs.getInt('trust_score') ?? 0;
      _isModerator = prefs.getBool('is_moderator') ?? false;
    });
  }

  Future<void> _handleLogout(BuildContext context) async {
    final shouldLogout = await showDialog<bool>(
      context: context,
      builder: (context) => AlertDialog(
        title: Text('Logout'),
        content: Text('Are you sure you want to logout?'),
        actions: [
          TextButton(
            onPressed: () => Navigator.pop(context, false),
            child: Text('Cancel'),
          ),
          TextButton(
            onPressed: () => Navigator.pop(context, true),
            child: Text('Logout'),
          ),
        ],
      ),
    );

    if (shouldLogout == true) {
      final prefs = await SharedPreferences.getInstance();
      await prefs.clear();

      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(
          content: Text('Successfully logged out'),
          backgroundColor: AppColors.success,
        ),
      );

      Navigator.pushAndRemoveUntil(
        context,
        MaterialPageRoute(builder: (context) => WelcomeScreen()),
        (route) => false,
      );
    }
  }

  Widget _buildDrawerItem({
    required IconData icon,
    required String title,
    required VoidCallback onTap,
    bool isLogout = false,
    bool hasNotification = false,
  }) {
    return ListTile(
      leading: Icon(
        icon,
        color: isLogout ? AppColors.error : AppColors.textSecondary,
        size: 22,
      ),
      title: Text(
        title,
        style: TextStyle(
          color: isLogout ? AppColors.error : AppColors.textSecondary,
          fontWeight: FontWeight.w500,
          fontSize: 14,
        ),
      ),
      trailing: hasNotification
          ? Container(
              width: 24,
              height: 24,
              decoration: BoxDecoration(
                color: AppColors.accent,
                shape: BoxShape.circle,
              ),
              child: Center(
                child: Text(
                  '12',
                  style: TextStyle(
                    color: Colors.white,
                    fontSize: 10,
                    fontWeight: FontWeight.bold,
                  ),
                ),
              ),
            )
          : null,
      onTap: onTap,
      contentPadding: EdgeInsets.symmetric(horizontal: 24),
    );
  }

  @override
  Widget build(BuildContext context) {
    return Drawer(
      elevation: 0,
      backgroundColor: AppColors.backgroundLight,
      child: Column(
        children: [
          // App Header
          Container(
            padding: EdgeInsets.only(left: 16, right: 16, top: 48, bottom: 16),
            color: AppColors.backgroundLight,
            child: Row(
              children: [
                CircleAvatar(
                  backgroundColor: AppColors.primary.withOpacity(0.1),
                  radius: 20,
                  backgroundImage: AssetImage('assets/avatars/$_avatar.png'),
                ),
                SizedBox(width: 12),
                Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Text(
                      _username,
                      style: TextStyle(
                        color: Colors.white,
                        fontWeight: FontWeight.bold,
                        fontSize: 16,
                      ),
                    ),
                    SizedBox(height: 2),
                    Row(
                      children: [
                        Text(
                          'Trust Score:',
                          style: TextStyle(
                            color: AppColors.textSecondary,
                            fontSize: 12,
                          ),
                        ),
                        SizedBox(width: 4),
                        Container(
                          padding: EdgeInsets.symmetric(
                            horizontal: 6,
                            vertical: 2,
                          ),
                          decoration: BoxDecoration(
                            color: AppColors.primary.withOpacity(0.2),
                            borderRadius: BorderRadius.circular(10),
                          ),
                          child: Text(
                            '$_trustScore',
                            style: TextStyle(
                              color: AppColors.primary,
                              fontSize: 10,
                              fontWeight: FontWeight.w500,
                            ),
                          ),
                        ),
                      ],
                    ),
                  ],
                ),
              ],
            ),
          ),

          Divider(
            height: 1,
            thickness: 1,
            color: AppColors.backgroundDark.withOpacity(0.6),
          ),

          // Menu Items
          Expanded(
            child: ListView(
              padding: EdgeInsets.symmetric(vertical: 8),
              children: [
                _buildDrawerItem(
                  icon: Icons.home_rounded,
                  title: 'Home',
                  onTap: () => Navigator.push(
                    context,
                    MaterialPageRoute(builder: (context) => DashScreen()),
                  ),
                ),
                _buildDrawerItem(
                  icon: Icons.person_outline_rounded,
                  title: 'Counseling',
                  onTap: () => Navigator.push(
                    context,
                    MaterialPageRoute(
                      builder: (context) => CounselingSessionsScreen(),
                    ),
                  ),
                ),
                if (_isModerator) ...[
                  _buildDrawerItem(
                    icon: Icons.person_outline_rounded,
                    title: 'Moderator Profile',
                    onTap: () => Navigator.push(
                      context,
                      MaterialPageRoute(
                        builder: (context) => ModeratorProfileScreen(),
                      ),
                    ),
                  ),
                  _buildDrawerItem(
                    icon: Icons.calendar_today_rounded,
                    title: 'Schedule',
                    onTap: () => Navigator.push(
                      context,
                      MaterialPageRoute(
                        builder: (context) => ModeratorScheduleScreen(),
                      ),
                    ),
                  ),
                  _buildDrawerItem(
                    icon: Icons.payment_rounded,
                    title: 'Payment History',
                    onTap: () => Navigator.push(
                      context,
                      MaterialPageRoute(
                        builder: (context) => ModeratorPaymentsScreen(),
                      ),
                    ),
                  ),
                  _buildDrawerItem(
                    icon: Icons.list_alt_rounded,
                    title: 'Requests',
                    onTap: () => Navigator.push(
                      context,
                      MaterialPageRoute(
                        builder: (context) => ModeratorRequestsScreen(),
                      ),
                    ),
                  ),
                ] else ...[
                  _buildDrawerItem(
                    icon: Icons.payment_rounded,
                    title: 'Payment History',
                    onTap: () => Navigator.push(
                      context,
                      MaterialPageRoute(
                        builder: (context) => UserPaymentsScreen(),
                      ),
                    ),
                  ),
                  _buildDrawerItem(
                    icon: Icons.list_alt_rounded,
                    title: 'Requests',
                    onTap: () => Navigator.push(
                      context,
                      MaterialPageRoute(
                        builder: (context) => UserRequestsScreen(),
                      ),
                    ),
                  ),
                ],
                _buildDrawerItem(
                  icon: Icons.notifications_rounded,
                  title: 'Notifications',
                  onTap: () => Navigator.push(
                    context,
                    MaterialPageRoute(builder: (context) => NotificationsScreen()),
                  ),
                ),
                _buildDrawerItem(
                  icon: Icons.person_outline_rounded,
                  title: 'Profile',
                  onTap: () => Navigator.push(
                    context,
                    MaterialPageRoute(builder: (context) => ProfileScreen()),
                  ),
                ),
                _buildDrawerItem(
                  icon: Icons.info_outlined,
                  title: 'About Us',
                  onTap: () => Navigator.push(
                    context,
                    MaterialPageRoute(builder: (context) => AboutScreen()),
                  ),
                ),
                _buildDrawerItem(
                  icon: Icons.logout_rounded,
                  title: 'Logout',
                  isLogout: true,
                  onTap: () => _handleLogout(context),
                ),
              ],
            ),
          ),

          // Upgrade Account Panel
          Container(
            margin: EdgeInsets.symmetric(horizontal: 16, vertical: 8),
            padding: EdgeInsets.all(16),
            decoration: BoxDecoration(
              color: AppColors.cardBackground,
              borderRadius: BorderRadius.circular(12),
            ),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(
                  'You can upgrade to moderator',
                  style: TextStyle(
                    color: Colors.white,
                    fontWeight: FontWeight.w600,
                    fontSize: 14,
                  ),
                ),
                SizedBox(height: 4),
                Text(
                  'just engage with the community',
                  style: TextStyle(
                    color: AppColors.textSecondary,
                    fontSize: 12,
                  ),
                ),
                SizedBox(height: 6),
                Row(
                  children: [
                    Text(
                      'and get their trust',
                      style: TextStyle(
                        color: AppColors.textSecondary,
                        fontSize: 12,
                        fontWeight: FontWeight.w500,
                      ),
                    ),
                  ],
                ),
                SizedBox(height: 12),
                Center(
                  child: SizedBox(
                    height: 120,
                    child: SvgPicture.asset(
                      'assets/drawer.svg',
                      fit: BoxFit.contain,
                    ),
                  ),
                ),
              ],
            ),
          ),
        ],
      ),
    );
  }
}
