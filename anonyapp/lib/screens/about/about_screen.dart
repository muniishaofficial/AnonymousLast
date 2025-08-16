import 'package:flutter/material.dart';
import '../../theme/colors.dart';
import '../../widgets/drawer.dart';
import '../../widgets/header.dart';

class AboutScreen extends StatelessWidget {
  final List<Map<String, dynamic>> teamMembers = [
    {
      'name': 'Muniira Abdinur Ahmed',
      'id': 'C119825',
      'role': 'Team Lead & Full Stack Developer',
      'avatar': 'assets/B.jpg',
    },
    {
      'name': 'Fadumo Abdirahiim Farah',
      'id': 'C119456',
      'role': 'Backend Developer',
      'avatar': 'assets/B.jpg',
    },
    {
      'name': 'Hamdi Daahir Keynana',
      'id': 'C119789',
      'role': 'Frontend Developer',
      'avatar': 'assets/B.jpg',
    },
    {
      'name': 'Shukri Ali Ahmed',
      'id': 'C119234',
      'role': 'UI/UX Designer',
      'avatar': 'assets/B.jpg',
    },
  ];

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: AppColors.backgroundDark,
      appBar: CustomAppBar(title: 'About Us'),
      drawer: CustomDrawer(),
      body: CustomScrollView(
        slivers: [
          SliverToBoxAdapter(
            child: Padding(
              padding: EdgeInsets.all(16),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  _buildSection(
                    'Project Overview',
                    'Anonymous Social Media Platform is a unique social networking application that prioritizes privacy while fostering meaningful connections. Users can share thoughts and interact freely without the pressure of traditional social media identity exposure.',
                  ),
                  SizedBox(height: 24),
                  _buildSection(
                    'Features',
                    '• Anonymous posting\n• Trust score system\n• Real-time interactions\n• Advanced search capabilities\n• User reporting system\n• Content moderation',
                  ),
                  SizedBox(height: 24),
                  Text(
                    'Our Team',
                    style: TextStyle(
                      fontSize: 24,
                      fontWeight: FontWeight.bold,
                      color: AppColors.textPrimary,
                    ),
                  ),
                  SizedBox(height: 16),
                ],
              ),
            ),
          ),
          SliverPadding(
            padding: EdgeInsets.symmetric(horizontal: 16),
            sliver: SliverGrid(
              gridDelegate: SliverGridDelegateWithFixedCrossAxisCount(
                crossAxisCount: 2,
                mainAxisSpacing: 16,
                crossAxisSpacing: 16,
                childAspectRatio: 0.8,
              ),
              delegate: SliverChildBuilderDelegate((context, index) {
                final member = teamMembers[index];
                return _buildTeamMemberCard(member);
              }, childCount: teamMembers.length),
            ),
          ),
          SliverToBoxAdapter(child: SizedBox(height: 24)),
        ],
      ),
    );
  }

  Widget _buildSection(String title, String content) {
    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        Text(
          title,
          style: TextStyle(
            fontSize: 24,
            fontWeight: FontWeight.bold,
            color: AppColors.textPrimary,
          ),
        ),
        SizedBox(height: 8),
        Text(
          content,
          style: TextStyle(
            fontSize: 16,
            color: AppColors.textSecondary,
            height: 1.5,
          ),
        ),
      ],
    );
  }

  Widget _buildTeamMemberCard(Map<String, dynamic> member) {
    return Container(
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
        mainAxisAlignment: MainAxisAlignment.center,
        children: [
          CircleAvatar(
            radius: 40,
            backgroundImage: AssetImage(member['avatar']),
          ),
          SizedBox(height: 12),
          Text(
            member['name'],
            style: TextStyle(
              fontSize: 16,
              fontWeight: FontWeight.bold,
              color: AppColors.textPrimary,
            ),
            textAlign: TextAlign.center,
          ),
          SizedBox(height: 4),
          Text(
            member['id'],
            style: TextStyle(fontSize: 14, color: AppColors.primary),
          ),
          SizedBox(height: 4),
          Text(
            member['role'],
            style: TextStyle(fontSize: 12, color: AppColors.textSecondary),
            textAlign: TextAlign.center,
          ),
        ],
      ),
    );
  }
}
