document.addEventListener('DOMContentLoaded', function() {
    const loginForm = document.getElementById('login-form');
    if (loginForm) {
        loginForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const email = document.getElementById('login-email')?.value;
            const password = document.getElementById('login-password')?.value;
            
            if (!email || !password) {
                alert('Please fill in all fields');
                return;
            }
            
            if (email === 'admin@trafficsmart.com' && password === 'admin123') {
                alert('Admin login successful! Redirecting to admin dashboard...');
                window.location.href = 'admin/admin-dashboard.html';
            } else {
                alert('Login successful! Welcome to TrafficSmart.');
                window.location.href = 'dashboard/user-dashboard.html';
            }
        });
    }
    
    const signupForm = document.getElementById('signup-form');
    if (signupForm) {
        signupForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const name = document.getElementById('signup-name')?.value;
            const email = document.getElementById('signup-email')?.value;
            const password = document.getElementById('signup-password')?.value;
            const confirm = document.getElementById('signup-confirm')?.value;
            
            if (!name || !email || !password || !confirm) {
                alert('Please fill in all required fields');
                return;
            }
            
            if (password !== confirm) {
                alert('Passwords do not match');
                return;
            }
            
            if (password.length < 6) {
                alert('Password must be at least 6 characters');
                return;
            }
            
            localStorage.setItem('user_email', email);
            localStorage.setItem('user_name', name);
            
            alert('Account created successfully! Please login.');
            window.location.href = 'login.html';
        });
    }
    
    const forgotForm = document.getElementById('forgot-form');
    if (forgotForm) {
        forgotForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const email = document.getElementById('reset-email')?.value;
            if (!email) {
                alert('Please enter your email address');
                return;
            }
            alert(`Password reset link has been sent to ${email}`);
            window.location.href = 'login.html';
        });
    }
    
    const logoutBtn = document.getElementById('logoutBtn');
    if (logoutBtn) {
        logoutBtn.addEventListener('click', function(e) {
            e.preventDefault();
            localStorage.removeItem('user_email');
            localStorage.removeItem('user_name');
            alert('Logged out successfully');
            window.location.href = '../login.html';
        });
    }
});