<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>James B. Laag | Project Portfolio - Web Development & IT Solutions</title>
    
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
        
        /* ===== PROJECTS SECTION ===== */
        .projects-container {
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
        
        /* Modern Glass Project Card */
        .project-card {
            background: var(--bg-card);
            backdrop-filter: blur(12px);
            border-radius: 1.5rem;
            overflow: hidden;
            margin-bottom: 2.5rem;
            transition: all 0.4s ease;
            border: 1px solid var(--border-glow);
        }
        
        .project-card:hover {
            transform: translateY(-8px);
            border-color: var(--primary-cyan);
            box-shadow: 0 25px 45px rgba(0, 0, 0, 0.3);
        }
        
        .project-header {
            background: var(--gradient-primary);
            padding: 1.5rem 2rem;
            color: white;
            position: relative;
            overflow: hidden;
        }
        
        .project-header::before {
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
        
        .project-header h2 {
            font-size: 1.6rem;
            font-weight: 700;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            position: relative;
            z-index: 1;
        }
        
        .project-header h2 i {
            font-size: 2rem;
        }
        
        .project-content {
            padding: 2rem;
        }
        
        .project-description {
            margin-bottom: 1.5rem;
        }
        
        .project-description p {
            font-size: 0.95rem;
            line-height: 1.6;
            color: var(--text-gray);
            margin-bottom: 0.75rem;
        }
        
        .highlight {
            color: var(--primary-cyan);
            font-weight: 600;
        }
        
        /* Role Badges */
        .role-badge {
            background: rgba(0, 212, 255, 0.1);
            padding: 0.5rem 1rem;
            border-radius: 50px;
            font-size: 0.8rem;
            color: var(--primary-cyan);
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            margin-top: 0.5rem;
            margin-right: 0.75rem;
            border: 1px solid rgba(0, 212, 255, 0.2);
        }
        
        /* Tech Stack */
        .tech-stack {
            display: flex;
            flex-wrap: wrap;
            gap: 0.75rem;
            margin: 1.25rem 0;
        }
        
        .tech-badge {
            background: rgba(139, 92, 246, 0.1);
            padding: 0.5rem 1rem;
            border-radius: 50px;
            font-size: 0.75rem;
            font-weight: 500;
            color: var(--primary-purple);
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            border: 1px solid rgba(139, 92, 246, 0.2);
            transition: all 0.3s ease;
        }
        
        .tech-badge:hover {
            background: var(--primary-purple);
            color: white;
            transform: scale(1.05);
        }
        
        .tech-badge i {
            font-size: 0.8rem;
        }
        
        /* Project Link */
        .project-link {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: var(--gradient-primary);
            color: white;
            padding: 0.6rem 1.2rem;
            border-radius: 50px;
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 500;
            transition: all 0.3s ease;
            margin: 1rem 0;
        }
        
        .project-link:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(0, 212, 255, 0.4);
            color: white;
        }
        
        /* Image Gallery */
        .project-gallery {
            margin-top: 1.5rem;
        }
        
        .gallery-title {
            font-size: 1rem;
            font-weight: 600;
            color: var(--text-white);
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .gallery-title i {
            color: var(--primary-cyan);
        }
        
        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1.25rem;
        }
        
        .gallery-item {
            position: relative;
            overflow: hidden;
            border-radius: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            border: 1px solid var(--border-glow);
        }
        
        .gallery-item img {
            width: 100%;
            height: 220px;
            object-fit: cover;
            transition: all 0.4s ease;
        }
        
        .gallery-item:hover img {
            transform: scale(1.08);
        }
        
        .gallery-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(transparent, rgba(0, 0, 0, 0.8));
            padding: 1rem;
            color: white;
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        
        .gallery-item:hover .gallery-overlay {
            opacity: 1;
        }
        
        .gallery-overlay span {
            font-size: 0.8rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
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
            .project-header h2 {
                font-size: 1.3rem;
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
            .projects-container {
                padding: 0 1rem;
            }
            .gallery-grid {
                grid-template-columns: 1fr;
            }
        }
        
        @media (max-width: 768px) {
            .section-title {
                font-size: 1.8rem;
            }
            .project-content {
                padding: 1.5rem;
            }
            .project-header h2 {
                font-size: 1.1rem;
            }
            .project-header h2 i {
                font-size: 1.3rem;
            }
            .gallery-item img {
                height: 180px;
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
                    <a class="nav-link-custom active" href="projects.php">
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
                    <a class="nav-link-custom" href="contact.php">
                        <i class="fas fa-envelope"></i> Contact
                    </a>
                </li>
            </ul>
        </div>
    </div>
</div>

<!-- Projects Section -->
<div class="projects-container">
    <h1 class="section-title" data-aos="fade-up"><span>Featured Projects</span></h1>
    
    <!-- Project 1: Agri-Alalay -->
    <div class="project-card" data-aos="fade-up" data-aos-delay="100">
        <div class="project-header">
            <h2>
                <i class="fas fa-leaf"></i>
                Agri-Alalay: Centralized Marketing Buy and Sell Platform
            </h2>
        </div>
        
        <div class="project-content">
            <div class="project-description">
                <p>
                    <span class="highlight"><i class="fas fa-quote-left"></i> Agri-Alalay</span> is a centralized marketing buy and sell platform designed specifically for 
                    farmers in <span class="highlight">Manolo Fortich, Bukidnon</span>. The platform focuses on helping farmers sell their crops — 
                    <span class="highlight">Cassava and Corn only</span> — providing them with a dedicated marketplace to connect with buyers directly.
                </p>
                <p>
                    As <span class="highlight">one of the programmers</span> on this project, I contributed to building a user-friendly platform 
                    that empowers local farmers by giving them better access to the market, eliminating middlemen, 
                    and ensuring fair pricing for their harvests.
                </p>
            </div>
            
            <div class="role-badge">
                <i class="fas fa-user-check"></i> My Role: Programmer / Backend Developer
            </div>
            
            <div class="tech-stack">
                <span class="tech-badge"><i class="fas fa-code"></i> Visual Studio Code</span>
                <span class="tech-badge"><i class="fas fa-server"></i> XAMPP</span>
                <span class="tech-badge"><i class="fas fa-database"></i> MySQL</span>
                <span class="tech-badge"><i class="fab fa-php"></i> PHP</span>
                <span class="tech-badge"><i class="fab fa-html5"></i> HTML5</span>
                <span class="tech-badge"><i class="fab fa-css3-alt"></i> CSS3</span>
                <span class="tech-badge"><i class="fab fa-bootstrap"></i> Bootstrap</span>
            </div>
            
            <div class="project-gallery">
                <div class="gallery-title">
                    <i class="fas fa-images"></i> Project Screenshots
                </div>
                <div class="gallery-grid">
                    <a href="./assets/images/1.jpg" data-lightbox="agri-alalay" data-title="Agri-Alalay Dashboard View">
                        <div class="gallery-item">
                            <img src="./assets/images/1.jpg" alt="Agri-Alalay Screenshot 1">
                            <div class="gallery-overlay">
                                <span><i class="fas fa-search-plus"></i> Click to enlarge</span>
                            </div>
                        </div>
                    </a>
                    <a href="./assets/images/2.jpg" data-lightbox="agri-alalay" data-title="Agri-Alalay Marketplace View">
                        <div class="gallery-item">
                            <img src="./assets/images/2.jpg" alt="Agri-Alalay Screenshot 2">
                            <div class="gallery-overlay">
                                <span><i class="fas fa-search-plus"></i> Click to enlarge</span>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Project 2: BPPO Inventory System -->
    <div class="project-card" data-aos="fade-up" data-aos-delay="200">
        <div class="project-header">
            <h2>
                <i class="fas fa-balance-scale"></i>
                Bukidnon Parole and Probation Office No.1 - Inventory System
            </h2>
        </div>
        
        <div class="project-content">
            <div class="project-description">
                <p>
                    <span class="highlight"><i class="fas fa-quote-left"></i> BPPO Inventory System</span> is a comprehensive inventory management system designed for 
                    the <span class="highlight">Bukidnon Parole and Probation Office No.1</span>. The system provides <span class="highlight">easy access to client data</span> 
                    for individuals applying for parole and probationers, streamlining the monitoring and management process.
                </p>
                <p>
                    As the <span class="highlight">Programmer, Web Designer, and Web Developer</span> for this project, I built the entire system from scratch, 
                    creating an intuitive interface that allows staff to efficiently manage client records, track case progress, 
                    and generate reports. The system has significantly improved the office's data management efficiency.
                </p>
            </div>
            
            <div class="role-badge">
                <i class="fas fa-user-check"></i> My Role: Programmer / Web Designer / Web Developer
            </div>
            <div class="role-badge">
                <i class="fas fa-globe"></i> Live Demo Available
            </div>
            
            <div class="tech-stack">
                <span class="tech-badge"><i class="fab fa-php"></i> PHP</span>
                <span class="tech-badge"><i class="fas fa-database"></i> MySQL</span>
                <span class="tech-badge"><i class="fab fa-laravel"></i> Laravel</span>
                <span class="tech-badge"><i class="fab fa-html5"></i> HTML5</span>
                <span class="tech-badge"><i class="fab fa-css3-alt"></i> CSS3</span>
                <span class="tech-badge"><i class="fab fa-js"></i> JavaScript</span>
                <span class="tech-badge"><i class="fab fa-bootstrap"></i> Bootstrap</span>
                <span class="tech-badge"><i class="fab fa-git-alt"></i> Git & GitHub</span>
                <span class="tech-badge"><i class="fas fa-code"></i> Visual Studio Code</span>
                <span class="tech-badge"><i class="fas fa-server"></i> XAMPP</span>
                <span class="tech-badge"><i class="fab fa-figma"></i> Figma</span>
                <span class="tech-badge"><i class="fas fa-database"></i> phpMyAdmin</span>
            </div>
            
            <a href="https://bppo-system.42web.io/" target="_blank" class="project-link">
                <i class="fas fa-external-link-alt"></i> View Live Demo
            </a>
            
            <div class="project-gallery">
                <div class="gallery-title">
                    <i class="fas fa-images"></i> Project Screenshots
                </div>
                <div class="gallery-grid">
                    <a href="./assets/images/bppo-1.jpg" data-lightbox="bppo-system" data-title="BPPO Inventory System - Dashboard View">
                        <div class="gallery-item">
                            <img src="./assets/images/bppo-1.jpg" alt="BPPO System Screenshot 1">
                            <div class="gallery-overlay">
                                <span><i class="fas fa-search-plus"></i> Click to enlarge</span>
                            </div>
                        </div>
                    </a>
                    <a href="./assets/images/bppo-2.jpg" data-lightbox="bppo-system" data-title="BPPO Inventory System - Client Management View">
                        <div class="gallery-item">
                            <img src="./assets/images/bppo-2.jpg" alt="BPPO System Screenshot 2">
                            <div class="gallery-overlay">
                                <span><i class="fas fa-search-plus"></i> Click to enlarge</span>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
            
            <div class="project-gallery">
                <div class="gallery-title">
                    <i class="fas fa-star"></i> Key Features
                </div>
                <div class="tech-stack">
                    <span class="tech-badge"><i class="fas fa-check-circle"></i> Easy Access Client Data Management</span>
                    <span class="tech-badge"><i class="fas fa-check-circle"></i> Parole & Probation Tracking</span>
                    <span class="tech-badge"><i class="fas fa-check-circle"></i> Report Generation</span>
                    <span class="tech-badge"><i class="fas fa-check-circle"></i> Secure Authentication System</span>
                    <span class="tech-badge"><i class="fas fa-check-circle"></i> Responsive Design</span>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Project 3: JamLagz MLBB Buy and Sell Platform -->
    <div class="project-card" data-aos="fade-up" data-aos-delay="300">
        <div class="project-header">
            <h2>
                <i class="fas fa-gamepad"></i>
                JamLagz MLBB Buy and Sell Platform
            </h2>
        </div>
        
        <div class="project-content">
            <div class="project-description">
                <p>
                    <span class="highlight"><i class="fas fa-quote-left"></i> JamLagz MLBB Buy and Sell Platform</span> is a specialized marketplace designed to 
                    help buyers find <span class="highlight">notable accounts for Mobile Legends: Bang Bang (MLBB)</span>. The platform connects account sellers 
                    with verified buyers, ensuring secure and trustworthy transactions.
                </p>
                <p>
                    As the <span class="highlight">Admin and Programmer</span> of my own published website, I built and manage the entire platform, 
                    implementing features such as user authentication, account listings, secure messaging, and transaction tracking. 
                    This project showcases my full-stack development capabilities and my ability to create a complete e-commerce solution 
                    for the gaming community.
                </p>
            </div>
            
            <div class="role-badge">
                <i class="fas fa-user-shield"></i> My Role: Admin / Programmer / Full-Stack Developer
            </div>
            <div class="role-badge">
                <i class="fas fa-globe"></i> Live Demo Available
            </div>
            
            <div class="tech-stack">
                <span class="tech-badge"><i class="fab fa-php"></i> PHP</span>
                <span class="tech-badge"><i class="fas fa-database"></i> MySQL</span>
                <span class="tech-badge"><i class="fab fa-laravel"></i> Laravel</span>
                <span class="tech-badge"><i class="fab fa-html5"></i> HTML5</span>
                <span class="tech-badge"><i class="fab fa-css3-alt"></i> CSS3</span>
                <span class="tech-badge"><i class="fab fa-js"></i> JavaScript</span>
                <span class="tech-badge"><i class="fab fa-bootstrap"></i> Bootstrap</span>
                <span class="tech-badge"><i class="fab fa-git-alt"></i> Git & GitHub</span>
                <span class="tech-badge"><i class="fas fa-code"></i> Visual Studio Code</span>
                <span class="tech-badge"><i class="fas fa-server"></i> XAMPP</span>
                <span class="tech-badge"><i class="fab fa-figma"></i> Figma</span>
                <span class="tech-badge"><i class="fas fa-database"></i> phpMyAdmin</span>
            </div>
            
            <a href="https://jamlagz-buy-and-sell-platform.gamer.gd/" target="_blank" class="project-link">
                <i class="fas fa-external-link-alt"></i> View Live Demo
            </a>
            
            <div class="project-gallery">
                <div class="gallery-title">
                    <i class="fas fa-images"></i> Project Screenshots
                </div>
                <div class="gallery-grid">
                    <a href="./assets/images/jamlagz-1.jpg" data-lightbox="jamlagz" data-title="JamLagz MLBB Platform - Dashboard View">
                        <div class="gallery-item">
                            <img src="./assets/images/jamlagz-1.jpg" alt="JamLagz Screenshot 1">
                            <div class="gallery-overlay">
                                <span><i class="fas fa-search-plus"></i> Click to enlarge</span>
                            </div>
                        </div>
                    </a>
                    <a href="./assets/images/jamlagz-2.jpg" data-lightbox="jamlagz" data-title="JamLagz MLBB Platform - Account Listings View">
                        <div class="gallery-item">
                            <img src="./assets/images/jamlagz-2.jpg" alt="JamLagz Screenshot 2">
                            <div class="gallery-overlay">
                                <span><i class="fas fa-search-plus"></i> Click to enlarge</span>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
            
            <div class="project-gallery">
                <div class="gallery-title">
                    <i class="fas fa-star"></i> Key Features
                </div>
                <div class="tech-stack">
                    <span class="tech-badge"><i class="fas fa-check-circle"></i> Notable MLBB Account Listings</span>
                    <span class="tech-badge"><i class="fas fa-check-circle"></i> Buyer & Seller Verification</span>
                    <span class="tech-badge"><i class="fas fa-check-circle"></i> Secure Transaction System</span>
                    <span class="tech-badge"><i class="fas fa-check-circle"></i> User Authentication</span>
                    <span class="tech-badge"><i class="fas fa-check-circle"></i> Responsive Gaming-Oriented Design</span>
                    <span class="tech-badge"><i class="fas fa-check-circle"></i> Admin Dashboard</span>
                </div>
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
    // Initialize AOS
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