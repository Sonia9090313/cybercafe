<?php include 'includes/header.php'; ?>

<style>
    /* 1. Large Hero Banner */
    .contact-hero {
        width: 100%;
        height: 350px;
        background: url('https://images.unsplash.com/photo-1523966211575-eb4a01e7dd51?q=80&w=2070') no-repeat center center/cover;
        position: relative;
        display: flex; align-items: center; justify-content: center;
    }
    .hero-overlay { position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.5); }
    .hero-text { position: relative; color: #fff; text-align: center; z-index: 10; }
    .hero-text h1 { font-size: 45px; font-weight: 800; }

    /* 2. Contact Section Layout */
    .contact-container { padding: 80px 0; background: #fdfdfd; }
    
    .contact-grid {
        display: grid;
        grid-template-columns: 1fr 1.5fr;
        gap: 40px;
    }

    /* Left Side: Info Cards */
    .contact-info-boxes { display: flex; flex-direction: column; gap: 20px; }
    
    .info-card {
        background: #fff;
        padding: 25px;
        border-radius: 15px;
        border: 1px solid var(--border-color);
        display: flex;
        align-items: center;
        gap: 20px;
        transition: 0.3s;
    }
    .info-card:hover { border-color: var(--primary); transform: translateX(5px); }
    .info-card i { font-size: 24px; color: var(--primary); background: #f0f7ff; width: 55px; height: 55px; line-height: 55px; text-align: center; border-radius: 12px; }
    .info-card h4 { font-size: 16px; margin-bottom: 5px; color: var(--dark-text); }
    .info-card p { font-size: 14px; color: #777; margin: 0; }

    /* Right Side: Contact Form */
    .contact-form-card {
        background: #fff;
        padding: 40px;
        border-radius: 20px;
        border: 1px solid var(--border-color);
        box-shadow: 0 10px 30px rgba(0,0,0,0.02);
    }
    .contact-form-card h2 { margin-bottom: 25px; font-size: 28px; }
    
    .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px; }
    .form-group { margin-bottom: 20px; }
    .form-group label { display: block; font-size: 13px; font-weight: 700; margin-bottom: 8px; color: #555; }
    
    .form-input {
        width: 100%;
        padding: 12px 15px;
        border: 1px solid #eee;
        border-radius: 10px;
        background: #f9f9f9;
        font-size: 14px;
        outline: none;
        transition: 0.3s;
    }
    .form-input:focus { border-color: var(--primary); background: #fff; }
    
    textarea.form-input { height: 120px; resize: none; }

    .btn-send {
        background: var(--primary);
        color: #fff;
        padding: 15px 30px;
        border: none;
        border-radius: 50px;
        font-weight: 700;
        cursor: pointer;
        transition: 0.3s;
    }
    .btn-send:hover { transform: translateY(-3px); box-shadow: 0 10px 20px rgba(0,123,255,0.2); }

    /* 3. Map Section */
    .map-box { margin-top: 60px; border-radius: 20px; overflow: hidden; border: 1px solid var(--border-color); }

    @media (max-width: 900px) {
        .contact-grid { grid-template-columns: 1fr; }
        .form-row { grid-template-columns: 1fr; }
    }
</style>

<section class="contact-hero">
    <div class="hero-overlay"></div>
    <div class="hero-text">
        <h1>Contact Us</h1>
        <p>We are here to help you 24/7</p>
    </div>
</section>

<section class="contact-container">
    <div class="container">
        <div class="contact-grid">
            
            <div class="contact-info-boxes">
                <div class="info-card">
                    <i class="fas fa-location-dot"></i>
                    <div>
                        <h4>Our Location</h4>
                        <p>123 Tech Street, Sahiwal, Pakistan</p>
                    </div>
                </div>
                <div class="info-card">
                    <i class="fas fa-phone"></i>
                    <div>
                        <h4>Phone Number</h4>
                        <p>+92 300 1234567</p>
                    </div>
                </div>
                <div class="info-card">
                    <i class="fas fa-envelope"></i>
                    <div>
                        <h4>Email Address</h4>
                        <p>support@cybercafe.com</p>
                    </div>
                </div>
                <div class="info-card">
                    <i class="fas fa-clock"></i>
                    <div>
                        <h4>Working Hours</h4>
                        <p>Mon - Sun: 24/7 Open</p>
                    </div>
                </div>
            </div>

            <div class="contact-form-card">
                <h2>Send a Message</h2>
                <form action="#">
                    <div class="form-row">
                        <div class="form-group">
                            <label>YOUR NAME</label>
                            <input type="text" class="form-input" placeholder="Ali Ahmed">
                        </div>
                        <div class="form-group">
                            <label>EMAIL ADDRESS</label>
                            <input type="email" class="form-input" placeholder="ali@example.com">
                        </div>
                    </div>
                    <div class="form-group">
                        <label>SUBJECT</label>
                        <input type="text" class="form-input" placeholder="How can we help?">
                    </div>
                    <div class="form-group">
                        <label>MESSAGE</label>
                        <textarea class="form-input" placeholder="Write your message here..."></textarea>
                    </div>
                    <button type="submit" class="btn-send">Send Message <i class="fas fa-paper-plane" style="margin-left:8px"></i></button>
                </form>
            </div>

        </div>

        <div class="map-box">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d54752.61864115858!2d73.06456758667503!3d30.666012484795364!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3922b62495d42fd3%3A0x1da60e8166c30242!2sSahiwal%2C%20Sahiwal%20District%2C%20Punjab!5e0!3m2!1sen!2spk!4v1700000000000!5m2!1sen!2spk" width="100%" height="400" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>