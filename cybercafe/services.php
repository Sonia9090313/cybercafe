<?php include 'includes/header.php'; ?>

<style>
    .hero-banner {
        width: 100%; height: 400px;
        background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), 
        url('https://images.unsplash.com/photo-1542751371-adc38448a05e?q=80&w=2070');
        background-size: cover; background-position: center; background-attachment: fixed;
        display: flex; align-items: center; justify-content: center; color: #fff; text-align: center;
    }
    .services-container { padding: 80px 8%; background: #fdfdfd; }
    .services-grid-compact { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 30px; }
    
    .short-card {
        background: #fff; border-radius: 20px; overflow: hidden; border: 1px solid #eee;
        transition: 0.4s; text-align: center; opacity: 0; transform: translateY(30px);
    }
    .short-card.reveal { opacity: 1; transform: translateY(0); }
    .short-card:hover { transform: translateY(-10px); box-shadow: 0 20px 40px rgba(0,0,0,0.1); border-color: var(--primary); }
    
    .card-img-box { width: 100%; height: 160px; overflow: hidden; }
    .card-img-box img { width: 100%; height: 100%; object-fit: cover; transition: 0.5s; }
    .short-card:hover .card-img-box img { transform: scale(1.1); }
    
    .card-body { padding: 30px 20px; position: relative; }
    .card-body i {
        font-size: 22px; color: #fff; background: var(--primary);
        width: 55px; height: 55px; line-height: 48px; border-radius: 50%;
        margin-top: -55px; position: relative; border: 5px solid #fff; display: inline-block;
        transition: 0.4s;
    }
    .short-card:hover .card-body i { transform: rotateY(360deg); }
    .card-body h3 { font-size: 20px; margin: 15px 0 10px; }
    .card-body p { color: #777; font-size: 14px; }
</style>

<section class="hero-banner">
    <div><h1 style="font-size: 50px;">OUR SERVICES</h1><p>Fast. Reliable. Modern.</p></div>
</section>

<section class="services-container">
    <div class="services-grid-compact">
        <div class="short-card">
            <div class="card-img-box"><img src="https://images.unsplash.com/photo-1542751371-adc38448a05e?q=80&w=600"></div>
            <div class="card-body"><i class="fas fa-gamepad"></i><h3>Gaming Arena</h3><p>RTX Powered rigs with high refresh rate screens.</p></div>
        </div>
        <div class="short-card">
            <div class="card-img-box"><img src="https://images.unsplash.com/photo-1544197150-b99a580bb7a8?q=80&w=600"></div>
            <div class="card-body"><i class="fas fa-wifi"></i><h3>High Speed WiFi</h3><p>Dedicated fiber optic for smooth 4K streaming.</p></div>
        </div>
        <div class="short-card">
            <div class="card-img-box"><img src="https://images.unsplash.com/photo-1562654501-a0ccc0fc3fb1?q=80&w=600"></div>
            <div class="card-body"><i class="fas fa-print"></i><h3>Printing Hub</h3><p>Fast color printing and document scanning services.</p></div>
        </div>
        <div class="short-card">
            <div class="card-img-box"><img src="https://images.unsplash.com/photo-1516321318423-f06f85e504b3?q=80&w=600"></div>
            <div class="card-body"><i class="fas fa-file-invoice"></i><h3>E-Services</h3><p>Expert help for online form submissions & jobs.</p></div>
        </div>
    </div>
</section>

<script>
    window.addEventListener('scroll', () => {
        document.querySelectorAll('.short-card').forEach((card, i) => {
            if(card.getBoundingClientRect().top < window.innerHeight - 50) {
                setTimeout(() => card.classList.add('reveal'), i * 150);
            }
        });
    });
    window.dispatchEvent(new Event('scroll'));
</script>

<?php include 'includes/footer.php'; ?>