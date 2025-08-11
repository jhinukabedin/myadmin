# Certificate Management System

A comprehensive PHP/MySQL web application for managing and generating certificates with advanced admin features, user management, multi-format export capabilities, and email functionality.

## 🌟 Features

### 🔐 **Authentication & Authorization**
- **Multi-Admin Support**: Super Admin, Admin, and Editor roles
- **Role-Based Access Control (RBAC)**: Granular permissions system
- **Secure Login**: Session-based authentication with rate limiting
- **Password Management**: Change password functionality

### 👥 **User Management**
- **Complete User Profiles**: Full name, DOB, passport/national ID, photo upload
- **Photo Management**: Secure image upload with validation (max 2MB)
- **User Search & Filter**: Advanced search capabilities
- **Profile Viewing**: Detailed user information display

### 📜 **Certificate Management**
- **One-to-Many Relationship**: Multiple certificates per user
- **Template System**: Customizable certificate templates
- **PSSR Certificate**: Exact replica of Bangladesh Government PSSR design
- **Certificate Details**: Complete course information, validity, application ID

### 📤 **Multi-Format Export**
- **PDF Export**: High-quality PDF with Bengali font support (mPDF)
- **Word Export**: Professional .docx format (PHPWord)
- **Image Export**: PNG format with multiple fallback methods
- **Signed PDFs**: Digital signatures and official seals

### 📦 **Bulk Operations**
- **Bulk Export**: Export multiple certificates as ZIP files
- **Flexible Selection**: All certificates, user-specific, or custom selection
- **Multiple Formats**: PDF, Word, Image, or all formats combined
- **Progress Tracking**: Real-time export status

### 📧 **Email Integration**
- **Certificate Delivery**: Send certificates directly via email
- **Professional Templates**: HTML email templates with certificate details
- **Multiple Attachments**: Support for PDF, Word, and Image formats
- **Customizable Messages**: Personalized email content

### 🔒 **Security Features**
- **File Upload Security**: Strict validation and content checking
- **Directory Protection**: .htaccess files prevent direct access
- **CSRF Protection**: Cross-site request forgery prevention
- **Rate Limiting**: Brute force attack protection
- **Security Headers**: XSS, clickjacking, and content-type protection

### 🎨 **User Interface**
- **Responsive Design**: Mobile-friendly Bootstrap 5 interface
- **Modern UI**: Clean, professional design with sidebar navigation
- **DataTables Integration**: Advanced table features (search, sort, pagination)
- **Interactive Elements**: Collapsible sidebar, progress indicators
- **Accessibility**: Screen reader friendly, keyboard navigation

## 📋 Requirements

### Server Requirements
- **PHP**: 7.4 or higher (8.0+ recommended)
- **MySQL**: 5.7 or higher (8.0+ recommended)
- **Apache**: 2.4+ with mod_rewrite enabled
- **Storage**: Minimum 100MB free space

### PHP Extensions
- **Required**: PDO, PDO_MySQL, GD, fileinfo, zip
- **Optional**: ImageMagick (for better image processing), mbstring

### Third-Party Libraries
- **mPDF**: PDF generation with Bengali font support
- **PHPWord**: Microsoft Word document generation
- **Bootstrap 5**: Responsive UI framework
- **DataTables**: Advanced table functionality
- **Font Awesome**: Icon library

## 🚀 Installation

### Method 1: XAMPP (Recommended for Development)

1. **Download and Install XAMPP**
   - Download from [https://www.apachefriends.org/](https://www.apachefriends.org/)
   - Install and start Apache and MySQL services

2. **Extract Application**
   ```bash
   # Extract the ZIP file to XAMPP htdocs directory
   # Windows: C:\xampp\htdocs\certificate_system
   # Linux/Mac: /opt/lampp/htdocs/certificate_system
   ```

3. **Database Setup**
   - Open phpMyAdmin: http://localhost/phpmyadmin
   - Create new database: `certificate_management_system`
   - Import the `database.sql` file

4. **Configuration**
   - Edit `includes/config.php` if needed (default settings work with XAMPP)
   - Ensure `uploads/`, `export/`, `logs/`, and `cache/` directories are writable

5. **Access Application**
   - URL: http://localhost/certificate_system
   - Default login: `superadmin` / `adminpass`

### Method 2: Shared Hosting

1. **Upload Files**
   - Upload all files to your hosting public_html directory
   - Ensure proper file permissions (755 for directories, 644 for files)

2. **Database Setup**
   - Create MySQL database through hosting control panel
   - Import `database.sql` file
   - Update `includes/config.php` with your database credentials

3. **Directory Permissions**
   ```bash
   chmod 755 uploads/ export/ logs/ cache/
   chmod 644 includes/config.php
   ```

4. **Composer Dependencies** (if not included)
   ```bash
   composer install
   ```

### Method 3: VPS/Dedicated Server

1. **Install LAMP Stack**
   ```bash
   # Ubuntu/Debian
   sudo apt update
   sudo apt install apache2 mysql-server php php-mysql php-gd php-zip php-mbstring
   
   # Enable Apache modules
   sudo a2enmod rewrite
   sudo systemctl restart apache2
   ```

2. **Upload and Configure**
   - Upload files to `/var/www/html/certificate_system/`
   - Set proper ownership: `sudo chown -R www-data:www-data /var/www/html/certificate_system/`
   - Configure virtual host if needed

3. **Database Setup**
   ```bash
   mysql -u root -p
   CREATE DATABASE certificate_management_system;
   # Import database.sql
   ```

## ⚙️ Configuration

### Database Configuration
Edit `includes/config.php`:
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'certificate_management_system');
define('DB_USER', 'your_username');
define('DB_PASS', 'your_password');
```

### Email Configuration
For email functionality, configure your server's mail settings or use SMTP:
```php
// In send_email.php, you can modify the mail headers
// For SMTP, consider using PHPMailer library
```

### File Upload Limits
Adjust in `.htaccess` or `php.ini`:
```ini
upload_max_filesize = 2M
post_max_size = 8M
max_execution_time = 300
```

## 👤 Default Admin Account

- **Username**: `superadmin`
- **Password**: `adminpass`
- **Role**: Super Admin

**⚠️ Important**: Change the default password immediately after installation!

## 📖 Usage Guide

### 1. Admin Management (Super Admin Only)
- Navigate to "Manage Admins"
- Add new admin accounts with appropriate roles
- Assign permissions: Super Admin, Admin, or Editor

### 2. User Management
- Go to "Manage Users"
- Add new users with complete profile information
- Upload user photos (JPG/PNG, max 2MB)
- Edit or delete user records

### 3. Certificate Management
- Access "Manage Certificates"
- Create certificates for existing users
- Select appropriate certificate template
- Fill in course details, validity, and application information

### 4. Signature & Seal Management
- Upload official signatures and seals
- Support for transparent PNG images
- Used for signed PDF generation

### 5. Export Options
- **Individual Export**: PDF, Word, Image, or Signed PDF
- **Bulk Export**: Multiple certificates as ZIP files
- **Email Delivery**: Send certificates directly to recipients

### 6. Security Features
- Regular password changes
- Monitor failed login attempts
- Review security logs in `logs/` directory

## 🗂️ Directory Structure

```
certificate_system/
├── admin/                  # Admin panel files
│   ├── dashboard.php      # Main dashboard
│   ├── manage_users.php   # User management
│   ├── manage_certificates.php # Certificate management
│   ├── bulk_export.php    # Bulk export functionality
│   ├── manage_signatures.php # Signature management
│   ├── send_email.php     # Email functionality
│   └── ...
├── certificates/          # Certificate export scripts
│   ├── export_pdf.php     # PDF generation
│   ├── export_word.php    # Word generation
│   └── export_image.php   # Image generation
├── includes/              # Core system files
│   ├── config.php         # Database configuration
│   ├── database.php       # Database connection
│   ├── auth.php          # Authentication functions
│   └── security.php      # Security functions
├── templates/             # Certificate templates
│   └── pssr_certificate.php # PSSR template
├── uploads/               # User uploaded files
│   ├── photos/           # User photos
│   └── signatures/       # Signature images
├── export/                # Generated export files
├── logs/                  # Security and error logs
├── cache/                 # Temporary cache files
├── vendor/                # Composer dependencies
├── libs/                  # Third-party libraries
├── database.sql           # Database schema
├── index.php             # Login page
└── README.md             # This file
```

## 🔧 Troubleshooting

### Common Issues

1. **Database Connection Error**
   - Check database credentials in `includes/config.php`
   - Ensure MySQL service is running
   - Verify database exists and user has proper permissions

2. **File Upload Issues**
   - Check directory permissions (uploads/ should be writable)
   - Verify PHP upload limits in `.htaccess` or `php.ini`
   - Ensure file types are allowed (JPG, PNG only)

3. **PDF Generation Problems**
   - Verify mPDF library is properly installed
   - Check PHP memory limit (increase if needed)
   - Ensure temp directory is writable

4. **Email Not Working**
   - Configure server mail settings
   - Check spam folders
   - Consider using SMTP instead of PHP mail()

5. **Permission Denied Errors**
   - Set proper file permissions: `chmod 755` for directories, `chmod 644` for files
   - Ensure web server has write access to uploads/, export/, logs/, cache/

### Debug Mode
Enable debug mode by editing `includes/config.php`:
```php
define('DEBUG_MODE', true);
ini_set('display_errors', 1);
error_reporting(E_ALL);
```

## 🔒 Security Considerations

1. **Change Default Credentials**: Immediately change the default admin password
2. **Regular Updates**: Keep PHP, MySQL, and libraries updated
3. **Backup Strategy**: Regular database and file backups
4. **SSL Certificate**: Use HTTPS in production environments
5. **File Permissions**: Restrict access to sensitive directories
6. **Monitor Logs**: Regularly check security and error logs

## 📞 Support

For technical support or questions:
- Check the troubleshooting section above
- Review error logs in `logs/` directory
- Ensure all requirements are met
- Verify file permissions and directory structure

## 📄 License

This Certificate Management System is provided as-is for educational and commercial use. Please ensure compliance with local regulations regarding digital certificates and data protection.

## 🏗️ Technical Architecture

### Backend
- **PHP 7.4+**: Server-side logic and processing
- **MySQL 5.7+**: Relational database for data storage
- **PDO**: Database abstraction layer for security

### Frontend
- **Bootstrap 5**: Responsive CSS framework
- **jQuery**: JavaScript library for DOM manipulation
- **DataTables**: Advanced table functionality
- **Font Awesome**: Icon library

### Libraries
- **mPDF**: PDF generation with Unicode support
- **PHPWord**: Microsoft Word document generation
- **Composer**: Dependency management

### Security
- **CSRF Protection**: Cross-site request forgery prevention
- **Input Validation**: Comprehensive data sanitization
- **File Upload Security**: Content-type verification and restrictions
- **Rate Limiting**: Brute force attack prevention
- **Security Headers**: XSS and clickjacking protection

---

**Certificate Management System v2.0**  
*Professional Certificate Generation and Management Solution*

