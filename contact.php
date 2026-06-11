<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>James B. Laag | Contact - BSIT Portfolio</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Google Fonts - BSIT Professional Theme -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- AOS Animation Library -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <style>
        :root {
            --bsit-navy: #0B1120;
            --bsit-deep-blue: #0F172A;
            --bsit-blue: #1E3A5F;
            --bsit-accent-blue: #2563EB;
            --bsit-cyan: #06B6D4;
            --bsit-emerald: #10B981;
            --bsit-slate: #334155;
            --bsit-gray: #64748B;
            --bsit-light: #F1F5F9;
            --bsit-white: #FFFFFF;
            --gradient-bsit: linear-gradient(135deg, #1E3A5F, #2563EB, #06B6D4);
            --card-bg: rgba(15, 23, 42, 0.85);
            --border-glow: rgba(37, 99, 235, 0.3);
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background: var(--bsit-navy);
            min-height: 100vh;
            color: var(--bsit-white);
            overflow-x: hidden;
        }
        
        /* BSIT Pattern Overlay */
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: 
                radial-gradient(circle at 20% 50%, rgba(37, 99, 235, 0.08) 0%, transparent 50%),
                radial-gradient(circle at 80% 80%, rgba(6, 182, 212, 0.06) 0%, transparent 50%);
            pointer-events: none;
            z-index: -1;
        }
        
        /* Code-inspired Grid Overlay */
        body::after {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-image: 
                linear-gradient(rgba(37, 99, 235, 0.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(37, 99, 235, 0.03) 1px, transparent 1px);
            background-size: 40px 40px;
            pointer-events: none;
            z-index: -1;
        }
        
        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }
        ::-webkit-scrollbar-track {
            background: var(--bsit-deep-blue);
        }
        ::-webkit-scrollbar-thumb {
            background: var(--bsit-accent-blue);
            border-radius: 10px;
        }
        
        /* ===== PROFESSIONAL NAVBAR - BSIT THEME ===== */
        .navbar-container {
            background: rgba(11, 17, 32, 0.95);
            backdrop-filter: blur(16px);
            position: sticky;
            top: 0;
            z-index: 1000;
            border-bottom: 1px solid var(--border-glow);
        }
        
        .navbar-inner {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0.75rem 2rem;
        }
        
        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            text-decoration: none;
        }
        
        .brand-icon {
            width: 42px;
            height: 42px;
            background: var(--gradient-bsit);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
            color: white;
            font-weight: 700;
            box-shadow: 0 0 20px rgba(37, 99, 235, 0.4);
        }
        
        .brand-text {
            font-weight: 700;
            font-size: 1.25rem;
            color: white;
            letter-spacing: -0.3px;
        }
        
        .brand-text span {
            font-weight: 400;
            color: var(--bsit-gray);
            font-size: 0.9rem;
        }
        
        .nav-menu {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 0.5rem;
            margin: 0;
            padding: 0;
            list-style: none;
        }
        
        .nav-link-custom {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            padding: 0.6rem 1.2rem;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 500;
            font-size: 0.9rem;
            transition: all 0.3s ease;
            color: var(--bsit-gray);
            background: transparent;
        }
        
        .nav-link-custom i {
            font-size: 1rem;
            transition: transform 0.2s ease;
        }
        
        .nav-link-custom:hover {
            background: rgba(37, 99, 235, 0.1);
            color: var(--bsit-cyan);
            transform: translateY(-2px);
        }
        
        .nav-link-custom:hover i {
            transform: scale(1.1);
        }
        
        .nav-link-custom.active {
            background: var(--gradient-bsit);
            color: white;
            box-shadow: 0 4px 15px rgba(37, 99, 235, 0.4);
        }
        
        .nav-link-custom.active i {
            color: white;
        }
        
        .mobile-menu-btn {
            display: none;
            background: rgba(37, 99, 235, 0.15);
            border: 1px solid var(--border-glow);
            color: white;
            font-size: 1.5rem;
            padding: 0.5rem 1rem;
            border-radius: 50px;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .mobile-menu-btn:hover {
            background: var(--bsit-accent-blue);
            color: var(--bsit-navy);
        }
        
        .desktop-layout {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        /* ===== CONTACT SECTION - BSIT THEME ===== */
        .contact-container {
            max-width: 1400px;
            margin: 2rem auto;
            padding: 0 2rem;
        }
        
        .section-title {
            text-align: center;
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 3rem;
            position: relative;
        }
        
        .section-title span {
            background: var(--gradient-bsit);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }
        
        .section-title::after {
            content: '';
            position: absolute;
            bottom: -15px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 3px;
            background: var(--gradient-bsit);
            border-radius: 3px;
        }
        
        /* Contact Grid */
        .contact-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
        }
        
        /* Glass Cards */
        .glass-card {
            background: var(--card-bg);
            backdrop-filter: blur(12px);
            border-radius: 1.5rem;
            padding: 2rem;
            transition: all 0.4s ease;
            border: 1px solid var(--border-glow);
            height: 100%;
        }
        
        .glass-card:hover {
            transform: translateY(-8px);
            border-color: var(--bsit-cyan);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
        }
        
        .info-header, .form-header {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid rgba(37, 99, 235, 0.3);
        }
        
        .info-header i, .form-header i {
            font-size: 2rem;
            color: var(--bsit-cyan);
        }
        
        .info-header h2, .form-header h2 {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--bsit-white);
            margin: 0;
        }
        
        /* Contact Details */
        .contact-details {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }
        
        .contact-item {
            display: flex;
            align-items: flex-start;
            gap: 1rem;
            padding: 1rem;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 1rem;
            transition: all 0.3s ease;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .contact-item:hover {
            background: rgba(37, 99, 235, 0.1);
            transform: translateX(5px);
            border-color: var(--bsit-cyan);
        }
        
        .contact-icon {
            width: 50px;
            height: 50px;
            background: rgba(37, 99, 235, 0.15);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        
        .contact-icon i {
            font-size: 1.3rem;
            color: var(--bsit-cyan);
        }
        
        .contact-text {
            flex: 1;
        }
        
        .contact-text h4 {
            font-size: 0.75rem;
            color: var(--bsit-gray);
            margin-bottom: 0.25rem;
            letter-spacing: 0.5px;
        }
        
        .contact-text p, .contact-text a {
            font-size: 1rem;
            font-weight: 500;
            color: var(--bsit-white);
            text-decoration: none;
            transition: color 0.3s ease;
        }
        
        .contact-text a:hover {
            color: var(--bsit-cyan);
        }
        
        .email-group {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }
        
        .email-group a {
            display: block;
        }
        
        /* Social Links */
        .social-section {
            margin-top: 2rem;
            padding-top: 1.5rem;
            border-top: 2px solid rgba(37, 99, 235, 0.3);
        }
        
        .social-section h3 {
            font-size: 1rem;
            font-weight: 600;
            color: var(--bsit-white);
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .social-links-grid {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
        }
        
        .social-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.7rem 1.5rem;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
            background: rgba(255, 255, 255, 0.05);
            color: var(--bsit-gray);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .social-btn i {
            font-size: 1.1rem;
        }
        
        .social-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
        }
        
        .social-btn.facebook:hover {
            background: #1877f2;
            color: white;
            border-color: #1877f2;
        }
        
        .social-btn.github:hover {
            background: #333;
            color: white;
            border-color: #333;
        }
        
        /* Contact Form */
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        .form-group label {
            display: block;
            font-size: 0.8rem;
            font-weight: 500;
            color: var(--bsit-gray);
            margin-bottom: 0.5rem;
        }
        
        .form-group label i {
            margin-right: 0.5rem;
            color: var(--bsit-cyan);
        }
        
        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 0.8rem 1rem;
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 0.75rem;
            font-family: 'Inter', sans-serif;
            font-size: 0.9rem;
            transition: all 0.3s ease;
            background: rgba(255, 255, 255, 0.05);
            color: var(--bsit-white);
        }
        
        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: var(--bsit-cyan);
            box-shadow: 0 0 0 3px rgba(6, 182, 212, 0.1);
            background: rgba(255, 255, 255, 0.08);
        }
        
        .form-group input::placeholder,
        .form-group textarea::placeholder {
            color: var(--bsit-gray);
        }
        
        .submit-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: var(--gradient-bsit);
            color: white;
            padding: 0.8rem 2rem;
            border-radius: 50px;
            font-weight: 600;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
            width: 100%;
            justify-content: center;
        }
        
        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(37, 99, 235, 0.4);
        }
        
        .success-message {
            background: rgba(16, 185, 129, 0.1);
            border: 1px solid var(--bsit-emerald);
            color: var(--bsit-emerald);
            padding: 1rem;
            border-radius: 0.75rem;
            margin-bottom: 1rem;
            text-align: center;
        }
        
        .error-message {
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid #ef4444;
            color: #ef4444;
            padding: 1rem;
            border-radius: 0.75rem;
            margin-bottom: 1rem;
            text-align: center;
        }
        
        footer {
            text-align: center;
            padding: 2rem;
            background: rgba(0, 0, 0, 0.4);
            margin-top: 2rem;
            border-top: 1px solid var(--border-glow);
        }
        
        /* BSIT Badge */
        .bsit-badge {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: rgba(30, 58, 95, 0.8);
            backdrop-filter: blur(8px);
            padding: 0.5rem 1rem;
            border-radius: 50px;
            font-size: 0.7rem;
            font-family: 'JetBrains Mono', monospace;
            color: var(--bsit-cyan);
            border: 1px solid var(--border-glow);
            z-index: 99;
            pointer-events: none;
        }
        
        /* Responsive */
        @media (max-width: 1024px) {
            .nav-link-custom {
                padding: 0.5rem 0.9rem;
                font-size: 0.8rem;
            }
        }
        
        @media (max-width: 900px) {
            .mobile-menu-btn {
                display: block;
            }
            .nav-menu {
                display: none;
                flex-direction: column;
                width: 100%;
                margin-top: 1rem;
                gap: 0.75rem;
            }
            .nav-menu.active {
                display: flex;
            }
            .nav-link-custom {
                width: 100%;
                justify-content: center;
                padding: 0.8rem;
            }
            .desktop-layout {
                flex-direction: column;
                align-items: stretch;
            }
            .navbar-brand {
                justify-content: space-between;
            }
            .navbar-inner {
                padding: 0.75rem 1.5rem;
            }
            .contact-container {
                padding: 0 1rem;
            }
            .contact-grid {
                grid-template-columns: 1fr;
                gap: 1.5rem;
            }
        }
        
        @media (max-width: 768px) {
            .section-title {
                font-size: 1.8rem;
            }
            .info-header h2,
            .form-header h2 {
                font-size: 1.2rem;
            }
            .contact-item {
                flex-direction: column;
                text-align: center;
            }
            .contact-icon {
                margin: 0 auto;
            }
            .bsit-badge {
                display: none;
            }
        }
    </style>
</head>
<body>

<!-- BSIT Identity Badge -->
<div class="bsit-badge">
    <i class="fas fa-graduation-cap"></i> BSIT | Batch 2022
</div>

<!-- Professional Navbar -->
<div class="navbar-container">
    <div class="navbar-inner">
        <div class="desktop-layout">
            <a href="index.php" class="navbar-brand">
                <div class="brand-icon">J</div>
                <div class="brand-text">James Laag <span>| BSIT Portfolio</span></div>
            </a>
            
            <button class="mobile-menu-btn" id="mobileMenuBtn">
                <i class="fas fa-bars"></i>
            </button>
            
            <ul class="nav-menu" id="navMenu">
                <li class="nav-item">
                    <a class="nav-link-custom" href="index.php">
                        <i class="fas fa-home"></i> Home
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link-custom" href="about.php">
                        <i class="fas fa-user"></i> About
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link-custom" href="skills.php">
                        <i class="fas fa-code"></i> Skills
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link-custom" href="projects.php">
                        <i class="fas fa-project-diagram"></i> Projects
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link-custom" href="experience.php">
                        <i class="fas fa-briefcase"></i> Experience
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link-custom" href="education.php">
                        <i class="fas fa-graduation-cap"></i> Education
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link-custom" href="achievements.php">
                        <i class="fas fa-trophy"></i> Achievements
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link-custom active" href="contact.php">
                        <i class="fas fa-envelope"></i> Contact
                    </a>
                </li>
            </ul>
        </div>
    </div>
</div>

<!-- Contact Section -->
<div class="contact-container">
    <h1 class="section-title" data-aos="fade-up"><span>Get In Touch</span></h1>
    
    <div class="contact-grid">
        <!-- Contact Information -->
        <div class="glass-card" data-aos="fade-up" data-aos-delay="100">
            <div class="info-header">
                <i class="fas fa-address-card"></i>
                <h2>Contact Information</h2>
            </div>
            
            <div class="contact-details">
                <!-- Email Section -->
                <div class="contact-item">
                    <div class="contact-icon">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div class="contact-text">
                        <h4>Email Address</h4>
                        <div class="email-group">
                            <a href="mailto:jameslaag2003@gmail.com">jameslaag2003@gmail.com</a>
                            <a href="mailto:jameslaag1228@gmail.com">jameslaag1228@gmail.com</a>
                        </div>
                    </div>
                </div>
                
                <!-- Phone Section -->
                <div class="contact-item">
                    <div class="contact-icon">
                        <i class="fas fa-phone-alt"></i>
                    </div>
                    <div class="contact-text">
                        <h4>Phone Number</h4>
                        <a href="tel:+639813527364">+63 981 352 7364</a>
                    </div>
                </div>
            </div>
            
            <!-- Social Links Section -->
            <div class="social-section">
                <h3>
                    <i class="fas fa-share-alt"></i>
                    Connect with me
                </h3>
                <div class="social-links-grid">
                    <a href="https://web.facebook.com/JamLagz28" target="_blank" class="social-btn facebook">
                        <i class="fab fa-facebook-f"></i> Facebook
                    </a>
                    <a href="https://github.com/jamlagz28" target="_blank" class="social-btn github">
                        <i class="fab fa-github"></i> GitHub
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Contact Form -->
        <div class="glass-card" data-aos="fade-up" data-aos-delay="200">
            <div class="form-header">
                <i class="fas fa-paper-plane"></i>
                <h2>Send Me a Message</h2>
            </div>
            
            <?php
            // ===== DATABASE CONNECTION WITH AUTO-CREATION =====
            // Preserved all existing functionality
            
            $servername = "localhost";
            $username = "root";
            $password = "";
            
            // Try to create database if it doesn't exist
            try {
                $tempConn = new mysqli($servername, $username, $password);
                $db_check = $tempConn->query("SELECT SCHEMA_NAME FROM INFORMATION_SCHEMA.SCHEMATA WHERE SCHEMA_NAME = 'portfolio_db'");
                if ($db_check->num_rows == 0) {
                    $tempConn->query("CREATE DATABASE portfolio_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
                }
                $tempConn->close();
            } catch (Exception $e) {
                // Silently handle
            }
            
            $conn = new mysqli($servername, $username, $password, "portfolio_db");
            
            if ($conn->connect_error) {
                echo '<div class="error-message"><i class="fas fa-exclamation-circle"></i> Database connection failed. Messages will not be saved, but you can still contact me via email.</div>';
                $db_connected = false;
            } else {
                $db_connected = true;
                $table_check = $conn->query("SHOW TABLES LIKE 'messages'");
                if ($table_check->num_rows == 0) {
                    $create_table = "CREATE TABLE messages (
                        id INT(11) AUTO_INCREMENT PRIMARY KEY,
                        name VARCHAR(255) NOT NULL,
                        email VARCHAR(255) NOT NULL,
                        message TEXT NOT NULL,
                        created_at DATETIME NOT NULL
                    )";
                    $conn->query($create_table);
                }
            }
            
            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                if ($db_connected) {
                    $name = $conn->real_escape_string($_POST['name']);
                    $email = $conn->real_escape_string($_POST['email']);
                    $message = $conn->real_escape_string($_POST['message']);
                    
                    $sql = "INSERT INTO messages (name, email, message, created_at) VALUES ('$name', '$email', '$message', NOW())";
                    
                    if ($conn->query($sql) === TRUE) {
                        echo '<div class="success-message"><i class="fas fa-check-circle"></i> Message sent successfully! I\'ll get back to you soon.</div>';
                    } else {
                        echo '<div class="error-message"><i class="fas fa-exclamation-circle"></i> Error: Could not save message. Please try again.</div>';
                    }
                } else {
                    echo '<div class="success-message"><i class="fas fa-check-circle"></i> Thank you for your message! Please feel free to reach out via email or phone.</div>';
                }
            }
            ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label for="name"><i class="fas fa-user"></i> Your Name</label>
                    <input type="text" id="name" name="name" required placeholder="Enter your full name">
                </div>
                
                <div class="form-group">
                    <label for="email"><i class="fas fa-envelope"></i> Email Address</label>
                    <input type="email" id="email" name="email" required placeholder="Enter your email address">
                </div>
                
                <div class="form-group">
                    <label for="message"><i class="fas fa-comment"></i> Message</label>
                    <textarea id="message" name="message" rows="5" required placeholder="Write your message here..."></textarea>
                </div>
                
                <button type="submit" class="submit-btn">
                    <i class="fas fa-paper-plane"></i> Send Message
                </button>
            </form>
        </div>
    </div>
</div>

<footer>
    <p>© 2026 James B. Laag | BSIT Portfolio | Northern Bukidnon State College | <i class="fas fa-code"></i> Building solutions that matter</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

<script>
    AOS.init({
        duration: 800,
        once: true,
        offset: 100
    });
    
    const mobileMenuBtn = document.getElementById('mobileMenuBtn');
    const navMenu = document.getElementById('navMenu');
    
    mobileMenuBtn.addEventListener('click', function() {
        navMenu.classList.toggle('active');
        const icon = mobileMenuBtn.querySelector('i');
        if (navMenu.classList.contains('active')) {
            icon.classList.remove('fa-bars');
            icon.classList.add('fa-times');
        } else {
            icon.classList.remove('fa-times');
            icon.classList.add('fa-bars');
        }
    });
    
    const navLinks = document.querySelectorAll('.nav-link-custom');
    navLinks.forEach(link => {
        link.addEventListener('click', () => {
            if (window.innerWidth <= 900) {
                navMenu.classList.remove('active');
                const icon = mobileMenuBtn.querySelector('i');
                icon.classList.remove('fa-times');
                icon.classList.add('fa-bars');
            }
        });
    });
</script>
</body>
</html>