/**
 * Admin Requests JavaScript
 * This script fetches and displays the count of pending download requests for admin users
 */

document.addEventListener('DOMContentLoaded', function() {
    // Check if the user is an admin by looking for admin-specific elements
    const adminElements = document.querySelectorAll('[id$="pending-requests-count"], [id$="sidebar-pending-requests"]');
    
    if (adminElements.length > 0) {
        // User is an admin, fetch pending requests count
        fetchPendingRequestsCount();
        
        // Set up interval to refresh the count every 60 seconds
        setInterval(fetchPendingRequestsCount, 60000);
    }
});

/**
 * Fetches the count of pending download requests from the server
 */
function fetchPendingRequestsCount() {
    fetch('get-pending-requests-count.php')
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.json();
        })
        .then(data => {
            updateRequestCountBadges(data.count);
        })
        .catch(error => {
            console.error('Error fetching pending requests count:', error);
        });
}

/**
 * Updates all request count badges with the provided count
 * @param {number} count - The number of pending requests
 */
function updateRequestCountBadges(count) {
    // Get all elements that display the pending requests count
    const countElements = document.querySelectorAll(
        '#pending-requests-count, #sidebar-pending-requests'
    );
    
    // Update each element with the count
    countElements.forEach(element => {
        element.textContent = count;
        
        // Show/hide the badge based on count
        if (count > 0) {
            element.classList.remove('d-none');
        } else {
            element.classList.add('d-none');
        }
    });
}