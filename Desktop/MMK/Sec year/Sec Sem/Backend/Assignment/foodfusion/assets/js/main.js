// Basic JavaScript for FoodFusion

document.getElementById('joinUsBtn').addEventListener('click', function() {
    document.getElementById('joinModal').style.display = 'block';
});

document.getElementById('acceptCookies').addEventListener('click', function() {
    document.getElementById('cookieConsent').style.display = 'none';
});

// Close modal when clicking outside
window.onclick = function(event) {
    if (event.target == document.getElementById('joinModal')) {
        document.getElementById('joinModal').style.display = 'none';
    }
};