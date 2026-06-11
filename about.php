<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>James B. Laag | BSIT Portfolio</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Fonts: Space Grotesk + Inter + JetBrains Mono -->
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700&family=Inter:wght@300;400;500;600;700&family=JetBrains+Mono:wght@300;400;500;600&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- AOS -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <style>
        /* =============================================
           DESIGN TOKENS
        ============================================= */
        :root {
            --bg-root:         #060B18;
            --bg-surface:      #0C1525;
            --bg-card:         #0F1E35;
            --bg-card-hover:   #142338;
            --bg-glass:        rgba(15, 30, 53, 0.72);

            --accent-indigo:   #6366F1;
            --accent-cyan:     #22D3EE;
            --accent-emerald:  #10B981;
            --accent-violet:   #8B5CF6;

            --text-primary:    #E8EDF4;
            --text-secondary:  #8A95A8;
            --text-muted:      #4A5568;

            --border-subtle:   rgba(99, 102, 241, 0.12);
            --border-active:   rgba(34, 211, 238, 0.35);

            --glow-indigo:     rgba(99, 102, 241, 0.18);
            --glow-cyan:       rgba(34, 211, 238, 0.15);

            --font-display:    'Space Grotesk', sans-serif;
            --font-body:       'Inter', sans-serif;
            --font-mono:       'JetBrains Mono', monospace;

            --radius-sm:       8px;
            --radius-md:       14px;
            --radius-lg:       20px;
            --radius-xl:       28px;

            --transition:      all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            --transition-slow: all 0.55s cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* =============================================
           RESET & BASE
        ============================================= */
        *, *::before, *::after {
            margin: 0; padding: 0; box-sizing: border-box;
        }

        html { scroll-behavior: smooth; }

        body {
            font-family: var(--font-body);
            background: var(--bg-root);
            color: var(--text-primary);
            min-height: 100vh;
            overflow-x: hidden;
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
        }

        /* Ambient background layers */
        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background:
                radial-gradient(ellipse 80% 60% at 10% 10%, rgba(99,102,241,0.09) 0%, transparent 60%),
                radial-gradient(ellipse 60% 40% at 90% 90%, rgba(34,211,238,0.07) 0%, transparent 60%),
                radial-gradient(ellipse 40% 60% at 60% 30%, rgba(139,92,246,0.05) 0%, transparent 50%);
            pointer-events: none;
            z-index: 0;
        }

        /* Subtle dot grid */
        body::after {
            content: '';
            position: fixed;
            inset: 0;
            background-image: radial-gradient(circle, rgba(99,102,241,0.07) 1px, transparent 1px);
            background-size: 28px 28px;
            pointer-events: none;
            z-index: 0;
        }

        /* Scrollbar */
        ::-webkit-scrollbar { width: 5px; }
        ::-webkit-scrollbar-track { background: var(--bg-root); }
        ::-webkit-scrollbar-thumb { background: var(--accent-indigo); border-radius: 99px; }

        /* =============================================
           UTILITY CLASSES
        ============================================= */
        .container-site {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 2rem;
            position: relative;
            z-index: 1;
        }

        .gradient-text {
            background: linear-gradient(135deg, var(--accent-indigo) 0%, var(--accent-cyan) 60%, var(--accent-emerald) 100%);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .gradient-text-warm {
            background: linear-gradient(135deg, var(--accent-violet) 0%, var(--accent-indigo) 50%, var(--accent-cyan) 100%);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .tag-pill {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.3rem 0.85rem;
            border-radius: 99px;
            font-size: 0.72rem;
            font-family: var(--font-mono);
            font-weight: 500;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            border: 1px solid var(--border-subtle);
            background: rgba(99,102,241,0.08);
            color: var(--accent-cyan);
        }

        /* =============================================
           NAVBAR
        ============================================= */
        .site-nav {
            position: sticky;
            top: 0;
            z-index: 1000;
            background: rgba(6, 11, 24, 0.88);
            backdrop-filter: blur(20px) saturate(180%);
            -webkit-backdrop-filter: blur(20px) saturate(180%);
            border-bottom: 1px solid var(--border-subtle);
            transition: var(--transition);
        }

        .nav-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0.9rem 0;
        }

        /* Brand */
        .nav-brand {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            text-decoration: none;
            flex-shrink: 0;
        }

        .nav-brand-mark {
            width: 40px;
            height: 40px;
            border-radius: var(--radius-sm);
            background: linear-gradient(135deg, var(--accent-indigo), var(--accent-cyan));
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: var(--font-display);
            font-weight: 700;
            font-size: 1rem;
            color: #fff;
            box-shadow: 0 0 20px rgba(99,102,241,0.35);
            flex-shrink: 0;
        }

        .nav-brand-text {
            display: flex;
            flex-direction: column;
            line-height: 1.2;
        }

        .nav-brand-name {
            font-family: var(--font-display);
            font-weight: 700;
            font-size: 0.95rem;
            color: var(--text-primary);
            letter-spacing: -0.01em;
        }

        .nav-brand-sub {
            font-family: var(--font-mono);
            font-size: 0.65rem;
            color: var(--text-muted);
            letter-spacing: 0.05em;
        }

        /* Nav links */
        .nav-links {
            display: flex;
            align-items: center;
            gap: 0.2rem;
            list-style: none;
        }

        .nav-link-item a {
            display: flex;
            align-items: center;
            gap: 0.45rem;
            padding: 0.5rem 0.9rem;
            border-radius: 99px;
            text-decoration: none;
            font-size: 0.82rem;
            font-weight: 500;
            color: var(--text-secondary);
            transition: var(--transition);
            white-space: nowrap;
        }

        .nav-link-item a i {
            font-size: 0.78rem;
        }

        .nav-link-item a:hover {
            color: var(--text-primary);
            background: rgba(99,102,241,0.1);
        }

        .nav-link-item a.active {
            color: #fff;
            background: linear-gradient(135deg, var(--accent-indigo), var(--accent-violet));
            box-shadow: 0 0 16px rgba(99,102,241,0.3);
        }

        /* Nav CTA */
        .nav-cta {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            flex-shrink: 0;
        }

        .btn-nav-hire {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.55rem 1.25rem;
            border-radius: 99px;
            background: linear-gradient(135deg, var(--accent-indigo), var(--accent-cyan));
            color: #fff;
            font-size: 0.82rem;
            font-weight: 600;
            text-decoration: none;
            transition: var(--transition);
            box-shadow: 0 0 20px rgba(99,102,241,0.25);
        }

        .btn-nav-hire:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 24px rgba(99,102,241,0.4);
            color: #fff;
        }

        /* Mobile toggle */
        .nav-toggle {
            display: none;
            flex-direction: column;
            gap: 5px;
            cursor: pointer;
            padding: 8px;
            border-radius: var(--radius-sm);
            border: 1px solid var(--border-subtle);
            background: transparent;
            transition: var(--transition);
        }

        .nav-toggle span {
            display: block;
            width: 22px;
            height: 2px;
            background: var(--text-primary);
            border-radius: 99px;
            transition: var(--transition);
        }

        .nav-toggle.open span:nth-child(1) { transform: translateY(7px) rotate(45deg); }
        .nav-toggle.open span:nth-child(2) { opacity: 0; }
        .nav-toggle.open span:nth-child(3) { transform: translateY(-7px) rotate(-45deg); }

        /* =============================================
           HERO — ASYMMETRIC SPLIT LAYOUT
        ============================================= */
        .hero-section {
            min-height: 92vh;
            display: flex;
            align-items: center;
            padding: 5rem 0 4rem;
            position: relative;
            z-index: 1;
        }

        .hero-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4rem;
            align-items: center;
        }

        /* Left side */
        .hero-left {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }

        .hero-eyebrow {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .hero-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: var(--accent-emerald);
            box-shadow: 0 0 10px var(--accent-emerald);
            animation: dot-pulse 2s ease-in-out infinite;
        }

        @keyframes dot-pulse {
            0%, 100% { opacity: 1; box-shadow: 0 0 10px var(--accent-emerald); }
            50% { opacity: 0.5; box-shadow: 0 0 6px var(--accent-emerald); }
        }

        .hero-eyebrow-text {
            font-family: var(--font-mono);
            font-size: 0.72rem;
            color: var(--accent-emerald);
            letter-spacing: 0.1em;
            text-transform: uppercase;
        }

        .hero-name {
            font-family: var(--font-display);
            font-size: clamp(2.8rem, 5vw, 4.4rem);
            font-weight: 700;
            line-height: 1.05;
            letter-spacing: -0.03em;
            color: var(--text-primary);
        }

        .hero-name-accent {
            background: linear-gradient(135deg, var(--accent-indigo) 0%, var(--accent-cyan) 100%);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            display: block;
        }

        .hero-title-line {
            font-family: var(--font-mono);
            font-size: 0.88rem;
            color: var(--accent-cyan);
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .hero-title-line::before {
            content: '>';
            color: var(--accent-indigo);
            font-size: 1rem;
        }

        .hero-description {
            font-size: 1rem;
            color: var(--text-secondary);
            line-height: 1.75;
            max-width: 520px;
        }

        .hero-description strong {
            color: var(--text-primary);
            font-weight: 500;
        }

        .hero-pills {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
        }

        .hero-actions {
            display: flex;
            align-items: center;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .btn-hero-primary {
            display: inline-flex;
            align-items: center;
            gap: 0.6rem;
            padding: 0.85rem 2rem;
            border-radius: 99px;
            background: linear-gradient(135deg, var(--accent-indigo), var(--accent-cyan));
            color: #fff;
            font-size: 0.9rem;
            font-weight: 600;
            text-decoration: none;
            transition: var(--transition);
            box-shadow: 0 0 30px rgba(99,102,241,0.3);
        }

        .btn-hero-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 32px rgba(99,102,241,0.45);
            color: #fff;
        }

        .btn-hero-secondary {
            display: inline-flex;
            align-items: center;
            gap: 0.6rem;
            padding: 0.83rem 2rem;
            border-radius: 99px;
            border: 1.5px solid var(--border-active);
            color: var(--accent-cyan);
            font-size: 0.9rem;
            font-weight: 600;
            text-decoration: none;
            transition: var(--transition);
            background: transparent;
        }

        .btn-hero-secondary:hover {
            background: rgba(34,211,238,0.07);
            transform: translateY(-3px);
            color: var(--accent-cyan);
            border-color: var(--accent-cyan);
        }

        .hero-social {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .hero-social-label {
            font-family: var(--font-mono);
            font-size: 0.68rem;
            color: var(--text-muted);
            letter-spacing: 0.05em;
        }

        .social-icon-link {
            width: 36px;
            height: 36px;
            border-radius: var(--radius-sm);
            border: 1px solid var(--border-subtle);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--text-secondary);
            text-decoration: none;
            font-size: 0.88rem;
            transition: var(--transition);
            background: var(--bg-card);
        }

        .social-icon-link:hover {
            border-color: var(--accent-indigo);
            color: var(--accent-indigo);
            background: rgba(99,102,241,0.1);
            transform: translateY(-2px);
        }

        /* Right side — Terminal window */
        .hero-right {
            position: relative;
        }

        .terminal-window {
            background: var(--bg-card);
            border-radius: var(--radius-lg);
            border: 1px solid var(--border-subtle);
            overflow: hidden;
            box-shadow:
                0 0 0 1px rgba(99,102,241,0.06),
                0 25px 60px rgba(0,0,0,0.5),
                inset 0 1px 0 rgba(255,255,255,0.04);
        }

        .terminal-topbar {
            display: flex;
            align-items: center;
            padding: 0.9rem 1.25rem;
            background: rgba(255,255,255,0.02);
            border-bottom: 1px solid var(--border-subtle);
            gap: 0.5rem;
        }

        .terminal-dot {
            width: 11px;
            height: 11px;
            border-radius: 50%;
        }

        .t-dot-red   { background: #FF5F56; }
        .t-dot-yellow{ background: #FFBD2E; }
        .t-dot-green { background: #27C93F; }

        .terminal-title {
            font-family: var(--font-mono);
            font-size: 0.7rem;
            color: var(--text-muted);
            margin-left: 0.5rem;
            letter-spacing: 0.04em;
        }

        .terminal-body {
            padding: 1.5rem 1.75rem;
            font-family: var(--font-mono);
            font-size: 0.82rem;
            line-height: 1.9;
        }

        .t-line { display: flex; align-items: baseline; gap: 0.5rem; }
        .t-prompt { color: var(--accent-indigo); user-select: none; }
        .t-cmd   { color: var(--accent-cyan); }
        .t-out   { color: var(--text-secondary); padding-left: 1rem; }
        .t-value { color: var(--accent-emerald); }
        .t-string{ color: #FCA5A5; }
        .t-comment{ color: var(--text-muted); }
        .t-cursor{
            display: inline-block;
            width: 8px; height: 14px;
            background: var(--accent-cyan);
            border-radius: 1px;
            vertical-align: middle;
            animation: blink 1.1s step-end infinite;
            margin-left: 2px;
        }
        @keyframes blink { 0%,100%{opacity:1} 50%{opacity:0} }

        .terminal-spacer { height: 0.4rem; }

        /* Profile avatar in terminal area */
        .hero-avatar-wrapper {
            position: relative;
            margin-bottom: 1.5rem;
        }

        .hero-profile-row {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1rem 1.25rem;
            background: rgba(99,102,241,0.06);
            border-radius: var(--radius-md);
            border: 1px solid var(--border-subtle);
            margin-bottom: 0;
        }

        .hero-avatar {
            width: 52px;
            height: 52px;
            border-radius: var(--radius-sm);
            object-fit: cover;
            border: 2px solid var(--accent-indigo);
            flex-shrink: 0;
        }

        .hero-profile-info { flex: 1; min-width: 0; }

        .hero-profile-name {
            font-family: var(--font-display);
            font-size: 0.88rem;
            font-weight: 600;
            color: var(--text-primary);
        }

        .hero-profile-role {
            font-family: var(--font-mono);
            font-size: 0.68rem;
            color: var(--accent-cyan);
            margin-top: 0.1rem;
        }

        .status-badge {
            display: flex;
            align-items: center;
            gap: 0.3rem;
            font-family: var(--font-mono);
            font-size: 0.64rem;
            color: var(--accent-emerald);
            background: rgba(16,185,129,0.08);
            padding: 0.2rem 0.6rem;
            border-radius: 99px;
            border: 1px solid rgba(16,185,129,0.2);
        }

        .status-dot {
            width: 5px; height: 5px;
            border-radius: 50%;
            background: var(--accent-emerald);
            animation: dot-pulse 2s ease-in-out infinite;
        }

        /* Floating accent card */
        .floating-accent {
            position: absolute;
            bottom: -18px;
            right: -18px;
            background: var(--bg-card);
            border: 1px solid var(--border-subtle);
            border-radius: var(--radius-md);
            padding: 0.85rem 1.1rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            box-shadow: 0 12px 32px rgba(0,0,0,0.35);
            z-index: 2;
        }

        .floating-accent-icon {
            width: 36px; height: 36px;
            border-radius: var(--radius-sm);
            background: linear-gradient(135deg, var(--accent-indigo), var(--accent-violet));
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.85rem;
            color: #fff;
            flex-shrink: 0;
        }

        .floating-accent-label {
            font-family: var(--font-mono);
            font-size: 0.65rem;
            color: var(--text-muted);
        }

        .floating-accent-val {
            font-family: var(--font-display);
            font-size: 1rem;
            font-weight: 700;
            color: var(--text-primary);
            line-height: 1;
        }

        /* =============================================
           STATS BENTO GRID
        ============================================= */
        .stats-section {
            padding: 1.5rem 0 3.5rem;
            position: relative;
            z-index: 1;
        }

        .bento-stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1rem;
        }

        .bento-stat {
            background: var(--bg-card);
            border: 1px solid var(--border-subtle);
            border-radius: var(--radius-md);
            padding: 1.4rem 1.6rem;
            display: flex;
            flex-direction: column;
            gap: 0.3rem;
            transition: var(--transition);
            position: relative;
            overflow: hidden;
        }

        .bento-stat::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 2px;
            background: linear-gradient(90deg, var(--accent-indigo), var(--accent-cyan));
            opacity: 0;
            transition: var(--transition);
        }

        .bento-stat:hover::before { opacity: 1; }

        .bento-stat:hover {
            transform: translateY(-4px);
            border-color: var(--border-active);
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }

        .bento-stat-icon {
            font-size: 1rem;
            color: var(--accent-indigo);
            margin-bottom: 0.25rem;
        }

        .bento-stat-num {
            font-family: var(--font-display);
            font-size: 2rem;
            font-weight: 700;
            color: var(--text-primary);
            line-height: 1;
        }

        .bento-stat-num span {
            background: linear-gradient(135deg, var(--accent-indigo), var(--accent-cyan));
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .bento-stat-label {
            font-size: 0.78rem;
            color: var(--text-muted);
            font-weight: 500;
        }

        /* =============================================
           SECTION HEADER
        ============================================= */
        .section-header {
            margin-bottom: 2.5rem;
            text-align: center;
        }

        .section-eyebrow {
            font-family: var(--font-mono);
            font-size: 0.7rem;
            color: var(--accent-indigo);
            letter-spacing: 0.12em;
            text-transform: uppercase;
            margin-bottom: 0.6rem;
        }

        .section-title-main {
            font-family: var(--font-display);
            font-size: clamp(1.8rem, 3vw, 2.4rem);
            font-weight: 700;
            letter-spacing: -0.025em;
            line-height: 1.2;
        }

        .section-divider {
            width: 48px;
            height: 3px;
            background: linear-gradient(90deg, var(--accent-indigo), var(--accent-cyan));
            border-radius: 99px;
            margin: 0.85rem auto 0;
        }

        /* =============================================
           PROJECTS SECTION
        ============================================= */
        .projects-section {
            padding: 3.5rem 0;
            position: relative;
            z-index: 1;
        }

        .projects-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1.25rem;
        }

        .project-card {
            background: var(--bg-card);
            border: 1px solid var(--border-subtle);
            border-radius: var(--radius-lg);
            padding: 1.75rem;
            display: flex;
            flex-direction: column;
            gap: 1rem;
            transition: var(--transition);
            position: relative;
            overflow: hidden;
            height: 100%;
        }

        .project-card::after {
            content: '';
            position: absolute;
            bottom: 0; left: 0; right: 0;
            height: 100%;
            background: linear-gradient(180deg, transparent 60%, rgba(99,102,241,0.04) 100%);
            pointer-events: none;
        }

        .project-card:hover {
            transform: translateY(-6px);
            border-color: var(--border-active);
            box-shadow:
                0 20px 40px rgba(0,0,0,0.25),
                0 0 0 1px rgba(34,211,238,0.1);
        }

        .project-icon-wrap {
            width: 52px;
            height: 52px;
            border-radius: var(--radius-md);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            color: #fff;
            flex-shrink: 0;
        }

        .icon-agri    { background: linear-gradient(135deg, #059669, #10B981); }
        .icon-bppo    { background: linear-gradient(135deg, #4F46E5, #7C3AED); }
        .icon-gaming  { background: linear-gradient(135deg, #0369A1, #0EA5E9); }

        .project-meta {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .project-tag {
            font-family: var(--font-mono);
            font-size: 0.65rem;
            color: var(--accent-cyan);
            background: rgba(34,211,238,0.08);
            padding: 0.2rem 0.6rem;
            border-radius: 99px;
            border: 1px solid rgba(34,211,238,0.15);
        }

        .project-arrow {
            width: 28px; height: 28px;
            border-radius: var(--radius-sm);
            border: 1px solid var(--border-subtle);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--text-muted);
            font-size: 0.7rem;
            text-decoration: none;
            transition: var(--transition);
        }

        .project-arrow:hover {
            border-color: var(--accent-cyan);
            color: var(--accent-cyan);
            background: rgba(34,211,238,0.07);
        }

        .project-card h3 {
            font-family: var(--font-display);
            font-size: 1.05rem;
            font-weight: 600;
            color: var(--text-primary);
            line-height: 1.3;
            margin: 0;
        }

        .project-card p {
            font-size: 0.84rem;
            color: var(--text-secondary);
            line-height: 1.65;
            margin: 0;
            flex: 1;
        }

        .project-stack {
            display: flex;
            flex-wrap: wrap;
            gap: 0.4rem;
        }

        .stack-chip {
            font-family: var(--font-mono);
            font-size: 0.63rem;
            padding: 0.18rem 0.55rem;
            border-radius: 4px;
            background: rgba(99,102,241,0.08);
            color: var(--text-muted);
            border: 1px solid var(--border-subtle);
        }

        /* =============================================
           COMPETENCIES SECTION
        ============================================= */
        .competencies-section {
            padding: 3.5rem 0;
            position: relative;
            z-index: 1;
        }

        .competencies-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1.25rem;
        }

        .competency-card {
            background: var(--bg-card);
            border: 1px solid var(--border-subtle);
            border-radius: var(--radius-lg);
            padding: 2rem;
            display: flex;
            flex-direction: column;
            gap: 0.85rem;
            transition: var(--transition);
            position: relative;
            overflow: hidden;
        }

        .competency-card::before {
            content: '';
            position: absolute;
            top: -40%;
            right: -20%;
            width: 180px;
            height: 180px;
            border-radius: 50%;
            background: var(--glow-indigo);
            pointer-events: none;
            transition: var(--transition-slow);
            opacity: 0;
        }

        .competency-card:hover::before {
            opacity: 1;
            transform: scale(1.2);
        }

        .competency-card:hover {
            border-color: var(--border-active);
            transform: translateY(-5px);
            box-shadow: 0 16px 40px rgba(0,0,0,0.2);
        }

        .comp-icon {
            width: 48px; height: 48px;
            border-radius: var(--radius-sm);
            display: flex; align-items: center; justify-content: center;
            font-size: 1.15rem;
            color: #fff;
        }

        .comp-icon-web   { background: linear-gradient(135deg, var(--accent-indigo), var(--accent-cyan)); }
        .comp-icon-it    { background: linear-gradient(135deg, #0369A1, #0EA5E9); }
        .comp-icon-ai    { background: linear-gradient(135deg, var(--accent-violet), var(--accent-indigo)); }

        .competency-card h3 {
            font-family: var(--font-display);
            font-size: 1rem;
            font-weight: 600;
            color: var(--text-primary);
            margin: 0;
        }

        .competency-card p {
            font-size: 0.83rem;
            color: var(--text-secondary);
            line-height: 1.65;
            margin: 0;
        }

        .comp-skills {
            display: flex;
            flex-wrap: wrap;
            gap: 0.4rem;
            margin-top: 0.25rem;
        }

        .comp-skill-tag {
            font-family: var(--font-mono);
            font-size: 0.63rem;
            padding: 0.18rem 0.55rem;
            border-radius: 4px;
            color: var(--accent-cyan);
            background: rgba(34,211,238,0.06);
            border: 1px solid rgba(34,211,238,0.12);
        }

        /* =============================================
           CONTACT BANNER
        ============================================= */
        .contact-banner {
            position: relative;
            z-index: 1;
            padding: 3.5rem 0 4rem;
        }

        .contact-card {
            background: var(--bg-card);
            border: 1px solid var(--border-subtle);
            border-radius: var(--radius-xl);
            padding: 3rem;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .contact-card::before {
            content: '';
            position: absolute;
            top: 0; left: 50%;
            transform: translateX(-50%);
            width: 600px; height: 200px;
            background: radial-gradient(ellipse, rgba(99,102,241,0.12), transparent 70%);
            pointer-events: none;
        }

        .contact-card h3 {
            font-family: var(--font-display);
            font-size: clamp(1.6rem, 3vw, 2.2rem);
            font-weight: 700;
            letter-spacing: -0.02em;
            margin-bottom: 0.75rem;
        }

        .contact-card > p {
            font-size: 0.95rem;
            color: var(--text-secondary);
            margin-bottom: 2rem;
            max-width: 500px;
            margin-left: auto;
            margin-right: auto;
        }

        .contact-links {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 0.75rem;
        }

        .contact-link-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.65rem 1.35rem;
            border-radius: 99px;
            font-size: 0.83rem;
            font-weight: 500;
            text-decoration: none;
            transition: var(--transition);
            border: 1px solid var(--border-subtle);
            color: var(--text-secondary);
            background: rgba(255,255,255,0.02);
        }

        .contact-link-btn:hover {
            border-color: var(--accent-indigo);
            color: var(--accent-cyan);
            background: rgba(99,102,241,0.08);
            transform: translateY(-2px);
        }

        .contact-link-btn.primary {
            background: linear-gradient(135deg, var(--accent-indigo), var(--accent-cyan));
            color: #fff;
            border-color: transparent;
            box-shadow: 0 0 24px rgba(99,102,241,0.3);
        }

        .contact-link-btn.primary:hover {
            color: #fff;
            box-shadow: 0 6px 28px rgba(99,102,241,0.45);
        }

        /* =============================================
           FOOTER
        ============================================= */
        .site-footer {
            position: relative;
            z-index: 1;
            border-top: 1px solid var(--border-subtle);
            padding: 1.75rem 0;
        }

        .footer-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 0.75rem;
        }

        .footer-copy {
            font-size: 0.78rem;
            color: var(--text-muted);
        }

        .footer-mono {
            font-family: var(--font-mono);
            font-size: 0.68rem;
            color: var(--text-muted);
        }

        .footer-mono span { color: var(--accent-indigo); }

        /* =============================================
           FLOATING STATUS BADGE
        ============================================= */
        .floating-status {
            position: fixed;
            bottom: 1.25rem;
            right: 1.25rem;
            z-index: 999;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 1rem;
            background: var(--bg-card);
            border: 1px solid var(--border-subtle);
            border-radius: 99px;
            font-family: var(--font-mono);
            font-size: 0.68rem;
            color: var(--accent-emerald);
            backdrop-filter: blur(12px);
            box-shadow: 0 4px 20px rgba(0,0,0,0.3);
            pointer-events: none;
        }

        /* =============================================
           MOBILE NAV DRAWER
        ============================================= */
        .mobile-nav-drawer {
            display: none;
            flex-direction: column;
            padding: 1rem 0;
            gap: 0.2rem;
            border-top: 1px solid var(--border-subtle);
        }

        .mobile-nav-drawer.open { display: flex; }

        .mobile-nav-link {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.7rem 1rem;
            border-radius: var(--radius-sm);
            text-decoration: none;
            font-size: 0.88rem;
            font-weight: 500;
            color: var(--text-secondary);
            transition: var(--transition);
        }

        .mobile-nav-link i { font-size: 0.85rem; width: 16px; text-align: center; }

        .mobile-nav-link:hover {
            color: var(--text-primary);
            background: rgba(99,102,241,0.08);
        }

        .mobile-nav-link.active {
            color: #fff;
            background: linear-gradient(135deg, rgba(99,102,241,0.2), rgba(34,211,238,0.1));
            border: 1px solid var(--border-subtle);
        }

        /* =============================================
           RESPONSIVE
        ============================================= */
        @media (max-width: 1100px) {
            .nav-links { gap: 0; }
            .nav-link-item a { padding: 0.5rem 0.7rem; font-size: 0.78rem; }
        }

        @media (max-width: 960px) {
            .nav-links, .nav-cta { display: none; }
            .nav-toggle { display: flex; }

            .hero-grid {
                grid-template-columns: 1fr;
                gap: 2.5rem;
            }

            .hero-left { align-items: center; text-align: center; }
            .hero-title-line { justify-content: center; }
            .hero-description { text-align: left; }
            .hero-pills { justify-content: center; }
            .hero-actions { justify-content: center; }
            .hero-social { justify-content: center; }

            .bento-stats { grid-template-columns: repeat(2, 1fr); }
            .projects-grid { grid-template-columns: repeat(2, 1fr); }
            .competencies-grid { grid-template-columns: repeat(2, 1fr); }
        }

        @media (max-width: 640px) {
            .container-site { padding: 0 1.25rem; }
            .hero-section { padding: 3rem 0 3rem; min-height: auto; }
            .hero-name { font-size: 2.4rem; }
            .terminal-body { font-size: 0.75rem; padding: 1.1rem 1.2rem; }
            .bento-stats { grid-template-columns: 1fr 1fr; }
            .projects-grid { grid-template-columns: 1fr; }
            .competencies-grid { grid-template-columns: 1fr; }
            .contact-card { padding: 2rem 1.5rem; }
            .floating-status { display: none; }
            .floating-accent { display: none; }
            .hero-right { position: static; }
        }

        @media (max-width: 440px) {
            .hero-name { font-size: 2rem; }
            .bento-stats { grid-template-columns: 1fr; }
        }

        /* =============================================
           SECTION SPACING
        ============================================= */
        section { position: relative; z-index: 1; }
    </style>
</head>
<body>

<!-- Floating status badge -->
<div class="floating-status">
    <span class="status-dot"></span>
    BSIT · Batch 2022
</div>

<!-- ===================================================
     NAVBAR
==================================================== -->
<nav class="site-nav">
    <div class="container-site">
        <div class="nav-inner">
            <!-- Brand -->
            <a href="index.php" class="nav-brand">
                <div class="nav-brand-mark">JL</div>
                <div class="nav-brand-text">
                    <span class="nav-brand-name">James B. Laag</span>
                    <span class="nav-brand-sub">BSIT Portfolio &middot; NBSC</span>
                </div>
            </a>

            <!-- Desktop links -->
            <ul class="nav-links">
                <li class="nav-link-item"><a href="index.php" class="active"><i class="fas fa-house"></i> Home</a></li>
                <li class="nav-link-item"><a href="about.php"><i class="fas fa-user"></i> About</a></li>
                <li class="nav-link-item"><a href="skills.php"><i class="fas fa-code"></i> Skills</a></li>
                <li class="nav-link-item"><a href="projects.php"><i class="fas fa-layer-group"></i> Projects</a></li>
                <li class="nav-link-item"><a href="experience.php"><i class="fas fa-briefcase"></i> Experience</a></li>
                <li class="nav-link-item"><a href="education.php"><i class="fas fa-graduation-cap"></i> Education</a></li>
                <li class="nav-link-item"><a href="achievements.php"><i class="fas fa-trophy"></i> Achievements</a></li>
                <li class="nav-link-item"><a href="contact.php"><i class="fas fa-envelope"></i> Contact</a></li>
            </ul>

            <!-- Desktop CTA -->
            <div class="nav-cta">
                <a href="contact.php" class="btn-nav-hire">
                    <i class="fas fa-paper-plane"></i> Hire Me
                </a>
            </div>

            <!-- Mobile toggle -->
            <button class="nav-toggle" id="navToggle" aria-label="Toggle navigation">
                <span></span><span></span><span></span>
            </button>
        </div>

        <!-- Mobile drawer -->
        <div class="mobile-nav-drawer" id="mobileDrawer">
            <a href="index.php" class="mobile-nav-link active"><i class="fas fa-house"></i> Home</a>
            <a href="about.php" class="mobile-nav-link"><i class="fas fa-user"></i> About</a>
            <a href="skills.php" class="mobile-nav-link"><i class="fas fa-code"></i> Skills</a>
            <a href="projects.php" class="mobile-nav-link"><i class="fas fa-layer-group"></i> Projects</a>
            <a href="experience.php" class="mobile-nav-link"><i class="fas fa-briefcase"></i> Experience</a>
            <a href="education.php" class="mobile-nav-link"><i class="fas fa-graduation-cap"></i> Education</a>
            <a href="achievements.php" class="mobile-nav-link"><i class="fas fa-trophy"></i> Achievements</a>
            <a href="contact.php" class="mobile-nav-link"><i class="fas fa-envelope"></i> Contact</a>
        </div>
    </div>
</nav>


<!-- ===================================================
     HERO
==================================================== -->
<section class="hero-section">
    <div class="container-site">
        <div class="hero-grid">

            <!-- LEFT — Intro -->
            <div class="hero-left" data-aos="fade-right" data-aos-duration="700">
                <div class="hero-eyebrow">
                    <div class="hero-dot"></div>
                    <span class="hero-eyebrow-text">Available for opportunities</span>
                </div>

                <h1 class="hero-name">
                    Hi, I'm
                    <span class="hero-name-accent">James Laag</span>
                </h1>

                <div class="hero-title-line" id="heroTyped">Web Developer &amp; IT Professional</div>

                <p class="hero-description">
                    Passionate about crafting <strong>elegant web solutions</strong> and building meaningful digital experiences.
                    Currently pursuing <strong>BSIT at Northern Bukidnon State College</strong> — building real products for real problems.
                </p>

                <div class="hero-pills">
                    <span class="tag-pill"><i class="fas fa-graduation-cap"></i> BSIT · NBSC</span>
                    <span class="tag-pill"><i class="fas fa-map-marker-alt"></i> Manolo Fortich, Bukidnon</span>
                    <span class="tag-pill"><i class="fas fa-robot"></i> AI-Aware Dev</span>
                </div>

                <div class="hero-actions">
                    <a href="contact.php" class="btn-hero-primary">
                        <i class="fas fa-paper-plane"></i> Hire Me
                    </a>
                    <a href="projects.php" class="btn-hero-secondary">
                        <i class="fas fa-layer-group"></i> My Projects
                    </a>
                </div>

                <div class="hero-social">
                    <span class="hero-social-label">REACH OUT //</span>
                    <a href="mailto:jameslaag2003@gmail.com" class="social-icon-link" title="Email">
                        <i class="fas fa-envelope"></i>
                    </a>
                    <a href="tel:+639813527364" class="social-icon-link" title="Phone">
                        <i class="fas fa-phone"></i>
                    </a>
                    <a href="https://github.com" class="social-icon-link" title="GitHub" target="_blank">
                        <i class="fab fa-github"></i>
                    </a>
                    <a href="https://linkedin.com" class="social-icon-link" title="LinkedIn" target="_blank">
                        <i class="fab fa-linkedin-in"></i>
                    </a>
                </div>
            </div>

            <!-- RIGHT — Terminal + Profile -->
            <div class="hero-right" data-aos="fade-left" data-aos-duration="700" data-aos-delay="150">
                <!-- Profile row sits above terminal -->
                <div class="hero-profile-row" style="margin-bottom: 1rem;">
                    <img
                        src="assets/images/profile.jpg"
                        alt="James B. Laag"
                        class="hero-avatar"
                        onerror="this.src='https://ui-avatars.com/api/?name=James+Laag&background=6366F1&color=fff&size=104&bold=true&format=svg'"
                    >
                    <div class="hero-profile-info">
                        <div class="hero-profile-name">James B. Laag</div>
                        <div class="hero-profile-role">// BSIT Student · Web Developer</div>
                    </div>
                    <div class="status-badge">
                        <span class="status-dot"></span> Open to work
                    </div>
                </div>

                <!-- Terminal window -->
                <div class="terminal-window" style="position: relative;">
                    <div class="terminal-topbar">
                        <div class="terminal-dot t-dot-red"></div>
                        <div class="terminal-dot t-dot-yellow"></div>
                        <div class="terminal-dot t-dot-green"></div>
                        <span class="terminal-title">james@nbsc:~/portfolio</span>
                    </div>
                    <div class="terminal-body">
                        <div class="t-line">
                            <span class="t-prompt">$</span>
                            <span class="t-cmd">cat developer.json</span>
                        </div>
                        <div class="terminal-spacer"></div>
                        <div class="t-line"><span class="t-out">{</span></div>
                        <div class="t-line"><span class="t-out">&nbsp;&nbsp;<span style="color:#93C5FD">"name"</span>: <span class="t-string">"James B. Laag"</span>,</span></div>
                        <div class="t-line"><span class="t-out">&nbsp;&nbsp;<span style="color:#93C5FD">"degree"</span>: <span class="t-string">"BSIT"</span>,</span></div>
                        <div class="t-line"><span class="t-out">&nbsp;&nbsp;<span style="color:#93C5FD">"university"</span>: <span class="t-string">"NBSC"</span>,</span></div>
                        <div class="t-line"><span class="t-out">&nbsp;&nbsp;<span style="color:#93C5FD">"skills"</span>: [<span class="t-value">"PHP"</span>, <span class="t-value">"Laravel"</span>, <span class="t-value">"JS"</span>],</span></div>
                        <div class="t-line"><span class="t-out">&nbsp;&nbsp;<span style="color:#93C5FD">"projects"</span>: <span class="t-value">15</span>,</span></div>
                        <div class="t-line"><span class="t-out">&nbsp;&nbsp;<span style="color:#93C5FD">"certs"</span>: <span class="t-value">30</span>,</span></div>
                        <div class="t-line"><span class="t-out">&nbsp;&nbsp;<span style="color:#93C5FD">"status"</span>: <span class="t-string">"open_to_work"</span></span></div>
                        <div class="t-line"><span class="t-out">}</span></div>
                        <div class="terminal-spacer"></div>
                        <div class="t-line">
                            <span class="t-prompt">$</span>
                            <span class="t-comment"># building solutions that matter...</span>
                        </div>
                        <div class="t-line">
                            <span class="t-prompt">$</span>
                            <span class="t-cursor"></span>
                        </div>
                    </div>

                    <!-- Floating accent card -->
                    <div class="floating-accent">
                        <div class="floating-accent-icon">
                            <i class="fas fa-trophy"></i>
                        </div>
                        <div>
                            <div class="floating-accent-label">Major Awards</div>
                            <div class="floating-accent-val">2 Won</div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>


<!-- ===================================================
     STATS
==================================================== -->
<section class="stats-section">
    <div class="container-site">
        <div class="bento-stats" data-aos="fade-up" data-aos-duration="600">
            <div class="bento-stat">
                <i class="fas fa-certificate bento-stat-icon"></i>
                <div class="bento-stat-num"><span>30+</span></div>
                <div class="bento-stat-label">Certifications Earned</div>
            </div>
            <div class="bento-stat">
                <i class="fas fa-layer-group bento-stat-icon"></i>
                <div class="bento-stat-num"><span>15+</span></div>
                <div class="bento-stat-label">Projects Completed</div>
            </div>
            <div class="bento-stat">
                <i class="fas fa-trophy bento-stat-icon"></i>
                <div class="bento-stat-num"><span>2</span></div>
                <div class="bento-stat-label">Major Awards</div>
            </div>
            <div class="bento-stat">
                <i class="fab fa-git-alt bento-stat-icon"></i>
                <div class="bento-stat-num"><span>100+</span></div>
                <div class="bento-stat-label">Code Commits</div>
            </div>
        </div>
    </div>
</section>


<!-- ===================================================
     FEATURED PROJECTS
==================================================== -->
<section class="projects-section">
    <div class="container-site">
        <div class="section-header" data-aos="fade-up" data-aos-duration="600">
            <div class="section-eyebrow">// featured work</div>
            <h2 class="section-title-main gradient-text">Projects I've Built</h2>
            <div class="section-divider"></div>
        </div>

        <div class="projects-grid">

            <!-- Agri-Alalay -->
            <div class="project-card" data-aos="fade-up" data-aos-duration="600" data-aos-delay="0">
                <div class="project-meta">
                    <div class="project-icon-wrap icon-agri">
                        <i class="fas fa-leaf"></i>
                    </div>
                    <a href="projects.php" class="project-arrow"><i class="fas fa-arrow-right"></i></a>
                </div>
                <div>
                    <span class="project-tag">Web App</span>
                </div>
                <h3>Agri-Alalay Platform</h3>
                <p>A centralized buy-and-sell marketplace for farmers in Manolo Fortich, Bukidnon — connecting Cassava and Corn producers directly with verified buyers, cutting out the middleman.</p>
                <div class="project-stack">
                    <span class="stack-chip">PHP</span>
                    <span class="stack-chip">Laravel</span>
                    <span class="stack-chip">MySQL</span>
                    <span class="stack-chip">Bootstrap</span>
                </div>
            </div>

            <!-- BPPO -->
            <div class="project-card" data-aos="fade-up" data-aos-duration="600" data-aos-delay="80">
                <div class="project-meta">
                    <div class="project-icon-wrap icon-bppo">
                        <i class="fas fa-scale-balanced"></i>
                    </div>
                    <a href="projects.php" class="project-arrow"><i class="fas fa-arrow-right"></i></a>
                </div>
                <div>
                    <span class="project-tag">Management System</span>
                </div>
                <h3>BPPO Inventory System</h3>
                <p>Comprehensive inventory and case management system for the Bukidnon Parole &amp; Probation Office, digitizing client records, tracking cases, and streamlining document workflows.</p>
                <div class="project-stack">
                    <span class="stack-chip">PHP</span>
                    <span class="stack-chip">JavaScript</span>
                    <span class="stack-chip">MySQL</span>
                    <span class="stack-chip">Bootstrap</span>
                </div>
            </div>

            <!-- MLBB -->
            <div class="project-card" data-aos="fade-up" data-aos-duration="600" data-aos-delay="160">
                <div class="project-meta">
                    <div class="project-icon-wrap icon-gaming">
                        <i class="fas fa-gamepad"></i>
                    </div>
                    <a href="projects.php" class="project-arrow"><i class="fas fa-arrow-right"></i></a>
                </div>
                <div>
                    <span class="project-tag">Marketplace</span>
                </div>
                <h3>JamLagz MLBB Platform</h3>
                <p>A secure Mobile Legends: Bang Bang account marketplace featuring verified seller profiles, secure transaction flows, and dispute resolution for the gaming community.</p>
                <div class="project-stack">
                    <span class="stack-chip">HTML/CSS</span>
                    <span class="stack-chip">JavaScript</span>
                    <span class="stack-chip">PHP</span>
                    <span class="stack-chip">MySQL</span>
                </div>
            </div>

        </div>

        <div style="text-align:center; margin-top: 2rem;" data-aos="fade-up" data-aos-delay="200">
            <a href="projects.php" class="btn-hero-secondary" style="font-size:0.84rem; padding: 0.7rem 1.75rem;">
                View All Projects <i class="fas fa-arrow-right" style="font-size:0.75rem;"></i>
            </a>
        </div>
    </div>
</section>


<!-- ===================================================
     CORE COMPETENCIES
==================================================== -->
<section class="competencies-section">
    <div class="container-site">
        <div class="section-header" data-aos="fade-up" data-aos-duration="600">
            <div class="section-eyebrow">// what I do</div>
            <h2 class="section-title-main gradient-text-warm">Core Competencies</h2>
            <div class="section-divider"></div>
        </div>

        <div class="competencies-grid">

            <div class="competency-card" data-aos="fade-up" data-aos-duration="600" data-aos-delay="0">
                <div class="comp-icon comp-icon-web">
                    <i class="fas fa-code"></i>
                </div>
                <h3>Web Development</h3>
                <p>Full-stack development with PHP, Laravel, JavaScript, HTML5, CSS3, and Bootstrap — building responsive, dynamic, and maintainable web applications from concept to deployment.</p>
                <div class="comp-skills">
                    <span class="comp-skill-tag">PHP</span>
                    <span class="comp-skill-tag">Laravel</span>
                    <span class="comp-skill-tag">JavaScript</span>
                    <span class="comp-skill-tag">HTML5</span>
                    <span class="comp-skill-tag">CSS3</span>
                    <span class="comp-skill-tag">Bootstrap</span>
                </div>
            </div>

            <div class="competency-card" data-aos="fade-up" data-aos-duration="600" data-aos-delay="80">
                <div class="comp-icon comp-icon-it">
                    <i class="fas fa-desktop"></i>
                </div>
                <h3>IT Support &amp; Hardware</h3>
                <p>Proficient in IT support, network troubleshooting, computer hardware assembly and disassembly, system maintenance, and multimedia &amp; graphic design.</p>
                <div class="comp-skills">
                    <span class="comp-skill-tag">Hardware</span>
                    <span class="comp-skill-tag">Networking</span>
                    <span class="comp-skill-tag">Troubleshooting</span>
                    <span class="comp-skill-tag">Multimedia</span>
                </div>
            </div>

            <div class="competency-card" data-aos="fade-up" data-aos-duration="600" data-aos-delay="160">
                <div class="comp-icon comp-icon-ai">
                    <i class="fas fa-robot"></i>
                </div>
                <h3>AI-Aware Developer</h3>
                <p>Actively leveraging AI tools to accelerate development workflows, enhance productivity, support research, and integrate intelligent features into modern applications.</p>
                <div class="comp-skills">
                    <span class="comp-skill-tag">ChatGPT</span>
                    <span class="comp-skill-tag">Claude AI</span>
                    <span class="comp-skill-tag">Copilot</span>
                    <span class="comp-skill-tag">AI Integration</span>
                </div>
            </div>

        </div>
    </div>
</section>


<!-- ===================================================
     CONTACT BANNER
==================================================== -->
<section class="contact-banner">
    <div class="container-site">
        <div class="contact-card" data-aos="fade-up" data-aos-duration="700">
            <h3 class="gradient-text">Let's Build Something Together</h3>
            <p>I'm open to discussing new projects, freelance work, internship opportunities, or just a good conversation about technology and ideas.</p>
            <div class="contact-links">
                <a href="contact.php" class="contact-link-btn primary">
                    <i class="fas fa-paper-plane"></i> Send a Message
                </a>
                <a href="mailto:jameslaag2003@gmail.com" class="contact-link-btn">
                    <i class="fas fa-envelope"></i> jameslaag2003@gmail.com
                </a>
                <a href="tel:+639813527364" class="contact-link-btn">
                    <i class="fas fa-phone"></i> +63 981 352 7364
                </a>
            </div>
        </div>
    </div>
</section>


<!-- ===================================================
     FOOTER
==================================================== -->
<footer class="site-footer">
    <div class="container-site">
        <div class="footer-inner">
            <p class="footer-copy">
                &copy; 2026 James B. Laag &mdash; All rights reserved.
            </p>
            <p class="footer-mono">
                <span>&lt;/&gt;</span> Built with passion · Northern Bukidnon State College · BSIT Batch 2022
            </p>
        </div>
    </div>
</footer>


<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    // AOS init
    AOS.init({ duration: 600, once: true, offset: 80, easing: 'ease-out-cubic' });

    // ---- Mobile Nav Toggle ----
    const navToggle  = document.getElementById('navToggle');
    const mobileDrawer = document.getElementById('mobileDrawer');

    navToggle.addEventListener('click', () => {
        const isOpen = mobileDrawer.classList.toggle('open');
        navToggle.classList.toggle('open', isOpen);
    });

    // Close drawer on link click
    document.querySelectorAll('.mobile-nav-link').forEach(link => {
        link.addEventListener('click', () => {
            mobileDrawer.classList.remove('open');
            navToggle.classList.remove('open');
        });
    });

    // ---- Hero Typing Effect ----
    const heroTyped = document.getElementById('heroTyped');
    const phrases = [
        'Web Developer &amp; IT Professional',
        'Full-Stack PHP Developer',
        'AI-Aware Developer',
        'Digital Problem Solver',
        'BSIT · Future IT Professional'
    ];
    let phraseIdx = 0, charIdx = 0, deleting = false;

    function typeLoop() {
        const raw = phrases[phraseIdx];
        // Decode HTML entities for length calc, display raw HTML
        const decoded = raw.replace(/&amp;/g, '&');
        const displayLen = decoded.length;

        if (!deleting) {
            charIdx++;
            // We display from the raw string but track logical length
            heroTyped.innerHTML = decoded.substring(0, charIdx) + '<span style="display:inline-block;width:2px;height:0.9em;background:var(--accent-cyan);vertical-align:middle;margin-left:2px;animation:blink 1.1s step-end infinite;border-radius:1px;"></span>';
            if (charIdx >= displayLen) {
                deleting = true;
                setTimeout(typeLoop, 2000);
                return;
            }
            setTimeout(typeLoop, 55);
        } else {
            charIdx--;
            heroTyped.innerHTML = decoded.substring(0, charIdx) + '<span style="display:inline-block;width:2px;height:0.9em;background:var(--accent-cyan);vertical-align:middle;margin-left:2px;animation:blink 1.1s step-end infinite;border-radius:1px;"></span>';
            if (charIdx <= 0) {
                deleting = false;
                phraseIdx = (phraseIdx + 1) % phrases.length;
                setTimeout(typeLoop, 400);
                return;
            }
            setTimeout(typeLoop, 28);
        }
    }

    // Start after a brief delay
    setTimeout(typeLoop, 1200);

    // ---- Scroll: darken nav ----
    const siteNav = document.querySelector('.site-nav');
    window.addEventListener('scroll', () => {
        if (window.scrollY > 40) {
            siteNav.style.background = 'rgba(6, 11, 24, 0.97)';
            siteNav.style.boxShadow = '0 1px 24px rgba(0,0,0,0.35)';
        } else {
            siteNav.style.background = 'rgba(6, 11, 24, 0.88)';
            siteNav.style.boxShadow = 'none';
        }
    }, { passive: true });
</script>
</body>
</html>