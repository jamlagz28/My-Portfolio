<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>James B. Laag | Education & Certifications</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Google Fonts - Premium Font Combination -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Space+Grotesk:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- Lightbox for Images -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.4/css/lightbox.min.css">
    
    <!-- AOS Animation Library -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <style>
        :root {
            --bg-dark: #0A0F1E;
            --bg-card: rgba(15, 23, 42, 0.85);
            --primary-cyan: #00D4FF;
            --primary-blue: #3B82F6;
            --primary-purple: #8B5CF6;
            --accent-glow: rgba(0, 212, 255, 0.15);
            --text-white: #FFFFFF;
            --text-gray: #94A3B8;
            --border-glow: rgba(0, 212, 255, 0.3);
            --gradient-primary: linear-gradient(135deg, var(--primary-cyan), var(--primary-blue), var(--primary-purple));
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--bg-dark);
            min-height: 100vh;
            color: var(--text-white);
            overflow-x: hidden;
        }
        
        /* Animated Background */
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: radial-gradient(circle at 20% 50%, rgba(0, 212, 255, 0.08) 0%, transparent 50%),
                        radial-gradient(circle at 80% 80%, rgba(139, 92, 246, 0.08) 0%, transparent 50%);
            pointer-events: none;
            z-index: -1;
        }
        
        /* Grid Pattern Overlay */
        body::after {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-image: 
                linear-gradient(rgba(0, 212, 255, 0.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(0, 212, 255, 0.03) 1px, transparent 1px);
            background-size: 50px 50px;
            pointer-events: none;
            z-index: -1;
        }
        
        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }
        ::-webkit-scrollbar-track {
            background: var(--bg-dark);
        }
        ::-webkit-scrollbar-thumb {
            background: var(--primary-cyan);
            border-radius: 10px;
        }
        
        /* ===== PROFESSIONAL NAVBAR ===== */
        .navbar-container {
            background: rgba(10, 15, 30, 0.95);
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
            background: var(--gradient-primary);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
            color: white;
            font-weight: 700;
            box-shadow: 0 0 20px rgba(0, 212, 255, 0.3);
        }
        
        .brand-text {
            font-weight: 700;
            font-size: 1.25rem;
            color: white;
            letter-spacing: -0.3px;
        }
        
        .brand-text span {
            font-weight: 400;
            color: var(--text-gray);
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
            color: var(--text-gray);
            background: transparent;
        }
        
        .nav-link-custom i {
            font-size: 1rem;
            transition: transform 0.2s ease;
        }
        
        .nav-link-custom:hover {
            background: rgba(0, 212, 255, 0.1);
            color: var(--primary-cyan);
            transform: translateY(-2px);
        }
        
        .nav-link-custom:hover i {
            transform: scale(1.1);
        }
        
        .nav-link-custom.active {
            background: var(--gradient-primary);
            color: white;
            box-shadow: 0 4px 15px rgba(0, 212, 255, 0.4);
        }
        
        .nav-link-custom.active i {
            color: white;
        }
        
        .mobile-menu-btn {
            display: none;
            background: rgba(0, 212, 255, 0.15);
            border: 1px solid var(--border-glow);
            color: white;
            font-size: 1.5rem;
            padding: 0.5rem 1rem;
            border-radius: 50px;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .mobile-menu-btn:hover {
            background: var(--primary-cyan);
            color: var(--bg-dark);
        }
        
        .desktop-layout {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        /* ===== EDUCATION SECTION ===== */
        .education-container {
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
            background: var(--gradient-primary);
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
            background: var(--gradient-primary);
            border-radius: 3px;
        }
        
        /* Modern Glass Education Card */
        .education-card {
            background: var(--bg-card);
            backdrop-filter: blur(12px);
            border-radius: 1.5rem;
            overflow: hidden;
            margin-bottom: 2rem;
            transition: all 0.4s ease;
            border: 1px solid var(--border-glow);
        }
        
        .education-card:hover {
            transform: translateY(-6px);
            border-color: var(--primary-cyan);
            box-shadow: 0 25px 45px rgba(0, 0, 0, 0.3);
        }
        
        .education-header {
            background: var(--gradient-primary);
            padding: 1.5rem 2rem;
            color: white;
            position: relative;
            overflow: hidden;
        }
        
        .education-header::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200px;
            height: 200px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            pointer-events: none;
        }
        
        .school-logo {
            display: flex;
            align-items: center;
            gap: 1rem;
            position: relative;
            z-index: 1;
        }
        
        .school-logo-img {
            width: 60px;
            height: 60px;
            object-fit: contain;
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.15);
            padding: 8px;
            transition: transform 0.3s ease;
        }
        
        .school-logo-img:hover {
            transform: scale(1.08);
        }
        
        .education-header h2 {
            font-size: 1.6rem;
            font-weight: 700;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            position: relative;
            z-index: 1;
        }
        
        .education-header h2 i {
            font-size: 2rem;
        }
        
        .education-content {
            padding: 2rem;
        }
        
        /* Info Rows */
        .education-info {
            display: flex;
            flex-direction: column;
            gap: 1rem;
            margin-bottom: 2rem;
        }
        
        .info-row {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 0.85rem 1.25rem;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 1rem;
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: all 0.3s ease;
        }
        
        .info-row:hover {
            background: rgba(0, 212, 255, 0.1);
            border-color: var(--primary-cyan);
        }
        
        .info-icon {
            width: 48px;
            height: 48px;
            background: rgba(0, 212, 255, 0.1);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .info-icon i {
            font-size: 1.3rem;
            color: var(--primary-cyan);
        }
        
        .info-text h4 {
            font-size: 0.75rem;
            color: var(--text-gray);
            margin: 0;
            letter-spacing: 0.5px;
        }
        
        .info-text p {
            font-size: 1rem;
            font-weight: 600;
            color: var(--text-white);
            margin: 0;
        }
        
        /* Certifications Section */
        .certifications-section {
            margin-top: 2rem;
            padding-top: 1.5rem;
            border-top: 2px solid rgba(0, 212, 255, 0.2);
        }
        
        .cert-title {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            font-size: 1.2rem;
            font-weight: 700;
            color: var(--text-white);
            margin-bottom: 1.5rem;
        }
        
        .cert-title i {
            color: var(--primary-cyan);
            font-size: 1.3rem;
        }
        
        .counter-wrapper {
            text-align: center;
            margin-bottom: 2rem;
        }
        
        .cert-counter {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: rgba(0, 212, 255, 0.1);
            padding: 0.5rem 1.25rem;
            border-radius: 50px;
            border: 1px solid rgba(0, 212, 255, 0.2);
        }
        
        .cert-counter span {
            font-size: 0.85rem;
            color: var(--primary-cyan);
            font-weight: 500;
        }
        
        /* Certificate Grid */
        .cert-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 1.5rem;
        }
        
        .cert-card {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 1rem;
            overflow: hidden;
            transition: all 0.3s ease;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .cert-card:hover {
            transform: translateY(-5px);
            border-color: var(--primary-cyan);
            box-shadow: 0 15px 30px rgba(0, 212, 255, 0.1);
        }
        
        .cert-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
            cursor: pointer;
            transition: transform 0.3s ease;
        }
        
        .cert-card:hover .cert-image {
            transform: scale(1.02);
        }
        
        .cert-info {
            padding: 1rem;
            text-align: center;
        }
        
        .cert-info h4 {
            font-size: 1rem;
            font-weight: 700;
            color: var(--primary-cyan);
            margin-bottom: 0.25rem;
            letter-spacing: 0.5px;
        }
        
        .cert-info p {
            font-size: 0.7rem;
            color: var(--text-gray);
            margin-bottom: 0.5rem;
        }
        
        .view-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: var(--gradient-primary);
            color: white;
            padding: 0.4rem 1rem;
            border-radius: 50px;
            font-size: 0.7rem;
            text-decoration: none;
            margin-top: 0.5rem;
            transition: all 0.3s ease;
        }
        
        .view-btn:hover {
            transform: scale(1.05);
            color: white;
            box-shadow: 0 5px 15px rgba(0, 212, 255, 0.4);
        }
        
        footer {
            text-align: center;
            padding: 2rem;
            background: rgba(0, 0, 0, 0.4);
            margin-top: 2rem;
            border-top: 1px solid var(--border-glow);
        }
        
        /* Responsive */
        @media (max-width: 1024px) {
            .nav-link-custom {
                padding: 0.5rem 0.9rem;
                font-size: 0.8rem;
            }
            .education-header h2 {
                font-size: 1.3rem;
            }
            .school-logo-img {
                width: 48px;
                height: 48px;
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
            .education-container {
                padding: 0 1rem;
            }
            .cert-grid {
                grid-template-columns: 1fr;
            }
        }
        
        @media (max-width: 768px) {
            .section-title {
                font-size: 1.8rem;
            }
            .info-row {
                flex-direction: column;
                text-align: center;
            }
            .info-icon {
                margin-bottom: 0.5rem;
            }
            .cert-image {
                height: 180px;
            }
            .education-content {
                padding: 1.5rem;
            }
            .school-logo-img {
                width: 42px;
                height: 42px;
            }
            .education-header h2 {
                font-size: 1rem;
            }
            .school-logo {
                gap: 0.75rem;
            }
        }
        
        @media (max-width: 480px) {
            .school-logo-img {
                width: 35px;
                height: 35px;
                padding: 5px;
            }
            .education-header h2 {
                font-size: 0.9rem;
            }
            .education-header h2 i {
                font-size: 1.2rem;
            }
        }
    </style>
</head>
<body>

<!-- Professional Navbar -->
<div class="navbar-container">
    <div class="navbar-inner">
        <div class="desktop-layout">
            <a href="index.php" class="navbar-brand">
                <div class="brand-icon">J</div>
                <div class="brand-text">James Laag <span>| Portfolio</span></div>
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
                    <a class="nav-link-custom active" href="education.php">
                        <i class="fas fa-graduation-cap"></i> Education
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link-custom" href="achievements.php">
                        <i class="fas fa-trophy"></i> Achievements
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link-custom" href="contact.php">
                        <i class="fas fa-envelope"></i> Contact
                    </a>
                </li>
            </ul>
        </div>
    </div>
</div>

<!-- Education Section -->
<div class="education-container">
    <h1 class="section-title" data-aos="fade-up"><span>Academic Background</span></h1>
    
    <!-- Main Education Card -->
    <div class="education-card" data-aos="fade-up" data-aos-delay="100">
        <div class="education-header">
            <div class="school-logo">
                <img src="./assets/images/nbsc-logo.png" alt="Northern Bukidnon State College Logo" class="school-logo-img" onerror="this.style.display='none'">
                <h2>
                    <i class="fas fa-university"></i>
                    Northern Bukidnon State College
                </h2>
            </div>
        </div>
        
        <div class="education-content">
            <div class="education-info">
                <div class="info-row">
                    <div class="info-icon">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                    <div class="info-text">
                        <h4>Degree / Course</h4>
                        <p>Bachelor of Science in Information Technology</p>
                    </div>
                </div>
                
                <div class="info-row">
                    <div class="info-icon">
                        <i class="fas fa-calendar-alt"></i>
                    </div>
                    <div class="info-text">
                        <h4>Year</h4>
                        <p>2022 - 2026</p>
                    </div>
                </div>
                
                <div class="info-row">
                    <div class="info-icon">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <div class="info-text">
                        <h4>Location</h4>
                        <p>Kihari, Tankulan, Manolo Fortich, Bukidnon, Philippines</p>
                    </div>
                </div>
            </div>
            
            <!-- Certifications Section -->
            <div class="certifications-section">
                <div class="cert-title">
                    <i class="fas fa-certificate"></i>
                    <span>Professional Certifications</span>
                </div>
                
                <div class="counter-wrapper">
                    <div class="cert-counter">
                        <i class="fas fa-images"></i>
                        <span>11 Professional Certificates</span>
                    </div>
                </div>
                
                <div class="cert-grid">
                    <!-- Certificate 01 -->
                    <div class="cert-card">
                        <a href="./assets/images/cert-1.png" data-lightbox="certifications" data-title="Certificate 01">
                            <img src="./assets/images/cert-1.png" alt="Certificate 01" class="cert-image">
                        </a>
                        <div class="cert-info">
                            <h4><i class="fas fa-certificate"></i> Certificate 01</h4>
                            <p>Professional Certification</p>
                            <a href="./assets/images/cert-1.png" data-lightbox="certifications" class="view-btn">
                                <i class="fas fa-eye"></i> View Certificate
                            </a>
                        </div>
                    </div>
                    
                    <!-- Certificate 02 -->
                    <div class="cert-card">
                        <a href="./assets/images/cert-2.png" data-lightbox="certifications" data-title="Certificate 02">
                            <img src="./assets/images/cert-2.png" alt="Certificate 02" class="cert-image">
                        </a>
                        <div class="cert-info">
                            <h4><i class="fas fa-certificate"></i> Certificate 02</h4>
                            <p>Professional Certification</p>
                            <a href="./assets/images/cert-2.png" data-lightbox="certifications" class="view-btn">
                                <i class="fas fa-eye"></i> View Certificate
                            </a>
                        </div>
                    </div>
                    
                    <!-- Certificate 03 -->
                    <div class="cert-card">
                        <a href="./assets/images/cert-3.jpg" data-lightbox="certifications" data-title="Certificate 03">
                            <img src="./assets/images/cert-3.jpg" alt="Certificate 03" class="cert-image">
                        </a>
                        <div class="cert-info">
                            <h4><i class="fas fa-certificate"></i> Certificate 03</h4>
                            <p>Professional Certification</p>
                            <a href="./assets/images/cert-3.jpg" data-lightbox="certifications" class="view-btn">
                                <i class="fas fa-eye"></i> View Certificate
                            </a>
                        </div>
                    </div>
                    
                    <!-- Certificate 04 -->
                    <div class="cert-card">
                        <a href="./assets/images/cert-4.jpg" data-lightbox="certifications" data-title="Certificate 04">
                            <img src="./assets/images/cert-4.jpg" alt="Certificate 04" class="cert-image">
                        </a>
                        <div class="cert-info">
                            <h4><i class="fas fa-certificate"></i> Certificate 04</h4>
                            <p>Professional Certification</p>
                            <a href="./assets/images/cert-4.jpg" data-lightbox="certifications" class="view-btn">
                                <i class="fas fa-eye"></i> View Certificate
                            </a>
                        </div>
                    </div>
                    
                    <!-- Certificate 05 -->
                    <div class="cert-card">
                        <a href="./assets/images/cert-5.jpg" data-lightbox="certifications" data-title="Certificate 05">
                            <img src="./assets/images/cert-5.jpg" alt="Certificate 05" class="cert-image">
                        </a>
                        <div class="cert-info">
                            <h4><i class="fas fa-certificate"></i> Certificate 05</h4>
                            <p>Professional Certification</p>
                            <a href="./assets/images/cert-5.jpg" data-lightbox="certifications" class="view-btn">
                                <i class="fas fa-eye"></i> View Certificate
                            </a>
                        </div>
                    </div>
                    
                    <!-- Certificate 06 -->
                    <div class="cert-card">
                        <a href="./assets/images/cert-6.jpg" data-lightbox="certifications" data-title="Certificate 06">
                            <img src="./assets/images/cert-6.jpg" alt="Certificate 06" class="cert-image">
                        </a>
                        <div class="cert-info">
                            <h4><i class="fas fa-certificate"></i> Certificate 06</h4>
                            <p>Professional Certification</p>
                            <a href="./assets/images/cert-6.jpg" data-lightbox="certifications" class="view-btn">
                                <i class="fas fa-eye"></i> View Certificate
                            </a>
                        </div>
                    </div>
                    
                    <!-- Certificate 07 -->
                    <div class="cert-card">
                        <a href="./assets/images/cert-7.jpg" data-lightbox="certifications" data-title="Certificate 07">
                            <img src="./assets/images/cert-7.jpg" alt="Certificate 07" class="cert-image">
                        </a>
                        <div class="cert-info">
                            <h4><i class="fas fa-certificate"></i> Certificate 07</h4>
                            <p>Professional Certification</p>
                            <a href="./assets/images/cert-7.jpg" data-lightbox="certifications" class="view-btn">
                                <i class="fas fa-eye"></i> View Certificate
                            </a>
                        </div>
                    </div>
                    
                    <!-- Certificate 08 -->
                    <div class="cert-card">
                        <a href="./assets/images/cert-8.png" data-lightbox="certifications" data-title="Certificate 08">
                            <img src="./assets/images/cert-8.png" alt="Certificate 08" class="cert-image">
                        </a>
                        <div class="cert-info">
                            <h4><i class="fas fa-certificate"></i> Certificate 08</h4>
                            <p>Professional Certification</p>
                            <a href="./assets/images/cert-8.png" data-lightbox="certifications" class="view-btn">
                                <i class="fas fa-eye"></i> View Certificate
                            </a>
                        </div>
                    </div>
                    
                    <!-- Certificate 09 -->
                    <div class="cert-card">
                        <a href="./assets/images/cert-9.png" data-lightbox="certifications" data-title="Certificate 09">
                            <img src="./assets/images/cert-9.png" alt="Certificate 09" class="cert-image">
                        </a>
                        <div class="cert-info">
                            <h4><i class="fas fa-certificate"></i> Certificate 09</h4>
                            <p>Professional Certification</p>
                            <a href="./assets/images/cert-9.png" data-lightbox="certifications" class="view-btn">
                                <i class="fas fa-eye"></i> View Certificate
                            </a>
                        </div>
                    </div>
                    
                    <!-- Certificate 10 -->
                    <div class="cert-card">
                        <a href="./assets/images/cert-10.jpg" data-lightbox="certifications" data-title="Certificate 10">
                            <img src="./assets/images/cert-10.jpg" alt="Certificate 10" class="cert-image">
                        </a>
                        <div class="cert-info">
                            <h4><i class="fas fa-certificate"></i> Certificate 10</h4>
                            <p>Professional Certification</p>
                            <a href="./assets/images/cert-10.jpg" data-lightbox="certifications" class="view-btn">
                                <i class="fas fa-eye"></i> View Certificate
                            </a>
                        </div>
                    </div>
                    
                    <!-- Certificate 11 -->
                    <div class="cert-card">
                        <a href="./assets/images/cert-11.jpg" data-lightbox="certifications" data-title="Certificate 11">
                            <img src="./assets/images/cert-11.jpg" alt="Certificate 11" class="cert-image">
                        </a>
                        <div class="cert-info">
                            <h4><i class="fas fa-certificate"></i> Certificate 11</h4>
                            <p>Professional Certification</p>
                            <a href="./assets/images/cert-11.jpg" data-lightbox="certifications" class="view-btn">
                                <i class="fas fa-eye"></i> View Certificate
                            </a>
                        </div>
                    </div>
                </div>
                
                <p style="margin-top: 1.5rem; font-size: 0.8rem; color: var(--text-gray); text-align: center;">
                    <i class="fas fa-info-circle"></i> Click on any certificate to view full size | Total: 11 Professional Certificates
                </p>
            </div>
        </div>
    </div>
</div>

<footer>
    <p>© 2026 James B. Laag | Professional Portfolio | <i class="fas fa-code"></i> Building solutions that matter</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.4/js/lightbox.min.js"></script>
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