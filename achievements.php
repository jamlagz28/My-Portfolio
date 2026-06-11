<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>James B. Laag | Achievements & Certifications</title>
    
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
            --primary-gold: #F59E0B;
            --accent-glow: rgba(0, 212, 255, 0.15);
            --text-white: #FFFFFF;
            --text-gray: #94A3B8;
            --border-glow: rgba(0, 212, 255, 0.3);
            --gradient-primary: linear-gradient(135deg, var(--primary-cyan), var(--primary-blue), var(--primary-purple));
            --gradient-gold: linear-gradient(135deg, #F59E0B, #F97316);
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
        
        /* ===== ACHIEVEMENTS SECTION ===== */
        .achievements-container {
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
        
        /* Stats Overview */
        .stats-overview {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin-bottom: 3rem;
        }
        
        .stat-box {
            background: var(--bg-card);
            backdrop-filter: blur(12px);
            border-radius: 1rem;
            padding: 1.5rem;
            text-align: center;
            transition: all 0.3s ease;
            border: 1px solid var(--border-glow);
        }
        
        .stat-box:hover {
            transform: translateY(-5px);
            border-color: var(--primary-cyan);
            box-shadow: 0 10px 25px rgba(0, 212, 255, 0.1);
        }
        
        .stat-number {
            font-size: 2.2rem;
            font-weight: 800;
            color: var(--primary-cyan);
        }
        
        .stat-label {
            font-size: 0.8rem;
            color: var(--text-gray);
            margin-top: 0.25rem;
        }
        
        /* Achievement Cards Grid */
        .achievements-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(360px, 1fr));
            gap: 2rem;
            margin-bottom: 3rem;
        }
        
        .achievement-card {
            background: var(--bg-card);
            backdrop-filter: blur(12px);
            border-radius: 1.5rem;
            overflow: hidden;
            transition: all 0.4s ease;
            border: 1px solid var(--border-glow);
        }
        
        .achievement-card:hover {
            transform: translateY(-8px);
            border-color: var(--primary-cyan);
            box-shadow: 0 25px 40px rgba(0, 0, 0, 0.3);
        }
        
        .achievement-header {
            background: var(--gradient-gold);
            padding: 1.5rem;
            color: white;
            position: relative;
            overflow: hidden;
        }
        
        .achievement-header::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 150px;
            height: 150px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            pointer-events: none;
        }
        
        .achievement-header i {
            font-size: 2.2rem;
            margin-bottom: 0.5rem;
            display: block;
        }
        
        .achievement-header h3 {
            font-size: 1.2rem;
            font-weight: 700;
            margin: 0;
        }
        
        .achievement-badge {
            position: absolute;
            top: 1rem;
            right: 1rem;
            background: rgba(255, 255, 255, 0.2);
            padding: 0.3rem 0.8rem;
            border-radius: 50px;
            font-size: 0.7rem;
            font-weight: 600;
        }
        
        .achievement-content {
            padding: 1.5rem;
        }
        
        .achievement-date {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: rgba(0, 212, 255, 0.1);
            padding: 0.3rem 0.8rem;
            border-radius: 50px;
            font-size: 0.7rem;
            color: var(--primary-cyan);
            margin-bottom: 1rem;
            border: 1px solid rgba(0, 212, 255, 0.2);
        }
        
        .achievement-description {
            font-size: 0.85rem;
            color: var(--text-gray);
            line-height: 1.6;
            margin-bottom: 1rem;
        }
        
        .achievement-description strong {
            color: var(--primary-cyan);
        }
        
        /* Screenshot Gallery */
        .screenshot-gallery {
            margin-top: 1rem;
        }
        
        .gallery-title {
            font-size: 0.8rem;
            font-weight: 600;
            color: var(--primary-cyan);
            margin-bottom: 0.75rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .gallery-grid {
            display: flex;
            gap: 0.75rem;
            flex-wrap: wrap;
        }
        
        .gallery-item {
            width: 70px;
            height: 70px;
            border-radius: 10px;
            overflow: hidden;
            cursor: pointer;
            transition: all 0.3s ease;
            border: 2px solid rgba(0, 212, 255, 0.3);
        }
        
        .gallery-item:hover {
            transform: scale(1.08);
            border-color: var(--primary-cyan);
            box-shadow: 0 5px 15px rgba(0, 212, 255, 0.3);
        }
        
        .gallery-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        /* Online Courses Section */
        .courses-section {
            background: var(--bg-card);
            backdrop-filter: blur(12px);
            border-radius: 1.5rem;
            padding: 2rem;
            margin-top: 1rem;
            border: 1px solid var(--border-glow);
        }
        
        .courses-header {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid rgba(0, 212, 255, 0.2);
        }
        
        .courses-header i {
            font-size: 2rem;
            color: var(--primary-cyan);
        }
        
        .courses-header h2 {
            font-size: 1.4rem;
            font-weight: 700;
            color: var(--text-white);
            margin: 0;
        }
        
        .counter-badge {
            background: rgba(0, 212, 255, 0.15);
            padding: 0.3rem 1rem;
            border-radius: 50px;
            font-size: 0.75rem;
            color: var(--primary-cyan);
            margin-left: 1rem;
            border: 1px solid rgba(0, 212, 255, 0.2);
        }
        
        .courses-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 1.5rem;
        }
        
        .course-card {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 1rem;
            overflow: hidden;
            transition: all 0.3s ease;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .course-card:hover {
            transform: translateY(-5px);
            border-color: var(--primary-cyan);
            box-shadow: 0 15px 30px rgba(0, 212, 255, 0.1);
        }
        
        .course-image {
            width: 100%;
            height: 180px;
            object-fit: cover;
            cursor: pointer;
            transition: transform 0.3s ease;
        }
        
        .course-card:hover .course-image {
            transform: scale(1.02);
        }
        
        .course-info {
            padding: 1rem;
            text-align: center;
        }
        
        .course-info h4 {
            font-size: 0.95rem;
            font-weight: 700;
            color: var(--primary-cyan);
            margin-bottom: 0.25rem;
        }
        
        .course-info p {
            font-size: 0.7rem;
            color: var(--text-gray);
            margin-bottom: 0.5rem;
        }
        
        .view-cert-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: var(--gradient-primary);
            color: white;
            padding: 0.3rem 0.8rem;
            border-radius: 50px;
            font-size: 0.7rem;
            text-decoration: none;
            margin-top: 0.5rem;
            transition: all 0.3s ease;
        }
        
        .view-cert-btn:hover {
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
            .courses-header h2 {
                font-size: 1.2rem;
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
            .achievements-container {
                padding: 0 1rem;
            }
            .achievements-grid {
                grid-template-columns: 1fr;
            }
            .courses-grid {
                grid-template-columns: 1fr;
            }
        }
        
        @media (max-width: 768px) {
            .section-title {
                font-size: 1.8rem;
            }
            .stats-overview {
                grid-template-columns: repeat(2, 1fr);
                gap: 1rem;
            }
            .stat-number {
                font-size: 1.5rem;
            }
            .course-image {
                height: 160px;
            }
            .gallery-item {
                width: 55px;
                height: 55px;
            }
        }
        
        @media (max-width: 480px) {
            .stats-overview {
                grid-template-columns: 1fr;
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
                    <a class="nav-link-custom" href="education.php">
                        <i class="fas fa-graduation-cap"></i> Education
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link-custom active" href="achievements.php">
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

<!-- Achievements Section -->
<div class="achievements-container">
    <h1 class="section-title" data-aos="fade-up"><span>Honors & Recognition</span></h1>
    
    <!-- Stats Overview -->
    <div class="stats-overview" data-aos="fade-up" data-aos-delay="50">
        <div class="stat-box">
            <div class="stat-number">2</div>
            <div class="stat-label">Major Awards</div>
        </div>
        <div class="stat-box">
            <div class="stat-number">2</div>
            <div class="stat-label">Competitions</div>
        </div>
        <div class="stat-box">
            <div class="stat-number">Provincial</div>
            <div class="stat-label">Level Achieved</div>
        </div>
        <div class="stat-box">
            <div class="stat-number">28</div>
            <div class="stat-label">Certifications</div>
        </div>
    </div>
    
    <!-- Awards Section -->
    <div class="achievements-grid" data-aos="fade-up" data-aos-delay="100">
        <!-- Young Farmers Challenge Award -->
        <div class="achievement-card">
            <div class="achievement-header">
                <i class="fas fa-trophy"></i>
                <h3>Young Farmers Challenge Awardee 2025</h3>
                <div class="achievement-badge">🏆 Major Award</div>
            </div>
            <div class="achievement-content">
                <div class="achievement-date">
                    <i class="far fa-calendar-alt"></i> 2025
                </div>
                <div class="achievement-description">
                    <p><strong>Award:</strong> Young Farmers Challenge Program Awardee</p>
                    <p><strong>Level:</strong> Provincial Level - Start-Up Category</p>
                    <p><strong>Proposed Business Model:</strong> "Agri-Alalay: Centralized Marketing & Supply Chain Platform for Farmers"</p>
                    <p style="margin-top: 0.75rem;">This award recognizes innovative young farmers and entrepreneurs who develop sustainable agricultural solutions.</p>
                </div>
                
                <div class="screenshot-gallery">
                    <div class="gallery-title">
                        <i class="fas fa-images"></i> Award Gallery
                    </div>
                    <div class="gallery-grid">
                        <a href="./assets/images/award-cert.jpg" data-lightbox="award" data-title="Young Farmers Challenge Award Certificate">
                            <div class="gallery-item"><img src="./assets/images/award-cert.jpg" alt="Award Certificate"></div>
                        </a>
                        <a href="./assets/images/award-photo.jpg" data-lightbox="award" data-title="Award Ceremony Photo">
                            <div class="gallery-item"><img src="./assets/images/award-photo.jpg" alt="Award Ceremony"></div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- NBSC Research Innovation Summit Award -->
        <div class="achievement-card">
            <div class="achievement-header" style="background: var(--gradient-primary);">
                <i class="fas fa-microphone-alt"></i>
                <h3>NBSC 2nd Research Innovation Summit</h3>
                <div class="achievement-badge">🥇 1st Place</div>
            </div>
            <div class="achievement-content">
                <div class="achievement-date">
                    <i class="far fa-calendar-alt"></i> 2025
                </div>
                <div class="achievement-description">
                    <p><strong>Competition:</strong> NBSC 2nd Research Innovation Summit</p>
                    <p><strong>Category:</strong> Oral Presentation - Student Category</p>
                    <p><strong>Placement:</strong> 1st Place Winner</p>
                    <p style="margin-top: 0.75rem;">Achieved top honors for outstanding research presentation, demonstrating exceptional communication skills and innovative research methodologies.</p>
                </div>
                <div class="screenshot-gallery">
                    <div class="gallery-title">
                        <i class="fas fa-images"></i> Summit Gallery
                    </div>
                    <div class="gallery-grid">
                        <a href="./assets/images/research-1.jpg" data-lightbox="research" data-title="NBSC Summit Award Ceremony">
                            <div class="gallery-item"><img src="./assets/images/research-1.jpg" alt="Research Summit"></div>
                        </a>
                        <a href="./assets/images/research-2.jpg" data-lightbox="research" data-title="1st Place Certificate">
                            <div class="gallery-item"><img src="./assets/images/research-2.jpg" alt="Research Certificate"></div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Provincial Level Start-Up Awardee -->
        <div class="achievement-card">
            <div class="achievement-header" style="background: linear-gradient(135deg, #8B5CF6, #6366F1);">
                <i class="fas fa-medal"></i>
                <h3>Provincial Level Start-Up Awardee</h3>
                <div class="achievement-badge">🏅 Competition</div>
            </div>
            <div class="achievement-content">
                <div class="achievement-date">
                    <i class="far fa-calendar-alt"></i> 2025
                </div>
                <div class="achievement-description">
                    <p><strong>Competition:</strong> Young Farmers Challenge Program</p>
                    <p><strong>Category:</strong> Start-Up Category</p>
                    <p><strong>Level:</strong> Provincial Level</p>
                    <p style="margin-top: 0.75rem;">Selected as one of the top start-up proposals in the province for the innovative Agri-Alalay platform.</p>
                </div>
                
                <div class="screenshot-gallery">
                    <div class="gallery-title">
                        <i class="fas fa-images"></i> Competition Gallery
                    </div>
                    <div class="gallery-grid">
                        <a href="./assets/images/competition-1.jpg" data-lightbox="competition" data-title="YFC Competition Presentation">
                            <div class="gallery-item"><img src="./assets/images/competition-1.jpg" alt="Competition 1"></div>
                        </a>
                        <a href="./assets/images/competition-2.jpg" data-lightbox="competition" data-title="Awarding Ceremony">
                            <div class="gallery-item"><img src="./assets/images/competition-2.jpg" alt="Competition 2"></div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Online Courses Section -->
    <div class="courses-section" data-aos="fade-up" data-aos-delay="150">
        <div class="courses-header">
            <i class="fas fa-laptop-code"></i>
            <h2>Professional Certifications <span class="counter-badge"><i class="fas fa-certificate"></i> 28 Certificates</span></h2>
        </div>
        
        <div class="courses-grid">
            <!-- Certificates 01-28 -->
            <div class="course-card"><a href="./assets/images/cert-1.png" data-lightbox="courses" data-title="Certificate 01"><img src="./assets/images/cert-1.png" alt="Certificate 01" class="course-image"></a><div class="course-info"><h4><i class="fas fa-certificate"></i> Certificate 01</h4><p>Professional Certification</p><a href="./assets/images/cert-1.png" data-lightbox="courses" class="view-cert-btn"><i class="fas fa-eye"></i> View</a></div></div>
            <div class="course-card"><a href="./assets/images/cert-2.png" data-lightbox="courses" data-title="Certificate 02"><img src="./assets/images/cert-2.png" alt="Certificate 02" class="course-image"></a><div class="course-info"><h4><i class="fas fa-certificate"></i> Certificate 02</h4><p>Professional Certification</p><a href="./assets/images/cert-2.png" data-lightbox="courses" class="view-cert-btn"><i class="fas fa-eye"></i> View</a></div></div>
            <div class="course-card"><a href="./assets/images/cert-3.jpg" data-lightbox="courses" data-title="Certificate 03"><img src="./assets/images/cert-3.jpg" alt="Certificate 03" class="course-image"></a><div class="course-info"><h4><i class="fas fa-certificate"></i> Certificate 03</h4><p>Professional Certification</p><a href="./assets/images/cert-3.jpg" data-lightbox="courses" class="view-cert-btn"><i class="fas fa-eye"></i> View</a></div></div>
            <div class="course-card"><a href="./assets/images/cert-4.jpg" data-lightbox="courses" data-title="Certificate 04"><img src="./assets/images/cert-4.jpg" alt="Certificate 04" class="course-image"></a><div class="course-info"><h4><i class="fas fa-certificate"></i> Certificate 04</h4><p>Professional Certification</p><a href="./assets/images/cert-4.jpg" data-lightbox="courses" class="view-cert-btn"><i class="fas fa-eye"></i> View</a></div></div>
            <div class="course-card"><a href="./assets/images/cert-5.jpg" data-lightbox="courses" data-title="Certificate 05"><img src="./assets/images/cert-5.jpg" alt="Certificate 05" class="course-image"></a><div class="course-info"><h4><i class="fas fa-certificate"></i> Certificate 05</h4><p>Professional Certification</p><a href="./assets/images/cert-5.jpg" data-lightbox="courses" class="view-cert-btn"><i class="fas fa-eye"></i> View</a></div></div>
            <div class="course-card"><a href="./assets/images/cert-6.jpg" data-lightbox="courses" data-title="Certificate 06"><img src="./assets/images/cert-6.jpg" alt="Certificate 06" class="course-image"></a><div class="course-info"><h4><i class="fas fa-certificate"></i> Certificate 06</h4><p>Professional Certification</p><a href="./assets/images/cert-6.jpg" data-lightbox="courses" class="view-cert-btn"><i class="fas fa-eye"></i> View</a></div></div>
            <div class="course-card"><a href="./assets/images/cert-7.jpg" data-lightbox="courses" data-title="Certificate 07"><img src="./assets/images/cert-7.jpg" alt="Certificate 07" class="course-image"></a><div class="course-info"><h4><i class="fas fa-certificate"></i> Certificate 07</h4><p>Professional Certification</p><a href="./assets/images/cert-7.jpg" data-lightbox="courses" class="view-cert-btn"><i class="fas fa-eye"></i> View</a></div></div>
            <div class="course-card"><a href="./assets/images/cert-8.png" data-lightbox="courses" data-title="Certificate 08"><img src="./assets/images/cert-8.png" alt="Certificate 08" class="course-image"></a><div class="course-info"><h4><i class="fas fa-certificate"></i> Certificate 08</h4><p>Professional Certification</p><a href="./assets/images/cert-8.png" data-lightbox="courses" class="view-cert-btn"><i class="fas fa-eye"></i> View</a></div></div>
            <div class="course-card"><a href="./assets/images/cert-9.png" data-lightbox="courses" data-title="Certificate 09"><img src="./assets/images/cert-9.png" alt="Certificate 09" class="course-image"></a><div class="course-info"><h4><i class="fas fa-certificate"></i> Certificate 09</h4><p>Professional Certification</p><a href="./assets/images/cert-9.png" data-lightbox="courses" class="view-cert-btn"><i class="fas fa-eye"></i> View</a></div></div>
            <div class="course-card"><a href="./assets/images/cert-10.jpg" data-lightbox="courses" data-title="Certificate 10"><img src="./assets/images/cert-10.jpg" alt="Certificate 10" class="course-image"></a><div class="course-info"><h4><i class="fas fa-certificate"></i> Certificate 10</h4><p>Professional Certification</p><a href="./assets/images/cert-10.jpg" data-lightbox="courses" class="view-cert-btn"><i class="fas fa-eye"></i> View</a></div></div>
            <div class="course-card"><a href="./assets/images/cert-11.jpg" data-lightbox="courses" data-title="Certificate 11"><img src="./assets/images/cert-11.jpg" alt="Certificate 11" class="course-image"></a><div class="course-info"><h4><i class="fas fa-certificate"></i> Certificate 11</h4><p>Professional Certification</p><a href="./assets/images/cert-11.jpg" data-lightbox="courses" class="view-cert-btn"><i class="fas fa-eye"></i> View</a></div></div>
            <div class="course-card"><a href="./assets/images/cert-12.jpg" data-lightbox="courses" data-title="Certificate 12"><img src="./assets/images/cert-12.jpg" alt="Certificate 12" class="course-image"></a><div class="course-info"><h4><i class="fas fa-certificate"></i> Certificate 12</h4><p>Professional Certification</p><a href="./assets/images/cert-12.jpg" data-lightbox="courses" class="view-cert-btn"><i class="fas fa-eye"></i> View</a></div></div>
            <div class="course-card"><a href="./assets/images/cert-13.jpg" data-lightbox="courses" data-title="Certificate 13"><img src="./assets/images/cert-13.jpg" alt="Certificate 13" class="course-image"></a><div class="course-info"><h4><i class="fas fa-certificate"></i> Certificate 13</h4><p>Professional Certification</p><a href="./assets/images/cert-13.jpg" data-lightbox="courses" class="view-cert-btn"><i class="fas fa-eye"></i> View</a></div></div>
            <div class="course-card"><a href="./assets/images/cert-14.jpg" data-lightbox="courses" data-title="Certificate 14"><img src="./assets/images/cert-14.jpg" alt="Certificate 14" class="course-image"></a><div class="course-info"><h4><i class="fas fa-certificate"></i> Certificate 14</h4><p>Professional Certification</p><a href="./assets/images/cert-14.jpg" data-lightbox="courses" class="view-cert-btn"><i class="fas fa-eye"></i> View</a></div></div>
            <div class="course-card"><a href="./assets/images/cert-15.jpg" data-lightbox="courses" data-title="Certificate 15"><img src="./assets/images/cert-15.jpg" alt="Certificate 15" class="course-image"></a><div class="course-info"><h4><i class="fas fa-certificate"></i> Certificate 15</h4><p>Professional Certification</p><a href="./assets/images/cert-15.jpg" data-lightbox="courses" class="view-cert-btn"><i class="fas fa-eye"></i> View</a></div></div>
            <div class="course-card"><a href="./assets/images/cert-16.jpg" data-lightbox="courses" data-title="Certificate 16"><img src="./assets/images/cert-16.jpg" alt="Certificate 16" class="course-image"></a><div class="course-info"><h4><i class="fas fa-certificate"></i> Certificate 16</h4><p>Professional Certification</p><a href="./assets/images/cert-16.jpg" data-lightbox="courses" class="view-cert-btn"><i class="fas fa-eye"></i> View</a></div></div>
            <div class="course-card"><a href="./assets/images/cert-17.jpg" data-lightbox="courses" data-title="Certificate 17"><img src="./assets/images/cert-17.jpg" alt="Certificate 17" class="course-image"></a><div class="course-info"><h4><i class="fas fa-certificate"></i> Certificate 17</h4><p>Professional Certification</p><a href="./assets/images/cert-17.jpg" data-lightbox="courses" class="view-cert-btn"><i class="fas fa-eye"></i> View</a></div></div>
            <div class="course-card"><a href="./assets/images/cert-18.jpg" data-lightbox="courses" data-title="Certificate 18"><img src="./assets/images/cert-18.jpg" alt="Certificate 18" class="course-image"></a><div class="course-info"><h4><i class="fas fa-certificate"></i> Certificate 18</h4><p>Professional Certification</p><a href="./assets/images/cert-18.jpg" data-lightbox="courses" class="view-cert-btn"><i class="fas fa-eye"></i> View</a></div></div>
            <div class="course-card"><a href="./assets/images/cert-19.jpg" data-lightbox="courses" data-title="Certificate 19"><img src="./assets/images/cert-19.jpg" alt="Certificate 19" class="course-image"></a><div class="course-info"><h4><i class="fas fa-certificate"></i> Certificate 19</h4><p>Professional Certification</p><a href="./assets/images/cert-19.jpg" data-lightbox="courses" class="view-cert-btn"><i class="fas fa-eye"></i> View</a></div></div>
            <div class="course-card"><a href="./assets/images/cert-20.jpg" data-lightbox="courses" data-title="Certificate 20"><img src="./assets/images/cert-20.jpg" alt="Certificate 20" class="course-image"></a><div class="course-info"><h4><i class="fas fa-certificate"></i> Certificate 20</h4><p>Professional Certification</p><a href="./assets/images/cert-20.jpg" data-lightbox="courses" class="view-cert-btn"><i class="fas fa-eye"></i> View</a></div></div>
            <div class="course-card"><a href="./assets/images/cert-21.jpg" data-lightbox="courses" data-title="Certificate 21"><img src="./assets/images/cert-21.jpg" alt="Certificate 21" class="course-image"></a><div class="course-info"><h4><i class="fas fa-certificate"></i> Certificate 21</h4><p>Professional Certification</p><a href="./assets/images/cert-21.jpg" data-lightbox="courses" class="view-cert-btn"><i class="fas fa-eye"></i> View</a></div></div>
            <div class="course-card"><a href="./assets/images/cert-22.jpg" data-lightbox="courses" data-title="Certificate 22"><img src="./assets/images/cert-22.jpg" alt="Certificate 22" class="course-image"></a><div class="course-info"><h4><i class="fas fa-certificate"></i> Certificate 22</h4><p>Professional Certification</p><a href="./assets/images/cert-22.jpg" data-lightbox="courses" class="view-cert-btn"><i class="fas fa-eye"></i> View</a></div></div>
            <div class="course-card"><a href="./assets/images/cert-23.jpg" data-lightbox="courses" data-title="Certificate 23"><img src="./assets/images/cert-23.jpg" alt="Certificate 23" class="course-image"></a><div class="course-info"><h4><i class="fas fa-certificate"></i> Certificate 23</h4><p>Professional Certification</p><a href="./assets/images/cert-23.jpg" data-lightbox="courses" class="view-cert-btn"><i class="fas fa-eye"></i> View</a></div></div>
            <div class="course-card"><a href="./assets/images/cert-24.jpg" data-lightbox="courses" data-title="Certificate 24"><img src="./assets/images/cert-24.jpg" alt="Certificate 24" class="course-image"></a><div class="course-info"><h4><i class="fas fa-certificate"></i> Certificate 24</h4><p>Professional Certification</p><a href="./assets/images/cert-24.jpg" data-lightbox="courses" class="view-cert-btn"><i class="fas fa-eye"></i> View</a></div></div>
            <div class="course-card"><a href="./assets/images/cert-25.png" data-lightbox="courses" data-title="Certificate 25"><img src="./assets/images/cert-25.png" alt="Certificate 25" class="course-image"></a><div class="course-info"><h4><i class="fas fa-certificate"></i> Certificate 25</h4><p>Professional Certification</p><a href="./assets/images/cert-25.png" data-lightbox="courses" class="view-cert-btn"><i class="fas fa-eye"></i> View</a></div></div>
            <div class="course-card"><a href="./assets/images/cert-26.jpg" data-lightbox="courses" data-title="Certificate 26"><img src="./assets/images/cert-26.jpg" alt="Certificate 26" class="course-image"></a><div class="course-info"><h4><i class="fas fa-certificate"></i> Certificate 26</h4><p>Professional Certification</p><a href="./assets/images/cert-26.jpg" data-lightbox="courses" class="view-cert-btn"><i class="fas fa-eye"></i> View</a></div></div>
            <div class="course-card"><a href="./assets/images/cert-27.png" data-lightbox="courses" data-title="Certificate 27"><img src="./assets/images/cert-27.png" alt="Certificate 27" class="course-image"></a><div class="course-info"><h4><i class="fas fa-certificate"></i> Certificate 27</h4><p>Professional Certification</p><a href="./assets/images/cert-27.png" data-lightbox="courses" class="view-cert-btn"><i class="fas fa-eye"></i> View</a></div></div>
            <div class="course-card"><a href="./assets/images/cert-28.jpg" data-lightbox="courses" data-title="Certificate 28"><img src="./assets/images/cert-28.jpg" alt="Certificate 28" class="course-image"></a><div class="course-info"><h4><i class="fas fa-certificate"></i> Certificate 28</h4><p>Professional Certification</p><a href="./assets/images/cert-28.jpg" data-lightbox="courses" class="view-cert-btn"><i class="fas fa-eye"></i> View</a></div></div>
        </div>
        
        <p style="margin-top: 1.5rem; font-size: 0.8rem; color: var(--text-gray); text-align: center;">
            <i class="fas fa-info-circle"></i> Total of 28 Professional Certifications | Click any certificate to view full size
        </p>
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