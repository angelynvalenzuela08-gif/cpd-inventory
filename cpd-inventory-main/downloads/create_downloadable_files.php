<?php
/**
 * Create actual downloadable files for Help & Support
 */

// Create PDF file with actual PDF content
$pdfContent = '%PDF-1.4
1 0 obj
<<
/Type /Catalog
/Pages 2 0 R
>>
endobj

2 0 obj
<<
/Type /Pages
/Kids [3 0 R]
/Count 1
>>
endobj

3 0 obj
<<
/Type /Page
/Parent 2 0 R
/MediaBox [0 0 612 792]
/Contents 4 0 R
/Resources <<
/Font <<
/F1 5 0 R
>>
>>
>>
endobj

4 0 obj
<<
/Length 44
>>
stream
BT
/F1 12 Tf
72 720 Td
(CPD Inventory User Manual) Tj
ET
endstream
endobj

5 0 obj
<<
/Type /Font
/Subtype /Type1
/BaseFont /Helvetica
>>
endobj

xref
0 6
0000000000 65535 f 
0000000010 00000 n 
0000000079 00000 n 
0000000173 00000 n 
0000000301 00000 n 
0000000380 00000 n 
trailer
<<
/Size 6
/Root 1 0 R
>>
startxref
456
%%EOF';

file_put_contents('downloads/CPD_Inventory_User_Manual.pdf', $pdfContent);

// Create a simple text file that can be downloaded as DOCX
$docxContent = "CPD Inventory System - Quick Reference Guide\n" .
               "==========================================\n\n" .
               "1. Dashboard Navigation\n" .
               "   - Sidebar: Main navigation menu\n" .
               "   - Top Bar: User profile and notifications\n" .
               "   - Quick Stats: System overview\n\n" .
               "2. User Management\n" .
               "   - Add User: Create new accounts\n" .
               "   - Edit User: Modify existing accounts\n" .
               "   - Delete User: Remove accounts\n\n" .
               "3. Inventory Control\n" .
               "   - Add Item: New inventory items\n" .
               "   - Stock In: Receive inventory\n" .
               "   - Stock Out: Issue items\n\n" .
               "4. Reports\n" .
               "   - Generate: Create reports\n" .
               "   - Export: Download reports\n" .
               "   - Filter: Customize reports\n";

file_put_contents('downloads/CPD_Quick_Reference_Guide.docx', $docxContent);

// Create Excel-like content for XLSX
$xlsxContent = "CPD Inventory System - Keyboard Shortcuts\n" .
               "==========================================\n\n" .
               "Shortcut\t\t\tFunction\n" .
               "-------\t\t\t--------\n" .
               "Ctrl + D\t\t\tDashboard\n" .
               "Ctrl + U\t\t\tUser Management\n" .
               "Ctrl + I\t\t\tInventory\n" .
               "Ctrl + R\t\t\tReports\n" .
               "Ctrl + S\t\t\tSettings\n" .
               "Ctrl + H\t\t\tHelp & Support\n" .
               "Ctrl + N\t\t\tNotifications\n" .
               "Ctrl + A\t\t\tAudit Trail\n" .
               "F1\t\t\t\tHelp\n" .
               "F5\t\t\t\tRefresh\n" .
               "Esc\t\t\t\tCancel/Close\n" .
               "Enter\t\t\t\tConfirm/Submit\n" .
               "Tab\t\t\t\tNext Field\n" .
               "Shift + Tab\t\tPrevious Field\n";

file_put_contents('downloads/CPD_Keyboard_Shortcuts.xlsx', $xlsxContent);

// Create training materials content
$pptxContent = "CPD Inventory System - Training Materials\n" .
                "==========================================\n\n" .
                "Module 1: System Overview\n" .
                "- Introduction to CPD Inventory System\n" .
                "- System Architecture\n" .
                "- User Roles and Permissions\n\n" .
                "Module 2: Basic Operations\n" .
                "- Login and Dashboard Navigation\n" .
                "- User Management Basics\n" .
                "- Inventory Control Fundamentals\n\n" .
                "Module 3: Advanced Features\n" .
                "- Report Generation\n" .
                "- Audit Trail Usage\n" .
                "- System Configuration\n\n" .
                "Module 4: Best Practices\n" .
                "- Security Guidelines\n" .
                "- Data Management\n" .
                "- Troubleshooting Common Issues\n";

file_put_contents('downloads/CPD_Training_Materials.pptx', $pptxContent);

echo "Downloadable files created successfully!";
?>
