<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'AES-256 Learning Platform')</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
    
    <style>
        :root {
            /* Color Palette - Cybersecurity Theme */
            --primary: #00d4ff;
            --primary-dark: #00a3cc;
            --secondary: #7c3aed;
            --accent: #f59e0b;
            --success: #10b981;
            --danger: #ef4444;
            --warning: #f59e0b;
            
            /* Dark Theme */
            --bg-primary: #0a0a0f;
            --bg-secondary: #12121a;
            --bg-tertiary: #1a1a2e;
            --bg-card: rgba(26, 26, 46, 0.8);
            
            /* Text */
            --text-primary: #ffffff;
            --text-secondary: #94a3b8;
            --text-muted: #64748b;
            
            /* Gradients */
            --gradient-primary: linear-gradient(135deg, #00d4ff 0%, #7c3aed 100%);
            --gradient-secondary: linear-gradient(135deg, #7c3aed 0%, #ec4899 100%);
            --gradient-success: linear-gradient(135deg, #10b981 0%, #00d4ff 100%);
            
            /* Effects */
            --glow-primary: 0 0 40px rgba(0, 212, 255, 0.3);
            --glow-secondary: 0 0 40px rgba(124, 58, 237, 0.3);
            
            /* Spacing */
            --radius-sm: 8px;
            --radius-md: 12px;
            --radius-lg: 16px;
            --radius-xl: 24px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        /* Smooth Scroll */
        html {
            scroll-behavior: smooth;
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 10px;
            height: 10px;
        }

        ::-webkit-scrollbar-track {
            background: var(--bg-secondary);
            border-radius: 5px;
        }

        ::-webkit-scrollbar-thumb {
            background: linear-gradient(180deg, var(--primary), var(--secondary));
            border-radius: 5px;
            border: 2px solid var(--bg-secondary);
        }

        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(180deg, #00e5ff, #9c4dff);
        }

        ::-webkit-scrollbar-corner {
            background: var(--bg-secondary);
        }

        /* Firefox Scrollbar */
        * {
            scrollbar-width: thin;
            scrollbar-color: var(--primary) var(--bg-secondary);
        }

        /* Text Selection */
        ::selection {
            background: rgba(0, 212, 255, 0.3);
            color: white;
        }

        ::-moz-selection {
            background: rgba(0, 212, 255, 0.3);
            color: white;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background-color: var(--bg-primary);
            color: var(--text-primary);
            line-height: 1.6;
            min-height: 100vh;
            overflow-x: hidden;
            cursor: default;
        }

        /* Background Grid Pattern */
        body::before {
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

        /* Animated Background Orbs */
        .bg-orb {
            position: fixed;
            border-radius: 50%;
            filter: blur(80px);
            pointer-events: none;
            z-index: -1;
            animation: float 20s infinite ease-in-out;
        }

        .bg-orb-1 {
            width: 600px;
            height: 600px;
            background: rgba(0, 212, 255, 0.15);
            top: -200px;
            right: -200px;
        }

        .bg-orb-2 {
            width: 500px;
            height: 500px;
            background: rgba(124, 58, 237, 0.15);
            bottom: -200px;
            left: -200px;
            animation-delay: -10s;
        }

        .bg-orb-3 {
            width: 400px;
            height: 400px;
            background: rgba(236, 72, 153, 0.1);
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            animation-delay: -5s;
        }

        @keyframes float {
            0%, 100% { transform: translate(0, 0) scale(1); }
            25% { transform: translate(30px, -30px) scale(1.05); }
            50% { transform: translate(-20px, 20px) scale(0.95); }
            75% { transform: translate(-30px, -20px) scale(1.02); }
        }

        /* Floating Particles */
        .particles-container {
            position: fixed;
            inset: 0;
            pointer-events: none;
            z-index: -1;
            overflow: hidden;
        }

        .particle {
            position: absolute;
            width: 4px;
            height: 4px;
            background: var(--primary);
            border-radius: 50%;
            opacity: 0;
            animation: particleFloat 8s infinite ease-in-out;
        }

        @keyframes particleFloat {
            0% { opacity: 0; transform: translateY(100vh) scale(0); }
            10% { opacity: 0.8; }
            90% { opacity: 0.8; }
            100% { opacity: 0; transform: translateY(-100vh) scale(1); }
        }

        /* Enhanced Navigation */
        .navbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            padding: 0.8rem 2rem;
            background: linear-gradient(180deg, rgba(10, 10, 15, 0.95) 0%, rgba(10, 10, 15, 0.8) 100%);
            backdrop-filter: blur(20px) saturate(180%);
            border-bottom: 1px solid rgba(0, 212, 255, 0.1);
            transition: all 0.3s ease;
        }

        .navbar::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 1px;
            background: linear-gradient(90deg, transparent, var(--primary), var(--secondary), transparent);
            opacity: 0.5;
        }

        .navbar.scrolled {
            padding: 0.5rem 2rem;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
        }

        .navbar-container {
            max-width: 1400px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            font-weight: 700;
            font-size: 1.4rem;
            color: var(--text-primary);
            transition: transform 0.3s ease;
        }

        .logo:hover {
            transform: scale(1.02);
        }

        .logo-icon {
            width: 44px;
            height: 44px;
            background: var(--gradient-primary);
            border-radius: var(--radius-md);
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: var(--glow-primary);
            position: relative;
            overflow: hidden;
            animation: logoPulse 3s infinite ease-in-out;
        }

        .logo-icon::before {
            content: '';
            position: absolute;
            inset: -50%;
            background: linear-gradient(45deg, transparent 40%, rgba(255,255,255,0.3) 50%, transparent 60%);
            animation: logoShine 3s infinite;
        }

        @keyframes logoPulse {
            0%, 100% { box-shadow: 0 0 20px rgba(0, 212, 255, 0.3); }
            50% { box-shadow: 0 0 40px rgba(0, 212, 255, 0.6), 0 0 60px rgba(124, 58, 237, 0.3); }
        }

        @keyframes logoShine {
            0% { transform: translateX(-100%) rotate(45deg); }
            50%, 100% { transform: translateX(200%) rotate(45deg); }
        }

        .logo-text {
            display: flex;
            flex-direction: column;
            line-height: 1.1;
        }

        .logo-text span {
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            animation: gradientShift 5s infinite ease-in-out;
            background-size: 200% 200%;
        }

        .logo-subtitle {
            font-size: 0.65rem;
            font-weight: 400;
            color: var(--text-muted);
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        @keyframes gradientShift {
            0%, 100% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
        }

        .nav-links {
            display: flex;
            gap: 4px;
            list-style: none;
            background: rgba(255, 255, 255, 0.02);
            padding: 6px;
            border-radius: var(--radius-lg);
            border: 1px solid rgba(255, 255, 255, 0.05);
        }

        .nav-links a {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 10px 16px;
            color: var(--text-secondary);
            text-decoration: none;
            border-radius: var(--radius-md);
            font-weight: 500;
            font-size: 0.85rem;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .nav-links a::before {
            content: '';
            position: absolute;
            inset: 0;
            background: var(--gradient-primary);
            opacity: 0;
            transition: opacity 0.3s ease;
            z-index: -1;
        }

        .nav-links a::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            width: 0;
            height: 2px;
            background: var(--gradient-primary);
            transition: all 0.3s ease;
            transform: translateX(-50%);
        }

        .nav-links a:hover {
            color: var(--text-primary);
            transform: translateY(-2px);
        }

        .nav-links a:hover::after {
            width: 80%;
        }

        .nav-links a.active {
            background: rgba(0, 212, 255, 0.15);
            color: var(--primary);
            box-shadow: 0 0 20px rgba(0, 212, 255, 0.2);
        }

        .nav-links a.active::after {
            width: 60%;
            height: 2px;
            background: var(--primary);
        }

        .nav-links a i {
            transition: transform 0.3s ease;
        }

        .nav-links a:hover i {
            transform: scale(1.2) rotate(5deg);
        }

        /* Mobile Menu Button */
        .mobile-menu-btn {
            display: none;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            width: 44px;
            height: 44px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: var(--radius-md);
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
            z-index: 1001;
        }

        .mobile-menu-btn:hover {
            background: rgba(0, 212, 255, 0.1);
            border-color: rgba(0, 212, 255, 0.3);
        }

        .mobile-menu-btn span {
            display: block;
            width: 22px;
            height: 2px;
            background: var(--text-primary);
            border-radius: 2px;
            transition: all 0.3s ease;
        }

        .mobile-menu-btn span:nth-child(1) {
            margin-bottom: 5px;
        }

        .mobile-menu-btn span:nth-child(3) {
            margin-top: 5px;
        }

        .mobile-menu-btn.active span:nth-child(1) {
            transform: rotate(45deg) translate(5px, 5px);
        }

        .mobile-menu-btn.active span:nth-child(2) {
            opacity: 0;
        }

        .mobile-menu-btn.active span:nth-child(3) {
            transform: rotate(-45deg) translate(5px, -5px);
        }

        /* Mobile Navigation Overlay */
        .mobile-nav-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.6);
            backdrop-filter: blur(4px);
            z-index: 999;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
        }

        .mobile-nav-overlay.active {
            opacity: 1;
            visibility: visible;
        }

        /* Mobile Navigation Drawer */
        .mobile-nav {
            display: none;
            position: fixed;
            top: 0;
            right: -100%;
            width: 280px;
            max-width: 85vw;
            height: 100vh;
            background: linear-gradient(180deg, var(--bg-secondary) 0%, var(--bg-primary) 100%);
            border-left: 1px solid rgba(0, 212, 255, 0.2);
            z-index: 1000;
            transition: right 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            overflow-y: auto;
            box-shadow: -10px 0 40px rgba(0, 0, 0, 0.5);
        }

        .mobile-nav.active {
            right: 0;
        }

        .mobile-nav-header {
            padding: 1.5rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .mobile-nav-header .logo-icon {
            width: 40px;
            height: 40px;
        }

        .mobile-nav-links {
            list-style: none;
            padding: 1rem;
        }

        .mobile-nav-links li {
            margin-bottom: 0.5rem;
        }

        .mobile-nav-links a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 16px;
            color: var(--text-secondary);
            text-decoration: none;
            border-radius: var(--radius-md);
            font-weight: 500;
            font-size: 0.95rem;
            transition: all 0.3s ease;
            border: 1px solid transparent;
        }

        .mobile-nav-links a:hover {
            background: rgba(255, 255, 255, 0.05);
            color: var(--text-primary);
            transform: translateX(5px);
        }

        .mobile-nav-links a.active {
            background: rgba(0, 212, 255, 0.15);
            color: var(--primary);
            border-color: rgba(0, 212, 255, 0.3);
        }

        .mobile-nav-links a i {
            width: 20px;
            height: 20px;
        }

        .mobile-nav-footer {
            padding: 1.5rem;
            border-top: 1px solid rgba(255, 255, 255, 0.05);
            margin-top: auto;
        }

        .mobile-nav-footer p {
            font-size: 0.75rem;
            color: var(--text-muted);
            text-align: center;
            margin: 0;
        }

        /* Responsive Breakpoints */
        @media (max-width: 1024px) {
            .nav-links a {
                padding: 8px 12px;
                font-size: 0.8rem;
            }

            .nav-links a span {
                display: none;
            }

            .container {
                padding: 1.5rem;
            }
        }

        @media (max-width: 768px) {
            .navbar {
                padding: 0.8rem 1rem;
            }

            .nav-links {
                display: none;
            }

            .mobile-menu-btn,
            .mobile-nav-overlay,
            .mobile-nav {
                display: flex;
            }

            .mobile-nav {
                display: block;
            }

            .main-content {
                padding-top: 80px;
            }

            .container {
                padding: 1rem;
            }

            h1 {
                font-size: 2rem;
            }

            h2 {
                font-size: 1.5rem;
            }

            h3 {
                font-size: 1.25rem;
            }

            .logo-text span {
                font-size: 1.1rem;
            }

            .logo-subtitle {
                font-size: 0.55rem;
                letter-spacing: 1px;
            }

            .logo-icon {
                width: 38px;
                height: 38px;
            }

            .card {
                padding: 1.5rem;
            }

            .grid-2,
            .grid-3 {
                grid-template-columns: 1fr;
            }

            .btn {
                padding: 10px 18px;
                font-size: 0.9rem;
            }

            .footer {
                padding: 2rem 1rem;
            }

            .footer-link {
                font-size: 0.85rem;
                padding: 6px 12px !important;
            }
        }

        @media (max-width: 480px) {
            .navbar {
                padding: 0.6rem 0.8rem;
            }

            .logo-text span {
                font-size: 1rem;
            }

            .logo-subtitle {
                display: none;
            }

            .logo-icon {
                width: 34px;
                height: 34px;
            }

            .container {
                padding: 0.75rem;
            }

            h1 {
                font-size: 1.6rem;
            }

            h2 {
                font-size: 1.3rem;
            }

            .card {
                padding: 1rem;
            }

            .btn {
                padding: 8px 14px;
                font-size: 0.85rem;
                width: 100%;
                justify-content: center;
            }

            .mobile-nav {
                width: 100%;
                max-width: 100%;
            }

            .badge {
                font-size: 0.65rem;
                padding: 3px 8px;
            }
        }

        /* Main Content */
        .main-content {
            padding-top: 100px;
            min-height: 100vh;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem;
        }

        /* Typography */
        h1, h2, h3, h4, h5, h6 {
            font-weight: 700;
            line-height: 1.3;
            margin-bottom: 1rem;
        }

        h1 {
            font-size: 3rem;
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        h2 {
            font-size: 2rem;
            color: var(--text-primary);
        }

        h3 {
            font-size: 1.5rem;
            color: var(--text-primary);
        }

        p {
            color: var(--text-secondary);
            margin-bottom: 1rem;
        }

        /* Cards */
        .card {
            background: linear-gradient(135deg, rgba(26, 26, 46, 0.9) 0%, rgba(18, 18, 26, 0.95) 100%);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: var(--radius-lg);
            padding: 2rem;
            backdrop-filter: blur(20px);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.05), transparent);
            transition: left 0.5s ease;
        }

        .card:hover::before {
            left: 100%;
        }

        .card:hover {
            border-color: rgba(0, 212, 255, 0.3);
            box-shadow: 0 0 40px rgba(0, 212, 255, 0.15), 0 20px 40px rgba(0, 0, 0, 0.3);
            transform: translateY(-6px);
        }

        .card-header {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 1.5rem;
        }

        .card-icon {
            width: 52px;
            height: 52px;
            background: var(--gradient-primary);
            border-radius: var(--radius-md);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            position: relative;
            overflow: hidden;
            box-shadow: 0 0 20px rgba(0, 212, 255, 0.3);
        }

        .card-icon::after {
            content: '';
            position: absolute;
            inset: -50%;
            background: linear-gradient(45deg, transparent 40%, rgba(255,255,255,0.2) 50%, transparent 60%);
            animation: iconShine 3s infinite;
        }

        @keyframes iconShine {
            0% { transform: translateX(-100%) rotate(45deg); }
            50%, 100% { transform: translateX(200%) rotate(45deg); }
        }

        /* Buttons */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 12px 26px;
            font-family: inherit;
            font-size: 0.95rem;
            font-weight: 600;
            border: none;
            border-radius: var(--radius-md);
            cursor: pointer;
            text-decoration: none;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .btn::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            transform: translate(-50%, -50%);
            transition: width 0.6s ease, height 0.6s ease;
        }

        .btn:active::before {
            width: 300px;
            height: 300px;
        }

        .btn i {
            transition: transform 0.3s ease;
        }

        .btn:hover i {
            transform: scale(1.1);
        }

        .btn-primary {
            background: var(--gradient-primary);
            color: white;
            box-shadow: 0 4px 20px rgba(0, 212, 255, 0.3);
        }

        .btn-primary:hover {
            transform: translateY(-3px) scale(1.02);
            box-shadow: 0 8px 40px rgba(0, 212, 255, 0.5);
        }

        .btn-secondary {
            background: rgba(255, 255, 255, 0.03);
            color: var(--text-primary);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .btn-secondary:hover {
            background: rgba(255, 255, 255, 0.08);
            border-color: var(--primary);
            transform: translateY(-2px);
            box-shadow: 0 4px 20px rgba(0, 212, 255, 0.15);
        }

        .btn-success {
            background: var(--gradient-success);
            color: white;
            box-shadow: 0 4px 20px rgba(16, 185, 129, 0.3);
        }

        .btn-success:hover {
            transform: translateY(-3px) scale(1.02);
            box-shadow: 0 8px 40px rgba(16, 185, 129, 0.5);
        }

        .btn-danger {
            background: rgba(239, 68, 68, 0.1);
            color: var(--danger);
            border: 1px solid rgba(239, 68, 68, 0.3);
        }

        .btn-danger:hover {
            background: var(--danger);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 20px rgba(239, 68, 68, 0.4);
        }

        /* Forms */
        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-label {
            display: block;
            font-weight: 500;
            color: var(--text-primary);
            margin-bottom: 0.5rem;
        }

        .form-input {
            width: 100%;
            padding: 14px 18px;
            font-family: inherit;
            font-size: 1rem;
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: var(--radius-md);
            color: var(--text-primary);
            transition: all 0.3s ease;
        }

        .form-input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(0, 212, 255, 0.1);
        }

        .form-input::placeholder {
            color: var(--text-muted);
        }

        textarea.form-input {
            resize: vertical;
            min-height: 100px;
        }

        /* Code Blocks */
        .code-block {
            background: var(--bg-secondary);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: var(--radius-md);
            padding: 1.5rem;
            overflow-x: auto;
            font-family: 'JetBrains Mono', monospace;
            font-size: 0.9rem;
            line-height: 1.8;
        }

        .code-block code {
            color: var(--primary);
        }

        .cipher-text {
            font-family: 'JetBrains Mono', monospace;
            font-size: 0.85rem;
            color: var(--success);
            word-break: break-all;
            background: rgba(16, 185, 129, 0.1);
            padding: 12px 16px;
            border-radius: var(--radius-md);
            border: 1px solid rgba(16, 185, 129, 0.2);
        }

        .plain-text {
            font-family: 'JetBrains Mono', monospace;
            font-size: 0.9rem;
            color: var(--primary);
            background: rgba(0, 212, 255, 0.1);
            padding: 12px 16px;
            border-radius: var(--radius-md);
            border: 1px solid rgba(0, 212, 255, 0.2);
        }

        /* Grids */
        .grid {
            display: grid;
            gap: 2rem;
        }

        .grid-2 {
            grid-template-columns: repeat(2, 1fr);
        }

        .grid-3 {
            grid-template-columns: repeat(3, 1fr);
        }

        @media (max-width: 768px) {
            .grid-2, .grid-3 {
                grid-template-columns: 1fr;
            }
        }

        /* Alerts */
        .alert {
            padding: 1rem 1.5rem;
            border-radius: var(--radius-md);
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .alert-success {
            background: rgba(16, 185, 129, 0.1);
            border: 1px solid rgba(16, 185, 129, 0.3);
            color: var(--success);
        }

        .alert-danger {
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid rgba(239, 68, 68, 0.3);
            color: var(--danger);
        }

        /* Badges */
        .badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 12px;
            font-size: 0.75rem;
            font-weight: 600;
            border-radius: 999px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .badge-primary {
            background: rgba(0, 212, 255, 0.1);
            color: var(--primary);
            border: 1px solid rgba(0, 212, 255, 0.3);
        }

        .badge-success {
            background: rgba(16, 185, 129, 0.1);
            color: var(--success);
            border: 1px solid rgba(16, 185, 129, 0.3);
        }

        .badge-secondary {
            background: rgba(124, 58, 237, 0.1);
            color: var(--secondary);
            border: 1px solid rgba(124, 58, 237, 0.3);
        }

        /* Tables */
        .table-container {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }

        th {
            background: rgba(255, 255, 255, 0.02);
            font-weight: 600;
            color: var(--text-primary);
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.5px;
        }

        td {
            color: var(--text-secondary);
        }

        tr:hover td {
            background: rgba(255, 255, 255, 0.02);
        }

        /* Steps */
        .step-list {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }

        .step-item {
            display: flex;
            gap: 1.5rem;
            padding: 1.5rem;
            background: var(--bg-card);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: var(--radius-lg);
            transition: all 0.3s ease;
        }

        .step-item:hover {
            border-color: rgba(0, 212, 255, 0.2);
        }

        .step-number {
            width: 48px;
            height: 48px;
            min-width: 48px;
            background: var(--gradient-primary);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 1.25rem;
            color: white;
        }

        .step-content h4 {
            margin-bottom: 0.5rem;
            color: var(--text-primary);
        }

        .step-content p {
            margin-bottom: 0.5rem;
            font-size: 0.95rem;
        }

        /* Animations */
        .fade-in {
            animation: fadeIn 0.6s cubic-bezier(0.4, 0, 0.2, 1) forwards;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .slide-in {
            animation: slideIn 0.6s cubic-bezier(0.4, 0, 0.2, 1) forwards;
        }

        @keyframes slideIn {
            from { opacity: 0; transform: translateX(-30px); }
            to { opacity: 1; transform: translateX(0); }
        }

        .slide-in-right {
            animation: slideInRight 0.6s cubic-bezier(0.4, 0, 0.2, 1) forwards;
        }

        @keyframes slideInRight {
            from { opacity: 0; transform: translateX(30px); }
            to { opacity: 1; transform: translateX(0); }
        }

        .scale-in {
            animation: scaleIn 0.5s cubic-bezier(0.4, 0, 0.2, 1) forwards;
        }

        @keyframes scaleIn {
            from { opacity: 0; transform: scale(0.9); }
            to { opacity: 1; transform: scale(1); }
        }

        /* Scroll Reveal - initially hidden */
        .reveal {
            opacity: 0;
            transform: translateY(40px);
            transition: all 0.8s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .reveal.revealed {
            opacity: 1;
            transform: translateY(0);
        }

        .reveal-left {
            opacity: 0;
            transform: translateX(-40px);
            transition: all 0.8s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .reveal-left.revealed {
            opacity: 1;
            transform: translateX(0);
        }

        .reveal-right {
            opacity: 0;
            transform: translateX(40px);
            transition: all 0.8s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .reveal-right.revealed {
            opacity: 1;
            transform: translateX(0);
        }

        /* Stagger Animation Delays */
        .stagger-1 { transition-delay: 0.1s; }
        .stagger-2 { transition-delay: 0.2s; }
        .stagger-3 { transition-delay: 0.3s; }
        .stagger-4 { transition-delay: 0.4s; }
        .stagger-5 { transition-delay: 0.5s; }

        /* Pulse Animation */
        .pulse {
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }

        /* Glow Pulse */
        .glow-pulse {
            animation: glowPulse 2s infinite;
        }

        @keyframes glowPulse {
            0%, 100% { box-shadow: 0 0 20px rgba(0, 212, 255, 0.3); }
            50% { box-shadow: 0 0 40px rgba(0, 212, 255, 0.6), 0 0 60px rgba(124, 58, 237, 0.3); }
        }

        /* Shimmer Loading Effect */
        .shimmer {
            background: linear-gradient(90deg, 
                rgba(255,255,255,0) 0%, 
                rgba(255,255,255,0.05) 50%, 
                rgba(255,255,255,0) 100%);
            background-size: 200% 100%;
            animation: shimmer 1.5s infinite;
        }

        @keyframes shimmer {
            0% { background-position: -200% 0; }
            100% { background-position: 200% 0; }
        }

        /* Tooltip */
        [data-tooltip] {
            position: relative;
            cursor: pointer;
        }

        [data-tooltip]::after {
            content: attr(data-tooltip);
            position: absolute;
            bottom: 100%;
            left: 50%;
            transform: translateX(-50%) translateY(-5px);
            background: rgba(0, 0, 0, 0.9);
            color: white;
            padding: 8px 12px;
            border-radius: var(--radius-sm);
            font-size: 0.75rem;
            white-space: nowrap;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
            pointer-events: none;
            z-index: 1000;
            border: 1px solid rgba(0, 212, 255, 0.3);
        }

        [data-tooltip]:hover::after {
            opacity: 1;
            visibility: visible;
            transform: translateX(-50%) translateY(-10px);
        }

        /* Floating Animation */
        .float {
            animation: floatUpDown 3s ease-in-out infinite;
        }

        @keyframes floatUpDown {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        /* Rotate Animation */
        .rotate {
            animation: rotate360 10s linear infinite;
        }

        @keyframes rotate360 {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        /* Bounce Animation */
        .bounce {
            animation: bounce 1s ease infinite;
        }

        @keyframes bounce {
            0%, 20%, 50%, 80%, 100% { transform: translateY(0); }
            40% { transform: translateY(-15px); }
            60% { transform: translateY(-7px); }
        }

        /* Typing Animation */
        .typing {
            overflow: hidden;
            border-right: 2px solid var(--primary);
            white-space: nowrap;
            animation: typing 3s steps(40, end), blink 0.75s step-end infinite;
        }

        @keyframes typing {
            from { width: 0; }
            to { width: 100%; }
        }

        @keyframes blink {
            from, to { border-color: transparent; }
            50% { border-color: var(--primary); }
        }

        /* Link Hover Effect */
        a:not(.btn):not(.nav-links a):not(.logo):not(.footer-link) {
            position: relative;
            color: var(--primary);
            text-decoration: none;
            transition: color 0.3s ease;
        }

        a:not(.btn):not(.nav-links a):not(.logo):not(.footer-link)::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--gradient-primary);
            transition: width 0.3s ease;
        }

        a:not(.btn):not(.nav-links a):not(.logo):not(.footer-link):hover::after {
            width: 100%;
        }

        /* Code/Monospace styling */
        code {
            background: rgba(0, 212, 255, 0.1);
            color: var(--primary);
            padding: 2px 8px;
            border-radius: 4px;
            font-family: 'JetBrains Mono', monospace;
            font-size: 0.9em;
            border: 1px solid rgba(0, 212, 255, 0.2);
        }

        pre {
            background: rgba(0, 0, 0, 0.3);
            padding: 1.5rem;
            border-radius: var(--radius-md);
            overflow-x: auto;
            border: 1px solid rgba(255, 255, 255, 0.05);
        }

        pre code {
            background: none;
            border: none;
            padding: 0;
        }

        /* Focus States */
        *:focus-visible {
            outline: 2px solid var(--primary);
            outline-offset: 2px;
        }

        /* Image Loading */
        img {
            max-width: 100%;
            height: auto;
            transition: opacity 0.3s ease;
        }

        img[loading] {
            opacity: 0.5;
        }

        /* Footer */
        .footer {
            padding: 3rem 2rem;
            text-align: center;
            color: var(--text-muted);
            font-size: 0.9rem;
            border-top: 1px solid rgba(255, 255, 255, 0.05);
            margin-top: 4rem;
            background: linear-gradient(180deg, transparent, rgba(0, 212, 255, 0.02));
            position: relative;
        }

        .footer::before {
            content: '';
            position: absolute;
            top: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 200px;
            height: 1px;
            background: linear-gradient(90deg, transparent, var(--primary), transparent);
        }

        /* Utility Classes */
        .text-center { text-align: center; }
        .text-primary { color: var(--primary) !important; }
        .text-success { color: var(--success) !important; }
        .text-muted { color: var(--text-muted) !important; }
        .mb-0 { margin-bottom: 0 !important; }
        .mb-2 { margin-bottom: 0.5rem !important; }
        .mb-4 { margin-bottom: 1rem !important; }
        .mt-2 { margin-top: 0.5rem !important; }
        .mt-4 { margin-top: 1rem !important; }
        .flex { display: flex; }
        .flex-wrap { flex-wrap: wrap; }
        .gap-2 { gap: 0.5rem; }
        .gap-4 { gap: 1rem; }
        .items-center { align-items: center; }
        .justify-between { justify-content: space-between; }
    </style>
    @yield('styles')
</head>
<body>
    <!-- Background Orbs -->
    <div class="bg-orb bg-orb-1"></div>
    <div class="bg-orb bg-orb-2"></div>
    <div class="bg-orb bg-orb-3"></div>

    <!-- Floating Particles -->
    <div class="particles-container" id="particles"></div>

    <!-- Navigation -->
    <nav class="navbar" id="navbar">
        <div class="navbar-container">
            <a href="{{ route('aes256.index') }}" class="logo">
                <div class="logo-icon">
                    <i data-lucide="shield-check" style="width: 26px; height: 26px; position: relative; z-index: 1;"></i>
                </div>
                <div class="logo-text">
                    <span>AES-256</span>
                    <span class="logo-subtitle">Learning Platform</span>
                </div>
            </a>
            
            <ul class="nav-links">
                <li>
                    <a href="{{ route('aes256.index') }}" class="{{ request()->routeIs('aes256.index') ? 'active' : '' }}">
                        <i data-lucide="home" style="width: 16px; height: 16px;"></i>
                        Beranda
                    </a>
                </li>
                <li>
                    <a href="{{ route('aes256.theory') }}" class="{{ request()->routeIs('aes256.theory') ? 'active' : '' }}">
                        <i data-lucide="book-open" style="width: 16px; height: 16px;"></i>
                        Teori
                    </a>
                </li>
                <li>
                    <a href="{{ route('aes256.manual') }}" class="{{ request()->routeIs('aes256.manual') ? 'active' : '' }}">
                        <i data-lucide="cpu" style="width: 16px; height: 16px;"></i>
                        Manual
                    </a>
                </li>
                <li>
                    <a href="{{ route('aes256.flowchart') }}" class="{{ request()->routeIs('aes256.flowchart') ? 'active' : '' }}">
                        <i data-lucide="git-branch" style="width: 16px; height: 16px;"></i>
                        Flowchart
                    </a>
                </li>
                <li>
                    <a href="{{ route('aes256.3d') }}" class="{{ request()->routeIs('aes256.3d') ? 'active' : '' }}">
                        <i data-lucide="box" style="width: 16px; height: 16px;"></i>
                        3D
                    </a>
                </li>
                <li>
                    <a href="{{ route('aes256.demo') }}" class="{{ request()->routeIs('aes256.demo') ? 'active' : '' }}">
                        <i data-lucide="flask-conical" style="width: 16px; height: 16px;"></i>
                        Demo
                    </a>
                </li>
                <li>
                    <a href="{{ route('aes256.documentation') }}" class="{{ request()->routeIs('aes256.documentation') ? 'active' : '' }}">
                        <i data-lucide="file-text" style="width: 16px; height: 16px;"></i>
                        Docs
                    </a>
                </li>
            </ul>

            <!-- Mobile Menu Button -->
            <button class="mobile-menu-btn" id="mobileMenuBtn" aria-label="Toggle menu">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </div>
    </nav>

    <!-- Mobile Navigation Overlay -->
    <div class="mobile-nav-overlay" id="mobileNavOverlay"></div>

    <!-- Mobile Navigation Drawer -->
    <nav class="mobile-nav" id="mobileNav">
        <div class="mobile-nav-header">
            <div class="logo-icon">
                <i data-lucide="shield-check" style="width: 22px; height: 22px; position: relative; z-index: 1;"></i>
            </div>
            <div class="logo-text">
                <span style="font-size: 1.1rem;">AES-256</span>
                <span class="logo-subtitle">Learning Platform</span>
            </div>
        </div>
        <ul class="mobile-nav-links">
            <li>
                <a href="{{ route('aes256.index') }}" class="{{ request()->routeIs('aes256.index') ? 'active' : '' }}">
                    <i data-lucide="home"></i>
                    Beranda
                </a>
            </li>
            <li>
                <a href="{{ route('aes256.theory') }}" class="{{ request()->routeIs('aes256.theory') ? 'active' : '' }}">
                    <i data-lucide="book-open"></i>
                    Teori
                </a>
            </li>
            <li>
                <a href="{{ route('aes256.manual') }}" class="{{ request()->routeIs('aes256.manual') ? 'active' : '' }}">
                    <i data-lucide="cpu"></i>
                    Manual
                </a>
            </li>
            <li>
                <a href="{{ route('aes256.flowchart') }}" class="{{ request()->routeIs('aes256.flowchart') ? 'active' : '' }}">
                    <i data-lucide="git-branch"></i>
                    Flowchart
                </a>
            </li>
            <li>
                <a href="{{ route('aes256.3d') }}" class="{{ request()->routeIs('aes256.3d') ? 'active' : '' }}">
                    <i data-lucide="box"></i>
                    Visualisasi 3D
                </a>
            </li>
            <li>
                <a href="{{ route('aes256.demo') }}" class="{{ request()->routeIs('aes256.demo') ? 'active' : '' }}">
                    <i data-lucide="flask-conical"></i>
                    Demo Enkripsi
                </a>
            </li>
            <li>
                <a href="{{ route('aes256.documentation') }}" class="{{ request()->routeIs('aes256.documentation') ? 'active' : '' }}">
                    <i data-lucide="file-text"></i>
                    Dokumentasi
                </a>
            </li>
        </ul>
        <div class="mobile-nav-footer">
            <p>© {{ date('Y') }} AES-256 Learning Platform</p>
            <p style="margin-top: 0.5rem;">By ✨ Zap Homies</p>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="main-content">
        <div class="container">
            @if(session('success'))
                <div class="alert alert-success fade-in">
                    <i data-lucide="check-circle" style="width: 20px; height: 20px;"></i>
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger fade-in">
                    <i data-lucide="alert-circle" style="width: 20px; height: 20px;"></i>
                    {{ session('error') }}
                </div>
            @endif

            @yield('content')
        </div>
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div style="margin-bottom: 1.5rem;">
            <p style="font-size: 1.3rem; font-weight: 700; color: var(--text-primary); margin-bottom: 0.5rem;">
                <span style="background: var(--gradient-primary); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">✨ Zap Homies</span>
            </p>
            <p style="color: var(--text-secondary); margin-bottom: 1rem; font-size: 0.9rem;">Creator & Developer</p>
            <div style="display: flex; justify-content: center; gap: 1.5rem; flex-wrap: wrap;">
                <a href="mailto:wafdazafa7@gmail.com" class="footer-link" style="display: flex; align-items: center; gap: 8px; color: var(--text-secondary); text-decoration: none; transition: all 0.3s ease; padding: 8px 16px; background: rgba(255,255,255,0.02); border-radius: var(--radius-md); border: 1px solid rgba(255,255,255,0.05);">
                    <i data-lucide="mail" style="width: 18px; height: 18px;"></i>
                    wafdazafa7@gmail.com
                </a>
                <a href="https://instagram.com/zzz_a_p" target="_blank" class="footer-link" style="display: flex; align-items: center; gap: 8px; color: var(--text-secondary); text-decoration: none; transition: all 0.3s ease; padding: 8px 16px; background: rgba(255,255,255,0.02); border-radius: var(--radius-md); border: 1px solid rgba(255,255,255,0.05);">
                    <i data-lucide="instagram" style="width: 18px; height: 18px;"></i>
                    @zzz_a_p
                </a>
            </div>
        </div>
        <div style="border-top: 1px solid rgba(255, 255, 255, 0.05); padding-top: 1.5rem;">
            <p>© {{ date('Y') }} AES-256 Learning Platform | Dibuat untuk pembelajaran algoritma kriptografi</p>
            <p class="mt-2">
                <span class="badge badge-primary">Laravel {{ app()->version() }}</span>
                <span class="badge badge-success">AES-256-CBC</span>
                <span class="badge badge-secondary">OpenSSL</span>
            </p>
        </div>
    </footer>

    <script>
        // Initialize Lucide icons
        lucide.createIcons();

        // Navbar scroll effect with progress indicator
        const navbar = document.getElementById('navbar');
        let lastScroll = 0;
        
        window.addEventListener('scroll', () => {
            const currentScroll = window.scrollY;
            
            if (currentScroll > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
            
            lastScroll = currentScroll;
        });

        // Mobile Menu Toggle
        const mobileMenuBtn = document.getElementById('mobileMenuBtn');
        const mobileNav = document.getElementById('mobileNav');
        const mobileNavOverlay = document.getElementById('mobileNavOverlay');

        function toggleMobileMenu() {
            mobileMenuBtn.classList.toggle('active');
            mobileNav.classList.toggle('active');
            mobileNavOverlay.classList.toggle('active');
            
            // Prevent body scroll when menu is open
            if (mobileNav.classList.contains('active')) {
                document.body.style.overflow = 'hidden';
            } else {
                document.body.style.overflow = '';
            }
        }

        if (mobileMenuBtn) {
            mobileMenuBtn.addEventListener('click', toggleMobileMenu);
        }

        if (mobileNavOverlay) {
            mobileNavOverlay.addEventListener('click', toggleMobileMenu);
        }

        // Close mobile menu on link click
        document.querySelectorAll('.mobile-nav-links a').forEach(link => {
            link.addEventListener('click', () => {
                if (mobileNav.classList.contains('active')) {
                    toggleMobileMenu();
                }
            });
        });

        // Close mobile menu on escape key
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && mobileNav && mobileNav.classList.contains('active')) {
                toggleMobileMenu();
            }
        });

        // Generate floating particles
        function createParticles() {
            const container = document.getElementById('particles');
            if (!container) return;
            
            const colors = ['#00d4ff', '#7c3aed', '#10b981', '#f59e0b', '#ec4899'];
            
            for (let i = 0; i < 40; i++) {
                const particle = document.createElement('div');
                particle.className = 'particle';
                particle.style.left = Math.random() * 100 + '%';
                particle.style.background = colors[Math.floor(Math.random() * colors.length)];
                particle.style.animationDelay = Math.random() * 10 + 's';
                particle.style.animationDuration = (6 + Math.random() * 6) + 's';
                particle.style.width = (2 + Math.random() * 4) + 'px';
                particle.style.height = particle.style.width;
                particle.style.boxShadow = `0 0 ${Math.random() * 10 + 5}px currentColor`;
                container.appendChild(particle);
            }
        }
        
        createParticles();

        // Scroll Reveal Animation
        function initScrollReveal() {
            const reveals = document.querySelectorAll('.reveal, .reveal-left, .reveal-right, .card, .step-item');
            
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('revealed');
                    }
                });
            }, {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            });
            
            reveals.forEach(el => observer.observe(el));
        }
        
        // Apply reveal class to cards automatically
        document.querySelectorAll('.card').forEach((card, index) => {
            card.classList.add('reveal');
            card.style.transitionDelay = (index * 0.1) + 's';
        });
        
        initScrollReveal();

        // 3D Tilt Effect on Cards (Subtle & Comfortable)
        function initTiltEffect() {
            const cards = document.querySelectorAll('.card');
            
            cards.forEach(card => {
                // Skip very large cards or cards with specific class
                if (card.classList.contains('no-tilt')) return;
                
                // Add smooth transition for tilt
                card.style.transition = 'transform 0.15s ease-out';
                
                card.addEventListener('mousemove', (e) => {
                    const rect = card.getBoundingClientRect();
                    const cardArea = rect.width * rect.height;
                    
                    // Adaptive tilt intensity based on card size
                    // Larger cards = less tilt, smaller cards = more tilt
                    let tiltIntensity = Math.max(40, Math.min(80, 200000 / cardArea));
                    
                    // For very large cards (area > 150000px²), use minimal tilt
                    if (cardArea > 150000) {
                        tiltIntensity = 100;
                    }
                    
                    const x = e.clientX - rect.left;
                    const y = e.clientY - rect.top;
                    const centerX = rect.width / 2;
                    const centerY = rect.height / 2;
                    
                    // Calculate rotation with intensity limiter
                    let rotateX = (y - centerY) / tiltIntensity;
                    let rotateY = (centerX - x) / tiltIntensity;
                    
                    // Limit maximum rotation to 5 degrees
                    const maxRotation = 5;
                    rotateX = Math.max(-maxRotation, Math.min(maxRotation, rotateX));
                    rotateY = Math.max(-maxRotation, Math.min(maxRotation, rotateY));
                    
                    // Subtle lift based on card size
                    const lift = cardArea > 100000 ? 3 : 5;
                    
                    card.style.transform = `perspective(1000px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) translateY(-${lift}px)`;
                });
                
                card.addEventListener('mouseleave', () => {
                    card.style.transform = 'perspective(1000px) rotateX(0) rotateY(0) translateY(0)';
                });
            });
        }
        
        initTiltEffect();

        // Cursor Trail Effect
        function initCursorTrail() {
            const trail = [];
            const trailLength = 8;
            
            for (let i = 0; i < trailLength; i++) {
                const dot = document.createElement('div');
                dot.style.cssText = `
                    position: fixed;
                    width: ${12 - i}px;
                    height: ${12 - i}px;
                    background: rgba(0, 212, 255, ${0.6 - i * 0.07});
                    border-radius: 50%;
                    pointer-events: none;
                    z-index: 9999;
                    transition: transform 0.1s ease;
                    mix-blend-mode: screen;
                `;
                document.body.appendChild(dot);
                trail.push({ element: dot, x: 0, y: 0 });
            }
            
            let mouseX = 0, mouseY = 0;
            
            document.addEventListener('mousemove', (e) => {
                mouseX = e.clientX;
                mouseY = e.clientY;
            });
            
            function animateTrail() {
                let x = mouseX;
                let y = mouseY;
                
                trail.forEach((dot, index) => {
                    dot.x += (x - dot.x) * (0.35 - index * 0.02);
                    dot.y += (y - dot.y) * (0.35 - index * 0.02);
                    dot.element.style.left = dot.x - dot.element.offsetWidth / 2 + 'px';
                    dot.element.style.top = dot.y - dot.element.offsetHeight / 2 + 'px';
                    x = dot.x;
                    y = dot.y;
                });
                
                requestAnimationFrame(animateTrail);
            }
            
            animateTrail();
        }
        
        // Only enable cursor trail on desktop
        if (window.innerWidth > 768) {
            initCursorTrail();
        }

        // Footer link hover effects
        document.querySelectorAll('.footer-link').forEach(link => {
            link.addEventListener('mouseenter', function() {
                this.style.background = 'rgba(0, 212, 255, 0.1)';
                this.style.borderColor = 'rgba(0, 212, 255, 0.3)';
                this.style.color = 'var(--primary)';
                this.style.transform = 'translateY(-3px) scale(1.02)';
            });
            link.addEventListener('mouseleave', function() {
                this.style.background = 'rgba(255,255,255,0.02)';
                this.style.borderColor = 'rgba(255,255,255,0.05)';
                this.style.color = 'var(--text-secondary)';
                this.style.transform = 'translateY(0) scale(1)';
            });
        });

        // Button Ripple Effect
        document.querySelectorAll('.btn').forEach(button => {
            button.addEventListener('click', function(e) {
                const rect = this.getBoundingClientRect();
                const ripple = document.createElement('span');
                const size = Math.max(rect.width, rect.height);
                
                ripple.style.cssText = `
                    position: absolute;
                    width: ${size}px;
                    height: ${size}px;
                    background: rgba(255, 255, 255, 0.3);
                    border-radius: 50%;
                    transform: scale(0);
                    animation: rippleEffect 0.6s ease-out;
                    left: ${e.clientX - rect.left - size / 2}px;
                    top: ${e.clientY - rect.top - size / 2}px;
                    pointer-events: none;
                `;
                
                this.style.position = 'relative';
                this.style.overflow = 'hidden';
                this.appendChild(ripple);
                
                setTimeout(() => ripple.remove(), 600);
            });
        });

        // Add ripple keyframes
        const style = document.createElement('style');
        style.textContent = `
            @keyframes rippleEffect {
                to { transform: scale(2); opacity: 0; }
            }
        `;
        document.head.appendChild(style);

        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Page load animation
        document.addEventListener('DOMContentLoaded', () => {
            document.body.style.opacity = '0';
            document.body.style.transition = 'opacity 0.5s ease';
            
            requestAnimationFrame(() => {
                document.body.style.opacity = '1';
            });
        });
    </script>
    @yield('scripts')
</body>
</html>
