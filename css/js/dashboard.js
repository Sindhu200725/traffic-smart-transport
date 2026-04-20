document.addEventListener('DOMContentLoaded', function() {
    const userNameDisplay = document.getElementById('user-name-display');
    if (userNameDisplay) {
        const savedName = localStorage.getItem('user_name');
        if (savedName) {
            userNameDisplay.textContent = savedName;
        }
    }
    
    const editProfileBtn = document.getElementById('editProfileBtn');
    if (editProfileBtn) {
        editProfileBtn.addEventListener('click', function() {
            alert('Profile editing feature will be available soon!');
        });
    }
    
    const changePasswordBtn = document.querySelector('.detail-section .btn-secondary');
    if (changePasswordBtn && changePasswordBtn.innerText.includes('Change Password')) {
        changePasswordBtn.addEventListener('click', function() {
            alert('Password change functionality coming soon. Please contact support.');
        });
    }
    
    const saveSettingsBtn = document.querySelector('.save-settings');
    if (saveSettingsBtn) {
        saveSettingsBtn.addEventListener('click', function() {
            alert('Settings saved successfully!');
        });
    }
    
    const generateReportBtn = document.getElementById('generateReportBtn');
    if (generateReportBtn) {
        generateReportBtn.addEventListener('click', function() {
            alert('New report generation started. You will be notified when ready.');
        });
    }
    
    const approveButtons = document.querySelectorAll('.approve');
    approveButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            alert('Report approved successfully');
            this.closest('.report-card').querySelector('.report-status').className = 'report-status resolved';
            this.closest('.report-card').querySelector('.report-status').textContent = 'Resolved';
        });
    });
    
    const rejectButtons = document.querySelectorAll('.reject');
    rejectButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            alert('Report rejected');
            this.closest('.report-card').remove();
        });
    });
});