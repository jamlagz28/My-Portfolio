<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>James B. Laag | Technical Skills & IT Expertise</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Google Fonts - Premium Font Combination -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Space+Grotesk:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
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
        
        /* ===== SKILLS SECTION ===== */
        .skills-container {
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
        
        /* Modern Glass Cards */
        .glass-card {
            background: var(--bg-card);
            backdrop-filter: blur(12px);
            border-radius: 1.5rem;
            padding: 2rem;
            transition: all 0.4s ease;
            border: 1px solid var(--border-glow);
            margin-bottom: 2rem;
        }
        
        .glass-card:hover {
            transform: translateY(-8px);
            border-color: var(--primary-cyan);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
        }
        
        .category-header {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid rgba(0, 212, 255, 0.2);
        }
        
        .category-icon {
            width: 60px;
            height: 60px;
            background: var(--gradient-primary);
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            color: white;
            box-shadow: 0 0 20px rgba(0, 212, 255, 0.3);
        }
        
        .category-header h2 {
            font-size: 1.6rem;
            font-weight: 700;
            color: var(--text-white);
            margin: 0;
        }
        
        .category-header p {
            color: var(--text-gray);
            margin: 0;
            font-size: 0.85rem;
        }
        
        /* Description Text */
        .skill-description {
            background: rgba(0, 212, 255, 0.05);
            padding: 1.25rem 1.5rem;
            border-radius: 1rem;
            margin-bottom: 1.5rem;
            border-left: 4px solid var(--primary-cyan);
        }
        
        .skill-description p {
            margin: 0;
            font-size: 0.95rem;
            color: var(--text-gray);
            line-height: 1.6;
        }
        
        .skill-description strong {
            color: var(--primary-cyan);
        }
        
        .skill-description i {
            color: var(--primary-cyan);
            margin-right: 0.5rem;
        }
        
        /* Skills Grid Layouts */
        .skills-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
        }
        
        .skill-item {
            background: rgba(255, 255, 255, 0.05);
            padding: 1rem 1.25rem;
            border-radius: 1rem;
            display: flex;
            align-items: center;
            gap: 1rem;
            transition: all 0.3s ease;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .skill-item:hover {
            background: var(--gradient-primary);
            transform: translateY(-3px);
            border-color: transparent;
        }
        
        .skill-item i {
            font-size: 1.6rem;
            color: var(--primary-cyan);
            transition: color 0.3s ease;
        }
        
        .skill-item:hover i {
            color: white;
        }
        
        .skill-item span {
            font-size: 0.9rem;
            font-weight: 500;
            color: var(--text-gray);
            transition: color 0.3s ease;
        }
        
        .skill-item:hover span {
            color: white;
        }
        
        /* Tags Wrapper */
        .tags-wrapper {
            display: flex;
            flex-wrap: wrap;
            gap: 0.75rem;
        }
        
        .skill-tag {
            background: rgba(0, 212, 255, 0.1);
            padding: 0.6rem 1.25rem;
            border-radius: 50px;
            font-size: 0.85rem;
            font-weight: 500;
            color: var(--primary-cyan);
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            border: 1px solid rgba(0, 212, 255, 0.2);
            transition: all 0.3s ease;
        }
        
        .skill-tag i {
            font-size: 0.9rem;
        }
        
        .skill-tag:hover {
            background: var(--gradient-primary);
            color: white;
            transform: translateY(-2px);
            border-color: transparent;
        }
        
        /* Soft Skills Cards */
        .soft-skills-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 1rem;
        }
        
        .soft-skill-card {
            background: rgba(255, 255, 255, 0.05);
            padding: 1.25rem;
            border-radius: 1rem;
            text-align: center;
            transition: all 0.3s ease;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .soft-skill-card:hover {
            background: var(--gradient-primary);
            transform: translateY(-5px);
        }
        
        .soft-skill-card i {
            font-size: 2rem;
            color: var(--primary-cyan);
            margin-bottom: 0.75rem;
            display: block;
            transition: color 0.3s ease;
        }
        
        .soft-skill-card:hover i {
            color: white;
        }
        
        .soft-skill-card h4 {
            font-size: 0.95rem;
            font-weight: 700;
            color: var(--text-white);
            margin-bottom: 0.25rem;
        }
        
        .soft-skill-card p {
            font-size: 0.7rem;
            color: var(--text-gray);
            margin: 0;
        }
        
        .soft-skill-card:hover p {
            color: rgba(255, 255, 255, 0.8);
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
            .category-header h2 {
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
            .skills-container {
                padding: 0 1rem;
            }
        }
        
        @media (max-width: 768px) {
            .section-title {
                font-size: 1.8rem;
            }
            .category-icon {
                width: 45px;
                height: 45px;
                font-size: 1.3rem;
            }
            .skills-grid {
                grid-template-columns: 1fr;
            }
            .soft-skills-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }
        
        @media (max-width: 480px) {
            .soft-skills-grid {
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
                    <a class="nav-link-custom active" href="skills.php">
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
                    <a class="nav-link-custom" href="contact.php">
                        <i class="fas fa-envelope"></i> Contact
                    </a>
                </li>
            </ul>
        </div>
    </div>
</div>

<!-- Skills Section -->
<div class="skills-container">
    <h1 class="section-title" data-aos="fade-up"><span>My Skills & Expertise</span></h1>
    
    <!-- Beyond Web Development - IT Support & AI Enthusiast -->
    <div class="glass-card" data-aos="fade-up" data-aos-delay="50">
        <div class="category-header">
            <div class="category-icon">
                <i class="fas fa-user-check"></i>
            </div>
            <div>
                <h2>Beyond Web Development</h2>
                <p>Comprehensive IT Professional Skillset</p>
            </div>
        </div>
        <div class="skill-description">
            <p><i class="fas fa-quote-left"></i> Has knowledge in <strong>IT Support and Troubleshooting</strong>. Can perform basic multimedia and graphic design work, create simple websites, and assemble or disassemble computer hardware. An <strong>AI Enthusiast</strong> with experience using AI tools to enhance productivity, learning, research, and problem-solving.</p>
        </div>
    </div>
    
    <!-- Technical Skills -->
    <div class="glass-card" data-aos="fade-up" data-aos-delay="100">
        <div class="category-header">
            <div class="category-icon">
                <i class="fas fa-laptop-code"></i>
            </div>
            <div>
                <h2>Core Technical Skills</h2>
                <p>Programming, Web Development & Design</p>
            </div>
        </div>
        <div class="skills-grid">
            <div class="skill-item">
                <i class="fab fa-html5"></i>
                <span>HTML5</span>
            </div>
            <div class="skill-item">
                <i class="fab fa-css3-alt"></i>
                <span>CSS3</span>
            </div>
            <div class="skill-item">
                <i class="fab fa-js"></i>
                <span>JavaScript</span>
            </div>
            <div class="skill-item">
                <i class="fab fa-php"></i>
                <span>PHP</span>
            </div>
            <div class="skill-item">
                <i class="fab fa-bootstrap"></i>
                <span>Bootstrap</span>
            </div>
            <div class="skill-item">
                <i class="fas fa-database"></i>
                <span>MySQL</span>
            </div>
            <div class="skill-item">
                <i class="fab fa-figma"></i>
                <span>Figma</span>
            </div>
            <div class="skill-item">
                <i class="fab fa-laravel"></i>
                <span>Laravel</span>
            </div>
        </div>
    </div>
    
    <!-- IT Support & Hardware -->
    <div class="glass-card" data-aos="fade-up" data-aos-delay="150">
        <div class="category-header">
            <div class="category-icon">
                <i class="fas fa-desktop"></i>
            </div>
            <div>
                <h2>IT Support & Hardware</h2>
                <p>Technical Support & Computer Hardware Expertise</p>
            </div>
        </div>
        <div class="skills-grid">
            <div class="skill-item">
                <i class="fas fa-headset"></i>
                <span>IT Support & Troubleshooting</span>
            </div>
            <div class="skill-item">
                <i class="fas fa-microchip"></i>
                <span>Computer Hardware Assembly & Disassembly</span>
            </div>
        </div>
    </div>
    
    <!-- Multimedia & Graphic Design -->
    <div class="glass-card" data-aos="fade-up" data-aos-delay="200">
        <div class="category-header">
            <div class="category-icon">
                <i class="fas fa-paint-brush"></i>
            </div>
            <div>
                <h2>Multimedia & Creative</h2>
                <p>Creative & Visual Design Skills</p>
            </div>
        </div>
        <div class="skills-grid">
            <div class="skill-item">
                <i class="fas fa-palette"></i>
                <span>Basic Graphic Design</span>
            </div>
            <div class="skill-item">
                <i class="fas fa-video"></i>
                <span>Basic Multimedia Work</span>
            </div>
            <div class="skill-item">
                <i class="fas fa-image"></i>
                <span>Image Editing</span>
            </div>
            <div class="skill-item">
                <i class="fas fa-draw-polygon"></i>
                <span>UI/UX Design Basics</span>
            </div>
        </div>
    </div>
    
    <!-- AI & Emerging Technology -->
    <div class="glass-card" data-aos="fade-up" data-aos-delay="250">
        <div class="category-header">
            <div class="category-icon">
                <i class="fas fa-robot"></i>
            </div>
            <div>
                <h2>AI & Emerging Tech</h2>
                <p>Artificial Intelligence Enthusiast & Tools Expertise</p>
            </div>
        </div>
        <div class="skills-grid">
            <div class="skill-item">
                <i class="fas fa-brain"></i>
                <span>AI for Productivity</span>
            </div>
            <div class="skill-item">
                <i class="fas fa-chalkboard-user"></i>
                <span>AI for Learning</span>
            </div>
            <div class="skill-item">
                <i class="fas fa-chart-line"></i>
                <span>AI for Research</span>
            </div>
            <div class="skill-item">
                <i class="fas fa-lightbulb"></i>
                <span>AI for Problem-Solving</span>
            </div>
        </div>
    </div>
    
    <!-- Computer & Programming Skills -->
    <div class="glass-card" data-aos="fade-up" data-aos-delay="300">
        <div class="category-header">
            <div class="category-icon">
                <i class="fas fa-microchip"></i>
            </div>
            <div>
                <h2>Programming Toolkit</h2>
                <p>Coding, Web Development & Web Design</p>
            </div>
        </div>
        <div class="tags-wrapper">
            <span class="skill-tag"><i class="fab fa-js"></i> JavaScript</span>
            <span class="skill-tag"><i class="fab fa-php"></i> PHP</span>
            <span class="skill-tag"><i class="fab fa-microsoft"></i> TypeScript</span>
            <span class="skill-tag"><i class="fas fa-code"></i> VS Code</span>
            <span class="skill-tag"><i class="fab fa-html5"></i> HTML5</span>
            <span class="skill-tag"><i class="fab fa-js"></i> jQuery</span>
            <span class="skill-tag"><i class="fab fa-css3-alt"></i> CSS3</span>
            <span class="skill-tag"><i class="fas fa-database"></i> MySQL</span>
            <span class="skill-tag"><i class="fab fa-figma"></i> Figma</span>
            <span class="skill-tag"><i class="fab fa-laravel"></i> Laravel</span>
        </div>
    </div>
    
    <!-- Soft Skills -->
    <div class="glass-card" data-aos="fade-up" data-aos-delay="350">
        <div class="category-header">
            <div class="category-icon">
                <i class="fas fa-heart"></i>
            </div>
            <div>
                <h2>Soft Skills</h2>
                <p>Personal & Interpersonal Abilities</p>
            </div>
        </div>
        <div class="soft-skills-grid">
            <div class="soft-skill-card">
                <i class="fas fa-clock"></i>
                <h4>Time Management</h4>
                <p>Prioritizing tasks effectively</p>
            </div>
            <div class="soft-skill-card">
                <i class="fas fa-book-open"></i>
                <h4>Continuous Learning</h4>
                <p>Always improving my skills</p>
            </div>
            <div class="soft-skill-card">
                <i class="fas fa-sync-alt"></i>
                <h4>Adaptability</h4>
                <p>Thriving in changing environments</p>
            </div>
            <div class="soft-skill-card">
                <i class="fas fa-handshake"></i>
                <h4>Collaboration</h4>
                <p>Working well with others</p>
            </div>
            <div class="soft-skill-card">
                <i class="fas fa-shield-alt"></i>
                <h4>Resilience</h4>
                <p>Bouncing back from challenges</p>
            </div>
            <div class="soft-skill-card">
                <i class="fas fa-lightbulb"></i>
                <h4>Creativity</h4>
                <p>Thinking outside the box</p>
            </div>
            <div class="soft-skill-card">
                <i class="fas fa-comments"></i>
                <h4>Communication</h4>
                <p>Clear and effective expression</p>
            </div>
            <div class="soft-skill-card">
                <i class="fas fa-search"></i>
                <h4>Problem Solving</h4>
                <p>Finding innovative solutions</p>
            </div>
        </div>
    </div>
</div>

<footer>
    <p>© 2026 James B. Laag | Professional Portfolio | <i class="fas fa-code"></i> Always learning, always growing</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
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