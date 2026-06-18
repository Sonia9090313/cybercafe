<?php include 'includes/header.php'; ?>

<style>
    /* About Page Specific CSS */
    .about-hero {
        padding: 120px 0 60px;
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        text-align: center;
        border-bottom: 1px solid #eee;
    }
    .about-hero h1 { font-size: 48px; font-weight: 900; margin-bottom: 20px; color: #111; letter-spacing: -1px; }
    .about-hero span { color: var(--primary); }
    .about-hero p { color: #666; font-size: 18px; max-width: 700px; margin: 0 auto; line-height: 1.6; }

    /* Main Content Section */
    .about-section { padding: 100px 0; }
    .about-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
        gap: 60px;
        align-items: center;
        margin-bottom: 100px;
    }
    .about-text h2 { font-size: 36px; font-weight: 800; margin-bottom: 25px; color: #111; }
    .about-text p { margin-bottom: 20px; color: #555; line-height: 1.8; font-size: 16px; }

    /* Why Choose Us Section */
    .why-choose-us {
        background-color: #fcfcfc;
        padding: 80px 40px;
        border-radius: 40px;
        margin-bottom: 100px;
        border: 1px solid #f0f0f0;
    }
    .feature-list {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 25px;
        margin-top: 50px;
    }
    .feature-box {
        background: #fff;
        padding: 35px;
        border-radius: 20px;
        text-align: left;
        border: 1px solid #eee;
        transition: 0.4s ease;
    }
    .feature-box:hover {
        border-color: var(--primary);
        transform: translateY(-8px);
        box-shadow: 0 15px 40px rgba(0,123,255,0.1);
    }
    .feature-box i {
        font-size: 32px;
        color: var(--primary);
        margin-bottom: 20px;
        display: block;
    }
    .feature-box h4 { margin-bottom: 12px; font-size: 19px; font-weight: 700; color: #111; }
    .feature-box p { font-size: 14px; color: #777; line-height: 1.6; }

    /* Mission Box */
    .mission-box {
        text-align: center;
        max-width: 850px;
        margin: 0 auto;
        padding: 60px;
        background: #fff;
        border: 2px dashed #eee;
        border-radius: 30px;
        position: relative;
    }
    .mission-box i { font-size: 40px; color: var(--primary); margin-bottom: 25px; opacity: 0.5; }
    .mission-box h3 { font-size: 28px; font-weight: 800; margin-bottom: 20px; color: #111; }
    .mission-box p { font-size: 18px; color: #555; font-style: italic; line-height: 1.7; }

    @media (max-width: 768px) {
        .about-grid { grid-template-columns: 1fr; }
        .about-hero h1 { font-size: 36px; }
        .mission-box { padding: 30px; }
    }
</style>

<section class="about-hero">
    <div class="container">
        <h1>Empowering Your <span>Digital Future</span></h1>
        <p>Providing Sahiwal's community with world-class technology, high-speed connectivity, and a premium gaming environment.</p>
    </div>
</section>

<section class="about-section">
    <div class="container">
        <div class="about-grid">
            <div class="about-image">
                <img src="https://images.unsplash.com/photo-1550745165-9bc0b252726f?auto=format&fit=crop&q=80&w=1000" alt="Premium Lounge" style="width:100%; border-radius:25px; box-shadow: 0 25px 50px rgba(0,0,0,0.12);">
            </div>
            <div class="about-text">
                <h2>Our Vision Since 2026</h2>
                <p>Digital Hub was founded with a singular mission: to provide students, professionals, and gamers in Sahiwal with an international-standard digital environment. We don't just provide hardware; we foster a tech-driven community.</p>
                <p>Our dedicated team is always available to assist you, whether you are navigating complex online admissions, managing freelance projects, or competing in high-stakes gaming tournaments.</p>
                
                <div style="display: flex; gap: 40px; margin-top: 40px;">
                    <div>
                        <h3 style="color:var(--primary); font-size: 36px; font-weight: 900; margin:0;">10k+</h3>
                        <p style="font-size: 13px; font-weight: 800; color: #aaa; text-transform: uppercase; margin-top:5px;">Satisfied Users</p>
                    </div>
                    <div style="border-left: 2px solid #eee; padding-left: 40px;">
                        <h3 style="color:var(--primary); font-size: 36px; font-weight: 900; margin:0;">05+</h3>
                        <p style="font-size: 13px; font-weight: 800; color: #aaa; text-transform: uppercase; margin-top:5px;">Years of Excellence</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="why-choose-us">
            <div style="text-align: center;">
                <h2 style="font-size: 34px; font-weight: 800; color: #111;">Why <span style="color:var(--primary);">Choose</span> Digital Hub?</h2>
                <p style="color:#888; margin-top: 10px;">Setting the standard for digital lounges in the region.</p>
                
                <div class="feature-list">
                    <div class="feature-box">
                        <i class="fas fa-bolt"></i>
                        <h4>Gigabit Connectivity</h4>
                        <p>Specialized dedicated fiber lines ensuring zero-latency gaming and ultra-fast downloads.</p>
                    </div>
                    <div class="feature-box">
                        <i class="fas fa-user-shield"></i>
                        <h4>Data Privacy</h4>
                        <p>Your security is our priority. Every workstation session is wiped and encrypted after use.</p>
                    </div>
                    <div class="feature-box">
                        <i class="fas fa-microchip"></i>
                        <h4>Next-Gen Hardware</h4>
                        <p>Experience the power of RTX graphics and high-refresh-rate monitors for pro-gaming.</p>
                    </div>
                    <div class="feature-box">
                        <i class="fas fa-print"></i>
                        <h4>Full E-Suite</h4>
                        <p>Comprehensive support for scanning, high-resolution printing, and document composing.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="mission-box">
            <i class="fas fa-quote-left"></i>
            <h3>Our Mission</h3>
            <p>"To bridge the digital divide by making premium technology accessible to everyone. We strive to equip every student and gamer with the resources they need to excel in the global digital landscape."</p>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>