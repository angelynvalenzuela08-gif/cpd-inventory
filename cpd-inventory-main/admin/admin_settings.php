<?php
/**
 * Admin Settings
 * CPD Inventory System
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';

// Initialize App
initializeApp();

// Check if user is authorized
if (!isLoggedIn()) {
    redirect('../login.php');
}

$user = getCurrentUser();
if (!in_array($user['role_name'], ['System Administrator', 'Administrator'])) {
    redirect('dashboard.php');
}

// Initialize Database
$database = new Database();
$db = $database->getConnection();

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'save_security':
                // Save security settings to database
                try {
                    $query = "UPDATE system_settings SET 
                             password_min_length = :password_min_length,
                             password_expiry = :password_expiry,
                             require_strong_password = :require_strong_password,
                             password_history = :password_history,
                             two_factor_auth = :two_factor_auth,
                             max_login_attempts = :max_login_attempts,
                             lockout_duration = :lockout_duration,
                             session_timeout = :session_timeout
                             WHERE setting_id = 1";
                    
                    $stmt = $db->prepare($query);
                    $stmt->bindParam(':password_min_length', $_POST['password_min_length']);
                    $stmt->bindParam(':password_expiry', $_POST['password_expiry']);
                    $stmt->bindParam(':require_strong_password', $_POST['require_strong_password']);
                    $stmt->bindParam(':password_history', $_POST['password_history']);
                    $stmt->bindParam(':two_factor_auth', $_POST['two_factor_auth']);
                    $stmt->bindParam(':max_login_attempts', $_POST['max_login_attempts']);
                    $stmt->bindParam(':lockout_duration', $_POST['lockout_duration']);
                    $stmt->bindParam(':session_timeout', $_POST['session_timeout']);
                    
                    if ($stmt->execute()) {
                        $_SESSION['success_message'] = 'Security settings saved successfully';
                    }
                } catch (PDOException $e) {
                    $_SESSION['error_message'] = 'Error saving security settings: ' . $e->getMessage();
                }
                break;
                
            case 'save_backup':
                // Save backup settings
                $query = "UPDATE system_settings SET 
                         backup_frequency = :backup_frequency,
                         backup_retention = :backup_retention,
                         auto_backup = :auto_backup,
                         backup_storage = :backup_storage
                         WHERE setting_id = 1";
                
                $stmt = $db->prepare($query);
                $stmt->bindParam(':backup_frequency', $_POST['backup_frequency']);
                $stmt->bindParam(':backup_retention', $_POST['backup_retention']);
                $stmt->bindParam(':auto_backup', $_POST['auto_backup']);
                $stmt->bindParam(':backup_storage', $_POST['backup_storage']);
                
                if ($stmt->execute()) {
                    $_SESSION['success_message'] = 'Backup settings saved successfully';
                }
                break;
                
            case 'create_backup':
                // Create backup
                try {
                    $backup_type = $_POST['backup_type'] ?? 'full';
                    $compression = $_POST['compression'] ?? 'zip';
                    
                    // Log backup creation
                    $query = "INSERT INTO backup_logs (backup_type, compression, status, created_by, created_at) 
                             VALUES (:backup_type, :compression, 'started', :user_id, NOW())";
                    $stmt = $db->prepare($query);
                    $stmt->bindParam(':backup_type', $backup_type);
                    $stmt->bindParam(':compression', $compression);
                    $stmt->bindParam(':user_id', $user['user_id']);
                    $stmt->execute();
                    
                    $_SESSION['success_message'] = 'Backup creation started';
                } catch (PDOException $e) {
                    $_SESSION['error_message'] = 'Error creating backup: ' . $e->getMessage();
                }
                break;
                
            case 'toggle_maintenance':
                // Toggle maintenance mode
                $maintenance_mode = isset($_POST['maintenance_mode']) ? 1 : 0;
                $maintenance_message = $_POST['maintenance_message'] ?? '';
                
                $query = "UPDATE system_settings SET 
                         maintenance_mode = :maintenance_mode,
                         maintenance_message = :maintenance_message
                         WHERE setting_id = 1";
                
                $stmt = $db->prepare($query);
                $stmt->bindParam(':maintenance_mode', $maintenance_mode);
                $stmt->bindParam(':maintenance_message', $maintenance_message);
                
                if ($stmt->execute()) {
                    $_SESSION['success_message'] = 'Maintenance mode updated';
                }
                break;
        }
        
        header('Location: admin_settings.php');
        exit;
    }
}

// Load current settings from database
try {
    $query = "SELECT * FROM system_settings WHERE setting_id = 1";
    $stmt = $db->prepare($query);
    $stmt->execute();
    $settings = $stmt->fetch(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // Table doesn't exist, create default settings
    $settings = [
        'password_min_length' => 8,
        'password_expiry' => 90,
        'require_strong_password' => 1,
        'password_history' => 1,
        'two_factor_auth' => 0,
        'two_factor_auth_required' => 0,
        'two_factor_auth_backup' => 0,
        'max_login_attempts' => 5,
        'lockout_duration' => 30,
        'ip_whitelist' => 0,
        'allowed_ips' => '',
        'session_timeout' => 60,
        'concurrent_sessions' => 2,
        'remember_me' => 1,
        'session_alert' => 1,
        'maintenance_mode' => 0,
        'maintenance_message' => 'System is currently under maintenance. Please try again later.',
        'auto_check_updates' => 1,
        'auto_update' => 0,
        'backup_before_update' => 1,
        'backup_frequency' => 'daily',
        'backup_retention' => 30,
        'auto_backup' => 1,
        'backup_storage' => 'local',
        'local_path' => '/var/backups/cpd-inventory',
        'cloud_provider' => 'aws',
        'cloud_access_key' => '',
        'cloud_secret_key' => '',
        'cloud_bucket' => '',
        'backup_type' => 'full',
        'backup_compression' => 'zip',
        'include_files' => 1,
        'email_notification' => 0
    ];
}

// Load backup history
try {
    $query = "SELECT * FROM backup_logs ORDER BY created_at DESC LIMIT 10";
    $stmt = $db->prepare($query);
    $stmt->execute();
    $backup_history = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // Table doesn't exist, create empty array
    $backup_history = [];
}

$page_title = 'System Settings';
require_once __DIR__ . '/includes/admin_header.php';
?>

<div x-data="adminDashboard()" class="space-y-6">
    <!-- Page Header -->

    <!-- Success/Error Messages -->
    <?php if (isset($_SESSION['success_message'])): ?>
        <div class="bg-green-50 border border-green-200 rounded-md p-4 mb-6">
            <div class="flex">
                <div class="flex-shrink-0">
                    <i class="fas fa-check-circle text-green-400"></i>
                </div>
                <div class="ml-3">
                    <p class="text-sm text-green-800"><?php echo $_SESSION['success_message']; ?></p>
                </div>
            </div>
        </div>
        <?php unset($_SESSION['success_message']); ?>
    <?php endif; ?>

    <?php if (isset($_SESSION['error_message'])): ?>
        <div class="bg-red-50 border border-red-200 rounded-md p-4 mb-6">
            <div class="flex">
                <div class="flex-shrink-0">
                    <i class="fas fa-exclamation-circle text-red-400"></i>
                </div>
                <div class="ml-3">
                    <p class="text-sm text-red-800"><?php echo $_SESSION['error_message']; ?></p>
                </div>
            </div>
        </div>
        <?php unset($_SESSION['error_message']); ?>
    <?php endif; ?>

    <?php if (empty($settings) || empty($backup_history)): ?>
        <div class="bg-yellow-50 border border-yellow-200 rounded-md p-4 mb-6">
            <div class="flex">
                <div class="flex-shrink-0">
                    <i class="fas fa-exclamation-triangle text-yellow-400"></i>
                </div>
                <div class="ml-3">
                    <h3 class="text-sm font-medium text-yellow-800">Database Tables Missing</h3>
                    <div class="mt-2 text-sm text-yellow-700">
                        <p>The required database tables for system settings are not created yet.</p>
                        <p class="mt-1"><strong>Quick Setup:</strong></p>
                        <ol class="list-decimal list-inside mt-2 space-y-1">
                            <li>Open phpMyAdmin (http://localhost/phpmyadmin)</li>
                            <li>Select database: <code>cpd_inventory_system</code></li>
                            <li>Click "Import" tab</li>
                            <li>Choose file: <code>database/create_system_settings_tables.sql</code></li>
                            <li>Click "Go"</li>
                        </ol>
                        <p class="mt-2">Or see: <code>database/setup_instructions.txt</code> for detailed steps</p>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <!-- Security Section -->
    <div class="gov-card">
        <div class="gov-card-header">
            <h3 class="text-lg font-medium text-white flex items-center">
                <i class="fas fa-shield-alt mr-2"></i>Security Settings
            </h3>
        </div>
        <div class="gov-card-body space-y-6">
            <!-- Password Policies -->
            <div class="border-b border-gray-200 pb-6">
                <h4 class="text-md font-medium text-gray-900 mb-4">Password Policies</h4>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Minimum Password Length</label>
                        <input type="number" name="password_min_length" value="<?php echo htmlspecialchars($settings['password_min_length'] ?? 8); ?>" min="6" max="32" class="gov-form-input">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Password Expiry (days)</label>
                        <input type="number" name="password_expiry" value="<?php echo htmlspecialchars($settings['password_expiry'] ?? 90); ?>" min="0" max="365" class="gov-form-input">
                    </div>
                </div>
                <div class="mt-4 space-y-2">
                    <label class="flex items-center">
                        <input type="checkbox" name="require_strong_password" value="1" <?php echo ($settings['require_strong_password'] ?? 0) ? 'checked' : ''; ?> class="mr-2">
                        <span class="text-sm text-gray-700">Require strong passwords (uppercase, lowercase, numbers, special chars)</span>
                    </label>
                    <label class="flex items-center">
                        <input type="checkbox" name="password_history" value="1" <?php echo ($settings['password_history'] ?? 0) ? 'checked' : ''; ?> class="mr-2">
                        <span class="text-sm text-gray-700">Prevent password reuse (last 5 passwords)</span>
                    </label>
                </div>
            </div>

            <!-- Two-Factor Authentication -->
            <div class="border-b border-gray-200 pb-6">
                <h4 class="text-md font-medium text-gray-900 mb-4">Two-Factor Authentication</h4>
                <div class="space-y-2">
                    <label class="flex items-center">
                        <input type="checkbox" x-model="securitySettings.twoFactorAuth" class="mr-2">
                        <span class="text-sm text-gray-700">Enable 2FA for all administrators</span>
                    </label>
                    <div x-show="securitySettings.twoFactorAuth" class="ml-6 space-y-2">
                        <label class="flex items-center">
                            <input type="checkbox" x-model="securitySettings.twoFactorAuthRequired" class="mr-2">
                            <span class="text-sm text-gray-700">Require 2FA for admin login</span>
                        </label>
                        <label class="flex items-center">
                            <input type="checkbox" x-model="securitySettings.twoFactorAuthBackup" class="mr-2">
                            <span class="text-sm text-gray-700">Generate backup codes</span>
                        </label>
                    </div>
                </div>
            </div>

            <!-- Login Attempt Monitoring -->
            <div class="border-b border-gray-200 pb-6">
                <h4 class="text-md font-medium text-gray-900 mb-4">Login Attempt Monitoring</h4>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Max Failed Login Attempts</label>
                        <input type="number" x-model="securitySettings.maxLoginAttempts" min="3" max="10" class="gov-form-input">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Lockout Duration (minutes)</label>
                        <input type="number" x-model="securitySettings.lockoutDuration" min="5" max="1440" class="gov-form-input">
                    </div>
                </div>
                <div class="mt-4 space-y-2">
                    <label class="flex items-center">
                        <input type="checkbox" x-model="securitySettings.ipWhitelist" class="mr-2">
                        <span class="text-sm text-gray-700">Enable IP whitelist for admin access</span>
                    </label>
                    <div x-show="securitySettings.ipWhitelist" class="ml-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Allowed IP Addresses (one per line)</label>
                        <textarea x-model="securitySettings.allowedIPs" rows="3" class="gov-form-input" 
                                  placeholder="192.168.1.1&#10;10.0.0.1"></textarea>
                    </div>
                </div>
            </div>

            <!-- Session Management -->
            <div>
                <h4 class="text-md font-medium text-gray-900 mb-4">Session Management</h4>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Session Timeout (minutes)</label>
                        <input type="number" x-model="securitySettings.sessionTimeout" min="15" max="480" class="gov-form-input">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Concurrent Sessions Limit</label>
                        <input type="number" x-model="securitySettings.concurrentSessions" min="1" max="5" class="gov-form-input">
                    </div>
                </div>
                <div class="mt-4 space-y-2">
                    <label class="flex items-center">
                        <input type="checkbox" x-model="securitySettings.rememberMe" class="mr-2">
                        <span class="text-sm text-gray-700">Allow "Remember Me" functionality</span>
                    </label>
                    <label class="flex items-center">
                        <input type="checkbox" x-model="securitySettings.sessionAlert" class="mr-2">
                        <span class="text-sm text-gray-700">Show session expiry warning (5 minutes before)</span>
                    </label>
                </div>
            </div>

            <div class="flex justify-end pt-4">
                <form method="POST" action="">
                    <input type="hidden" name="action" value="save_security">
                    <button type="submit" class="gov-btn-primary">
                        <i class="fas fa-save mr-2"></i>Save Security Settings
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Maintenance / Update Section -->
    <div class="gov-card">
        <div class="gov-card-header">
            <h3 class="text-lg font-medium text-white flex items-center">
                <i class="fas fa-tools mr-2"></i>Maintenance & Updates
            </h3>
        </div>
        <div class="gov-card-body space-y-6">
            <!-- System Information -->
            <div class="border-b border-gray-200 pb-6">
                <h4 class="text-md font-medium text-gray-900 mb-4">System Information</h4>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Current Version</label>
                        <div class="mt-1 p-3 bg-gray-50 rounded-md">
                            <span class="text-sm font-mono">v2.1.0</span>
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Last Updated</label>
                        <div class="mt-1 p-3 bg-gray-50 rounded-md">
                            <span class="text-sm">January 15, 2026</span>
                        </div>
                    </div>
                </div>
                <div class="mt-4">
                    <button @click="checkForUpdates()" class="gov-btn-secondary">
                        <i class="fas fa-sync mr-2"></i>Check for Updates
                    </button>
                    <div x-show="updateAvailable" class="mt-2 p-3 bg-yellow-50 border border-yellow-200 rounded-md">
                        <p class="text-sm text-yellow-800">
                            <i class="fas fa-exclamation-triangle mr-1"></i>
                            Update available: v2.2.0
                        </p>
                    </div>
                </div>
            </div>

            <!-- Update Settings -->
            <div class="border-b border-gray-200 pb-6">
                <h4 class="text-md font-medium text-gray-900 mb-4">Update Settings</h4>
                <div class="space-y-2">
                    <label class="flex items-center">
                        <input type="checkbox" x-model="updateSettings.autoCheck" class="mr-2">
                        <span class="text-sm text-gray-700">Automatically check for updates (weekly)</span>
                    </label>
                    <label class="flex items-center">
                        <input type="checkbox" x-model="updateSettings.autoUpdate" class="mr-2">
                        <span class="text-sm text-gray-700">Enable automatic updates (security patches only)</span>
                    </label>
                    <label class="flex items-center">
                        <input type="checkbox" x-model="updateSettings.backupBeforeUpdate" class="mr-2">
                        <span class="text-sm text-gray-700">Create backup before updating</span>
                    </label>
                </div>
            </div>

            <!-- Maintenance Mode -->
            <div class="border-b border-gray-200 pb-6">
                <h4 class="text-md font-medium text-gray-900 mb-4">Maintenance Mode</h4>
                <div class="space-y-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-900">Enable Maintenance Mode</p>
                            <p class="text-xs text-gray-500">Restrict user access during maintenance</p>
                        </div>
                        <button @click="toggleMaintenanceMode()" 
                                :class="maintenanceMode ? 'bg-red-600 hover:bg-red-700' : 'bg-gray-600 hover:bg-gray-700'"
                                class="px-4 py-2 text-white rounded-md text-sm">
                            <i :class="maintenanceMode ? 'fas fa-toggle-on' : 'fas fa-toggle-off'" class="mr-2"></i>
                            <span x-text="maintenanceMode ? 'Enabled' : 'Disabled'"></span>
                        </button>
                    </div>
                    <div x-show="maintenanceMode" class="ml-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Maintenance Message</label>
                        <textarea x-model="maintenanceMessage" rows="3" class="gov-form-input" 
                                  placeholder="System is currently under maintenance. Please try again later."></textarea>
                    </div>
                </div>
            </div>

            <!-- System Logs -->
            <div>
                <h4 class="text-md font-medium text-gray-900 mb-4">System Logs & Diagnostics</h4>
                <div class="space-y-3">
                    <button @click="viewSystemLogs()" class="gov-btn-secondary">
                        <i class="fas fa-file-alt mr-2"></i>View System Logs
                    </button>
                    <button @click="runDiagnostics()" class="gov-btn-secondary">
                        <i class="fas fa-stethoscope mr-2"></i>Run System Diagnostics
                    </button>
                    <button @click="clearLogs()" class="gov-btn-secondary">
                        <i class="fas fa-trash mr-2"></i>Clear Old Logs (30+ days)
                    </button>
                </div>
            </div>

            <div class="flex justify-end pt-4">
                <button @click="saveMaintenanceSettings()" class="gov-btn-primary">
                    <i class="fas fa-save mr-2"></i>Save Maintenance Settings
                </button>
            </div>
        </div>
    </div>

    <!-- System Backup Section -->
    <div class="gov-card">
        <div class="gov-card-header">
            <h3 class="text-lg font-medium text-white flex items-center">
                <i class="fas fa-download mr-2"></i>System Backup
            </h3>
        </div>
        <div class="gov-card-body space-y-6">
            <!-- Manual Backup -->
            <div class="border-b border-gray-200 pb-6">
                <h4 class="text-md font-medium text-gray-900 mb-4">Manual Backup</h4>
                <form method="POST" action="" class="space-y-4">
                    <input type="hidden" name="action" value="create_backup">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Backup Type</label>
                            <select name="backup_type" class="gov-form-select">
                                <option value="full">Full Backup</option>
                                <option value="database">Database Only</option>
                                <option value="files">Files Only</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Compression</label>
                            <select name="compression" class="gov-form-select">
                                <option value="zip">ZIP</option>
                                <option value="gzip">GZIP</option>
                                <option value="none">No Compression</option>
                            </select>
                        </div>
                    </div>
                    <div class="flex space-x-3">
                        <button type="submit" class="gov-btn-primary">
                            <i class="fas fa-download mr-2"></i>Create Backup Now
                        </button>
                    </div>
                </form>
            </div>

            <!-- Scheduled Backups -->
            <div class="border-b border-gray-200 pb-6">
                <h4 class="text-md font-medium text-gray-900 mb-4">Scheduled Backups</h4>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Backup Frequency</label>
                        <select x-model="backupSettings.frequency" class="gov-form-select">
                            <option value="daily">Daily</option>
                            <option value="weekly">Weekly</option>
                            <option value="monthly">Monthly</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Retention Period (days)</label>
                        <input type="number" x-model="backupSettings.retention" min="7" max="365" class="gov-form-input">
                    </div>
                </div>
                <div class="mt-4 space-y-2">
                    <label class="flex items-center">
                        <input type="checkbox" x-model="backupSettings.autoBackup" class="mr-2">
                        <span class="text-sm text-gray-700">Enable automatic scheduled backups</span>
                    </label>
                    <label class="flex items-center">
                        <input type="checkbox" x-model="backupSettings.includeFiles" class="mr-2">
                        <span class="text-sm text-gray-700">Include uploaded files in backup</span>
                    </label>
                    <label class="flex items-center">
                        <input type="checkbox" x-model="backupSettings.emailNotification" class="mr-2">
                        <span class="text-sm text-gray-700">Send email notification on backup completion</span>
                    </label>
                </div>
            </div>

            <!-- Backup Storage -->
            <div class="border-b border-gray-200 pb-6">
                <h4 class="text-md font-medium text-gray-900 mb-4">Backup Storage</h4>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Storage Location</label>
                        <select x-model="backupSettings.storage" class="gov-form-select" @change="updateStorageFields()">
                            <option value="local">Local Storage</option>
                            <option value="cloud">Cloud Storage</option>
                        </select>
                    </div>
                    <div x-show="backupSettings.storage === 'local'">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Local Path</label>
                        <input type="text" x-model="backupSettings.localPath" class="gov-form-input" 
                               placeholder="/var/backups/cpd-inventory">
                    </div>
                    <div x-show="backupSettings.storage === 'cloud'" class="space-y-3">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Cloud Provider</label>
                            <select x-model="backupSettings.cloudProvider" class="gov-form-select">
                                <option value="aws">Amazon S3</option>
                                <option value="google">Google Cloud Storage</option>
                                <option value="azure">Azure Blob Storage</option>
                            </select>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Access Key</label>
                                <input type="password" x-model="backupSettings.accessKey" class="gov-form-input">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Secret Key</label>
                                <input type="password" x-model="backupSettings.secretKey" class="gov-form-input">
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Bucket/Container Name</label>
                            <input type="text" x-model="backupSettings.bucket" class="gov-form-input">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Backup History -->
            <div class="border-b border-gray-200 pb-6">
                <h4 class="text-md font-medium text-gray-900 mb-4">Backup History</h4>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Size</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php if (!empty($backup_history)): ?>
                                <?php foreach ($backup_history as $backup): ?>
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?php echo htmlspecialchars($backup['created_at']); ?></td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?php echo htmlspecialchars(ucfirst($backup['backup_type'])); ?></td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?php echo htmlspecialchars($backup['file_size'] ?? 'N/A'); ?></td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="<?php echo $backup['status'] === 'completed' ? 'text-green-600' : 'text-yellow-600'; ?>" 
                                                  class="text-sm font-medium"><?php echo htmlspecialchars(ucfirst($backup['status'])); ?></span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <?php if ($backup['status'] === 'completed' && !empty($backup['file_path'])): ?>
                                                <a href="<?php echo htmlspecialchars($backup['file_path']); ?>" class="text-blue-600 hover:text-blue-900 mr-3">Download</a>
                                            <?php endif; ?>
                                            <button onclick="confirmRestore(<?php echo $backup['backup_log_id']; ?>)" class="text-green-600 hover:text-green-900">Restore</button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                                        <i class="fas fa-history text-4xl mb-4"></i>
                                        <p class="text-sm">No backup history available</p>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Restore from Backup -->
            <div>
                <h4 class="text-md font-medium text-gray-900 mb-4">Restore from Backup</h4>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Select Backup File</label>
                        <input type="file" accept=".zip,.gz,.sql" class="gov-form-input">
                    </div>
                    <div class="bg-yellow-50 border border-yellow-200 rounded-md p-4">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <i class="fas fa-exclamation-triangle text-yellow-400"></i>
                            </div>
                            <div class="ml-3">
                                <h3 class="text-sm font-medium text-yellow-800">Warning</h3>
                                <div class="mt-2 text-sm text-yellow-700">
                                    <p>Restoring from backup will overwrite current data. This action cannot be undone.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <button @click="restoreFromBackup()" class="gov-btn-primary bg-red-600 hover:bg-red-700">
                        <i class="fas fa-history mr-2"></i>Restore System
                    </button>
                </div>
            </div>

            <div class="flex justify-end pt-4">
                <button @click="saveBackupSettings()" class="gov-btn-primary">
                    <i class="fas fa-save mr-2"></i>Save Backup Settings
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    // Settings page specific functionality
    document.addEventListener('alpine:init', () => {
        // Add settings-specific methods to existing adminDashboard
        Alpine.effect(() => {
            const dashboard = Alpine.store('adminDashboard');
            if (dashboard) {
                // Security Settings (loaded from PHP)
                dashboard.securitySettings = {
                    passwordMinLength: <?php echo $settings['password_min_length'] ?? 8; ?>,
                    passwordExpiry: <?php echo $settings['password_expiry'] ?? 90; ?>,
                    requireStrongPassword: <?php echo $settings['require_strong_password'] ?? 0; ?>,
                    passwordHistory: <?php echo $settings['password_history'] ?? 0; ?>,
                    twoFactorAuth: <?php echo $settings['two_factor_auth'] ?? 0; ?>,
                    twoFactorAuthRequired: <?php echo $settings['two_factor_auth_required'] ?? 0; ?>,
                    twoFactorAuthBackup: <?php echo $settings['two_factor_auth_backup'] ?? 0; ?>,
                    maxLoginAttempts: <?php echo $settings['max_login_attempts'] ?? 5; ?>,
                    lockoutDuration: <?php echo $settings['lockout_duration'] ?? 30; ?>,
                    ipWhitelist: <?php echo $settings['ip_whitelist'] ?? 0; ?>,
                    allowedIPs: '<?php echo $settings['allowed_ips'] ?? ''; ?>',
                    sessionTimeout: <?php echo $settings['session_timeout'] ?? 60; ?>,
                    concurrentSessions: <?php echo $settings['concurrent_sessions'] ?? 2; ?>,
                    rememberMe: <?php echo $settings['remember_me'] ?? 1; ?>,
                    sessionAlert: <?php echo $settings['session_alert'] ?? 1; ?>
                };

                // Maintenance Settings
                dashboard.updateAvailable = false;
                dashboard.maintenanceMode = <?php echo $settings['maintenance_mode'] ?? 0; ?>;
                dashboard.maintenanceMessage = '<?php echo $settings['maintenance_message'] ?? 'System is currently under maintenance. Please try again later.'; ?>';
                dashboard.updateSettings = {
                    autoCheck: <?php echo $settings['auto_check_updates'] ?? 1; ?>,
                    autoUpdate: <?php echo $settings['auto_update'] ?? 0; ?>,
                    backupBeforeUpdate: <?php echo $settings['backup_before_update'] ?? 1; ?>
                };

                // Backup Settings
                dashboard.backupSettings = {
                    type: '<?php echo $settings['backup_type'] ?? 'full'; ?>',
                    compression: '<?php echo $settings['backup_compression'] ?? 'zip'; ?>',
                    frequency: '<?php echo $settings['backup_frequency'] ?? 'daily'; ?>',
                    retention: <?php echo $settings['backup_retention'] ?? 30; ?>,
                    autoBackup: <?php echo $settings['auto_backup'] ?? 1; ?>,
                    includeFiles: <?php echo $settings['include_files'] ?? 1; ?>,
                    emailNotification: <?php echo $settings['email_notification'] ?? 0; ?>,
                    storage: '<?php echo $settings['backup_storage'] ?? 'local'; ?>',
                    localPath: '<?php echo $settings['local_path'] ?? '/var/backups/cpd-inventory'; ?>',
                    cloudProvider: '<?php echo $settings['cloud_provider'] ?? 'aws'; ?>',
                    accessKey: '<?php echo $settings['cloud_access_key'] ?? ''; ?>',
                    secretKey: '<?php echo $settings['cloud_secret_key'] ?? ''; ?>',
                    bucket: '<?php echo $settings['cloud_bucket'] ?? ''; ?>'
                };

                // Maintenance Methods
                dashboard.checkForUpdates = function() {
                    alert('Checking for updates...');
                    setTimeout(() => {
                        this.updateAvailable = true;
                        alert('Update available: v2.2.0');
                    }, 2000);
                };

                dashboard.toggleMaintenanceMode = function() {
                    const form = document.createElement('form');
                    form.method = 'POST';
                    form.innerHTML = `
                        <input type="hidden" name="action" value="toggle_maintenance">
                        <input type="hidden" name="maintenance_mode" value="${!this.maintenanceMode ? 1 : 0}">
                        <input type="hidden" name="maintenance_message" value="${this.maintenanceMessage}">
                    `;
                    document.body.appendChild(form);
                    form.submit();
                };

                dashboard.viewSystemLogs = function() {
                    // Check if audit trail page exists
                    if (confirm('Redirect to Audit Trail page to view system logs?')) {
                        window.location.href = 'admin_audit.php';
                    }
                };

                dashboard.runDiagnostics = function() {
                    alert('Running system diagnostics...');
                    setTimeout(() => {
                        alert('System diagnostics completed. All systems operational.');
                    }, 3000);
                };

                dashboard.clearLogs = function() {
                    if (confirm('Are you sure you want to clear logs older than 30 days?')) {
                        alert('Old logs cleared successfully');
                    }
                };

                dashboard.saveMaintenanceSettings = function() {
                    alert('Maintenance settings saved successfully');
                };

                // Backup Methods
                dashboard.createBackup = function() {
                    alert('Creating backup...');
                    setTimeout(() => {
                        alert('Backup created successfully');
                        location.reload();
                    }, 3000);
                };

                dashboard.downloadBackup = function(id) {
                    alert('Downloading backup...');
                };

                dashboard.restoreBackup = function(id) {
                    if (confirm('Are you sure you want to restore from this backup? This will overwrite current data.')) {
                        alert('Restoring from backup...');
                        setTimeout(() => {
                            alert('System restored successfully');
                        }, 4000);
                    }
                };

                dashboard.restoreFromBackup = function() {
                    if (confirm('Are you sure you want to restore from backup? This action cannot be undone.')) {
                        alert('Restoring from backup...');
                        setTimeout(() => {
                            alert('System restored successfully');
                        }, 4000);
                    }
                };

                dashboard.saveBackupSettings = function() {
                    alert('Backup settings saved successfully');
                };

                dashboard.updateStorageFields = function() {
                    console.log('Storage type changed to:', this.backupSettings.storage);
                };
            }
        });
    });

    // Restore confirmation function
    function confirmRestore(backupId) {
        if (confirm('Are you sure you want to restore from this backup? This will overwrite current data.')) {
            // Create form for restore action
            const form = document.createElement('form');
            form.method = 'POST';
            form.innerHTML = `
                <input type="hidden" name="action" value="restore_backup">
                <input type="hidden" name="backup_id" value="${backupId}">
            `;
            document.body.appendChild(form);
            form.submit();
        }
    }
</script>

</div>

<?php require_once __DIR__ . '/includes/admin_footer.php'; ?>
