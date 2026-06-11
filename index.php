<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>James B. Laag | BSIT · Aspiring Web Developer</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Fonts: Space Grotesk + Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700&family=Inter:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        /* ─── DESIGN TOKENS ─────────────────────────────────── */
        :root {
            --navy:      #0A0F1E;
            --navy-mid:  #111827;
            --navy-card: #141B2D;
            --cyan:      #00D4FF;
            --cyan-dim:  rgba(0, 212, 255, 0.12);
            --cyan-glow: rgba(0, 212, 255, 0.25);
            --violet:    #7B61FF;
            --violet-dim:rgba(123, 97, 255, 0.15);
            --white:     #F0F4FF;
            --muted:     #8892A4;
            --border:    rgba(0, 212, 255, 0.15);
            --card-bg:   #F8FAFF;
        }

        /* ─── RESET & BASE ──────────────────────────────────── */
        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--navy);
            color: var(--white);
            overflow-x: hidden;
        }

        /* ─── CIRCUIT CANVAS (animated background) ─────────── */
        #circuit-canvas {
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            z-index: 0;
            pointer-events: none;
            opacity: 0.35;
        }

        /* ─── NAVBAR ────────────────────────────────────────── */
        .nav-wrapper {
            position: sticky;
            top: 0;
            z-index: 1000;
            padding: 1rem 1.5rem;
            background: rgba(10, 15, 30, 0.85);
            backdrop-filter: blur(16px);
            border-bottom: 1px solid var(--border);
        }

        .nav-inner {
            max-width: 1100px;
            margin: 0 auto;
        }

        .custom-nav {
            display: flex;
            justify-content: center;
            gap: 0.25rem;
            flex-wrap: wrap;
            list-style: none;
        }

        .custom-nav .nav-item .nav-link {
            font-family: 'JetBrains Mono', monospace;
            font-size: 0.78rem;
            font-weight: 500;
            letter-spacing: 0.5px;
            color: var(--muted);
            padding: 0.45rem 0.9rem;
            border-radius: 6px;
            border: 1px solid transparent;
            transition: all 0.25s ease;
            text-decoration: none;
            white-space: nowrap;
        }

        .custom-nav .nav-item .nav-link:hover {
            color: var(--cyan);
            border-color: var(--border);
            background: var(--cyan-dim);
        }

        .custom-nav .nav-item .nav-link.active {
            color: var(--navy);
            background: var(--cyan);
            border-color: var(--cyan);
            font-weight: 600;
        }

        /* ─── HERO ──────────────────────────────────────────── */
        .hero {
            position: relative;
            z-index: 1;
            min-height: calc(100vh - 72px);
            display: flex;
            align-items: center;
            padding: 4rem 1.5rem;
        }

        .hero-inner {
            max-width: 1100px;
            margin: 0 auto;
            width: 100%;
            display: grid;
            grid-template-columns: 1fr auto;
            gap: 4rem;
            align-items: center;
        }

        /* Terminal badge */
        .terminal-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.6rem;
            background: var(--navy-card);
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 0.45rem 1rem;
            font-family: 'JetBrains Mono', monospace;
            font-size: 0.8rem;
            color: var(--cyan);
            margin-bottom: 1.5rem;
        }

        .terminal-badge .dot {
            width: 8px; height: 8px;
            background: var(--cyan);
            border-radius: 50%;
            animation: pulse-dot 2s ease-in-out infinite;
        }

        @keyframes pulse-dot {
            0%, 100% { opacity: 1; transform: scale(1); }
            50%       { opacity: 0.4; transform: scale(0.85); }
        }

        .hero-name {
            font-family: 'Space Grotesk', sans-serif;
            font-size: clamp(2.8rem, 6vw, 5rem);
            font-weight: 700;
            line-height: 1.05;
            letter-spacing: -1px;
            color: var(--white);
            margin-bottom: 0.75rem;
        }

        .hero-name .accent { color: var(--cyan); }

        .hero-title {
            font-family: 'JetBrains Mono', monospace;
            font-size: 1.1rem;
            color: var(--violet);
            margin-bottom: 1.25rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .cursor {
            display: inline-block;
            width: 2px;
            height: 1.1em;
            background: var(--violet);
            vertical-align: middle;
            animation: blink 1s step-end infinite;
        }

        @keyframes blink { 0%, 100% { opacity: 1; } 50% { opacity: 0; } }

        .hero-desc {
            font-size: 1.05rem;
            color: var(--muted);
            line-height: 1.75;
            max-width: 560px;
            margin-bottom: 2rem;
        }

        /* Tech badge pills */
        .pill-row {
            display: flex;
            flex-wrap: wrap;
            gap: 0.6rem;
            margin-bottom: 2rem;
        }

        .pill {
            font-family: 'JetBrains Mono', monospace;
            font-size: 0.75rem;
            padding: 0.3rem 0.75rem;
            border-radius: 5px;
            border: 1px solid var(--border);
            background: var(--cyan-dim);
            color: var(--cyan);
            cursor: default;
            transition: all 0.2s ease;
        }

        .pill:hover {
            background: var(--cyan);
            color: var(--navy);
            border-color: var(--cyan);
        }

        /* CTA button */
        .btn-cta {
            display: inline-flex;
            align-items: center;
            gap: 0.6rem;
            background: var(--cyan);
            color: var(--navy);
            font-family: 'Space Grotesk', sans-serif;
            font-size: 0.95rem;
            font-weight: 700;
            padding: 0.75rem 1.8rem;
            border-radius: 8px;
            text-decoration: none;
            transition: all 0.25s ease;
            box-shadow: 0 0 24px var(--cyan-glow);
        }

        .btn-cta:hover {
            background: #fff;
            color: var(--navy);
            box-shadow: 0 0 40px var(--cyan-glow);
            gap: 0.9rem;
            transform: translateY(-2px);
        }

        /* Social icons */
        .social-row {
            display: flex;
            gap: 0.75rem;
            margin-top: 1.5rem;
        }

        .social-icon {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px solid var(--border);
            border-radius: 8px;
            background: var(--cyan-dim);
            color: var(--cyan);
            font-size: 1rem;
            text-decoration: none;
            transition: all 0.25s ease;
        }

        .social-icon:hover {
            background: var(--cyan);
            color: var(--navy);
            border-color: var(--cyan);
            transform: translateY(-3px);
        }

        /* Profile image */
        .profile-wrap {
            position: relative;
        }

        .profile-ring {
            position: relative;
            width: 280px;
            height: 280px;
        }

        .profile-ring::before {
            content: '';
            position: absolute;
            inset: -6px;
            border-radius: 50%;
            background: conic-gradient(from 0deg, var(--cyan), var(--violet), var(--cyan));
            animation: spin-ring 6s linear infinite;
            z-index: 0;
        }

        @keyframes spin-ring {
            from { transform: rotate(0deg); }
            to   { transform: rotate(360deg); }
        }

        .profile-ring::after {
            content: '';
            position: absolute;
            inset: -6px;
            border-radius: 50%;
            background: var(--navy);
            inset: 3px;
            z-index: 1;
        }

        .profile-img {
            position: relative;
            z-index: 2;
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 50%;
            display: block;
        }

        /* Floating stat cards */
        .stat-chip {
            position: absolute;
            background: var(--navy-card);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 0.5rem 0.9rem;
            font-size: 0.75rem;
            font-family: 'JetBrains Mono', monospace;
            white-space: nowrap;
            z-index: 3;
            animation: float 3s ease-in-out infinite;
        }

        .stat-chip .val {
            display: block;
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--cyan);
        }

        .stat-chip .lbl { color: var(--muted); font-size: 0.7rem; }

        .stat-chip.chip-a { top: -10px; right: -40px; animation-delay: 0s; }
        .stat-chip.chip-b { bottom: 10px; left: -50px; animation-delay: 1.5s; }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50%       { transform: translateY(-8px); }
        }

        /* ─── ABOUT SECTION ─────────────────────────────────── */
        .about-section {
            position: relative;
            z-index: 1;
            background: #F8FAFF;
            padding: 5rem 1.5rem;
        }

        .section-inner {
            max-width: 1100px;
            margin: 0 auto;
        }

        .section-label {
            font-family: 'JetBrains Mono', monospace;
            font-size: 0.75rem;
            letter-spacing: 3px;
            text-transform: uppercase;
            color: var(--violet);
            margin-bottom: 0.75rem;
            display: block;
        }

        .section-heading {
            font-family: 'Space Grotesk', sans-serif;
            font-size: clamp(1.8rem, 3vw, 2.5rem);
            font-weight: 700;
            color: var(--navy);
            margin-bottom: 3rem;
            position: relative;
            display: inline-block;
        }

        .section-heading::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 0;
            width: 48px;
            height: 3px;
            background: var(--cyan);
            border-radius: 2px;
        }

        /* Bio cards */
        .bio-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.5rem;
            margin-bottom: 1.5rem;
        }

        .bio-card {
            background: #fff;
            border-radius: 14px;
            padding: 2rem;
            border: 1px solid #E8EEF8;
            box-shadow: 0 2px 12px rgba(10,15,30,0.06);
            transition: all 0.3s ease;
        }

        .bio-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 32px rgba(10,15,30,0.12);
            border-color: rgba(0,212,255,0.3);
        }

        .card-icon {
            width: 52px;
            height: 52px;
            background: linear-gradient(135deg, var(--cyan-dim), var(--violet-dim));
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.25rem;
            font-size: 1.4rem;
            color: var(--violet);
        }

        .bio-card h3 {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 1.15rem;
            font-weight: 700;
            color: var(--navy);
            margin-bottom: 0.75rem;
        }

        .bio-card p {
            font-size: 0.92rem;
            color: #566070;
            line-height: 1.7;
        }

        .highlight { color: var(--violet); font-weight: 600; }

        /* Goals list */
        .goals-list {
            list-style: none;
            padding: 0;
        }

        .goals-list li {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.7rem 0;
            border-bottom: 1px solid #F0F4FF;
            font-size: 0.9rem;
            color: #4A5568;
        }

        .goals-list li:last-child { border-bottom: none; }

        .goals-list li i {
            color: var(--cyan);
            font-size: 0.9rem;
            flex-shrink: 0;
        }

        /* Mantra banner */
        .mantra-banner {
            background: var(--navy);
            border-radius: 16px;
            padding: 2.5rem 2rem;
            display: flex;
            align-items: center;
            gap: 1.5rem;
            margin-bottom: 1.5rem;
            border: 1px solid var(--border);
            position: relative;
            overflow: hidden;
        }

        .mantra-banner::before {
            content: '';
            position: absolute;
            top: 0; left: 0;
            width: 4px;
            height: 100%;
            background: linear-gradient(to bottom, var(--cyan), var(--violet));
        }

        .mantra-icon {
            font-size: 2.5rem;
            color: var(--cyan);
            flex-shrink: 0;
        }

        .mantra-text {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 1.15rem;
            font-style: italic;
            color: var(--white);
            font-weight: 500;
        }

        /* Inspiration card */
        .inspiration-card {
            background: #fff;
            border-radius: 14px;
            padding: 2rem;
            border: 1px solid #E8EEF8;
            border-left: 4px solid var(--violet);
            box-shadow: 0 2px 12px rgba(10,15,30,0.06);
            transition: all 0.3s ease;
        }

        .inspiration-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 32px rgba(10,15,30,0.12);
        }

        .inspiration-card h3 {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 1.15rem;
            font-weight: 700;
            color: var(--navy);
            margin-bottom: 0.75rem;
            display: flex;
            align-items: center;
            gap: 0.6rem;
        }

        .inspiration-card h3 i { color: var(--violet); }

        .inspiration-card p {
            font-size: 0.92rem;
            color: #566070;
            line-height: 1.75;
        }

        .sig {
            margin-top: 1rem;
            font-family: 'Space Grotesk', sans-serif;
            font-weight: 700;
            color: var(--violet);
            font-size: 0.9rem;
        }

        /* ─── FOOTER ─────────────────────────────────────────── */
        footer {
            position: relative;
            z-index: 1;
            background: var(--navy-mid);
            border-top: 1px solid var(--border);
            padding: 2rem 1.5rem;
            text-align: center;
            font-family: 'JetBrains Mono', monospace;
            font-size: 0.8rem;
            color: var(--muted);
        }

        footer span { color: var(--cyan); }

        /* ─── RESPONSIVE ─────────────────────────────────────── */
        @media (max-width: 900px) {
            .hero-inner {
                grid-template-columns: 1fr;
                text-align: center;
                gap: 3rem;
            }
            .hero-desc { max-width: 100%; }
            .pill-row, .social-row { justify-content: center; }
            .profile-wrap { display: flex; justify-content: center; }
            .profile-ring { width: 230px; height: 230px; }
            .stat-chip.chip-a { right: -10px; }
            .stat-chip.chip-b { left: -10px; }
        }

        @media (max-width: 640px) {
            .bio-grid { grid-template-columns: 1fr; }
            .section-heading { font-size: 1.6rem; }
            .hero-name { font-size: 2.4rem; }
            .mantra-banner { flex-direction: column; text-align: center; }
            .custom-nav .nav-item .nav-link { font-size: 0.68rem; padding: 0.4rem 0.65rem; }
        }

        /* ─── SCROLL REVEAL ──────────────────────────────────── */
        .reveal {
            opacity: 0;
            transform: translateY(28px);
            transition: opacity 0.6s ease, transform 0.6s ease;
        }
        .reveal.visible { opacity: 1; transform: none; }
        .reveal-delay-1 { transition-delay: 0.1s; }
        .reveal-delay-2 { transition-delay: 0.2s; }
        .reveal-delay-3 { transition-delay: 0.3s; }
        .reveal-delay-4 { transition-delay: 0.4s; }
    </style>
</head>
<body>

<!-- Animated Circuit Canvas -->
<canvas id="circuit-canvas"></canvas>

<!-- ── NAVBAR ─────────────────────────────────────────────── -->
<nav class="nav-wrapper">
    <div class="nav-inner">
        <ul class="custom-nav nav">
            <li class="nav-item">
                <a class="nav-link active" href="index.php">
                    <i class="fas fa-home"></i> Home
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="about.php">
                    <i class="fas fa-user"></i> About
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="skills.php">
                    <i class="fas fa-code"></i> Skills
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="projects.php">
                    <i class="fas fa-project-diagram"></i> Projects
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="experience.php">
                    <i class="fas fa-briefcase"></i> Experience
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="education.php">
                    <i class="fas fa-graduation-cap"></i> Education
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="achievements.php">
                    <i class="fas fa-trophy"></i> Achievements
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="contact.php">
                    <i class="fas fa-envelope"></i> Contact
                </a>
            </li>
        </ul>
    </div>
</nav>

<!-- ── HERO ───────────────────────────────────────────────── -->
<section class="hero">
    <div class="hero-inner">

        <!-- LEFT: Text content -->
        <div class="hero-text">
            <div class="terminal-badge">
                <span class="dot"></span>
                <span>bsit.portfolio.dev ~/james-laag</span>
            </div>

            <h1 class="hero-name">
                James B.<br><span class="accent">Laag</span>
            </h1>

            <div class="hero-title">
                <span id="typed-title">Aspiring Web Developer</span>
                <span class="cursor"></span>
            </div>

            <p class="hero-desc">
                Crafting clean, performant, and purposeful web experiences.
                A BSIT student passionate about turning ideas into digital reality —
                one commit at a time.
            </p>

            <div class="pill-row">
                <span class="pill"><i class="fab fa-html5"></i> HTML5</span>
                <span class="pill"><i class="fab fa-css3-alt"></i> CSS3</span>
                <span class="pill"><i class="fab fa-js"></i> JavaScript</span>
                <span class="pill"><i class="fab fa-react"></i> React</span>
                <span class="pill"><i class="fab fa-php"></i> PHP</span>
                <span class="pill"><i class="fab fa-bootstrap"></i> Bootstrap</span>
            </div>

            <a href="projects.php" class="btn-cta">
                View My Work <i class="fas fa-arrow-right"></i>
            </a>

            <div class="social-row">
                <a href="#" class="social-icon"><i class="fab fa-github"></i></a>
                <a href="#" class="social-icon"><i class="fab fa-linkedin-in"></i></a>
                <a href="#" class="social-icon"><i class="fab fa-twitter"></i></a>
                <a href="#" class="social-icon"><i class="fab fa-instagram"></i></a>
            </div>
        </div>

        <!-- RIGHT: Profile image -->
        <div class="profile-wrap">
            <div class="profile-ring">
                <img src="./assets/images/skull.jpg" class="profile-img" alt="James B. Laag">
            </div>

            <div class="stat-chip chip-a">
                <span class="val">BSIT</span>
                <span class="lbl">Degree Program</span>
            </div>
            <div class="stat-chip chip-b">
                <span class="val">Full Stack</span>
                <span class="lbl">Goal Track</span>
            </div>
        </div>

    </div>
</section>

<!-- ── ABOUT SECTION ──────────────────────────────────────── -->
<section class="about-section">
    <div class="section-inner">

        <span class="section-label">// who_am_i.json</span>
        <h2 class="section-heading">About Me</h2>

        <div class="bio-grid">

            <div class="bio-card reveal reveal-delay-1">
                <div class="card-icon"><i class="fas fa-user-astronaut"></i></div>
                <h3>Who Am I?</h3>
                <p>I'm <span class="highlight">James B. Laag</span>, a BSIT student and aspiring web developer with a deep passion for building beautiful, responsive, and user-friendly digital experiences.</p>
                <p style="margin-top:0.75rem;">I believe code is more than syntax — it's a craft. Every line I write carries intention. My journey started with curiosity, and has grown into a daily commitment to learn, build, and grow.</p>
            </div>

            <div class="bio-card reveal reveal-delay-2">
                <div class="card-icon"><i class="fas fa-bullseye"></i></div>
                <h3>My Goals</h3>
                <ul class="goals-list">
                    <li><i class="fas fa-circle-check"></i> Inspire others through web development</li>
                    <li><i class="fas fa-circle-check"></i> Build a successful career in tech</li>
                    <li><i class="fas fa-circle-check"></i> Create impactful digital solutions</li>
                    <li><i class="fas fa-circle-check"></i> Share knowledge with the community</li>
                    <li><i class="fas fa-circle-check"></i> Become a full-stack developer</li>
                </ul>
            </div>

        </div>

        <div class="mantra-banner reveal">
            <span class="mantra-icon"><i class="fas fa-terminal"></i></span>
            <p class="mantra-text">"Improving myself day by day — one line of code at a time."</p>
        </div>

        <div class="inspiration-card reveal">
            <h3><i class="fas fa-hand-sparkles"></i> My Inspiration to You</h3>
            <p>"Every expert was once a beginner. Don't be afraid to start, make mistakes, and grow. The journey of a thousand miles begins with a single step — or in our case, a single line of code. Keep pushing, keep learning, and never give up on your dreams. <strong>You've got this! 💪</strong>"</p>
            <p class="sig">— James B. Laag</p>
        </div>

    </div>
</section>

<!-- ── FOOTER ─────────────────────────────────────────────── -->
<footer>
    <p>© 2026 <span>James B. Laag</span> · BSIT Portfolio · <span>&lt;/&gt;</span> Code with purpose</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
/* ── CIRCUIT BOARD CANVAS ANIMATION ──────────────────────── */
(function () {
    const canvas = document.getElementById('circuit-canvas');
    const ctx = canvas.getContext('2d');
    let W, H, nodes = [], pulses = [];

    const CYAN   = '#00D4FF';
    const VIOLET = '#7B61FF';
    const NODE_COUNT = 55;

    function resize() {
        W = canvas.width  = window.innerWidth;
        H = canvas.height = window.innerHeight;
    }

    function randBetween(a, b) { return a + Math.random() * (b - a); }

    function initNodes() {
        nodes = [];
        for (let i = 0; i < NODE_COUNT; i++) {
            nodes.push({
                x: randBetween(0, W),
                y: randBetween(0, H),
                vx: randBetween(-0.25, 0.25),
                vy: randBetween(-0.25, 0.25),
                r:  randBetween(2, 4),
                col: Math.random() > 0.5 ? CYAN : VIOLET
            });
        }
    }

    function spawnPulse() {
        const n = nodes[Math.floor(Math.random() * nodes.length)];
        const m = nodes[Math.floor(Math.random() * nodes.length)];
        if (n !== m) {
            pulses.push({ n, m, t: 0, col: n.col });
        }
    }

    setInterval(spawnPulse, 400);

    function draw() {
        ctx.clearRect(0, 0, W, H);

        /* Connections between close nodes */
        for (let i = 0; i < nodes.length; i++) {
            for (let j = i + 1; j < nodes.length; j++) {
                const dx = nodes[i].x - nodes[j].x;
                const dy = nodes[i].y - nodes[j].y;
                const dist = Math.sqrt(dx * dx + dy * dy);
                if (dist < 160) {
                    ctx.beginPath();
                    ctx.moveTo(nodes[i].x, nodes[i].y);
                    ctx.lineTo(nodes[j].x, nodes[j].y);
                    ctx.strokeStyle = `rgba(0,212,255,${(1 - dist/160) * 0.18})`;
                    ctx.lineWidth = 1;
                    ctx.stroke();
                }
            }
        }

        /* Moving pulses along edges */
        pulses = pulses.filter(p => p.t <= 1);
        pulses.forEach(p => {
            p.t += 0.012;
            const x = p.n.x + (p.m.x - p.n.x) * p.t;
            const y = p.n.y + (p.m.y - p.n.y) * p.t;
            ctx.beginPath();
            ctx.arc(x, y, 3, 0, Math.PI * 2);
            ctx.fillStyle = p.col === CYAN ? 'rgba(0,212,255,0.9)' : 'rgba(123,97,255,0.9)';
            ctx.fill();
        });

        /* Nodes */
        nodes.forEach(n => {
            n.x += n.vx; n.y += n.vy;
            if (n.x < 0 || n.x > W) n.vx *= -1;
            if (n.y < 0 || n.y > H) n.vy *= -1;

            ctx.beginPath();
            ctx.arc(n.x, n.y, n.r, 0, Math.PI * 2);
            ctx.fillStyle = n.col === CYAN ? 'rgba(0,212,255,0.6)' : 'rgba(123,97,255,0.6)';
            ctx.fill();
        });

        requestAnimationFrame(draw);
    }

    resize();
    initNodes();
    draw();
    window.addEventListener('resize', () => { resize(); initNodes(); });
})();

/* ── TYPEWRITER TITLE ────────────────────────────────────── */
(function () {
    const titles = [
        'Aspiring Web Developer',
        'BSIT Student',
        'Frontend Enthusiast',
        'Problem Solver',
        'Future Full-Stack Dev'
    ];
    const el = document.getElementById('typed-title');
    let ti = 0, ci = 0, deleting = false;

    function type() {
        const current = titles[ti];
        if (!deleting) {
            el.textContent = current.slice(0, ++ci);
            if (ci === current.length) { deleting = true; setTimeout(type, 1800); return; }
        } else {
            el.textContent = current.slice(0, --ci);
            if (ci === 0) { deleting = false; ti = (ti + 1) % titles.length; }
        }
        setTimeout(type, deleting ? 45 : 85);
    }
    type();
})();

/* ── SCROLL REVEAL ───────────────────────────────────────── */
(function () {
    const obs = new IntersectionObserver((entries) => {
        entries.forEach(e => { if (e.isIntersecting) e.target.classList.add('visible'); });
    }, { threshold: 0.15 });
    document.querySelectorAll('.reveal').forEach(el => obs.observe(el));
})();
</script>

</body>
</html>