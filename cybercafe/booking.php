<?php include 'includes/header.php'; ?>

<style>
    /* 1. Simple & Clean Page Title */
    .page-title-simple {
        padding: 60px 0 20px;
        text-align: center;
        background: #fff;
    }
    .page-title-simple h1 { 
        font-size: 36px; 
        font-weight: 900; 
        color: #111; 
        letter-spacing: -1px;
    }
    .page-title-simple span { color: var(--primary); }
    .page-title-simple p { color: #888; font-size: 15px; margin-top: 10px; }

    /* 2. Main Booking Section */
    .booking-wrapper {
        padding: 40px 0 100px;
        background: #fff;
    }

    .booking-container-slim {
        max-width: 850px;
        margin: 0 auto;
        display: grid;
        grid-template-columns: 1fr 1.6fr; /* Left info, Right form */
        background: #fff;
        border: 1px solid #eee;
        border-radius: 30px;
        overflow: hidden;
        box-shadow: 0 20px 50px rgba(0,0,0,0.03);
    }

    /* Left Info Column (Solid Color) */
    .info-side {
        background: #fafafa;
        padding: 50px 40px;
        border-right: 1px solid #eee;
    }
    .info-side h3 { font-size: 20px; font-weight: 800; margin-bottom: 20px; color: #111; }
    
    .benefit-item { margin-bottom: 25px; }
    .benefit-item h4 { font-size: 14px; font-weight: 800; color: var(--primary); margin-bottom: 5px; text-transform: uppercase; }
    .benefit-item p { font-size: 13px; color: #777; line-height: 1.5; margin: 0; }

    /* Right Form Column */
    .form-side {
        padding: 50px;
        background: #fff;
    }
    .form-side h2 { font-size: 24px; font-weight: 800; margin-bottom: 30px; }

    /* Modern Minimal Inputs */
    .input-group { margin-bottom: 25px; }
    .input-group label { display: block; font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 1px; color: #aaa; margin-bottom: 8px; }
    
    .minimal-input {
        width: 100%;
        padding: 15px 0;
        border: none;
        border-bottom: 2px solid #f0f0f0;
        background: transparent;
        font-size: 16px;
        font-weight: 500;
        color: #111;
        transition: 0.3s;
        border-radius: 0;
    }
    .minimal-input:focus {
        outline: none;
        border-bottom-color: var(--primary);
    }

    .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 30px; }

    /* Action Button */
    .btn-submit-booking {
        width: 100%;
        padding: 18px;
        background: #111; /* Dark Black button for premium feel */
        color: #fff;
        border: none;
        border-radius: 12px;
        font-weight: 800;
        font-size: 14px;
        text-transform: uppercase;
        letter-spacing: 1px;
        cursor: pointer;
        transition: 0.3s;
        margin-top: 20px;
    }
    .btn-submit-booking:hover {
        background: var(--primary);
        color: #000;
        transform: translateY(-3px);
    }

    @media (max-width: 800px) {
        .booking-container-slim { grid-template-columns: 1fr; }
        .info-side { border-right: none; border-bottom: 1px solid #eee; }
    }
</style>

<section class="page-title-simple">
    <div class="container">
        <h1>Book <span>A Session</span></h1>
        <p>Fill out the form below to reserve your premium spot.</p>
    </div>
</section>

<section class="booking-wrapper">
    <div class="container">
        <div class="booking-container-slim">
            
            <div class="info-side">
                <h3>Reservation Rules</h3>
                
                <div class="benefit-item">
                    <h4>Arrival Time</h4>
                    <p>Please arrive at least 10 minutes before your slot starts.</p>
                </div>

                <div class="benefit-item">
                    <h4>Free Cancellation</h4>
                    <p>You can cancel or reschedule up to 2 hours before.</p>
                </div>

                <div class="benefit-item">
                    <h4>Support</h4>
                    <p>Need help? Call us at +92 300 1234567 anytime.</p>
                </div>
            </div>

            <div class="form-side">
                <h2>Enter Details</h2>
                <form action="process_booking.php" method="POST">
                    
                    <div class="input-group">
                        <label>Full Name</label>
                        <input type="text" name="customer_name" class="minimal-input" placeholder="e.g. Ali Ahmed" required>
                    </div>

                    <div class="input-group">
                        <label>Select Service</label>
                        <select name="service_type" class="minimal-input">
                            <option value="gaming">Gaming Arena (RTX)</option>
                            <option value="internet">Fast Internet</option>
                            <option value="printing">Printing & Scanning</option>
                        </select>
                    </div>

                    <div class="grid-2">
                        <div class="input-group">
                            <label>Preferred Date</label>
                            <input type="date" name="book_date" class="minimal-input" required>
                        </div>
                        <div class="input-group">
                            <label>Start Time</label>
                            <input type="time" name="book_time" class="minimal-input" required>
                        </div>
                    </div>

                    <button type="submit" class="btn-submit-booking">Confirm Booking Now</button>
                    
                </form>
            </div>

        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>