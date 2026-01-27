// Real-time notification count refresh
function refreshNotificationCount() {
    fetch('ajax_notifications.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            action: 'get_count'
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const notificationBell = document.querySelector('.fa-bell').parentElement;
            const existingBadge = notificationBell.querySelector('.bg-red-500');
            
            if (data.count > 0) {
                if (existingBadge) {
                    existingBadge.textContent = data.count;
                } else {
                    const badge = document.createElement('span');
                    badge.className = 'absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center';
                    badge.textContent = data.count;
                    notificationBell.appendChild(badge);
                }
            } else {
                if (existingBadge) {
                    existingBadge.remove();
                }
            }
        }
    })
    .catch(error => console.error('Error refreshing notifications:', error));
}

// Refresh notification count every 30 seconds
setInterval(refreshNotificationCount, 30000);

// Also refresh when page becomes visible again
document.addEventListener('visibilitychange', function() {
    if (!document.hidden) {
        refreshNotificationCount();
    }
});
