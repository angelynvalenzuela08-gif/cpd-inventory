</main>
    </div>

    <script>
        function adminDashboard() {
            return {
                showUserMenu: false,
                sidebarOpen: true,
                sidebarCollapsed: localStorage.getItem('sidebarCollapsed') === 'true',
                
                toggleSidebar() {
                    this.sidebarCollapsed = !this.sidebarCollapsed;
                    localStorage.setItem('sidebarCollapsed', this.sidebarCollapsed);
                },
                
                // Common methods for all admin pages
                getAlertIcon(type) {
                    const icons = {
                        'warning': 'fas fa-exclamation-triangle text-yellow-600',
                        'info': 'fas fa-info-circle text-blue-600',
                        'success': 'fas fa-check-circle text-green-600',
                        'error': 'fas fa-times-circle text-red-600'
                    };
                    return icons[type] || 'fas fa-info-circle text-gray-600';
                },
                
                getAlertClass(type) {
                    const classes = {
                        'warning': 'bg-yellow-50 border-yellow-200',
                        'info': 'bg-blue-50 border-blue-200',
                        'success': 'bg-green-50 border-green-200',
                        'error': 'bg-red-50 border-red-200'
                    };
                    return classes[type] || 'bg-gray-50 border-gray-200';
                },
                
                formatDate(date) {
                    return new Date(date).toLocaleDateString('en-US', {
                        year: 'numeric',
                        month: 'short',
                        day: 'numeric'
                    });
                },
                
                formatTime(date) {
                    return new Date(date).toLocaleTimeString('en-US', {
                        hour: '2-digit',
                        minute: '2-digit'
                    });
                },
                
                formatCurrency(amount) {
                    return new Intl.NumberFormat('en-PH', {
                        style: 'currency',
                        currency: 'PHP'
                    }).format(amount);
                },
                
                confirmAction(message) {
                    return confirm(message);
                },
                
                showNotification(message, type = 'info') {
                    // Simple notification system
                    const notification = document.createElement('div');
                    notification.className = `fixed top-4 right-4 p-4 rounded-lg shadow-lg z-50 ${
                        type === 'success' ? 'bg-green-500' :
                        type === 'error' ? 'bg-red-500' :
                        type === 'warning' ? 'bg-yellow-500' : 'bg-blue-500'
                    } text-white`;
                    notification.textContent = message;
                    document.body.appendChild(notification);
                    
                    setTimeout(() => {
                        notification.remove();
                    }, 3000);
                },
                
                // Admin-specific methods
                exportData(data, filename) {
                    const csv = this.convertToCSV(data);
                    const blob = new Blob([csv], { type: 'text/csv' });
                    const url = window.URL.createObjectURL(blob);
                    const a = document.createElement('a');
                    a.href = url;
                    a.download = filename;
                    a.click();
                    window.URL.revokeObjectURL(url);
                },
                
                convertToCSV(data) {
                    const headers = Object.keys(data[0]);
                    const csvHeaders = headers.join(',');
                    const csvRows = data.map(row => 
                        headers.map(header => `"${row[header] || ''}"`).join(',')
                    );
                    return [csvHeaders, ...csvRows].join('\n');
                },
                
                printReport(elementId) {
                    const printContent = document.getElementById(elementId).innerHTML;
                    const originalContent = document.body.innerHTML;
                    document.body.innerHTML = printContent;
                    window.print();
                    document.body.innerHTML = originalContent;
                    location.reload();
                },
                
                toggleDarkMode() {
                    document.body.classList.toggle('dark');
                    localStorage.setItem('darkMode', document.body.classList.contains('dark'));
                },
                
                initializeDarkMode() {
                    const darkMode = localStorage.getItem('darkMode') === 'true';
                    if (darkMode) {
                        document.body.classList.add('dark');
                    }
                }
            }
        }
        
        // Initialize dark mode on load
        document.addEventListener('DOMContentLoaded', () => {
            Alpine.store('adminDashboard').initializeDarkMode();
            
            // Load notification refresh script
            const script = document.createElement('script');
            script.src = 'notification_refresh.js';
            document.head.appendChild(script);
        });
    </script>
</body>
</html>
