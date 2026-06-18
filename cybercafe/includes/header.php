<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cyber Cafe | Light & Modern</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', sans-serif; }
        :root {
            --primary: #007bff;
            --dark-text: #333333;
            --light-bg: #ffffff;
            --soft-gray: #f8f9fa;
            --border-color: #eeeeee;
        }
        body { background-color: var(--light-bg); color: var(--dark-text); overflow-x: hidden; }
        .container { width: 90%; max-width: 1200px; margin: auto; }

        /* Navbar */
        .navbar {
            background: #fff;
            padding: 18px 0;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 15px rgba(0,0,0,0.05);
            border-bottom: 1px solid var(--border-color);
        }
        .nav-content { display: flex; justify-content: space-between; align-items: center; }
        .logo { font-size: 24px; font-weight: 700; color: var(--dark-text); text-decoration: none; }
        .logo i { color: var(--primary); margin-right: 8px; }
        .logo span { color: var(--primary); }

        .nav-links { display: flex; list-style: none; gap: 25px; align-items: center; }
        .nav-links a { 
            color: var(--dark-text); 
            text-decoration: none; 
            font-size: 14px; 
            font-weight: 600; 
            transition: 0.3s;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .nav-links a:hover { color: var(--primary); }
        .btn-nav { 
            background: var(--primary); 
            color: #fff !important; 
            padding: 10px 22px; 
            border-radius: 50px; 
            box-shadow: 0 4px 10px rgba(0,123,255,0.2);
        }
    </style>
</head>
<body>

<header class="navbar">
    <div class="container nav-content">
        <a href="index.php" class="logo"><i class="fas fa-microchip"></i> CYBER<span>CAFE</span></a>
        <ul class="nav-links">
            <li><a href="index.php"><i class="fas fa-house"></i> Home</a></li>
            <li><a href="services.php"><i class="fas fa-server"></i> Services</a></li>
            <li><a href="pricing.php"><i class="fas fa-tags"></i> Pricing</a></li>
            <li><a href="about.php"><i class="fas fa-user-group"></i> About</a></li>
            <li><a href="contact.php"><i class="fas fa-paper-plane"></i> Contact</a></li>
            <li><a href="booking.php" class="btn-nav">Book Seat</a></li>
        </ul>
    </div>
</header>