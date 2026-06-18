<style>
    .footer {
        background: #fdfdfd;
        padding: 60px 0 30px;
        border-top: 1px solid var(--border-color);
        margin-top: 50px;
    }
    .footer-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 40px;
        margin-bottom: 40px;
    }
    .footer-col h4 {
        font-size: 18px;
        margin-bottom: 20px;
        color: var(--dark-text);
        position: relative;
    }
    .footer-col h4::after {
        content: '';
        position: absolute;
        left: 0;
        bottom: -8px;
        width: 30px;
        height: 2px;
        background: var(--primary);
    }
    .footer-col p { font-size: 14px; color: #777; margin-bottom: 10px; }
    .footer-links { list-style: none; }
    .footer-links li { margin-bottom: 12px; }
    .footer-links a { 
        color: #777; 
        text-decoration: none; 
        font-size: 14px; 
        transition: 0.3s; 
    }
    .footer-links a:hover { color: var(--primary); padding-left: 5px; }
    
    .social-icons { display: flex; gap: 15px; margin-top: 20px; }
    .social-icons a { 
        width: 35px; height: 35px; 
        background: #eee; 
        display: flex; align-items: center; justify-content: center; 
        border-radius: 50%; color: var(--dark-text); transition: 0.3s;
    }
    .social-icons a:hover { background: var(--primary); color: #fff; transform: translateY(-3px); }

    .footer-bottom {
        text-align: center;
        padding-top: 30px;
        border-top: 1px solid var(--border-color);
        font-size: 13px;
        color: #999;
    }
</style>

<footer class="footer">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-col">
                <a href="#" class="logo" style="margin-bottom: 15px; display: inline-block;">
                    <i class="fas fa-microchip"></i> CYBER<span>CAFE</span>
                </a>
                <p>Your one-stop destination for high-speed internet, premium gaming, and all digital services.</p>
                <div class="social-icons">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                </div>
            </div>

            <div class="footer-col">
                <h4>Quick Explore</h4>
                <ul class="footer-links">
                    <li><a href="index.php">Home Page</a></li>
                    <li><a href="services.php">Our Services</a></li>
                    <li><a href="pricing.php">Price Plans</a></li>
                    <li><a href="booking.php">Book Seat</a></li>
                </ul>
            </div>

            <div class="footer-col">
                <h4>Support</h4>
                <ul class="footer-links">
                    <li><a href="about.php">About Us</a></li>
                    <li><a href="contact.php">Contact Support</a></li>
                    <li><a href="#">Privacy Policy</a></li>
                    <li><a href="#">Terms & Conditions</a></li>
                </ul>
            </div>

            <div class="footer-col">
                <h4>Get In Touch</h4>
                <p><i class="fas fa-location-dot" style="color:var(--primary)"></i> 123 Tech Street, Sahiwal</p>
                <p><i class="fas fa-phone" style="color:var(--primary)"></i> +92 300 1234567</p>
                <p><i class="fas fa-envelope" style="color:var(--primary)"></i> info@cybercafe.com</p>
            </div>
        </div>

        <div class="footer-bottom">
            &copy; 2026 Cyber Cafe Management System | Designed with <i class="fas fa-heart" style="color: #e74c3c;"></i>
        </div>
    </div>
</footer>

</body>
</html>