<?php
// components/footer.php - Improved footer with PHP functionality
?>
<footer class="footer">
    <div class="footer-content">
        <div class="footer-section">
            <h4><i class="fas fa-traffic-light"></i> TrafficSmart</h4>
            <p>Making cities smarter, one intersection at a time.</p>
            <div class="social-icons">
                <a href="#" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                <a href="#" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                <a href="#" aria-label="GitHub"><i class="fab fa-github"></i></a>
                <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
            </div>
        </div>
        <div class="footer-section">
            <h4>Quick Links</h4>
            <a href="<?php echo BASE_URL; ?>pages/about.php"><i class="fas fa-chevron-right"></i> About Us</a>
            <a href="<?php echo BASE_URL; ?>pages/contact.php"><i class="fas fa-chevron-right"></i> Contact</a>
            <a href="#"><i class="fas fa-chevron-right"></i> Careers</a>
            <a href="#"><i class="fas fa-chevron-right"></i> Press</a>
            <a href="#"><i class="fas fa-chevron-right"></i> Blog</a>
        </div>
        <div class="footer-section">
            <h4>Solutions</h4>
            <a href="<?php echo BASE_URL; ?>pages/solutions.php"><i class="fas fa-chevron-right"></i> AI Traffic Lights</a>
            <a href="<?php echo BASE_URL; ?>pages/solutions.php"><i class="fas fa-chevron-right"></i> Eco-routing API</a>
            <a href="<?php echo BASE_URL; ?>pages/solutions.php"><i class="fas fa-chevron-right"></i> Public Transit Sync</a>
            <a href="<?php echo BASE_URL; ?>pages/solutions.php"><i class="fas fa-chevron-right"></i> EV Optimization</a>
        </div>
        <div class="footer-section">
            <h4>Legal</h4>
            <a href="#"><i class="fas fa-chevron-right"></i> Privacy Policy</a>
            <a href="#"><i class="fas fa-chevron-right"></i> Terms of Service</a>
            <a href="#"><i class="fas fa-chevron-right"></i> Cookie Policy</a>
            <a href="#"><i class="fas fa-chevron-right"></i> GDPR Compliance</a>
        </div>
        <div class="footer-section">
            <h4>Newsletter</h4>
            <p>Subscribe for updates and news</p>
            <div class="newsletter-form">
                <input type="email" id="newsletterEmail" placeholder="Your email address">
                <button onclick="subscribeNewsletter()"><i class="fas fa-paper-plane"></i></button>
            </div>
            <p class="newsletter-note">No spam, unsubscribe anytime.</p>
        </div>
    </div>
    <div class="footer-bottom">
        <p>&copy; <?php echo date('Y'); ?> Traffic Smart Transport. All rights reserved. Purple & White Innovation.</p>
        <p class="footer-credits">Built with <i class="fas fa-heart" style="color: #dc2626;"></i> for smarter cities</p>
    </div>
</footer>

<style>
.footer {
    background: linear-gradient(135deg, #f3f0ff 0%, #e9defa 100%);
    margin-top: 4rem;
    padding: 3rem 5% 1rem;
    border-top: 1px solid #ede9fe;
}
.footer-content {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 2rem;
    max-width: 1200px;
    margin: 0 auto;
}
.footer-section h4 {
    margin-bottom: 1rem;
    color: #1f1a3e;
    font-size: 1.1rem;
    font-weight: 600;
}
.footer-section h4 i {
    color: #7c3aed;
    margin-right: 8px;
}
.footer-section p {
    color: #6b7280;
    line-height: 1.6;
    margin-bottom: 1rem;
}
.footer-section a {
    display: flex;
    align-items: center;
    gap: 8px;
    text-decoration: none;
    color: #6b7280;
    margin-bottom: 0.75rem;
    transition: all 0.3s;
    font-size: 0.9rem;
}
.footer-section a i {
    font-size: 0.7rem;
    color: #7c3aed;
    transition: transform 0.3s;
}
.footer-section a:hover {
    color: #7c3aed;
    transform: translateX(5px);
}
.footer-section a:hover i {
    transform: translateX(3px);
}
.social-icons {
    display: flex;
    gap: 1rem;
    margin-top: 1rem;
}
.social-icons a {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 36px;
    height: 36px;
    background: white;
    border-radius: 50%;
    text-align: center;
    transition: all 0.3s;
    margin: 0;
}
.social-icons a i {
    font-size: 1rem;
    color: #7c3aed;
    margin: 0;
}
.social-icons a:hover {
    background: #7c3aed;
    transform: translateY(-3px);
}
.social-icons a:hover i {
    color: white;
}
.newsletter-form {
    display: flex;
    gap: 0.5rem;
    margin-top: 0.5rem;
}
.newsletter-form input {
    flex: 1;
    padding: 10px 14px;
    border: 1px solid #ede9fe;
    border-radius: 40px;
    font-family: inherit;
    outline: none;
    transition: border-color 0.3s;
}
.newsletter-form input:focus {
    border-color: #7c3aed;
}
.newsletter-form button {
    background: #7c3aed;
    border: none;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    cursor: pointer;
    transition: all 0.3s;
}
.newsletter-form button i {
    color: white;
    font-size: 1rem;
}
.newsletter-form button:hover {
    background: #5b21b6;
    transform: scale(1.05);
}
.newsletter-note {
    font-size: 0.7rem;
    margin-top: 0.5rem;
    color: #9ca3af;
}
.footer-bottom {
    text-align: center;
    padding-top: 2rem;
    margin-top: 2rem;
    border-top: 1px solid #ddd6fe;
}
.footer-bottom p {
    color: #6b7280;
    font-size: 0.85rem;
}
.footer-credits {
    margin-top: 0.5rem;
    font-size: 0.75rem;
}
@media (max-width: 768px) {
    .footer-content {
        grid-template-columns: 1fr;
        text-align: center;
    }
    .footer-section a {
        justify-content: center;
    }
    .social-icons {
        justify-content: center;
    }
    .newsletter-form {
        max-width: 300px;
        margin: 0 auto;
    }
}
</style>

<script>
function subscribeNewsletter() {
    var email = document.getElementById('newsletterEmail').value;
    if (email && email.includes('@')) {
        alert('Thank you for subscribing to our newsletter!');
        document.getElementById('newsletterEmail').value = '';
    } else {
        alert('Please enter a valid email address.');
    }
}
</script>