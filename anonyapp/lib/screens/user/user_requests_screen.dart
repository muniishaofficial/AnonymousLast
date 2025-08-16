import 'package:flutter/material.dart';
import 'package:shared_preferences/shared_preferences.dart';
import '../../services/user_service.dart';
import '../../theme/colors.dart';
import '../../widgets/drawer.dart';
import '../../widgets/header.dart';

class UserRequestsScreen extends StatefulWidget {
  @override
  _UserRequestsScreenState createState() => _UserRequestsScreenState();
}

class _UserRequestsScreenState extends State<UserRequestsScreen> {
  final UserService _userService = UserService();

  bool _isLoading = true;
  int _userId = 0;
  List<Map<String, dynamic>> _moderators = [];
  List<Map<String, dynamic>> _userRequests = [];

  @override
  void initState() {
    super.initState();
    _loadUserData();
  }

  Future<void> _loadUserData() async {
    try {
      final prefs = await SharedPreferences.getInstance();
      _userId = prefs.getInt('user_id') ?? 0;
      await Future.wait([_loadModerators(), _loadUserRequests()]);
    } catch (e) {
      _showError(e.toString());
    }
  }

  Future<void> _loadModerators() async {
    try {
      _moderators = await _userService.getAllModerators();
    } catch (e) {
      _showError(e.toString());
    }
  }

  Future<void> _loadUserRequests() async {
    try {
      _userRequests = await _userService.getUserRequests(_userId);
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

  Color _getStatusColor(String status) {
    switch (status.toLowerCase()) {
      case 'pending':
        return Colors.orange;
      case 'scheduled':
        return AppColors.primary;
      case 'completed':
        return AppColors.success;
      default:
        return AppColors.textSecondary;
    }
  }

  String _formatDate(String dateString) {
    try {
      final date = DateTime.parse(dateString);
      return '${date.day}/${date.month}/${date.year}';
    } catch (e) {
      return dateString;
    }
  }

  void _showModeratorDetails(Map<String, dynamic> moderator) {
    showModalBottomSheet(
      context: context,
      isScrollControlled: true,
      backgroundColor: Colors.transparent,
      builder: (context) => _buildModeratorDetailsSheet(moderator),
    );
  }

  Widget _buildModeratorDetailsSheet(Map<String, dynamic> moderator) {
    final hasProfile =
        moderator['education_level'] != null &&
        moderator['bio'] != null &&
        moderator['price'] != null;

    return Container(
      height: MediaQuery.of(context).size.height * 0.8,
      decoration: BoxDecoration(
        color: AppColors.cardBackground,
        borderRadius: BorderRadius.vertical(top: Radius.circular(20)),
      ),
      child: Column(
        children: [
          // Handle bar
          Container(
            margin: EdgeInsets.only(top: 12),
            width: 40,
            height: 4,
            decoration: BoxDecoration(
              color: AppColors.textSecondary,
              borderRadius: BorderRadius.circular(2),
            ),
          ),

          Expanded(
            child: SingleChildScrollView(
              padding: EdgeInsets.all(20),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  // Moderator header
                  Row(
                    children: [
                      CircleAvatar(
                        backgroundImage: AssetImage(
                          'assets/avatars/${moderator['avatar'] ?? 1}.png',
                        ),
                        radius: 30,
                      ),
                      SizedBox(width: 16),
                      Expanded(
                        child: Column(
                          crossAxisAlignment: CrossAxisAlignment.start,
                          children: [
                            Text(
                              moderator['username'] ?? 'Unknown',
                              style: TextStyle(
                                color: AppColors.textPrimary,
                                fontSize: 20,
                                fontWeight: FontWeight.bold,
                              ),
                            ),
                            Text(
                              'Trust Score: ${moderator['trust_score'] ?? 0}',
                              style: TextStyle(
                                color: AppColors.textSecondary,
                                fontSize: 14,
                              ),
                            ),
                          ],
                        ),
                      ),
                    ],
                  ),

                  SizedBox(height: 24),

                  // Profile information
                  if (hasProfile) ...[
                    _buildInfoSection(
                      'Education Level',
                      moderator['education_level'],
                    ),
                    _buildInfoSection('Bio', moderator['bio']),
                    _buildInfoSection(
                      'Session Price',
                      '\$${moderator['price']}',
                    ),
                  ] else ...[
                    Container(
                      padding: EdgeInsets.all(16),
                      decoration: BoxDecoration(
                        color: AppColors.backgroundDark,
                        borderRadius: BorderRadius.circular(12),
                      ),
                      child: Text(
                        'No profile available for this moderator',
                        style: TextStyle(
                          color: AppColors.textSecondary,
                          fontSize: 14,
                        ),
                      ),
                    ),
                  ],

                  SizedBox(height: 24),

                  // Action button
                  SizedBox(
                    width: double.infinity,
                    child: ElevatedButton(
                      onPressed: () {
                        Navigator.pop(context);
                        _showRequestForm(moderator);
                      },
                      style: ElevatedButton.styleFrom(
                        backgroundColor: AppColors.primary,
                        padding: EdgeInsets.symmetric(vertical: 16),
                        shape: RoundedRectangleBorder(
                          borderRadius: BorderRadius.circular(12),
                        ),
                      ),
                      child: Text(
                        'Request Counseling',
                        style: TextStyle(
                          color: Colors.white,
                          fontSize: 16,
                          fontWeight: FontWeight.bold,
                        ),
                      ),
                    ),
                  ),
                ],
              ),
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildInfoSection(String title, String content) {
    return Padding(
      padding: EdgeInsets.only(bottom: 16),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Text(
            title,
            style: TextStyle(
              color: AppColors.textSecondary,
              fontSize: 14,
              fontWeight: FontWeight.w500,
            ),
          ),
          SizedBox(height: 4),
          Text(
            content,
            style: TextStyle(color: AppColors.textPrimary, fontSize: 16),
          ),
        ],
      ),
    );
  }

  void _showRequestForm(Map<String, dynamic> moderator) {
    final hasProfile =
        moderator['education_level'] != null &&
        moderator['bio'] != null &&
        moderator['price'] != null;

    if (!hasProfile) {
      _showError('This moderator does not have a complete profile yet.');
      return;
    }

    showModalBottomSheet(
      context: context,
      isScrollControlled: true,
      backgroundColor: Colors.transparent,
      builder: (context) => _buildRequestFormSheet(moderator),
    );
  }

  Widget _buildRequestFormSheet(Map<String, dynamic> moderator) {
    final titleController = TextEditingController();
    final descriptionController = TextEditingController();
    final mobileController = TextEditingController();
    String selectedMeetingType = 'online';
    bool isSubmitting = false;
    String? errorMessage;

    return StatefulBuilder(
      builder: (context, setState) {
        return Container(
          height: MediaQuery.of(context).size.height * 0.9,
          decoration: BoxDecoration(
            color: AppColors.cardBackground,
            borderRadius: BorderRadius.vertical(top: Radius.circular(20)),
          ),
          child: Column(
            children: [
              // Handle bar
              Container(
                margin: EdgeInsets.only(top: 12),
                width: 40,
                height: 4,
                decoration: BoxDecoration(
                  color: AppColors.textSecondary,
                  borderRadius: BorderRadius.circular(2),
                ),
              ),

              Expanded(
                child: SingleChildScrollView(
                  padding: EdgeInsets.all(20),
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      // Error message at the top
                      if (errorMessage != null)
                        Container(
                          width: double.infinity,
                          padding: EdgeInsets.all(16),
                          margin: EdgeInsets.only(bottom: 16),
                          decoration: BoxDecoration(
                            color: AppColors.error.withOpacity(0.1),
                            borderRadius: BorderRadius.circular(12),
                            border: Border.all(
                              color: AppColors.error.withOpacity(0.3),
                            ),
                          ),
                          child: Row(
                            children: [
                              Icon(
                                Icons.error_outline,
                                color: AppColors.error,
                                size: 20,
                              ),
                              SizedBox(width: 8),
                              Expanded(
                                child: Text(
                                  errorMessage!,
                                  style: TextStyle(
                                    color: AppColors.error,
                                    fontSize: 14,
                                  ),
                                ),
                              ),
                            ],
                          ),
                        ),

                      Text(
                        'Request Counseling',
                        style: TextStyle(
                          color: AppColors.textPrimary,
                          fontSize: 24,
                          fontWeight: FontWeight.bold,
                        ),
                      ),

                      SizedBox(height: 8),

                      Text(
                        'with ${moderator['username']}',
                        style: TextStyle(
                          color: AppColors.textSecondary,
                          fontSize: 16,
                        ),
                      ),

                      SizedBox(height: 24),

                      // Price display
                      Container(
                        width: double.infinity,
                        padding: EdgeInsets.all(16),
                        decoration: BoxDecoration(
                          color: AppColors.primary.withOpacity(0.1),
                          borderRadius: BorderRadius.circular(12),
                          border: Border.all(
                            color: AppColors.primary.withOpacity(0.3),
                          ),
                        ),
                        child: Column(
                          children: [
                            Text(
                              'Session Price',
                              style: TextStyle(
                                color: AppColors.textSecondary,
                                fontSize: 14,
                              ),
                            ),
                            SizedBox(height: 4),
                            Text(
                              '\$${moderator['price']}',
                              style: TextStyle(
                                color: AppColors.primary,
                                fontSize: 24,
                                fontWeight: FontWeight.bold,
                              ),
                            ),
                          ],
                        ),
                      ),

                      SizedBox(height: 24),

                      // Form fields
                      _buildTextField(
                        controller: titleController,
                        label: 'Request Title *',
                        hint: 'Enter a title for your request',
                      ),

                      SizedBox(height: 16),

                      _buildTextField(
                        controller: descriptionController,
                        label: 'Description *',
                        hint: 'Describe what you need help with',
                        maxLines: 3,
                      ),

                      SizedBox(height: 16),

                      // Meeting type dropdown
                      Text(
                        'Meeting Type *',
                        style: TextStyle(
                          color: AppColors.textSecondary,
                          fontSize: 14,
                          fontWeight: FontWeight.w500,
                        ),
                      ),
                      SizedBox(height: 8),
                      Container(
                        width: double.infinity,
                        padding: EdgeInsets.symmetric(horizontal: 16),
                        decoration: BoxDecoration(
                          border: Border.all(
                            color: AppColors.textSecondary.withOpacity(0.3),
                          ),
                          borderRadius: BorderRadius.circular(12),
                        ),
                        child: DropdownButtonHideUnderline(
                          child: DropdownButton<String>(
                            value: selectedMeetingType,
                            dropdownColor: AppColors.cardBackground,
                            style: TextStyle(color: AppColors.textPrimary),
                            items: [
                              DropdownMenuItem(
                                value: 'online',
                                child: Text('Online'),
                              ),
                              DropdownMenuItem(
                                value: 'offline',
                                child: Text('Offline'),
                              ),
                            ],
                            onChanged: (value) {
                              setState(() {
                                selectedMeetingType = value!;
                              });
                            },
                          ),
                        ),
                      ),

                      SizedBox(height: 16),

                      _buildTextField(
                        controller: mobileController,
                        label: 'Mobile Number *',
                        hint:
                            'Enter your mobile number for payment (e.g., 612995362)',
                      ),

                      SizedBox(height: 32),

                      // Submit button
                      SizedBox(
                        width: double.infinity,
                        child: ElevatedButton(
                          onPressed: isSubmitting
                              ? null
                              : () async {
                                  // Validate form data
                                  final title = titleController.text.trim();
                                  final description = descriptionController.text
                                      .trim();
                                  final mobileNumber = mobileController.text
                                      .trim();

                                  // Clear previous error
                                  setState(() {
                                    errorMessage = null;
                                  });

                                  // Validation
                                  if (title.isEmpty) {
                                    setState(() {
                                      errorMessage =
                                          'Please enter a request title';
                                    });
                                    return;
                                  }

                                  if (title.length < 5) {
                                    setState(() {
                                      errorMessage =
                                          'Title must be at least 5 characters long';
                                    });
                                    return;
                                  }

                                  if (description.isEmpty) {
                                    setState(() {
                                      errorMessage =
                                          'Please enter a description';
                                    });
                                    return;
                                  }

                                  if (description.length < 10) {
                                    setState(() {
                                      errorMessage =
                                          'Description must be at least 10 characters long';
                                    });
                                    return;
                                  }

                                  if (mobileNumber.isEmpty) {
                                    setState(() {
                                      errorMessage =
                                          'Please enter your mobile number';
                                    });
                                    return;
                                  }

                                  // Validate mobile number format (Somalia format)
                                  final mobileRegex = RegExp(r'^[6-9]\d{8}$');
                                  if (!mobileRegex.hasMatch(mobileNumber)) {
                                    setState(() {
                                      errorMessage =
                                          'Please enter a valid Somalia mobile number (9 digits starting with 6, 7, 8, or 9)';
                                    });
                                    return;
                                  }

                                  // Unfocus any text fields to prevent focus issues
                                  FocusScope.of(context).unfocus();

                                  setState(() {
                                    isSubmitting = true;
                                  });

                                  try {
                                    await _submitRequest(
                                      moderator,
                                      title,
                                      description,
                                      selectedMeetingType,
                                      mobileNumber,
                                    );
                                  } catch (e) {
                                    setState(() {
                                      errorMessage = e.toString().replaceAll(
                                        'Error in _submitRequest: ',
                                        '',
                                      );
                                    });
                                  } finally {
                                    setState(() {
                                      isSubmitting = false;
                                    });
                                  }
                                },
                          style: ElevatedButton.styleFrom(
                            backgroundColor: isSubmitting
                                ? AppColors.textSecondary
                                : AppColors.primary,
                            padding: EdgeInsets.symmetric(vertical: 16),
                            shape: RoundedRectangleBorder(
                              borderRadius: BorderRadius.circular(12),
                            ),
                          ),
                          child: isSubmitting
                              ? Row(
                                  mainAxisAlignment: MainAxisAlignment.center,
                                  children: [
                                    SizedBox(
                                      width: 20,
                                      height: 20,
                                      child: CircularProgressIndicator(
                                        strokeWidth: 2,
                                        valueColor:
                                            AlwaysStoppedAnimation<Color>(
                                              Colors.white,
                                            ),
                                      ),
                                    ),
                                    SizedBox(width: 12),
                                    Text(
                                      'Processing...',
                                      style: TextStyle(
                                        color: Colors.white,
                                        fontSize: 16,
                                        fontWeight: FontWeight.bold,
                                      ),
                                    ),
                                  ],
                                )
                              : Text(
                                  'Submit Request & Pay',
                                  style: TextStyle(
                                    color: Colors.white,
                                    fontSize: 16,
                                    fontWeight: FontWeight.bold,
                                  ),
                                ),
                        ),
                      ),
                    ],
                  ),
                ),
              ),
            ],
          ),
        );
      },
    );
  }

  Widget _buildTextField({
    required TextEditingController controller,
    required String label,
    required String hint,
    int maxLines = 1,
  }) {
    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        Text(
          label,
          style: TextStyle(
            color: AppColors.textSecondary,
            fontSize: 14,
            fontWeight: FontWeight.w500,
          ),
        ),
        SizedBox(height: 8),
        TextField(
          controller: controller,
          maxLines: maxLines,
          style: TextStyle(color: AppColors.textPrimary),
          decoration: InputDecoration(
            hintText: hint,
            hintStyle: TextStyle(color: AppColors.textSecondary),
            filled: true,
            fillColor: AppColors.backgroundDark,
            border: OutlineInputBorder(
              borderRadius: BorderRadius.circular(12),
              borderSide: BorderSide.none,
            ),
            contentPadding: EdgeInsets.all(16),
          ),
        ),
      ],
    );
  }

  Future<void> _submitRequest(
    Map<String, dynamic> moderator,
    String title,
    String description,
    String meetingType,
    String mobileNumber,
  ) async {
    try {
      print('Submitting request with data:');
      print(
        'moderator_id: ${moderator['user_id']} (type: ${moderator['user_id'].runtimeType})',
      );
      print('user_id: $_userId (type: ${_userId.runtimeType})');
      print('title: $title');
      print('description: $description');
      print('meeting_type: $meetingType');
      print('mobile_number: $mobileNumber');

      // Ensure proper type conversion
      final moderatorId = int.parse(moderator['user_id'].toString());
      final userId = int.parse(_userId.toString());

      print(
        'Converted moderator_id: $moderatorId (type: ${moderatorId.runtimeType})',
      );
      print('Converted user_id: $userId (type: ${userId.runtimeType})');

      final response = await _userService.processPayment(
        moderatorId: moderatorId,
        userId: userId,
        title: title,
        description: description,
        meetingType: meetingType,
        mobileNumber: mobileNumber,
      );

      print('Payment response: $response');

      // Close the modal after successful payment
      Navigator.pop(context);

      // Show success message on the main screen
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(
          content: Text('Request submitted successfully!'),
          backgroundColor: AppColors.success,
          behavior: SnackBarBehavior.floating,
          margin: EdgeInsets.all(16),
        ),
      );

      // Reload requests
      await _loadUserRequests();
    } catch (e) {
      print('Error in _submitRequest: $e');
      throw e; // Re-throw the error to be caught by the modal
    }
  }

  @override
  Widget build(BuildContext context) {
    return DefaultTabController(
      length: 2,
      child: Scaffold(
        backgroundColor: AppColors.backgroundDark,
        appBar: AppBar(
          elevation: 0,
          backgroundColor: AppColors.backgroundDark,
          shape: RoundedRectangleBorder(
            borderRadius: BorderRadius.vertical(bottom: Radius.circular(20)),
          ),
          leading: Builder(
            builder: (context) {
              return GestureDetector(
                onTap: () {
                  Scaffold.of(context).openDrawer();
                },
                child: Container(
                  margin: EdgeInsets.all(8),
                  decoration: BoxDecoration(
                    shape: BoxShape.circle,
                    border: Border.all(color: Colors.white, width: 2),
                    boxShadow: [
                      BoxShadow(
                        color: Colors.black.withOpacity(0.1),
                        blurRadius: 4,
                        spreadRadius: 1,
                      ),
                    ],
                  ),
                  child: CircleAvatar(
                    backgroundImage: AssetImage('assets/avatars/1.png'),
                    radius: 16,
                  ),
                ),
              );
            },
          ),
          title: Text(
            'Counseling Requests',
            style: TextStyle(
              fontSize: 18,
              fontWeight: FontWeight.bold,
              color: AppColors.textPrimary,
            ),
          ),
          centerTitle: true,
          bottom: TabBar(
            labelColor: AppColors.primary,
            unselectedLabelColor: AppColors.textSecondary,
            indicatorColor: AppColors.primary,
            tabs: [
              Tab(text: 'My Requests'),
              Tab(text: 'Find Moderators'),
            ],
          ),
          flexibleSpace: Container(
            decoration: BoxDecoration(
              gradient: LinearGradient(
                begin: Alignment.topLeft,
                end: Alignment.bottomRight,
                colors: [
                  AppColors.backgroundDark,
                  AppColors.backgroundDark.withOpacity(0.8),
                ],
              ),
            ),
          ),
        ),
        drawer: CustomDrawer(),
        body: _isLoading
            ? Center(
                child: CircularProgressIndicator(
                  valueColor: AlwaysStoppedAnimation<Color>(AppColors.primary),
                ),
              )
            : TabBarView(
                children: [_buildUserRequestsTab(), _buildModeratorsTab()],
              ),
      ),
    );
  }

  Widget _buildUserRequestsTab() {
    if (_userRequests.isEmpty) {
      return Center(
        child: Column(
          mainAxisAlignment: MainAxisAlignment.center,
          children: [
            Icon(Icons.list_alt, size: 64, color: AppColors.textSecondary),
            SizedBox(height: 16),
            Text(
              'No Requests Found',
              style: TextStyle(
                color: AppColors.textPrimary,
                fontSize: 20,
                fontWeight: FontWeight.bold,
              ),
            ),
            SizedBox(height: 8),
            Text(
              'You haven\'t made any counseling requests yet.',
              style: TextStyle(color: AppColors.textSecondary, fontSize: 16),
              textAlign: TextAlign.center,
            ),
          ],
        ),
      );
    }

    return RefreshIndicator(
      onRefresh: _loadUserRequests,
      color: AppColors.primary,
      child: ListView.builder(
        padding: EdgeInsets.all(16),
        itemCount: _userRequests.length,
        itemBuilder: (context, index) {
          final request = _userRequests[index];
          return Card(
            margin: EdgeInsets.only(bottom: 12),
            color: AppColors.cardBackground,
            shape: RoundedRectangleBorder(
              borderRadius: BorderRadius.circular(12),
            ),
            child: Padding(
              padding: EdgeInsets.all(16),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Row(
                    children: [
                      CircleAvatar(
                        backgroundImage: AssetImage(
                          'assets/avatars/${request['moderator_avatar'] ?? 1}.png',
                        ),
                        radius: 20,
                      ),
                      SizedBox(width: 12),
                      Expanded(
                        child: Column(
                          crossAxisAlignment: CrossAxisAlignment.start,
                          children: [
                            Text(
                              request['moderator_name'] ?? 'Unknown Moderator',
                              style: TextStyle(
                                color: AppColors.textPrimary,
                                fontSize: 16,
                                fontWeight: FontWeight.bold,
                              ),
                            ),
                            Text(
                              _formatDate(request['created_at']),
                              style: TextStyle(
                                color: AppColors.textSecondary,
                                fontSize: 12,
                              ),
                            ),
                          ],
                        ),
                      ),
                      Container(
                        padding: EdgeInsets.symmetric(
                          horizontal: 8,
                          vertical: 4,
                        ),
                        decoration: BoxDecoration(
                          color: _getStatusColor(
                            request['status'],
                          ).withOpacity(0.1),
                          borderRadius: BorderRadius.circular(12),
                        ),
                        child: Text(
                          request['status']?.toString().toUpperCase() ??
                              'UNKNOWN',
                          style: TextStyle(
                            color: _getStatusColor(request['status']),
                            fontSize: 10,
                            fontWeight: FontWeight.bold,
                          ),
                        ),
                      ),
                    ],
                  ),
                  SizedBox(height: 16),
                  Text(
                    request['title'] ?? 'Untitled Request',
                    style: TextStyle(
                      color: AppColors.textPrimary,
                      fontSize: 18,
                      fontWeight: FontWeight.bold,
                    ),
                  ),
                  SizedBox(height: 8),
                  Text(
                    request['description'] ?? 'No description provided',
                    style: TextStyle(
                      color: AppColors.textSecondary,
                      fontSize: 14,
                    ),
                  ),
                  SizedBox(height: 16),
                  _buildDetailRow(
                    'Meeting Type',
                    request['meeting_type'] ?? 'Not specified',
                  ),
                  _buildDetailRow('Amount', '\$${request['amount']}'),
                ],
              ),
            ),
          );
        },
      ),
    );
  }

  Widget _buildModeratorsTab() {
    if (_moderators.isEmpty) {
      return Center(
        child: Column(
          mainAxisAlignment: MainAxisAlignment.center,
          children: [
            Icon(Icons.people, size: 64, color: AppColors.textSecondary),
            SizedBox(height: 16),
            Text(
              'No Moderators Available',
              style: TextStyle(
                color: AppColors.textPrimary,
                fontSize: 20,
                fontWeight: FontWeight.bold,
              ),
            ),
            SizedBox(height: 8),
            Text(
              'There are no moderators available at the moment.',
              style: TextStyle(color: AppColors.textSecondary, fontSize: 16),
              textAlign: TextAlign.center,
            ),
          ],
        ),
      );
    }

    return RefreshIndicator(
      onRefresh: _loadModerators,
      color: AppColors.primary,
      child: GridView.builder(
        padding: EdgeInsets.all(16),
        gridDelegate: SliverGridDelegateWithFixedCrossAxisCount(
          crossAxisCount: 2,
          childAspectRatio: 0.8,
          crossAxisSpacing: 16,
          mainAxisSpacing: 16,
        ),
        itemCount: _moderators.length,
        itemBuilder: (context, index) {
          final moderator = _moderators[index];
          final hasProfile =
              moderator['education_level'] != null &&
              moderator['bio'] != null &&
              moderator['price'] != null;

          return Card(
            color: AppColors.cardBackground,
            shape: RoundedRectangleBorder(
              borderRadius: BorderRadius.circular(12),
            ),
            child: InkWell(
              onTap: () => _showModeratorDetails(moderator),
              borderRadius: BorderRadius.circular(12),
              child: Padding(
                padding: EdgeInsets.all(16),
                child: Column(
                  mainAxisAlignment: MainAxisAlignment.center,
                  children: [
                    CircleAvatar(
                      backgroundImage: AssetImage(
                        'assets/avatars/${moderator['avatar'] ?? 1}.png',
                      ),
                      radius: 30,
                    ),
                    SizedBox(height: 12),
                    Text(
                      moderator['username'] ?? 'Unknown',
                      style: TextStyle(
                        color: AppColors.textPrimary,
                        fontSize: 16,
                        fontWeight: FontWeight.bold,
                      ),
                      textAlign: TextAlign.center,
                      maxLines: 1,
                      overflow: TextOverflow.ellipsis,
                    ),
                    SizedBox(height: 4),
                    Text(
                      'Trust Score: ${moderator['trust_score'] ?? 0}',
                      style: TextStyle(
                        color: AppColors.textSecondary,
                        fontSize: 12,
                      ),
                    ),
                    SizedBox(height: 8),
                    if (hasProfile)
                      Text(
                        '\$${moderator['price']}',
                        style: TextStyle(
                          color: AppColors.primary,
                          fontSize: 16,
                          fontWeight: FontWeight.bold,
                        ),
                      )
                    else
                      Text(
                        'No Profile',
                        style: TextStyle(
                          color: AppColors.textSecondary,
                          fontSize: 12,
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

  Widget _buildDetailRow(String label, String value) {
    return Padding(
      padding: EdgeInsets.only(bottom: 4),
      child: Row(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          SizedBox(
            width: 100,
            child: Text(
              '$label:',
              style: TextStyle(
                color: AppColors.textSecondary,
                fontSize: 14,
                fontWeight: FontWeight.w500,
              ),
            ),
          ),
          Expanded(
            child: Text(
              value,
              style: TextStyle(color: AppColors.textPrimary, fontSize: 14),
            ),
          ),
        ],
      ),
    );
  }
}
