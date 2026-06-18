<?php include 'includes/header.php'; ?>

<style>
    :root {
        --primary: #007bff;
        --dark: #1a1a1a;
        --gap: 25px; /* Cards ke darmiyan space */
    }

    /* 1. Navbar ke foran niche attractive picture */
    .hero-pricing {
        width: 100%;
        height: 400px;
        background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), 
                    url('https://images.unsplash.com/photo-1550745165-9bc0b252726f?q=80&w=2000');
        background-size: cover;
        background-position: center;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        color: #fff;
    }

    .hero-pricing h1 { font-size: 48px; font-weight: 800; text-transform: uppercase; letter-spacing: 2px; }
    .hero-pricing p { font-size: 18px; opacity: 0.9; margin-top: 10px; }

    /* 2. Main Container */
    .pricing-section {
        padding: 80px 0;
        background: #fdfdfd;
    }

    .section-title {
        text-align: center;
        margin-bottom: 50px;
    }
    .section-title h2 { font-size: 32px; color: var(--dark); font-weight: 700; }
    .section-title .bar { width: 50px; height: 4px; background: var(--primary); margin: 15px auto; }

    /* 3. Separated Short Cards */
    .pricing-list {
        max-width: 1000px;
        margin: 0 auto;
        padding: 0 20px;
    }

    .price-card-horizontal {
        background: #fff;
        display: flex;
        align-items: center;
        border-radius: 15px;
        overflow: hidden;
        margin-bottom: var(--gap); /* SPACE BETWEEN CARDS */
        box-shadow: 0 10px 25px rgba(0,0,0,0.05);
        border: 1px solid #eee;
        transition: 0.4s;
        height: 160px; /* Short Height */
    }

    .price-card-horizontal:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(0,123,255,0.1);
        border-color: var(--primary);
    }

    /* Card Image */
    .card-img {
        width: 220px;
        height: 100%;
        flex-shrink: 0;
    }
    .card-img img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    /* Card Info */
    .card-info {
        flex: 1;
        padding: 0 30px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .details h3 { font-size: 22px; color: var(--dark); margin-bottom: 5px; }
    .details p { color: #777; font-size: 14px; }

    /* Price & Button */
    .price-box { text-align: right; }
    .amount { font-size: 28px; font-weight: 800; color: var(--primary); display: block; }
    .amount span { font-size: 14px; color: #999; font-weight: 400; }

    .btn-select {
        display: inline-block;
        margin-top: 10px;
        padding: 10px 25px;
        background: var(--dark);
        color: #fff;
        text-decoration: none;
        border-radius: 8px;
        font-weight: 600;
        font-size: 14px;
        transition: 0.3s;
    }

    .btn-select:hover {
        background: var(--primary);
    }

    /* Responsive */
    @media (max-width: 768px) {
        .price-card-horizontal { height: auto; flex-direction: column; text-align: center; }
        .card-img { width: 100%; height: 180px; }
        .card-info { flex-direction: column; padding: 25px; gap: 20px; }
        .price-box { text-align: center; }
    }
</style>

<section class="hero-pricing">
    <h1>Our Pricing</h1>
    <p>Flexible plans for every digital enthusiast</p>
</section>

<section class="pricing-section">
    <div class="section-title">
        <h2>Choose Your Package</h2>
        <div class="bar"></div>
    </div>

    <div class="pricing-list">
        
        <div class="price-card-horizontal">
            <div class="card-img">
                <img src="https://images.unsplash.com/photo-1544197150-b99a580bb7a8?q=80&w=600">
            </div>
            <div class="card-info">
                <div class="details">
                    <h3>Basic Browsing</h3>
                    <p>Standard speed for research & social work.</p>
                </div>
                <div class="price-box">
                    <span class="amount">Rs. 60 <span>/ hr</span></span>
                    <a href="booking.php" class="btn-select">Book Now</a>
                </div>
            </div>
        </div>

        <div class="price-card-horizontal" style="border-left: 5px solid var(--primary);">
            <div class="card-img">
                <img src="https://images.unsplash.com/photo-1542751371-adc38448a05e?q=80&w=600">
            </div>
            <div class="card-info">
                <div class="details">
                    <h3>Pro Gaming Arena</h3>
                    <p>VIP cabins with RTX 40-series builds.</p>
                </div>
                <div class="price-box">
                    <span class="amount">Rs. 150 <span>/ hr</span></span>
                    <a href="booking.php" class="btn-select" style="background: var(--primary);">Book Now</a>
                </div>
            </div>
        </div>

        <div class="price-card-horizontal">
            <div class="card-img">
                <img src="https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?q=80&w=600">
            </div>
            <div class="card-info">
                <div class="details">
                    <h3>Full Day Pass</h3>
                    <p>Unlimited high-speed access for 12 hours.</p>
                </div>
                <div class="price-box">
                    <span class="amount">Rs. 800 <span>/ day</span></span>
                    <a href="booking.php" class="btn-select">Book Now</a>
                </div>
            </div>
        </div>

    </div>
</section>

<?php include 'includes/footer.php'; ?>