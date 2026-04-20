document.addEventListener('DOMContentLoaded', function() {
    console.log('TrafficSmart Transport System Initialized');
    
    const currentYear = new Date().getFullYear();
    const copyrightElements = document.querySelectorAll('.footer-bottom p');
    copyrightElements.forEach(el => {
        if (el.innerHTML.includes('2025')) {
            el.innerHTML = el.innerHTML.replace('2025', currentYear);
        }
    });
    
    const mobileMenuBtn = document.querySelector('.mobile-menu-btn');
    const navLinks = document.querySelector('.nav-links');
    const navActions = document.querySelector('.nav-actions');
    
    if (mobileMenuBtn) {
        mobileMenuBtn.addEventListener('click', function() {
            if (navLinks) navLinks.style.display = navLinks.style.display === 'flex' ? 'none' : 'flex';
            if (navActions) navActions.style.display = navActions.style.display === 'flex' ? 'none' : 'flex';
            if (navLinks) navLinks.style.flexDirection = 'column';
            if (navLinks) navLinks.style.position = 'absolute';
            if (navLinks) navLinks.style.top = '70px';
            if (navLinks) navLinks.style.left = '0';
            if (navLinks) navLinks.style.right = '0';
            if (navLinks) navLinks.style.backgroundColor = 'white';
            if (navLinks) navLinks.style.padding = '1rem';
            if (navLinks) navLinks.style.boxShadow = '0 4px 6px -1px rgba(0,0,0,0.1)';
        });
    }
    
    const modalCloseBtn = document.querySelector('.close-modal');
    const modal = document.getElementById('globalModal');
    if (modalCloseBtn) {
        modalCloseBtn.addEventListener('click', function() {
            modal.style.display = 'none';
        });
    }
    
    window.addEventListener('click', function(e) {
        if (modal && e.target === modal) {
            modal.style.display = 'none';
        }
    });
});