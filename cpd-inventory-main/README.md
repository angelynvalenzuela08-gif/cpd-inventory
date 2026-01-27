# CPD Inventory System

A comprehensive Computer Property and Devices Inventory Management System for Philippine government agencies, compliant with RA 9184 (Government Procurement Act), COA regulations, and Data Privacy Act.

## 🇵🇭 Bagong Pilipinas Theme

This system features the official Philippine government color palette:
- **Philippine Blue** (#0055A4) - Primary actions and navigation
- **Crimson Red** (#BF0D3E) - Secondary actions and alerts
- **Golden Yellow** (#FCD116) - Accent elements and highlights
- **White** (#FFFFFF) - Clean backgrounds and text

## 🚀 Features

### 📋 Complete Database Schema
- **20 comprehensive tables** with proper relationships
- **Foreign key constraints** and indexes for data integrity
- **JSON fields** for flexible specifications storage
- **Government-specific tables** (Fund Clusters, Responsibility Centers, BAC Resolutions)
- **Audit trail** for complete transparency

### 👥 User Management & Authentication
- **6 distinct user roles** with specific permissions:
  - System Administrator
  - Property Officer
  - Supply Officer
  - BAC Chairman
  - Department Head
  - Budget Officer
- **Role-based access control (RBAC)** implementation
- **Secure session management** with CSRF protection
- **Password hashing** and security best practices

### 🏢 Procurement Workflow
- **Purchase Request (PR)** creation and approval
- **Request for Quotation (RFQ)** with supplier management
- **Supplier quotation submission** with document uploads
- **BAC Evaluation system** with automated scoring
- **BAC Resolution generation** following government templates
- **Purchase Order (PO)** creation and tracking
- **Contract management** and delivery tracking

### 📦 Inventory Management
- **Dual tracking system**:
  - **Stock numbers** for consumables
  - **Property numbers** for assets
- **Barcode/QR code support** for easy tracking
- **Electronic devices tracking** with detailed specifications
- **Maintenance logs** for equipment lifecycle management
- **Physical count reconciliation** with variance reporting

### 📊 Reporting Module
All standard government forms included:
- **Inventory Custodian Slip (ICS)**
- **Property Acknowledgement Receipt (PAR)**
- **Report of Supplies & Materials Issued (RSMI)**
- **BAC Resolutions**
- **Abstract of Bids**
- **Purchase Orders**

### 🔒 Security & Compliance
- **RA 9184 Compliant** - Full government procurement law compliance
- **COA Compliant** - Audit-ready financial reporting
- **Data Privacy Act Compliant** - Personal data protection
- **Complete audit trail** for all transactions
- **Role-based access control** for data security

## 🛠️ Technology Stack

### Backend
- **PHP 8.0+** with Object-Oriented Programming
- **MySQL 8.0+** database
- **MVC Architecture** for clean code organization
- **PDO** for secure database operations

### Frontend
- **TailwindCSS** for modern, responsive design
- **Alpine.js** for interactive components
- **Font Awesome** for professional icons
- **Bagong Pilipinas Theme** with government colors

### Additional Features
- **PDF generation** for government forms
- **Email notifications** for workflow updates
- **File upload handling** for supplier documents
- **Barcode generation** for asset tracking
- **Session management** with security best practices

## 📁 Project Structure

```
cpd-inventory-system/
├── database/
│   └── schema.sql              # Complete database schema
├── config/
│   ├── database.php            # Database configuration
│   └── config.php              # System configuration
├── controllers/
│   ├── AuthController.php      # Authentication logic
│   └── [Other controllers]     # Business logic controllers
├── models/
│   ├── User.php                # User model
│   ├── RFQ.php                 # RFQ model
│   ├── SupplierQuotation.php   # Supplier quotation model
│   ├── Inventory.php           # Inventory management
│   └── BACResolution.php       # BAC resolution model
├── views/
│   ├── auth/                   # Authentication views
│   ├── dashboard/              # Dashboard views
│   ├── inventory/              # Inventory management views
│   ├── procurement/            # Procurement workflow views
│   ├── reports/                # Government forms views
│   └── [Other view folders]    # Additional UI components
├── assets/
│   ├── css/
│   │   └── bagong-pilipinas.css # Government theme
│   ├── js/                     # JavaScript files
│   └── images/                 # System images
├── uploads/
│   ├── documents/              # Uploaded documents
│   └── images/                 # Uploaded images
├── includes/
│   └── helpers.php             # Helper functions
├── logs/                       # System logs
└── docs/                       # Documentation
```

## 🚀 Installation

### Prerequisites
- PHP 8.0 or higher
- MySQL 8.0 or higher
- Apache/Nginx web server
- Composer (for dependency management)

### Step 1: Database Setup
1. Create a MySQL database named `cpd_inventory_system`
2. Import the database schema:
   ```sql
   mysql -u username -p cpd_inventory_system < database/schema.sql
   ```

### Step 2: Configuration
1. Copy `config/config.php` and update database credentials:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_NAME', 'cpd_inventory_system');
   define('DB_USER', 'your_username');
   define('DB_PASS', 'your_password');
   ```

### Step 3: Web Server Setup
1. Point your web server to the project root
2. Ensure `uploads/` directory is writable
3. Configure URL rewriting if needed

### Step 4: Access the System
1. Open your browser and navigate to `http://localhost/cpd-inventory-system`
2. Login with default credentials:
   - **Username**: `admin`
   - **Password**: `password`

## 👥 User Roles & Permissions

### System Administrator
- Full system access
- User management
- System configuration
- All module access

### Property Officer
- Property management
- PAR generation
- Asset tracking
- Property reports

### Supply Officer
- Supply inventory
- Stock management
- ICS generation
- Supply reports

### BAC Chairman
- BAC processes
- Quotation evaluation
- Resolution approval
- Procurement oversight

### Department Head
- PR creation
- Department requests
- Budget monitoring
- Report approval

### Budget Officer
- Fund management
- Budget allocation
- Financial reports
- Expenditure tracking

## 📋 RFQ Module Features

### Complete RFQ Form
- **Government-compliant** RFQ template
- **Bid opening** schedule management
- **Pre-bid conference** coordination
- **Terms & conditions** with RA 9184 compliance

### Supplier Quotation Submission
- **Online portal** for supplier submissions
- **Document upload** for required certificates:
  - PhilGEPS Registration
  - Business Permit
  - DTI/SEC Registration
  - BIR Registration
  - Financial Statements
- **Responsive design** for mobile access

### BAC Evaluation System
- **Automated scoring** based on:
  - Price (40%)
  - Technical compliance (30%)
  - Delivery terms (20%)
  - Warranty (10%)
- **Comparative analysis** of all quotations
- **Winner recommendation** with detailed justification

## 📦 Inventory Management Features

### Dual Tracking System
- **Stock Cards** for consumables with quantity tracking
- **Property Cards** for assets with lifecycle management
- **Automatic numbering** for both systems
- **Cross-referencing** between systems

### Electronic Device Management
- **Detailed specifications** storage (CPU, RAM, storage, etc.)
- **Maintenance scheduling** and logging
- **Warranty tracking** with expiration alerts
- **Network information** (IP addresses, MAC addresses)

### Physical Inventory
- **Scheduled counts** (annual, semi-annual, quarterly)
- **Variance reporting** with investigation tracking
- **Adjustment processing** with approval workflow
- **Reconciliation reports** for audit purposes

## 📊 Government Forms

### Property Acknowledgement Receipt (PAR)
- **COA-compliant** PAR template
- **Automatic numbering** system
- **Property item selection** from inventory
- **Signature lines** for proper authorization
- **Print-ready** format with government seals

### Inventory Custodian Slip (ICS)
- **Consumable tracking** for supplies
- **Batch issuance** capabilities
- **Custodian assignment** and tracking
- **Automatic stock level** updates

### Report of Supplies & Materials Issued (RSMI)
- **Period-based reporting** (monthly, quarterly)
- **Consumption analysis** and trends
- **Budget utilization** tracking
- **Forecasting capabilities**

## 🔒 Security Features

### Authentication & Authorization
- **Secure password hashing** with bcrypt
- **Session management** with timeout protection
- **CSRF tokens** for form protection
- **Input sanitization** and validation
- **SQL injection prevention** with prepared statements

### Audit Trail
- **Complete activity logging** for all users
- **Data change tracking** with before/after values
- **IP address and user agent** recording
- **Searchable audit logs** for investigations

### Data Privacy
- **Personal data protection** compliance
- **Role-based data access** restrictions
- **Secure file uploads** with validation
- **Data encryption** for sensitive information

## 📈 Reporting & Analytics

### Dashboard Analytics
- **Real-time statistics** for inventory levels
- **Procurement status** tracking
- **Budget utilization** monitoring
- **Low stock alerts** and notifications

### Custom Reports
- **Flexible date ranges** for reporting
- **Multiple export formats** (PDF, Excel)
- **Automated scheduling** for periodic reports
- **Email delivery** capabilities

### Compliance Reports
- **COA-ready financial statements**
- **RA 9184 compliance documentation**
- **Audit trail reports**
- **Data privacy impact assessments**

## 🎨 UI/UX Features

### Bagong Pilipinas Theme
- **Government color palette** implementation
- **Professional design** suitable for official use
- **Accessibility compliance** (WCAG 2.1 AA)
- **Responsive design** for all devices
- **Print-friendly** layouts for forms

### User Experience
- **Intuitive navigation** with clear menus
- **Search and filter** capabilities
- **Bulk operations** for efficiency
- **Real-time updates** without page refresh
- **Progressive enhancement** for better performance

## 🔄 Workflow Integration

### End-to-End Procurement
1. **Purchase Request** creation and approval
2. **RFQ publication** and supplier notification
3. **Quotation submission** and evaluation
4. **BAC Resolution** generation and approval
5. **Purchase Order** creation and award
6. **Delivery and acceptance** processing
7. **Property recording** and inventory update

### Inventory Lifecycle
1. **Item acquisition** and recording
2. **Property assignment** and tracking
3. **Maintenance scheduling** and logging
4. **Transfer and disposal** processing
5. **Physical counting** and reconciliation
6. **Report generation** and analysis

## 📞 Support & Maintenance

### System Maintenance
- **Daily backups** of database and files
- **Log monitoring** and error tracking
- **Performance optimization** and tuning
- **Security updates** and patching

### User Support
- **Comprehensive documentation** and user guides
- **Training materials** for all user roles
- **Video tutorials** for common tasks
- **Help desk integration** for support tickets

## 📜 Legal & Compliance

### RA 9184 Compliance
- **Government procurement act** adherence
- **Competitive bidding** requirements
- **Transparency and accountability** measures
- **Anti-corruption** safeguards

### COA Compliance
- **Commission on Audit** standards
- **Financial reporting** requirements
- **Asset management** guidelines
- **Audit trail** maintenance

### Data Privacy Act
- **Personal data protection** compliance
- **Data processing** transparency
- **User consent** management
- **Data breach** protocols

## 🚀 Future Enhancements

### Planned Features
- **Mobile application** for field operations
- **API integration** with other government systems
- **Advanced analytics** with AI-powered insights
- **Blockchain integration** for enhanced security
- **Cloud deployment** options

### Scalability Considerations
- **Multi-agency support** for shared services
- **Load balancing** for high-traffic scenarios
- **Database optimization** for large datasets
- **Caching strategies** for improved performance

## 📄 License

This project is developed for Philippine government agencies and follows government open-source policies. Please refer to the LICENSE file for specific terms and conditions.

## 🤝 Contributing

Contributions are welcome from government agencies and developers. Please follow the established coding standards and security protocols when submitting changes.

## 📞 Contact

For technical support, questions, or contributions:
- **Email**: support@cpd.gov.ph
- **Phone**: (02) XXXX-XXXX
- **Address**: C.P. Garcia Avenue, UP Campus, Diliman, Quezon City

---

**© 2024 Commission on Higher Education. All rights reserved.**
**Bagong Pilipinas: Maka-Bayan, Makatao, Makakalikasan**
