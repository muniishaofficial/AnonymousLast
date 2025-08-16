import 'package:anonyapp/screens/counseling/counseling_chat_screen.dart';
import 'package:anonyapp/screens/home/home_screen.dart';
import 'package:anonyapp/screens/about/about_screen.dart';
import 'package:anonyapp/screens/profile/profile_screen.dart';
import 'package:anonyapp/screens/search/search_screen.dart';
import 'package:anonyapp/screens/moderator/moderator_requests_screen.dart';
import 'package:anonyapp/screens/user/user_requests_screen.dart';
import 'package:anonyapp/widgets/drawer.dart';
import 'package:anonyapp/widgets/header.dart';
import 'package:flutter/cupertino.dart';
import 'package:flutter/material.dart';
import 'package:shared_preferences/shared_preferences.dart';
import 'package:anonyapp/theme/colors.dart';
import '../counseling/counseling_sessions_screen.dart';
import '../../models/counseling_session.dart';
import '../../services/counseling_service.dart';

class DashScreen extends StatefulWidget {
  const DashScreen({super.key});

  @override
  State<DashScreen> createState() => _DashScreenState();
}

class _DashScreenState extends State<DashScreen> {
  int _selectedIndex = 0;
  bool _isModerator = false;

  @override
  void initState() {
    super.initState();
    _loadUserData();
  }

  Future<void> _loadUserData() async {
    final prefs = await SharedPreferences.getInstance();
    setState(() {
      _isModerator = prefs.getBool('is_moderator') ?? false;
    });
  }

  List<Widget> get _screens {
    if (_isModerator) {
      // Moderator screens - no posts/search, only counseling and profile
      return [
        ModeratorHomeScreen(),
        CounselingSessionsScreen(),
        ModeratorRequestsScreen(),
        AboutScreen(),
        ProfileScreen(),
      ];
    } else {
      // Regular user screens
      return [
        HomeScreen(),
        SearchScreen(),
        CounselingSessionsScreen(),
        UserRequestsScreen(),
        AboutScreen(),
        ProfileScreen(),
      ];
    }
  }

  List<BottomNavigationBarItem> get _navigationItems {
    if (_isModerator) {
      // Moderator navigation items
      return [
        BottomNavigationBarItem(
          icon: Icon(Icons.dashboard),
          label: 'Dashboard',
        ),
        BottomNavigationBarItem(icon: Icon(Icons.chat), label: 'Counseling'),
        BottomNavigationBarItem(icon: Icon(Icons.list_alt), label: 'Requests'),
        BottomNavigationBarItem(icon: Icon(Icons.info), label: 'About'),
        BottomNavigationBarItem(icon: Icon(Icons.person), label: 'Profile'),
      ];
    } else {
      // Regular user navigation items
      return [
        BottomNavigationBarItem(icon: Icon(Icons.home), label: 'Home'),
        BottomNavigationBarItem(icon: Icon(Icons.search), label: 'Search'),
        BottomNavigationBarItem(icon: Icon(Icons.chat), label: 'Counseling'),
        BottomNavigationBarItem(icon: Icon(Icons.list_alt), label: 'Requests'),
        BottomNavigationBarItem(icon: Icon(Icons.info), label: 'About'),
        BottomNavigationBarItem(icon: Icon(Icons.person), label: 'Profile'),
      ];
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      body: _screens[_selectedIndex],
      bottomNavigationBar: BottomNavigationBar(
        currentIndex: _selectedIndex,
        onTap: (index) => setState(() => _selectedIndex = index),
        type: BottomNavigationBarType.fixed,
        backgroundColor: AppColors.backgroundLight,
        selectedItemColor: AppColors.primary,
        unselectedItemColor: AppColors.textSecondary,
        items: _navigationItems,
      ),
    );
  }
}

// Moderator-specific home screen
class ModeratorHomeScreen extends StatefulWidget {
  @override
  _ModeratorHomeScreenState createState() => _ModeratorHomeScreenState();
}

class _ModeratorHomeScreenState extends State<ModeratorHomeScreen> {
  final CounselingService _counselingService = CounselingService();
  int _activeSessions = 0;
  int _totalSessions = 0;
  int _trustScore = 0;
  List<CounselingSession> _allSessions = [];
  List<CounselingSession> _filteredSessions = [];
  bool _isLoading = true;
  int _userId = 0;

  // Filter variables
  String _searchQuery = '';
  String _selectedDateFilter = '';
  DateTime? _startDate;
  DateTime? _endDate;

  final List<String> _dateFilters = ['', 'today', 'this_month', 'custom'];

  @override
  void initState() {
    super.initState();
    _loadModeratorData();
  }

  Future<void> _loadModeratorData() async {
    try {
      final prefs = await SharedPreferences.getInstance();
      _userId = prefs.getInt('user_id') ?? 0;
      _trustScore = prefs.getInt('trust_score') ?? 0;

      // Load sessions
      _allSessions = await _counselingService.getModeratorSessions(_userId);
      _filteredSessions = List.from(_allSessions);

      // Calculate stats
      _activeSessions = _allSessions.where((s) => s.status == 'active').length;
      _totalSessions = _allSessions.length;

      setState(() {
        _isLoading = false;
      });
    } catch (e) {
      setState(() {
        _isLoading = false;
      });
      _showError(e.toString());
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

  void _applyFilters() {
    setState(() {
      _filteredSessions = _allSessions.where((session) {
        // Username search
        if (_searchQuery.isNotEmpty &&
            !session.userUsername.toLowerCase().contains(
              _searchQuery.toLowerCase(),
            )) {
          return false;
        }

        // Date filter
        if (_selectedDateFilter.isNotEmpty) {
          final sessionDate = DateTime.parse(session.createdAt);
          final now = DateTime.now();

          switch (_selectedDateFilter) {
            case 'today':
              if (sessionDate.year != now.year ||
                  sessionDate.month != now.month ||
                  sessionDate.day != now.day) {
                return false;
              }
              break;
            case 'this_month':
              if (sessionDate.year != now.year ||
                  sessionDate.month != now.month) {
                return false;
              }
              break;
            case 'custom':
              if (_startDate != null && sessionDate.isBefore(_startDate!)) {
                return false;
              }
              if (_endDate != null && sessionDate.isAfter(_endDate!)) {
                return false;
              }
              break;
          }
        }

        return true;
      }).toList();
    });
  }

  void _openSession(CounselingSession session) {
    Navigator.push(
      context,
      MaterialPageRoute(
        builder: (context) => CounselingChatScreen(session: session),
      ),
    );
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: AppColors.backgroundDark,
      appBar: CustomAppBar(title: 'Moderator Dashboard'),
      drawer: CustomDrawer(),
      body: Container(
        decoration: BoxDecoration(
          gradient: LinearGradient(
            begin: Alignment.topCenter,
            end: Alignment.bottomCenter,
            colors: [AppColors.backgroundLight, AppColors.backgroundDark],
          ),
        ),
        child: _isLoading
            ? Center(
                child: CircularProgressIndicator(
                  valueColor: AlwaysStoppedAnimation<Color>(AppColors.primary),
                ),
              )
            : RefreshIndicator(
                onRefresh: _loadModeratorData,
                child: SingleChildScrollView(
                  physics: AlwaysScrollableScrollPhysics(),
                  padding: EdgeInsets.all(16),
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      // Stats Cards
                      Row(
                        children: [
                          Expanded(
                            child: _buildStatCard(
                              'Active Sessions',
                              _activeSessions.toString(),
                              Icons.chat_bubble,
                              AppColors.success,
                            ),
                          ),
                          SizedBox(width: 12),
                          Expanded(
                            child: _buildStatCard(
                              'Total Sessions',
                              _totalSessions.toString(),
                              Icons.assessment,
                              AppColors.info,
                            ),
                          ),
                        ],
                      ),
                      SizedBox(height: 12),
                      Row(
                        children: [
                          Expanded(
                            child: _buildStatCard(
                              'Trust Score',
                              _trustScore.toString(),
                              Icons.star,
                              AppColors.accent,
                            ),
                          ),
                          SizedBox(width: 12),
                          Expanded(
                            child: SizedBox(),
                          ), // Empty space for alignment
                        ],
                      ),
                      SizedBox(height: 24),

                      // Filters Section
                      Text(
                        'Filters',
                        style: TextStyle(
                          fontSize: 18,
                          fontWeight: FontWeight.bold,
                          color: AppColors.textPrimary,
                        ),
                      ),
                      SizedBox(height: 16),

                      // Search Filter
                      TextField(
                        style: TextStyle(color: AppColors.textPrimary),
                        decoration: InputDecoration(
                          labelText: 'Search by username',
                          labelStyle: TextStyle(color: AppColors.textSecondary),
                          border: OutlineInputBorder(
                            borderRadius: BorderRadius.circular(12),
                            borderSide: BorderSide(color: AppColors.divider),
                          ),
                          enabledBorder: OutlineInputBorder(
                            borderRadius: BorderRadius.circular(12),
                            borderSide: BorderSide(color: AppColors.divider),
                          ),
                          focusedBorder: OutlineInputBorder(
                            borderRadius: BorderRadius.circular(12),
                            borderSide: BorderSide(color: AppColors.primary),
                          ),
                          prefixIcon: Icon(
                            Icons.search,
                            color: AppColors.textSecondary,
                          ),
                          filled: true,
                          fillColor: AppColors.cardBackground,
                        ),
                        onChanged: (value) {
                          setState(() {
                            _searchQuery = value;
                          });
                          _applyFilters();
                        },
                      ),
                      SizedBox(height: 16),

                      // Date Filter
                      Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          DropdownButtonFormField<String>(
                            value: _selectedDateFilter,
                            style: TextStyle(color: AppColors.textPrimary),
                            decoration: InputDecoration(
                              labelText: 'Date Filter',
                              labelStyle: TextStyle(
                                color: AppColors.textSecondary,
                              ),
                              border: OutlineInputBorder(
                                borderRadius: BorderRadius.circular(12),
                                borderSide: BorderSide(
                                  color: AppColors.divider,
                                ),
                              ),
                              enabledBorder: OutlineInputBorder(
                                borderRadius: BorderRadius.circular(12),
                                borderSide: BorderSide(
                                  color: AppColors.divider,
                                ),
                              ),
                              focusedBorder: OutlineInputBorder(
                                borderRadius: BorderRadius.circular(12),
                                borderSide: BorderSide(
                                  color: AppColors.primary,
                                ),
                              ),
                              filled: true,
                              fillColor: AppColors.cardBackground,
                            ),
                            dropdownColor: AppColors.cardBackground,
                            items: _dateFilters.map((filter) {
                              return DropdownMenuItem(
                                value: filter,
                                child: Text(
                                  filter.isEmpty
                                      ? 'All Time'
                                      : filter.replaceAll('_', ' '),
                                  style: TextStyle(
                                    color: AppColors.textPrimary,
                                  ),
                                ),
                              );
                            }).toList(),
                            onChanged: (value) {
                              setState(() {
                                _selectedDateFilter = value ?? '';
                              });
                              _applyFilters();
                            },
                          ),
                          if (_selectedDateFilter == 'custom') ...[
                            SizedBox(height: 12),
                            Row(
                              children: [
                                Expanded(
                                  child: TextButton.icon(
                                    onPressed: () async {
                                      final date = await showDatePicker(
                                        context: context,
                                        initialDate: DateTime.now(),
                                        firstDate: DateTime(2020),
                                        lastDate: DateTime.now(),
                                        builder: (context, child) {
                                          return Theme(
                                            data: Theme.of(context).copyWith(
                                              colorScheme: ColorScheme.dark(
                                                primary: AppColors.primary,
                                                surface:
                                                    AppColors.cardBackground,
                                              ),
                                            ),
                                            child: child!,
                                          );
                                        },
                                      );
                                      if (date != null) {
                                        setState(() {
                                          _startDate = date;
                                        });
                                        _applyFilters();
                                      }
                                    },
                                    icon: Icon(
                                      Icons.calendar_today,
                                      color: AppColors.primary,
                                    ),
                                    label: Text(
                                      'Start Date',
                                      style: TextStyle(
                                        color: AppColors.primary,
                                      ),
                                    ),
                                  ),
                                ),
                                SizedBox(width: 8),
                                Expanded(
                                  child: TextButton.icon(
                                    onPressed: () async {
                                      final date = await showDatePicker(
                                        context: context,
                                        initialDate: DateTime.now(),
                                        firstDate: DateTime(2020),
                                        lastDate: DateTime.now(),
                                        builder: (context, child) {
                                          return Theme(
                                            data: Theme.of(context).copyWith(
                                              colorScheme: ColorScheme.dark(
                                                primary: AppColors.primary,
                                                surface:
                                                    AppColors.cardBackground,
                                              ),
                                            ),
                                            child: child!,
                                          );
                                        },
                                      );
                                      if (date != null) {
                                        setState(() {
                                          _endDate = date;
                                        });
                                        _applyFilters();
                                      }
                                    },
                                    icon: Icon(
                                      Icons.calendar_today,
                                      color: AppColors.primary,
                                    ),
                                    label: Text(
                                      'End Date',
                                      style: TextStyle(
                                        color: AppColors.primary,
                                      ),
                                    ),
                                  ),
                                ),
                              ],
                            ),
                          ],
                        ],
                      ),
                      SizedBox(height: 24),

                      // Counseling Sessions Section
                      Row(
                        mainAxisAlignment: MainAxisAlignment.spaceBetween,
                        children: [
                          Expanded(
                            child: Text(
                              'Counseling Sessions (${_filteredSessions.length})',
                              style: TextStyle(
                                fontSize: 20,
                                fontWeight: FontWeight.bold,
                                color: AppColors.textPrimary,
                              ),
                            ),
                          ),
                          IconButton(
                            onPressed: _loadModeratorData,
                            icon: Icon(Icons.refresh, color: AppColors.primary),
                          ),
                        ],
                      ),
                      SizedBox(height: 16),

                      // Sessions list
                      if (_filteredSessions.isEmpty)
                        Container(
                          height: 200,
                          decoration: BoxDecoration(
                            color: AppColors.cardBackground,
                            borderRadius: BorderRadius.circular(12),
                            border: Border.all(color: AppColors.divider),
                          ),
                          child: Center(
                            child: Column(
                              mainAxisAlignment: MainAxisAlignment.center,
                              children: [
                                Icon(
                                  Icons.chat_bubble_outline,
                                  size: 48,
                                  color: AppColors.textSecondary,
                                ),
                                SizedBox(height: 16),
                                Text(
                                  'No sessions match your filters',
                                  style: TextStyle(
                                    color: AppColors.textSecondary,
                                    fontSize: 16,
                                  ),
                                ),
                              ],
                            ),
                          ),
                        )
                      else
                        ListView.builder(
                          shrinkWrap: true,
                          physics: NeverScrollableScrollPhysics(),
                          itemCount: _filteredSessions.length,
                          itemBuilder: (context, index) {
                            final session = _filteredSessions[index];
                            return Card(
                              margin: EdgeInsets.only(bottom: 12),
                              color: AppColors.cardBackground,
                              shape: RoundedRectangleBorder(
                                borderRadius: BorderRadius.circular(12),
                              ),
                              child: ListTile(
                                contentPadding: EdgeInsets.all(16),
                                leading: CircleAvatar(
                                  backgroundColor: AppColors.primary,
                                  child: Text(
                                    session.userUsername[0].toUpperCase(),
                                    style: TextStyle(
                                      color: Colors.white,
                                      fontWeight: FontWeight.bold,
                                    ),
                                  ),
                                ),
                                title: Text(
                                  session.userUsername,
                                  style: TextStyle(
                                    color: AppColors.textPrimary,
                                    fontWeight: FontWeight.bold,
                                  ),
                                ),
                                subtitle: Column(
                                  crossAxisAlignment: CrossAxisAlignment.start,
                                  children: [
                                    SizedBox(height: 4),
                                    Container(
                                      padding: EdgeInsets.symmetric(
                                        horizontal: 8,
                                        vertical: 4,
                                      ),
                                      decoration: BoxDecoration(
                                        color: _getStatusColor(
                                          session.status,
                                        ).withOpacity(0.1),
                                        borderRadius: BorderRadius.circular(8),
                                      ),
                                      child: Text(
                                        _getStatusText(session.status),
                                        style: TextStyle(
                                          color: _getStatusColor(
                                            session.status,
                                          ),
                                          fontSize: 12,
                                          fontWeight: FontWeight.w600,
                                        ),
                                      ),
                                    ),
                                    SizedBox(height: 4),
                                    Text(
                                      'Messages: ${session.messageCount}',
                                      style: TextStyle(
                                        color: AppColors.textSecondary,
                                        fontSize: 12,
                                      ),
                                    ),
                                  ],
                                ),
                                trailing: Icon(
                                  Icons.chevron_right,
                                  color: AppColors.textSecondary,
                                ),
                                onTap: () => _openSession(session),
                              ),
                            );
                          },
                        ),
                      SizedBox(
                        height: 100,
                      ), // Extra space for refresh indicator
                    ],
                  ),
                ),
              ),
      ),
    );
  }

  Widget _buildStatCard(
    String title,
    String value,
    IconData icon,
    Color color,
  ) {
    return Container(
      padding: EdgeInsets.all(16),
      decoration: BoxDecoration(
        color: AppColors.cardBackground,
        borderRadius: BorderRadius.circular(12),
        boxShadow: [
          BoxShadow(
            color: AppColors.shadow,
            spreadRadius: 1,
            blurRadius: 4,
            offset: Offset(0, 2),
          ),
        ],
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Row(
            children: [
              Icon(icon, color: color, size: 20),
              SizedBox(width: 8),
              Expanded(
                child: Text(
                  title,
                  style: TextStyle(
                    fontSize: 12,
                    color: AppColors.textSecondary,
                    fontWeight: FontWeight.w500,
                  ),
                  overflow: TextOverflow.ellipsis,
                ),
              ),
            ],
          ),
          SizedBox(height: 8),
          Text(
            value,
            style: TextStyle(
              fontSize: 20,
              fontWeight: FontWeight.bold,
              color: color,
            ),
          ),
        ],
      ),
    );
  }

  String _getStatusText(String status) {
    switch (status) {
      case 'pending':
        return 'Pending';
      case 'active':
        return 'Active';
      case 'closed':
        return 'Closed';
      default:
        return status;
    }
  }

  Color _getStatusColor(String status) {
    switch (status) {
      case 'pending':
        return AppColors.warning;
      case 'active':
        return AppColors.success;
      case 'closed':
        return AppColors.textSecondary;
      default:
        return AppColors.info;
    }
  }
}
