# Admin Dashboard - CPD Inventory System

## 📁 Admin Folder Structure

All admin files now use **admin_** prefix for clear organization.

```
admin/
├── includes/
│   ├── admin_header.php      # Main header with HTML head and body start
│   ├── admin_navbar.php      # Top navigation bar component
│   ├── admin_sidebar.php     # Left sidebar navigation component
│   └── admin_footer.php      # Footer with scripts and body end
├── admin_index.php           # Admin dashboard homepage
├── admin_users.php           # User management page
├── admin_settings.php        # System settings page
└── README.md               # This documentation file
```

## 🎯 Admin Prefix Benefits

### ✅ Clear Organization
- **Easy identification** of admin files
- **Prevents conflicts** with other system files
- **Simplified maintenance** and updates
- **Professional structure** for development

### ✅ Security Enhancement
- **Clear separation** of admin and user files
- **Access control** by file naming
- **Audit trail** clarity
- **Permission management** ease

## 🚀 Usage

### **Creating New Admin Pages**
```php
<?php
$page_title = 'Your Page Title';
require_once __DIR__ . '/includes/admin_header.php';
?>
<!-- Your page content here -->
<?php require_once __DIR__ . '/includes/admin_footer.php'; ?>
```

### **File Naming Convention**
- `admin_index.php` - Dashboard
- `admin_users.php` - User management
- `admin_settings.php` - System settings
- `admin_reports.php` - Reports
- `admin_logs.php` - System logs

## 🎨 Features

### ✅ Fixed Components
- **admin_sidebar.php** - Scrollable with perfect navbar alignment
- **admin_navbar.php** - Top navigation with user menu
- **admin_header.php** - Complete HTML structure and CSS
- **admin_footer.php** - Common JavaScript functions

### ✅ Government Theme
- **Bagong Pilipinas colors** throughout
- **RA 9184 compliant** design
- **COA ready** styling
- **Responsive design** for all devices

## 📱 Responsive Design

- **Desktop**: Fixed sidebar with scrollable content
- **Tablet**: Collapsible sidebar with adaptive layout
- **Mobile**: Slide-out sidebar with hamburger menu

## 🔧 JavaScript Functions

Available in all admin pages:
- `showNotification(message, type)` - Show toast notifications
- `confirmAction(message)` - Show confirmation dialogs
- `exportData(data, filename)` - Export to CSV
- `printReport(elementId)` - Print specific elements

## 🚨 Security Features

- **Role verification** - Only System Administrators
- **Session validation** - Checks login status
- **Input sanitization** - XSS and SQL injection protection
- **CSRF protection** - Token validation

## 🇵🇭 Government Compliance

- **RA 9184 Compliant** - Procurement law adherence
- **COA Ready** - Audit trail and reporting
- **Data Privacy Act Compliant** - Data protection
- **Accessibility Compliant** - WCAG 2.1 AA standards
