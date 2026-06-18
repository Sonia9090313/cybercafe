<?php include 'includes/header.php'; ?>

<style>
    :root {
        --primary: #007bff;
        --dark: #111;
        --white: #ffffff;
    }

    /* 1. Navbar ke niche Badi aur Professional Picture */
    .main-hero {
        width: 100%;
        height: 550px; /* Badi Picture */
        background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), 
                    url('https://images.unsplash.com/photo-1550745165-9bc0b252726f?q=80&w=2000'); /* High Quality Image */
        background-size: cover;
        background-position: center;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        color: var(--white);
    }

    .hero-content h1 {
        font-size: 56px;
        font-weight: 900;
        text-transform: uppercase;
        letter-spacing: -1px;
        margin-bottom: 20px;
        text-shadow: 2px 4px 10px rgba(0,0,0,0.3);
    }

    .hero-content p {
        font-size: 20px;
        max-width: 700px;
        margin: 0 auto 30px;
        opacity: 0.9;
    }

    .btn-hero {
        padding: 15px 40px;
        background: var(--primary);
        color: #fff;
        text-decoration: none;
        font-weight: 700;
        border-radius: 5px;
        text-transform: uppercase;
        transition: 0.3s;
    }
    .btn-hero:hover {
        background: #fff;
        color: #000;
    }

    /* 2. Services Section */
    .services-wrapper {
        padding: 80px 0;
        background: #fff;
    }

    .section-title {
        text-align: center;
        margin-bottom: 60px;
    }
    .section-title h2 { font-size: 34px; font-weight: 800; color: var(--dark); }
    .section-title .bar { width: 60px; height: 4px; background: var(--primary); margin: 20px auto; }

    /* 3. Balanced Cards Grid */
    .services-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
        gap: 30px; /* Cards ke darmiyan space */
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 20px;
    }

    .pro-card {
        background: #fff;
        border-radius: 15px;
        overflow: hidden;
        border: 1px solid #eee;
        box-shadow: 0 10px 30px rgba(0,0,0,0.03);
        transition: 0.3s;
    }

    .pro-card:hover {
        border-color: var(--primary);
        box-shadow: 0 15px 45px rgba(0,0,0,0.07);
    }

    /* Card Image - Normal Professional Size */
    .card-img-box {
        width: 100%;
        height: 220px;
        overflow: hidden;
    }
    .card-img-box img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .card-body {
        padding: 30px;
    }
    .card-body h3 { font-size: 22px; font-weight: 700; margin-bottom: 12px; color: var(--dark); }
    .card-body p { font-size: 15px; color: #666; line-height: 1.6; margin-bottom: 0; }

    @media (max-width: 768px) {
        .main-hero { height: 400px; }
        .hero-content h1 { font-size: 36px; }
    }
</style>

<section class="main-hero">
    <div class="hero-content">
        <h1>Welcome to Digital Hub</h1>
        <p>The most advanced gaming and internet lounge in Sahiwal.</p>
        <a href="booking.php" class="btn-hero">Book Your Seat Now</a>
    </div>
</section>

<section class="services-wrapper">
    <div class="section-title">
        <h2>What We Provide</h2>
        <div class="bar"></div>
    </div>

    <div class="services-grid">
        
        <div class="pro-card">
            <div class="card-img-box">
                <img src="https://images.unsplash.com/photo-1542751371-adc38448a05e?q=80&w=800" alt="Gaming">
            </div>
            <div class="card-body">
                <h3>High-End Gaming</h3>
                <p>Experience ultra-smooth gameplay on RTX powered machines with 240Hz pro displays.</p>
            </div>
        </div>

        <div class="pro-card">
            <div class="card-img-box">
                <img src="https://images.unsplash.com/photo-1563986768609-322da13575f3?q=80&w=800" alt="Internet">
            </div>
            <div class="card-body">
                <h3>Fiber Internet</h3>
                <p>Enjoy blazing fast fiber-optic speeds for all your professional work and streaming needs.</p>
            </div>
        </div>

        <div class="pro-card">
            <div class="card-img-box">
                <img src="https://images.unsplash.com/photo-1517694712202-14dd9538aa97?q=80&w=800" alt="IT Services">
            </div>
            <div class="card-body">
                <h3>E-Services Desk</h3>
                <p>Quick and easy online form submissions, high-quality printing, and document scanning.</p>
            </div>
        </div>

    </div>
</section>

<?php include 'includes/footer.php'; ?>