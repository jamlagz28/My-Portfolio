<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>James B. Laag | Professional Experience & Achievements</title>
    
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
        
        /* ===== EXPERIENCE SECTION ===== */
        .experience-container {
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
        
        /* Modern Timeline */
        .timeline {
            position: relative;
            padding: 2rem 0;
        }
        
        .timeline::before {
            content: '';
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
            width: 3px;
            height: 100%;
            background: var(--gradient-primary);
            border-radius: 3px;
            box-shadow: 0 0 20px rgba(0, 212, 255, 0.3);
        }
        
        .timeline-item {
            position: relative;
            margin-bottom: 3rem;
            width: 100%;
        }
        
        .timeline-dot {
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
            width: 16px;
            height: 16px;
            background: var(--primary-cyan);
            border: 3px solid var(--bg-dark);
            border-radius: 50%;
            z-index: 10;
            box-shadow: 0 0 0 4px rgba(0, 212, 255, 0.2);
            transition: all 0.3s ease;
        }
        
        .timeline-item:hover .timeline-dot {
            transform: translateX(-50%) scale(1.3);
            box-shadow: 0 0 0 6px rgba(0, 212, 255, 0.4);
        }
        
        /* Glass Timeline Content */
        .timeline-content {
            width: calc(50% - 40px);
            background: var(--bg-card);
            backdrop-filter: blur(12px);
            border-radius: 1.5rem;
            padding: 1.75rem;
            transition: all 0.4s ease;
            border: 1px solid var(--border-glow);
        }
        
        .timeline-content:hover {
            transform: translateY(-6px);
            border-color: var(--primary-cyan);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
        }
        
        .timeline-item:nth-child(odd) .timeline-content {
            margin-left: auto;
        }
        
        .timeline-item:nth-child(even) .timeline-content {
            margin-right: auto;
        }
        
        .timeline-date {
            display: inline-block;
            background: var(--gradient-primary);
            color: white;
            padding: 0.3rem 1rem;
            border-radius: 50px;
            font-size: 0.75rem;
            font-weight: 600;
            margin-bottom: 1rem;
        }
        
        .timeline-icon {
            width: 50px;
            height: 50px;
            background: rgba(0, 212, 255, 0.1);
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1rem;
        }
        
        .timeline-icon i {
            font-size: 1.6rem;
            color: var(--primary-cyan);
        }
        
        .timeline-content h3 {
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--text-white);
            margin-bottom: 0.5rem;
        }
        
        .timeline-subtitle {
            font-size: 0.85rem;
            color: var(--primary-cyan);
            font-weight: 500;
            margin-bottom: 1rem;
        }
        
        .timeline-description {
            font-size: 0.9rem;
            color: var(--text-gray);
            line-height: 1.6;
        }
        
        .timeline-description ul {
            margin-top: 0.5rem;
            margin-left: 1.25rem;
            color: var(--text-gray);
        }
        
        .timeline-description li {
            margin-bottom: 0.25rem;
        }
        
        /* Badges */
        .achievement-badge {
            background: rgba(0, 212, 255, 0.1);
            padding: 0.5rem 1rem;
            border-radius: 50px;
            font-size: 0.75rem;
            color: var(--primary-cyan);
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            margin-top: 1rem;
            border: 1px solid rgba(0, 212, 255, 0.2);
        }
        
        .award-badge {
            background: linear-gradient(135deg, rgba(245, 158, 11, 0.15), rgba(249, 115, 22, 0.15));
            padding: 0.5rem 1rem;
            border-radius: 50px;
            font-size: 0.75rem;
            color: #F59E0B;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            margin-top: 1rem;
            border: 1px solid rgba(245, 158, 11, 0.3);
        }
        
        /* Screenshot Gallery */
        .screenshot-gallery {
            margin-top: 1.25rem;
        }
        
        .screenshot-title {
            font-size: 0.8rem;
            font-weight: 600;
            color: var(--primary-cyan);
            margin-bottom: 0.75rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .screenshot-grid {
            display: flex;
            gap: 0.75rem;
            flex-wrap: wrap;
        }
        
        .screenshot-item {
            width: 75px;
            height: 75px;
            border-radius: 10px;
            overflow: hidden;
            cursor: pointer;
            transition: all 0.3s ease;
            border: 2px solid rgba(0, 212, 255, 0.3);
        }
        
        .screenshot-item:hover {
            transform: scale(1.08);
            border-color: var(--primary-cyan);
            box-shadow: 0 5px 20px rgba(0, 212, 255, 0.3);
        }
        
        .screenshot-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        /* Projects Grid inside Timeline */
        .projects-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 1rem;
            margin-top: 1.25rem;
        }
        
        .project-card {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 1rem;
            padding: 1rem;
            transition: all 0.3s ease;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .project-card:hover {
            background: rgba(0, 212, 255, 0.1);
            transform: translateY(-3px);
            border-color: var(--primary-cyan);
        }
        
        .project-icon {
            width: 45px;
            height: 45px;
            background: rgba(0, 212, 255, 0.1);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 0.75rem;
        }
        
        .project-icon i {
            font-size: 1.3rem;
            color: var(--primary-cyan);
        }
        
        .project-card h3 {
            font-size: 1rem;
            font-weight: 700;
            color: var(--text-white);
            margin-bottom: 0.25rem;
        }
        
        .project-card p {
            font-size: 0.8rem;
            color: var(--text-gray);
            line-height: 1.4;
        }
        
        .project-tag {
            background: rgba(0, 212, 255, 0.15);
            padding: 0.2rem 0.6rem;
            border-radius: 50px;
            font-size: 0.65rem;
            color: var(--primary-cyan);
            display: inline-block;
            margin-top: 0.5rem;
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
            .experience-container {
                padding: 0 1rem;
            }
            .timeline::before {
                left: 20px;
            }
            .timeline-dot {
                left: 20px;
            }
            .timeline-content {
                width: calc(100% - 55px);
                margin-left: 55px !important;
            }
            .projects-grid {
                grid-template-columns: 1fr;
            }
        }
        
        @media (max-width: 768px) {
            .section-title {
                font-size: 1.8rem;
            }
            .timeline-content h3 {
                font-size: 1.1rem;
            }
            .screenshot-item {
                width: 65px;
                height: 65px;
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
                    <a class="nav-link-custom active" href="experience.php">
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

<!-- Experience Section -->
<div class="experience-container">
    <h1 class="section-title" data-aos="fade-up"><span>My Experience</span></h1>
    
    <div class="timeline">
        <!-- NBSC 2nd Research Innovation Summit -->
        <div class="timeline-item" data-aos="fade-up" data-aos-delay="100">
            <div class="timeline-dot"></div>
            <div class="timeline-content">
                <div class="timeline-icon">
                    <i class="fas fa-microphone-alt"></i>
                </div>
                <div class="timeline-date">2025</div>
                <h3>NBSC 2nd Research Innovation Summit</h3>
                <div class="timeline-subtitle">🏆 1st Place Winner - Oral Presentation (Student Category)</div>
                <div class="timeline-description">
                    <p>I am honored to have achieved the <strong>1st Place in Oral Presentation under the Student Category</strong> at the NBSC 2nd Research Innovation Summit. This prestigious competition gathered brilliant student researchers across the region, showcasing groundbreaking ideas and academic excellence.</p>
                    <p style="margin-top: 0.75rem;"><strong>Research Presentation:</strong> Innovative solutions and research findings that contribute to sustainable development and technological advancement.</p>
                    <p><strong>Key Highlights:</strong></p>
                    <ul>
                        <li>Delivered a compelling oral presentation before a panel of expert judges</li>
                        <li>Demonstrated exceptional research methodology and communication skills</li>
                        <li>Recognized for outstanding contribution to academic research innovation</li>
                        <li>Competed against top student researchers from multiple institutions</li>
                    </ul>
                </div>
                <div class="award-badge">
                    <i class="fas fa-trophy"></i> 1st Place - Oral Presentation (Student Category) | NBSC 2nd Research Innovation Summit
                </div>
                
                <div class="screenshot-gallery">
                    <div class="screenshot-title">
                        <i class="fas fa-images"></i> Summit Gallery
                    </div>
                    <div class="screenshot-grid">
                        <a href="./assets/images/research-1.jpg" data-lightbox="research" data-title="NBSC Research Innovation Summit - Award Ceremony">
                            <div class="screenshot-item"><img src="./assets/images/research-1.jpg" alt="Research Photo 1"></div>
                        </a>
                        <a href="./assets/images/research-2.jpg" data-lightbox="research" data-title="Oral Presentation Award - 1st Place">
                            <div class="screenshot-item"><img src="./assets/images/research-2.jpg" alt="Research Photo 2"></div>
                        </a>
                        <a href="./assets/images/research-3.jpeg" data-lightbox="research" data-title="With Fellow Researchers">
                            <div class="screenshot-item"><img src="./assets/images/research-3.jpeg" alt="Research Photo 3"></div>
                        </a>
                        <a href="./assets/images/research-4.jpg" data-lightbox="research" data-title="Presenting Research at the Summit">
                            <div class="screenshot-item"><img src="./assets/images/research-4.jpg" alt="Research Photo 4"></div>
                        </a>
                        <a href="./assets/images/research-5.jpg" data-lightbox="research" data-title="With Fellow Researchers and Judges">
                            <div class="screenshot-item"><img src="./assets/images/research-5.jpg" alt="Research Photo 5"></div>
                        </a>
                        <a href="./assets/images/research-7.jpg" data-lightbox="research" data-title="Summit Recognition">
                            <div class="screenshot-item"><img src="./assets/images/research-7.jpg" alt="Research Photo 7"></div>
                        </a>
                        <a href="./assets/images/research-8.jpg" data-lightbox="research" data-title="Award Ceremony Moment">
                            <div class="screenshot-item"><img src="./assets/images/research-8.jpg" alt="Research Photo 8"></div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Young Farmers Challenge Award -->
        <div class="timeline-item" data-aos="fade-up" data-aos-delay="150">
            <div class="timeline-dot"></div>
            <div class="timeline-content">
                <div class="timeline-icon">
                    <i class="fas fa-trophy"></i>
                </div>
                <div class="timeline-date">2025</div>
                <h3>Young Farmers Challenge Program Awardee</h3>
                <div class="timeline-subtitle">Provincial Level - Start-Up Category</div>
                <div class="timeline-description">
                    <p>I am proud to be an <strong>Awardee of the Young Farmers Challenge Program 2025</strong> at the Provincial Level under the Start-Up Category.</p>
                    <p style="margin-top: 0.75rem;"><strong>Proposed Business Model:</strong></p>
                    <p><span style="color: var(--primary-cyan); font-weight: 600;">"Agri-Alalay: Centralized Marketing & Supply Chain Platform for Farmers"</span></p>
                </div>
                <div class="award-badge">
                    <i class="fas fa-medal"></i> Provincial Level Awardee - Start-Up Category 2025
                </div>
                
                <div class="screenshot-gallery">
                    <div class="screenshot-title">
                        <i class="fas fa-images"></i> Award Ceremony
                    </div>
                    <div class="screenshot-grid">
                        <a href="./assets/images/award-1.jpg" data-lightbox="award" data-title="Young Farmers Challenge Award Ceremony">
                            <div class="screenshot-item"><img src="./assets/images/award-1.jpg" alt="Award 1"></div>
                        </a>
                        <a href="./assets/images/award-2.jpg" data-lightbox="award" data-title="Young Farmers Challenge Certificate">
                            <div class="screenshot-item"><img src="./assets/images/award-2.jpg" alt="Award 2"></div>
                        </a>
                        <a href="./assets/images/award-3.jpg" data-lightbox="award" data-title="Certificate Presentation">
                            <div class="screenshot-item"><img src="./assets/images/award-3.jpg" alt="Award 3"></div>
                        </a>
                        <a href="./assets/images/award-4.jpg" data-lightbox="award" data-title="Recognition Moment">
                            <div class="screenshot-item"><img src="./assets/images/award-4.jpg" alt="Award 4"></div>
                        </a>
                        <a href="./assets/images/award-5.jpg" data-lightbox="award" data-title="With Fellow Awardees">
                            <div class="screenshot-item"><img src="./assets/images/award-5.jpg" alt="Award 5"></div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- OJT Experience -->
        <div class="timeline-item" data-aos="fade-up" data-aos-delay="200">
            <div class="timeline-dot"></div>
            <div class="timeline-content">
                <div class="timeline-icon">
                    <i class="fas fa-building"></i>
                </div>
                <div class="timeline-date">February 23, 2026</div>
                <h3>On-The-Job Training</h3>
                <div class="timeline-subtitle">Bukidnon Parole and Probation Office No.1</div>
                <div class="timeline-description">
                    <p><strong>Role:</strong> OJT Staff / System Developer</p>
                    <p><strong>Responsibilities:</strong></p>
                    <ul>
                        <li>Assisted staff in locating and organizing client folders for easier navigation</li>
                        <li>Served as a helping hand to ensure efficient document management</li>
                        <li>Planned and created a system for better access to client data</li>
                    </ul>
                </div>
                <div class="achievement-badge">
                    <i class="fas fa-certificate"></i> Certification: National Women's Month Event at Manolo Fortich Gymnasium
                </div>
                
                <div class="screenshot-gallery">
                    <div class="screenshot-title">
                        <i class="fas fa-images"></i> OJT Gallery
                    </div>
                    <div class="screenshot-grid">
                        <a href="./assets/images/ojt-1.jpg" data-lightbox="ojt" data-title="OJT at BPPO Office">
                            <div class="screenshot-item"><img src="./assets/images/ojt-1.jpg" alt="OJT 1"></div>
                        </a>
                        <a href="./assets/images/ojt-2.jpg" data-lightbox="ojt" data-title="Working on Staff System">
                            <div class="screenshot-item"><img src="./assets/images/ojt-2.jpg" alt="OJT 2"></div>
                        </a>
                        <a href="./assets/images/ojt-3.jpg" data-lightbox="ojt" data-title="Team Collaboration">
                            <div class="screenshot-item"><img src="./assets/images/ojt-3.jpg" alt="OJT 3"></div>
                        </a>
                        <a href="./assets/images/ojt-4.jpg" data-lightbox="ojt" data-title="Office Environment">
                            <div class="screenshot-item"><img src="./assets/images/ojt-4.jpg" alt="OJT 4"></div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Personal Projects -->
        <div class="timeline-item" data-aos="fade-up" data-aos-delay="250">
            <div class="timeline-dot"></div>
            <div class="timeline-content">
                <div class="timeline-icon">
                    <i class="fas fa-user-astronaut"></i>
                </div>
                <div class="timeline-date">2025 - Present</div>
                <h3>Personal Projects</h3>
                <div class="timeline-subtitle">Self-Initiated Development</div>
                <div class="timeline-description">
                    <p>As a passionate developer, I continuously work on personal projects to enhance my skills and build real-world solutions:</p>
                </div>
                <div class="projects-grid">
                    <div class="project-card">
                        <div class="project-icon"><i class="fab fa-figma"></i></div>
                        <h3>Design Template Portfolio</h3>
                        <p>Professional design template showcasing UI/UX skills.</p>
                        <span class="project-tag">UI/UX Design</span>
                    </div>
                    <div class="project-card">
                        <div class="project-icon"><i class="fas fa-gamepad"></i></div>
                        <h3>MLBB Buy and Sell Platform</h3>
                        <p>Full-featured marketplace for Mobile Legends accounts.</p>
                        <span class="project-tag">E-Commerce</span>
                    </div>
                </div>
                
                <div class="screenshot-gallery">
                    <div class="screenshot-title">
                        <i class="fas fa-images"></i> Project Showcase
                    </div>
                    <div class="screenshot-grid">
                        <a href="./assets/images/personal-1.png" data-lightbox="personal" data-title="Portfolio Design">
                            <div class="screenshot-item"><img src="./assets/images/personal-1.png" alt="Personal 1"></div>
                        </a>
                        <a href="./assets/images/jamlagz-1.jpg" data-lightbox="personal" data-title="MLBB Platform">
                            <div class="screenshot-item"><img src="./assets/images/jamlagz-1.jpg" alt="Personal 2"></div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- School Projects -->
        <div class="timeline-item" data-aos="fade-up" data-aos-delay="300">
            <div class="timeline-dot"></div>
            <div class="timeline-content">
                <div class="timeline-icon">
                    <i class="fas fa-graduation-cap"></i>
                </div>
                <div class="timeline-date">2024 - Present</div>
                <h3>School Projects</h3>
                <div class="timeline-subtitle">Academic Development</div>
                <div class="timeline-description">
                    <p>Throughout my academic journey, I have completed various projects that strengthened my web development foundation:</p>
                </div>
                <div class="projects-grid">
                    <div class="project-card">
                        <div class="project-icon"><i class="fab fa-html5"></i></div>
                        <h3>Simple Web Page</h3>
                        <p>HTML/CSS fundamentals.</p>
                        <span class="project-tag">HTML/CSS</span>
                    </div>
                    <div class="project-card">
                        <div class="project-icon"><i class="fas fa-users"></i></div>
                        <h3>Team Website</h3>
                        <p>Responsive team portfolio.</p>
                        <span class="project-tag">Team Project</span>
                    </div>
                    <div class="project-card">
                        <div class="project-icon"><i class="fas fa-shopping-cart"></i></div>
                        <h3>Product Web Page</h3>
                        <p>E-commerce UI design.</p>
                        <span class="project-tag">E-Commerce</span>
                    </div>
                    <div class="project-card">
                        <div class="project-icon"><i class="fas fa-palette"></i></div>
                        <h3>UI/UX Portfolio</h3>
                        <p>Design system portfolio.</p>
                        <span class="project-tag">UI/UX</span>
                    </div>
                    <div class="project-card">
                        <div class="project-icon"><i class="fas fa-store"></i></div>
                        <h3>Bukid Crafts</h3>
                        <p>Local crafts e-commerce.</p>
                        <span class="project-tag">E-Commerce</span>
                    </div>
                </div>
                
                <div class="screenshot-gallery">
                    <div class="screenshot-title">
                        <i class="fas fa-images"></i> Academic Gallery
                    </div>
                    <div class="screenshot-grid">
                        <a href="./assets/images/school-1.png" data-lightbox="school" data-title="Team Website">
                            <div class="screenshot-item"><img src="./assets/images/school-1.png" alt="School 1"></div>
                        </a>
                        <a href="./assets/images/school-2.png" data-lightbox="school" data-title="Bukid Crafts">
                            <div class="screenshot-item"><img src="./assets/images/school-2.png" alt="School 2"></div>
                        </a>
                        <a href="./assets/images/school-3.png" data-lightbox="school" data-title="Project Interface">
                            <div class="screenshot-item"><img src="./assets/images/school-3.png" alt="School 3"></div>
                        </a>
                        <a href="./assets/images/school-4.png" data-lightbox="school" data-title="Design Preview">
                            <div class="screenshot-item"><img src="./assets/images/school-4.png" alt="School 4"></div>
                        </a>
                        <a href="./assets/images/school-5.jpg" data-lightbox="school" data-title="Final Output">
                            <div class="screenshot-item"><img src="./assets/images/school-5.jpg" alt="School 5"></div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- System Developed -->
        <div class="timeline-item" data-aos="fade-up" data-aos-delay="350">
            <div class="timeline-dot"></div>
            <div class="timeline-content">
                <div class="timeline-icon">
                    <i class="fas fa-laptop-code"></i>
                </div>
                <div class="timeline-date">2026</div>
                <h3>System Developed During OJT</h3>
                <div class="timeline-subtitle">Bukidnon Parole and Probation Staff System</div>
                <div class="timeline-description">
                    <p>During my On-The-Job Training, I developed a comprehensive staff system for the Bukidnon Parole and Probation Office that includes:</p>
                    <ul>
                        <li>Easy access to client data management</li>
                        <li>Streamlined folder navigation system</li>
                        <li>Secure authentication for staff members</li>
                        <li>Efficient record keeping and retrieval</li>
                    </ul>
                </div>
                <div class="achievement-badge">
                    <i class="fas fa-trophy"></i> Successfully deployed and used by office staff
                </div>
                
                <div class="screenshot-gallery">
                    <div class="screenshot-title">
                        <i class="fas fa-images"></i> System Interface
                    </div>
                    <div class="screenshot-grid">
                        <a href="./assets/images/bppo-1.jpg" data-lightbox="system" data-title="BPPO Dashboard">
                            <div class="screenshot-item"><img src="./assets/images/bppo-1.jpg" alt="System 1"></div>
                        </a>
                        <a href="./assets/images/bppo-2.jpg" data-lightbox="system" data-title="Client Management">
                            <div class="screenshot-item"><img src="./assets/images/bppo-2.jpg" alt="System 2"></div>
                        </a>
                    </div>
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
    AOS.init({ duration: 800, once: true, offset: 100 });
    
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