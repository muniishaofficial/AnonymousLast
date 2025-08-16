import 'package:flutter/material.dart';
import 'dart:io';
import 'package:image_picker/image_picker.dart';
import '../../services/posts_service.dart';
import '../../theme/colors.dart';

class CreatePostScreen extends StatefulWidget {
  @override
  _CreatePostScreenState createState() => _CreatePostScreenState();
}

class _CreatePostScreenState extends State<CreatePostScreen> {
  final _postsService = PostsService();
  final _contentController = TextEditingController();
  final _hashtagsController = TextEditingController();
  final _formKey = GlobalKey<FormState>();
  final _imagePicker = ImagePicker();
  bool _isLoading = false;
  File? _selectedImage;
  String? _uploadedImageUrl;
  String _selectedCategory = 'NO_CATEGORY';

  @override
  void dispose() {
    _contentController.dispose();
    _hashtagsController.dispose();
    super.dispose();
  }

  Future<void> _pickImage() async {
    try {
      final XFile? image = await _imagePicker.pickImage(
        source: ImageSource.gallery,
        maxWidth: 1024,
        maxHeight: 1024,
        imageQuality: 80,
      );

      if (image != null) {
        setState(() {
          _selectedImage = File(image.path);
        });

        // Upload the image
        await _uploadImage();
      }
    } catch (e) {
      _showError('Failed to pick image: $e');
    }
  }

  Future<void> _uploadImage() async {
    if (_selectedImage == null) return;

    try {
      setState(() => _isLoading = true);

      final imageUrl = await _postsService.uploadImage(_selectedImage!);
      setState(() {
        _uploadedImageUrl = imageUrl;
      });

      _showSuccess('Image uploaded successfully!');
    } catch (e) {
      _showError('Failed to upload image: $e');
    } finally {
      setState(() => _isLoading = false);
    }
  }

  void _removeImage() {
    setState(() {
      _selectedImage = null;
      _uploadedImageUrl = null;
    });
  }

  Future<void> _submitPost() async {
    if (!_formKey.currentState!.validate()) return;

    try {
      setState(() => _isLoading = true);

      final post = await _postsService.createPost(
        _contentController.text.trim(),
        _hashtagsController.text.trim(),
        imageUrl: _uploadedImageUrl,
        category: _selectedCategory,
      );

      Navigator.pop(context, post); // Return the created post
      _showSuccess('Post created successfully!');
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

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: AppColors.backgroundDark,
      appBar: AppBar(
        title: Text('Create Post'),
        backgroundColor: AppColors.primary,
        actions: [
          _isLoading
              ? Container(
                  margin: EdgeInsets.all(14),
                  width: 28,
                  height: 28,
                  child: CircularProgressIndicator(
                    valueColor: AlwaysStoppedAnimation<Color>(Colors.white),
                    strokeWidth: 2,
                  ),
                )
              : IconButton(
                  icon: Icon(Icons.send),
                  onPressed: _submitPost,
                ),
        ],
      ),
      body: Form(
        key: _formKey,
        child: SingleChildScrollView(
          padding: EdgeInsets.all(16),
          child: Column(
            children: [
              Container(
                decoration: BoxDecoration(
                  color: AppColors.cardBackground,
                  borderRadius: BorderRadius.circular(16),
                ),
                padding: EdgeInsets.all(16),
                child: TextFormField(
                  controller: _contentController,
                  maxLines: 8,
                  decoration: InputDecoration(
                    hintText: 'What\'s on your mind?',
                    border: InputBorder.none,
                    hintStyle: TextStyle(color: AppColors.textSecondary),
                  ),
                  style: TextStyle(color: AppColors.textPrimary),
                  validator: (value) {
                    if (value == null || value.trim().isEmpty) {
                      return 'Post content cannot be empty';
                    }
                    if (value.trim().length < 10) {
                      return 'Post must be at least 10 characters long';
                    }
                    if (value.trim().length > 1000) {
                      return 'Post cannot exceed 1000 characters';
                    }
                    if (!RegExp(r'[a-zA-Z]').hasMatch(value)) {
                      return 'Post must contain meaningful text, not just numbers or symbols';
                    }
                    if (value.trim().split(RegExp(r'\s+')).length < 3) {
                      return 'Post must contain at least 3 words';
                    }
                    return null;
                  },
                ),
              ),

              // Image Upload Section
              SizedBox(height: 16),
              Container(
                decoration: BoxDecoration(
                  color: AppColors.cardBackground,
                  borderRadius: BorderRadius.circular(16),
                ),
                padding: EdgeInsets.all(16),
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Row(
                      children: [
                        Icon(Icons.image, color: AppColors.textSecondary),
                        SizedBox(width: 8),
                        Text(
                          'Add Image (Optional)',
                          style: TextStyle(
                            color: AppColors.textPrimary,
                            fontWeight: FontWeight.bold,
                          ),
                        ),
                      ],
                    ),
                    SizedBox(height: 12),
                    if (_selectedImage != null) ...[
                      Stack(
                        children: [
                          ClipRRect(
                            borderRadius: BorderRadius.circular(12),
                            child: Image.file(
                              _selectedImage!,
                              width: double.infinity,
                              height: 200,
                              fit: BoxFit.cover,
                            ),
                          ),
                          Positioned(
                            top: 8,
                            right: 8,
                            child: GestureDetector(
                              onTap: _removeImage,
                              child: Container(
                                padding: EdgeInsets.all(4),
                                decoration: BoxDecoration(
                                  color: Colors.black.withOpacity(0.7),
                                  shape: BoxShape.circle,
                                ),
                                child: Icon(
                                  Icons.close,
                                  color: Colors.white,
                                  size: 20,
                                ),
                              ),
                            ),
                          ),
                        ],
                      ),
                      SizedBox(height: 12),
                    ],
                    Row(
                      children: [
                        Expanded(
                          child: ElevatedButton.icon(
                            onPressed: _isLoading ? null : _pickImage,
                            icon: Icon(Icons.photo_library),
                            label: Text('Choose Image'),
                            style: ElevatedButton.styleFrom(
                              backgroundColor: AppColors.primary,
                              foregroundColor: Colors.white,
                              shape: RoundedRectangleBorder(
                                borderRadius: BorderRadius.circular(8),
                              ),
                            ),
                          ),
                        ),
                        if (_selectedImage != null) ...[
                          SizedBox(width: 8),
                          ElevatedButton.icon(
                            onPressed: _isLoading ? null : _uploadImage,
                            icon: Icon(Icons.upload),
                            label: Text('Upload'),
                            style: ElevatedButton.styleFrom(
                              backgroundColor: AppColors.success,
                              foregroundColor: Colors.white,
                              shape: RoundedRectangleBorder(
                                borderRadius: BorderRadius.circular(8),
                              ),
                            ),
                          ),
                        ],
                      ],
                    ),
                  ],
                ),
              ),

              SizedBox(height: 16),
              Container(
                decoration: BoxDecoration(
                  color: AppColors.cardBackground,
                  borderRadius: BorderRadius.circular(16),
                ),
                padding: EdgeInsets.all(16),
                child: DropdownButtonFormField<String>(
                  value: _selectedCategory,
                  decoration: InputDecoration(
                    labelText: 'Category',
                    border: OutlineInputBorder(),
                  ),
                  items: [
                    DropdownMenuItem(
                        value: 'NO_CATEGORY', child: Text('No Category')),
                    DropdownMenuItem(
                        value: 'MENTAL_HEALTH', child: Text('Mental Health')),
                    DropdownMenuItem(
                        value: 'GENDER_BASED_VIOLENCE',
                        child: Text('Gender Based Violence')),
                    DropdownMenuItem(
                        value: 'FGM_AND_REPRODUCTIVE_HEALTH',
                        child: Text('FGM & Reproductive Health')),
                    DropdownMenuItem(
                        value: 'EARLY_MARRIAGE_AND_MOTHERHOOD',
                        child: Text('Early Marriage & Motherhood')),
                    DropdownMenuItem(
                        value: 'FAMILY_AND_PARENTING',
                        child: Text('Family & Parenting')),
                    DropdownMenuItem(
                        value: 'SELF_CONFIDENCE_AND_EMPOWERMENT',
                        child: Text('Self Confidence & Empowerment')),
                    DropdownMenuItem(
                        value: 'SPIRITUAL_AND_COMMUNITY_SUPPORT',
                        child: Text('Spiritual & Community Support')),
                  ],
                  onChanged: (value) {
                    setState(() {
                      _selectedCategory = value!;
                    });
                  },
                ),
              ),

              SizedBox(height: 16),
              Container(
                decoration: BoxDecoration(
                  color: AppColors.cardBackground,
                  borderRadius: BorderRadius.circular(16),
                ),
                padding: EdgeInsets.all(16),
                child: TextFormField(
                  controller: _hashtagsController,
                  decoration: InputDecoration(
                    hintText: 'Add hashtags (comma separated)',
                    border: InputBorder.none,
                    hintStyle: TextStyle(color: AppColors.textSecondary),
                    prefixIcon: Icon(Icons.tag, color: AppColors.textSecondary),
                  ),
                  style: TextStyle(color: AppColors.textPrimary),
                  // validator: (value) {
                  //   if (value != null && value.isNotEmpty) {
                  //     final hashtags =
                  //         value.split(',').map((tag) => tag.trim()).toList();
                  //     if (hashtags.length > 5) {
                  //       return 'Maximum 5 hashtags allowed';
                  //     }
                  //     for (var tag in hashtags) {
                  //       if (tag.length < 2) {
                  //         return 'Hashtag must be at least 2 characters long';
                  //       }
                  //       if (tag.length > 20) {
                  //         return 'Hashtag cannot exceed 20 characters';
                  //       }
                  //       if (!RegExp(r'^#[a-zA-Z0-9_]+$').hasMatch(tag)) {
                  //         return 'Hashtags can only contain letters, numbers, and underscores';
                  //       }
                  //     }
                  //   }
                  //   return null;
                  // },
                ),
              ),
            ],
          ),
        ),
      ),
    );
  }
}
