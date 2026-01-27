# CPD Inventory System - Implementation Guide

## 🚀 Step-by-Step Implementation

This guide will help you set up the CPD Inventory System from scratch in 5 simple steps.

---

## **STEP 1: Database Setup**

### 1.1 Create Database
```sql
-- Open MySQL command line or phpMyAdmin
CREATE DATABASE cpd_inventory_system;
USE cpd_inventory_system;
```

### 1.2 Import Database Schema
```bash
# Using MySQL command line
mysql -u root -p cpd_inventory_system < database/schema.sql

# Or using phpMyAdmin:
# 1. Open phpMyAdmin
# 2. Select "cpd_inventory_system" database
# 3. Click "Import" tab
# 4. Choose "database/schema.sql" file
# 5. Click "Go"
```

### 1.3 Verify Database
After import, you should have these tables:
- `users` - User accounts and roles
- `rfqs` - Request for Quotations
- `supplier_quotations` - Supplier bids
- `inventory_items` - Property and supplies
- `bac_resolutions` - BAC decisions
- And 15+ other supporting tables

---

## **STEP 2: Configuration Setup**

### 2.1 Update Database Configuration
Edit `config/config.php` and update these lines:

```php
// Database Configuration
define('DB_HOST', 'localhost');        // Your database host
define('DB_NAME', 'cpd_inventory_system'); // Database name
define('DB_USER', 'root');             // Your database username
define('DB_PASS', '');                 // Your database password
```

### 2.2 Update Security Settings
Edit `config/config.php` and update security keys:

```php
// Security Configuration
define('ENCRYPTION_KEY', 'your-unique-encryption-key-here');
define('SALT', 'your-unique-salt-here');
```

### 2.3 Update Agency Information
Edit `config/config.php` and update agency details:

```php
// System Information
define('AGENCY_NAME', 'Your Agency Name');
define('AGENCY_ADDRESS', 'Your Agency Address');
define('AGENCY_CONTACT', 'Your Contact Information');
```

### 2.4 File Permissions
Set proper permissions for uploads directory:

```bash
# On Windows (via XAMPP)
# Right-click on "uploads" folder → Properties → Security
# Grant "Full Control" to IUSR and IIS_IUSRS

# On Linux/Mac
chmod -R 755 uploads/
chmod -R 777 uploads/documents/
chmod -R 777 uploads/images/
```

---

## **STEP 3: Web Server Setup**

### 3.1 XAMPP Setup (Recommended for Windows)
1. **Install XAMPP** from https://www.apachefriends.org/
2. **Start Apache and MySQL** services
3. **Place project** in `C:\xampp\htdocs\cpd inventory system\`
4. **Access via**: http://localhost/cpd%20inventory%20system/

### 3.2 Alternative Web Servers

#### Apache Configuration
```apache
# Create virtual host in httpd-vhosts.conf
<VirtualHost *:80>
    DocumentRoot "C:/xampp/htdocs/cpd inventory system"
    ServerName cpd.local
    <Directory "C:/xampp/htdocs/cpd inventory system">
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

#### Nginx Configuration
```nginx
server {
    listen 80;
    server_name cpd.local;
    root "C:/xampp/htdocs/cpd inventory system";
    index index.php index.html;
    
    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }
    
    location ~ \.php$ {
        fastcgi_pass 127.0.0.1:9000;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
        include fastcgi_params;
    }
}
```

### 3.3 PHP Requirements
Ensure your PHP installation has:
- PHP 8.0 or higher
- MySQLi extension
- PDO MySQL extension
- GD library (for images)
- File upload support
- Session support

---

## **STEP 4: System Access & Login**

### 4.1 Access the System
Open your web browser and navigate to:
```
http://localhost/cpd%20inventory%20system/login.php
```

### 4.2 Demo Accounts
Use these accounts to test different user roles:

| Username | Password | Role | Dashboard |
|----------|----------|------|-----------|
| admin | password | System Administrator | Main Dashboard |
| propofficer | password | Property Officer | Property Dashboard |
| supofficer | password | Supply Officer | Supply Dashboard |
| bacchairman | password | BAC Chairman | BAC Dashboard |
| depthead | password | Department Head | Dept Dashboard |
| budgetofficer | password | Budget Officer | Budget Dashboard |

### 4.3 First Login
1. **Enter username**: `admin`
2. **Enter password**: `password`
3. **Click "Login"**
4. **You'll be redirected** to the Administrator Dashboard

### 4.4 Test Different Roles
1. **Logout** from current session
2. **Login with different demo accounts**
3. **Verify role-specific dashboards** load correctly
4. **Check navigation menus** are role-appropriate

---

## **STEP 5: System Testing & Verification**

### 5.1 Basic Functionality Tests

#### Test User Management
1. **Login as Administrator**
2. **Navigate to Users** section
3. **Create a new user** with different role
4. **Login with new user** to verify access

#### Test Inventory Management
1. **Login as Property Officer**
2. **Navigate to Property Cards**
3. **Add a new property item**
4. **Create a PAR** for the property
5. **Verify property tracking** works

#### Test Supply Management
1. **Login as Supply Officer**
2. **Navigate to Stock Cards**
3. **Add supply items**
4. **Create an ICS** for supplies
5. **Test stock level** monitoring

#### Test Procurement Process
1. **Login as Department Head**
2. **Create a Purchase Request (PR)**
3. **Login as BAC Chairman**
4. **Create RFQ** from the PR
5. **Test quotation evaluation** process

### 5.2 Government Forms Testing

#### Test PAR Generation
1. **Login as Property Officer**
2. **Navigate to PAR Form**
3. **Fill out the form** with property items
4. **Print the PAR** to verify layout
5. **Check government compliance** formatting

#### Test ICS Generation
1. **Login as Supply Officer**
2. **Navigate to ICS Form**
3. **Create ICS** for consumable items
4. **Verify stock level** updates
5. **Print the ICS** for testing

#### Test BAC Resolution
1. **Login as BAC Chairman**
2. **Navigate to BAC Evaluation**
3. **Evaluate supplier quotations**
4. **Generate BAC Resolution**
5. **Verify government format** compliance

### 5.3 Security Testing

#### Test Role-Based Access
1. **Login as regular user**
2. **Try to access admin URLs** directly
3. **Verify access is denied**
4. **Test session timeout** functionality

#### Test Input Validation
1. **Try to submit forms** with invalid data
2. **Test XSS protection** with script tags
3. **Verify SQL injection** protection
4. **Check file upload** restrictions

### 5.4 Performance Testing

#### Test Database Performance
1. **Add 100+ inventory items**
2. **Test search functionality**
3. **Verify page load times**
4. **Check memory usage**

#### Test Concurrent Users
1. **Open multiple browsers**
2. **Login with different users**
3. **Perform simultaneous operations**
4. **Verify system stability**

---

## **🎯 Post-Implementation Checklist**

### ✅ Database Verification
- [ ] All tables created successfully
- [ ] Sample data imported
- [ ] Foreign key constraints working
- [ ] Indexes properly created

### ✅ Configuration Verification
- [ ] Database connection working
- [ ] File permissions set correctly
- [ ] Security keys updated
- [ ] Agency information configured

### ✅ Functionality Verification
- [ ] Login system working
- [ ] Role-based access working
- [ ] Dashboard redirection working
- [ ] Navigation menus correct

### ✅ Government Compliance
- [ ] PAR format compliant
- [ ] ICS format compliant
- [ ] BAC Resolution format compliant
- [ ] RA 9184 compliance verified

### ✅ Security Verification
- [ ] Session management working
- [ ] Input validation working
- [ ] File upload restrictions working
- [ ] Role-based access enforced

---

## **🚨 Troubleshooting**

### Common Issues & Solutions

#### Database Connection Error
```
Error: "Database connection failed"
Solution: Check database credentials in config/config.php
```

#### File Upload Error
```
Error: "File upload failed"
Solution: Check uploads folder permissions
```

#### Session Issues
```
Error: "Session not working"
Solution: Check session configuration and folder permissions
```

#### Blank Page
```
Error: "White screen of death"
Solution: Enable PHP error reporting in config.php
```

#### CSS/JS Not Loading
```
Error: "Styling not applied"
Solution: Check file paths and web server configuration
```

---

## **📞 Support & Resources**

### Documentation
- **System Manual**: Check `docs/` folder
- **API Documentation**: Available for developers
- **User Guides**: Role-specific guides available

### Technical Support
- **Email**: support@cpd.gov.ph
- **Phone**: (02) XXXX-XXXX
- **Help Desk**: Available during office hours

### Training Resources
- **Video Tutorials**: Available on YouTube
- **Webinar Sessions**: Monthly training sessions
- **User Manuals**: Downloadable PDF guides

---

## **🎉 Congratulations!**

You have successfully implemented the CPD Inventory System! The system is now ready for:

- ✅ **Property Management**
- ✅ **Supply Management** 
- ✅ **Procurement Processing**
- ✅ **Budget Monitoring**
- ✅ **Government Reporting**
- ✅ **Audit Compliance**

The system is **RA 9184 compliant**, **COA ready**, and **Data Privacy Act compliant**.

**Next Steps:**
1. Customize agency information
2. Train users on their specific roles
3. Import existing inventory data
4. Set up regular backup procedures
5. Schedule periodic system maintenance

**🇵🇭 Bagong Pilipinas: Maka-Bayan, Makatao, Makakalikasan 🇵🇭**
