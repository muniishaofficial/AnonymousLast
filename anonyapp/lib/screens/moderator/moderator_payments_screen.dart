import 'package:flutter/material.dart';
import 'package:shared_preferences/shared_preferences.dart';
import '../../services/moderator_service.dart';
import '../../theme/colors.dart';
import '../../widgets/drawer.dart';
import '../../widgets/header.dart';

class ModeratorPaymentsScreen extends StatefulWidget {
  @override
  _ModeratorPaymentsScreenState createState() =>
      _ModeratorPaymentsScreenState();
}

class _ModeratorPaymentsScreenState extends State<ModeratorPaymentsScreen> {
  final ModeratorService _moderatorService = ModeratorService();

  bool _isLoading = true;
  int _userId = 0;
  List<Map<String, dynamic>> _payments = [];

  @override
  void initState() {
    super.initState();
    _loadUserData();
  }

  Future<void> _loadUserData() async {
    try {
      final prefs = await SharedPreferences.getInstance();
      _userId = prefs.getInt('user_id') ?? 0;
      await _loadPayments();
    } catch (e) {
      _showError(e.toString());
    }
  }

  Future<void> _loadPayments() async {
    try {
      setState(() => _isLoading = true);
      _payments = await _moderatorService.getModeratorPayments(_userId);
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
      case 'success':
        return AppColors.success;
      case 'failed':
        return AppColors.error;
      case 'pending':
        return Colors.orange;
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

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: AppColors.backgroundDark,
      appBar: CustomAppBar(title: 'Payment History'),
      drawer: CustomDrawer(),
      body: _isLoading
          ? Center(
              child: CircularProgressIndicator(
                valueColor: AlwaysStoppedAnimation<Color>(AppColors.primary),
              ),
            )
          : _payments.isEmpty
          ? _buildEmptyState()
          : _buildPaymentsList(),
    );
  }

  Widget _buildEmptyState() {
    return Center(
      child: Column(
        mainAxisAlignment: MainAxisAlignment.center,
        children: [
          Icon(Icons.payment, size: 64, color: AppColors.textSecondary),
          SizedBox(height: 16),
          Text(
            'No Payment History',
            style: TextStyle(
              color: AppColors.textPrimary,
              fontSize: 20,
              fontWeight: FontWeight.bold,
            ),
          ),
          SizedBox(height: 8),
          Text(
            'You haven\'t received any payments yet.',
            style: TextStyle(color: AppColors.textSecondary, fontSize: 16),
            textAlign: TextAlign.center,
          ),
        ],
      ),
    );
  }

  Widget _buildPaymentsList() {
    return RefreshIndicator(
      onRefresh: _loadPayments,
      color: AppColors.primary,
      child: ListView.builder(
        padding: EdgeInsets.all(16),
        itemCount: _payments.length,
        itemBuilder: (context, index) {
          final payment = _payments[index];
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
                  // Header with status
                  Row(
                    mainAxisAlignment: MainAxisAlignment.spaceBetween,
                    children: [
                      Expanded(
                        child: Text(
                          payment['request_title'] ?? 'Untitled Request',
                          style: TextStyle(
                            color: AppColors.textPrimary,
                            fontSize: 18,
                            fontWeight: FontWeight.bold,
                          ),
                          overflow: TextOverflow.ellipsis,
                        ),
                      ),
                      Container(
                        padding: EdgeInsets.symmetric(
                          horizontal: 8,
                          vertical: 4,
                        ),
                        decoration: BoxDecoration(
                          color: _getStatusColor(
                            payment['payment_status'],
                          ).withOpacity(0.1),
                          borderRadius: BorderRadius.circular(12),
                        ),
                        child: Text(
                          payment['payment_status']?.toString().toUpperCase() ??
                              'UNKNOWN',
                          style: TextStyle(
                            color: _getStatusColor(payment['payment_status']),
                            fontSize: 12,
                            fontWeight: FontWeight.bold,
                          ),
                        ),
                      ),
                    ],
                  ),
                  SizedBox(height: 12),

                  // Description
                  if (payment['request_description'] != null)
                    Padding(
                      padding: EdgeInsets.only(bottom: 12),
                      child: Text(
                        payment['request_description'],
                        style: TextStyle(
                          color: AppColors.textSecondary,
                          fontSize: 14,
                        ),
                        maxLines: 2,
                        overflow: TextOverflow.ellipsis,
                      ),
                    ),

                  // Payment details
                  _buildDetailRow('User', payment['user_name'] ?? 'Unknown'),
                  _buildDetailRow('Amount', '\$${payment['amount']}'),
                  _buildDetailRow(
                    'Meeting Type',
                    payment['meeting_type'] ?? 'Not specified',
                  ),
                  _buildDetailRow(
                    'Mobile Number',
                    payment['mobile_number'] ?? 'Not provided',
                  ),
                  _buildDetailRow('Date', _formatDate(payment['created_at'])),

                  // Payment reference
                  if (payment['payment_reference'] != null)
                    _buildDetailRow('Reference', payment['payment_reference']),

                  SizedBox(height: 12),

                  // User avatar
                  Row(
                    children: [
                      CircleAvatar(
                        backgroundImage: AssetImage(
                          'assets/avatars/${payment['user_avatar'] ?? 1}.png',
                        ),
                        radius: 20,
                      ),
                      SizedBox(width: 8),
                      Text(
                        'Payment from ${payment['user_name'] ?? 'User'}',
                        style: TextStyle(
                          color: AppColors.textSecondary,
                          fontSize: 14,
                        ),
                      ),
                    ],
                  ),
                ],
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
