import 'package:flutter/material.dart';

class AppColors {
  // Primary colors
  static const Color primary =
      Color(0xFF5A55CA); // Purple accent color from image
  static const Color secondary = Color(0xFF1E1E2D); // Dark purple background
  static const Color accent = Color(0xFF3FCB7C); // Green accent (for badges)

  // Text colors
  static const Color textPrimary = Colors.white; // White text
  static const Color textSecondary =
      Color(0xFFADAFC6); // Light purple/gray for secondary text

  // Background colors
  static const Color backgroundLight =
      Color(0xFF1E1E2D); // Dark purple (drawer background)
  static const Color backgroundDark =
      Color(0xFF151521); // Even darker purple (for contrast)

  // Status colors
  static const Color success = Color(0xFF3FCB7C); // Green
  static const Color error = Color(0xFFFF5252); // Red
  static const Color warning = Color(0xFFFFC107); // Yellow
  static const Color info = Color(0xFF2196F3); // Blue

  // UI element colors
  static const Color cardBackground =
      Color(0xFF252538); // Slightly lighter than background for cards
  static const Color divider = Color(0xFF2D2D3F); // Subtle divider color
  static const Color shadow = Color(0x40000000); // Darker shadow for depth
}
