# Uploads Directory

This directory contains user-uploaded files for the Anonymous App.

## Purpose
- Stores images and audio files uploaded by users during counseling sessions
- Files are served securely through `index.php` to prevent direct access
- All files are generated with unique names to prevent conflicts

## Structure
```
uploads/
├── index.php          # File serving script (secure access)
├── .htaccess         # Apache configuration (security)
├── README.md         # This file
└── [user files]      # User-uploaded images and audio files
```

## Security Features
- **No Direct Access**: Files cannot be accessed directly via URL
- **Secure Serving**: All files are served through `index.php` with validation
- **MIME Type Validation**: Proper content types are set for each file type
- **Directory Traversal Protection**: Prevents path manipulation attacks
- **Caching**: Files are cached for better performance

## File Types Supported
- **Images**: JPG, JPEG, PNG, GIF, WebP
- **Audio**: MP3, WAV, OGG, WebM, MP4, AAC

## Git Ignore
This directory is excluded from Git tracking via `.gitignore` because:
- Contains user-generated content
- Files change frequently
- Large file sizes
- Security best practices

## Deployment Notes
- Ensure the `uploads/` directory has write permissions (755)
- The `index.php` file must be present for file serving to work
- The `.htaccess` file provides additional security

## File Naming Convention
Files are automatically named using: `{unique_id}_{timestamp}.{extension}`
Example: `689e5795b403d_1755207573.webm`
