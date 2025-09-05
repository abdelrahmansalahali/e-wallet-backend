<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tqnia Wallet Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Space+Grotesk:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #4f46e5;
            --primary-dark: #3730a3;
            --primary-light: #818cf8;
            --secondary: #0ea5e9;
            --secondary-dark: #0369a1;
            --accent: #f97316;
            --accent-light: #fb923c;
            --success: #22c55e;
            --warning: #eab308;
            --danger: #ef4444;
            --light: #ffffff;
            --light-gray: #f8fafc;
            --dark: #0f172a;
            --dark-light: #1e293b;
            --glass-bg: rgba(255, 255, 255, 0.08);
            --glass-border: rgba(255, 255, 255, 0.15);
            --glass-hover: rgba(255, 255, 255, 0.12);
            --neon-blue: #38bdf8;
            --neon-pink: #ec4899;
            --neon-green: #34d399;
            --neon-purple: #a78bfa;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            color: var(--light);
            overflow: hidden;
            position: relative;
            background: radial-gradient(ellipse at top, #1e1b4b, #0f172a),
                        linear-gradient(135deg, 
                            #0f172a 0%,
                            #1e1b4b 20%,
                            #312e81 40%,
                            #1e1b4b 60%,
                            #0f172a 80%,
                            #000000 100%
                        );
            background-size: 400% 400%;
            animation: cosmicFlow 25s ease infinite;
        }
        
        @keyframes cosmicFlow {
            0%, 100% { 
                background-position: 0% 50%;
                filter: hue-rotate(0deg);
            }
            25% { 
                background-position: 50% 0%;
                filter: hue-rotate(90deg);
            }
            50% { 
                background-position: 100% 50%;
                filter: hue-rotate(180deg);
            }
            75% { 
                background-position: 50% 100%;
                filter: hue-rotate(270deg);
            }
        }
        
        /* Cosmic background elements */
        .cosmic-bg {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            overflow: hidden;
            z-index: 1;
        }
        
        .stars {
            position: absolute;
            width: 100%;
            height: 100%;
            background: 
                radial-gradient(2px 2px at 20px 30px, #eee, transparent),
                radial-gradient(2px 2px at 40px 70px, rgba(255,255,255,0.8), transparent),
                radial-gradient(1px 1px at 90px 40px, #fff, transparent),
                radial-gradient(1px 1px at 130px 80px, rgba(255,255,255,0.6), transparent),
                radial-gradient(2px 2px at 160px 30px, #ddd, transparent);
            background-repeat: repeat;
            background-size: 200px 100px;
            animation: twinkle 20s linear infinite;
        }
        
        @keyframes twinkle {
            0%, 100% { opacity: 0.3; }
            50% { opacity: 1; }
        }
        
        /* Enhanced floating particles with neon effects */
        .neon-particles {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            overflow: hidden;
            z-index: 2;
        }
        
        .neon-particle {
            position: absolute;
            border-radius: 50%;
            filter: blur(1px);
            animation: neonFloat 20s linear infinite;
        }
        
        .neon-particle:nth-child(1) {
            width: 4px;
            height: 4px;
            left: 10%;
            background: var(--neon-blue);
            box-shadow: 0 0 20px var(--neon-blue), 0 0 40px var(--neon-blue);
            animation-delay: -2s;
        }
        
        .neon-particle:nth-child(2) {
            width: 6px;
            height: 6px;
            left: 25%;
            background: var(--neon-purple);
            box-shadow: 0 0 20px var(--neon-purple), 0 0 40px var(--neon-purple);
            animation-delay: -5s;
        }
        
        .neon-particle:nth-child(3) {
            width: 3px;
            height: 3px;
            left: 40%;
            background: var(--neon-green);
            box-shadow: 0 0 20px var(--neon-green), 0 0 40px var(--neon-green);
            animation-delay: -8s;
        }
        
        .neon-particle:nth-child(4) {
            width: 5px;
            height: 5px;
            left: 60%;
            background: var(--neon-pink);
            box-shadow: 0 0 20px var(--neon-pink), 0 0 40px var(--neon-pink);
            animation-delay: -12s;
        }
        
        .neon-particle:nth-child(5) {
            width: 4px;
            height: 4px;
            left: 75%;
            background: var(--accent);
            box-shadow: 0 0 20px var(--accent), 0 0 40px var(--accent);
            animation-delay: -15s;
        }
        
        .neon-particle:nth-child(6) {
            width: 7px;
            height: 7px;
            left: 90%;
            background: var(--neon-blue);
            box-shadow: 0 0 25px var(--neon-blue), 0 0 50px var(--neon-blue);
            animation-delay: -18s;
        }
        
        @keyframes neonFloat {
            0% {
                transform: translateY(100vh) rotate(0deg) scale(0);
                opacity: 0;
            }
            10% {
                opacity: 1;
                transform: translateY(90vh) rotate(36deg) scale(1);
            }
            90% {
                opacity: 1;
                transform: translateY(-10vh) rotate(324deg) scale(1);
            }
            100% {
                transform: translateY(-20vh) rotate(360deg) scale(0);
                opacity: 0;
            }
        }
        
        .container {
            position: relative;
            z-index: 10;
            width: 100%;
            max-width: 1000px;
            padding: 2.5rem;
            text-align: center;
        }
        
        .logo-container {
            margin-bottom: 3rem;
            position: relative;
        }
        
        .logo-wrapper {
            position: relative;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: var(--glass-bg);
            backdrop-filter: blur(30px);
            -webkit-backdrop-filter: blur(30px);
            border-radius: 35px;
            padding: 2rem 3.5rem;
            border: 2px solid var(--glass-border);
            box-shadow: 
                0 25px 50px rgba(0, 0, 0, 0.3),
                inset 0 1px 0 rgba(255, 255, 255, 0.1),
                0 0 60px rgba(79, 70, 229, 0.2);
            transition: all 0.6s cubic-bezier(0.23, 1, 0.32, 1);
            overflow: hidden;
        }
        
        .logo-wrapper::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: conic-gradient(
                transparent, 
                rgba(79, 70, 229, 0.3), 
                transparent,
                rgba(167, 139, 250, 0.3),
                transparent
            );
            animation: logoRotate 8s linear infinite;
            z-index: -1;
        }
        
        .logo-wrapper::after {
            content: '';
            position: absolute;
            inset: 2px;
            background: linear-gradient(135deg, 
                rgba(15, 23, 42, 0.8), 
                rgba(30, 27, 75, 0.9)
            );
            border-radius: 33px;
            z-index: -1;
        }
        
        @keyframes logoRotate {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        .logo-wrapper:hover {
            transform: translateY(-15px) scale(1.08);
            box-shadow: 
                0 40px 80px rgba(0, 0, 0, 0.4),
                inset 0 1px 0 rgba(255, 255, 255, 0.2),
                0 0 100px rgba(79, 70, 229, 0.4);
        }
        
        .logo-icon {
            font-size: 4rem;
            margin-right: 1.5rem;
            background: linear-gradient(135deg, 
                var(--accent), 
                var(--accent-light), 
                #fdba74,
                #fb923c
            );
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            filter: drop-shadow(0 10px 20px rgba(249, 115, 22, 0.5));
            animation: iconPulse 4s ease-in-out infinite;
            position: relative;
        }
        
        @keyframes iconPulse {
            0%, 100% { 
                transform: scale(1);
                filter: drop-shadow(0 10px 20px rgba(249, 115, 22, 0.5));
            }
            50% { 
                transform: scale(1.1);
                filter: drop-shadow(0 15px 30px rgba(249, 115, 22, 0.8));
            }
        }
        
        .logo-text {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 3.2rem;
            font-weight: 800;
            background: linear-gradient(135deg, 
                #ffffff 0%, 
                #e2e8f0 25%,
                #cbd5e1 50%,
                #94a3b8 75%,
                #64748b 100%
            );
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            text-shadow: 0 8px 32px rgba(255, 255, 255, 0.3);
            letter-spacing: -0.03em;
            position: relative;
        }
        
        .main-content {
            background: var(--glass-bg);
            backdrop-filter: blur(40px);
            -webkit-backdrop-filter: blur(40px);
            border-radius: 40px;
            padding: 5rem 4rem;
            border: 2px solid var(--glass-border);
            box-shadow: 
                0 30px 60px rgba(0, 0, 0, 0.3),
                inset 0 1px 0 rgba(255, 255, 255, 0.1),
                0 0 100px rgba(79, 70, 229, 0.1);
            position: relative;
            overflow: hidden;
            transition: all 0.8s cubic-bezier(0.23, 1, 0.32, 1);
        }
        
        .main-content::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, 
                transparent 0%,
                var(--neon-blue) 25%,
                var(--neon-green) 50%,
                var(--neon-purple) 75%,
                transparent 100%
            );
            animation: neonShimmer 4s ease-in-out infinite;
        }
        
        .main-content::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: radial-gradient(
                circle at 20% 80%,
                rgba(79, 70, 229, 0.1) 0%,
                transparent 50%
            ),
            radial-gradient(
                circle at 80% 20%,
                rgba(167, 139, 250, 0.1) 0%,
                transparent 50%
            );
            pointer-events: none;
            z-index: -1;
        }
        
        @keyframes neonShimmer {
            0%, 100% { 
                transform: translateX(-100%);
                opacity: 0;
            }
            50% { 
                transform: translateX(100%);
                opacity: 1;
            }
        }
        
        .main-content:hover {
            transform: translateY(-15px);
            box-shadow: 
                0 50px 100px rgba(0, 0, 0, 0.4),
                inset 0 1px 0 rgba(255, 255, 255, 0.15),
                0 0 150px rgba(79, 70, 229, 0.2);
        }
        
        .welcome-title {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 5.5rem;
            font-weight: 900;
            margin-bottom: 1rem;
            background: linear-gradient(135deg, 
                #ffffff 0%, 
                #c7d2fe 20%,
                #a5b4fc 40%,
                #818cf8 60%,
                #6366f1 80%,
                #4f46e5 100%
            );
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            text-shadow: 0 10px 40px rgba(79, 70, 229, 0.4);
            animation: titleBreath 6s ease-in-out infinite;
            position: relative;
            display: inline-block;
            letter-spacing: -0.02em;
        }
        
        @keyframes titleBreath {
            0%, 100% { 
                transform: scale(1) rotateX(0deg);
                text-shadow: 0 10px 40px rgba(79, 70, 229, 0.4);
            }
            50% { 
                transform: scale(1.05) rotateX(5deg);
                text-shadow: 0 20px 60px rgba(79, 70, 229, 0.7);
            }
        }
        
        .emoji {
            font-size: 5rem;
            margin-left: 1.5rem;
            display: inline-block;
            animation: emojiDance 3s ease-in-out infinite;
            filter: drop-shadow(0 0 20px rgba(255, 255, 255, 0.3));
        }
        
        @keyframes emojiDance {
            0%, 100% { 
                transform: rotate(0deg) scale(1);
            }
            25% { 
                transform: rotate(-10deg) scale(1.1);
            }
            75% { 
                transform: rotate(10deg) scale(1.1);
            }
        }
        
        .subtitle {
            font-size: 1.8rem;
            font-weight: 300;
            margin-bottom: 4rem;
            opacity: 0.9;
            color: var(--light);
            letter-spacing: 1px;
            line-height: 1.8;
            font-family: 'JetBrains Mono', monospace;
        }
        
        .cta-button {
            position: relative;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem 4rem;
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--light);
            background: linear-gradient(135deg, 
                var(--primary-dark) 0%,
                var(--primary) 25%,
                var(--primary-light) 50%,
                var(--neon-purple) 75%,
                #7c3aed 100%
            );
            border: none;
            border-radius: 80px;
            text-decoration: none;
            overflow: hidden;
            z-index: 1;
            box-shadow: 
                0 20px 40px rgba(55, 48, 163, 0.4),
                inset 0 1px 0 rgba(255, 255, 255, 0.1);
            transition: all 0.5s cubic-bezier(0.23, 1, 0.32, 1);
            letter-spacing: 1px;
            text-transform: uppercase;
            font-family: 'Space Grotesk', sans-serif;
        }
        
        .cta-button::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, 
                var(--success) 0%,
                #4ade80 25%,
                #86efac 50%,
                #bbf7d0 75%,
                #dcfce7 100%
            );
            transition: all 0.6s ease;
            z-index: -1;
        }
        
        .cta-button::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            background: radial-gradient(circle, rgba(255,255,255,0.3), transparent);
            transition: all 0.4s ease;
            transform: translate(-50%, -50%);
            z-index: 1;
        }
        
        .cta-button:hover {
            transform: translateY(-10px) scale(1.08);
            box-shadow: 
                0 30px 60px rgba(55, 48, 163, 0.6),
                inset 0 1px 0 rgba(255, 255, 255, 0.2),
                0 0 40px rgba(34, 197, 94, 0.3);
        }
        
        .cta-button:hover::before {
            left: 0;
        }
        
        .cta-button:hover::after {
            width: 300px;
            height: 300px;
        }
        
        .cta-button .arrow-icon {
            margin-left: 1rem;
            transition: all 0.5s ease;
            font-size: 1.2rem;
            z-index: 2;
            position: relative;
        }
        
        .cta-button:hover .arrow-icon {
            transform: translateX(10px) rotate(45deg);
        }
        
        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2.5rem;
            margin-top: 5rem;
            max-width: 800px;
            margin-left: auto;
            margin-right: auto;
        }
        
        .feature-card {
            background: var(--glass-bg);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            padding: 3rem 2rem;
            border-radius: 30px;
            border: 1.5px solid var(--glass-border);
            transition: all 0.6s cubic-bezier(0.23, 1, 0.32, 1);
            position: relative;
            overflow: hidden;
        }
        
        .feature-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, transparent, currentColor, transparent);
            transform: scaleX(0);
            transition: transform 0.6s ease;
            transform-origin: center;
        }
        
        .feature-card::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: radial-gradient(
                circle at center,
                rgba(255, 255, 255, 0.05) 0%,
                transparent 70%
            );
            opacity: 0;
            transition: opacity 0.6s ease;
        }
        
        .feature-card:hover::before {
            transform: scaleX(1);
        }
        
        .feature-card:hover::after {
            opacity: 1;
        }
        
        .feature-card:hover {
            transform: translateY(-20px) rotateX(5deg);
            box-shadow: 
                0 25px 50px rgba(0, 0, 0, 0.3),
                inset 0 1px 0 rgba(255, 255, 255, 0.1);
            border-color: rgba(255, 255, 255, 0.3);
        }
        
        .feature-icon {
            font-size: 3.5rem;
            margin-bottom: 2rem;
            display: block;
            transition: all 0.6s cubic-bezier(0.23, 1, 0.32, 1);
            position: relative;
        }
        
        .feature-card:nth-child(1) {
            color: var(--danger);
        }
        
        .feature-card:nth-child(1) .feature-icon {
            background: linear-gradient(135deg, var(--danger), #dc2626, #b91c1c);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            filter: drop-shadow(0 0 20px rgba(239, 68, 68, 0.5));
        }
        
        .feature-card:nth-child(2) {
            color: var(--secondary);
        }
        
        .feature-card:nth-child(2) .feature-icon {
            background: linear-gradient(135deg, var(--secondary), var(--secondary-dark), #0e7490);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            filter: drop-shadow(0 0 20px rgba(14, 165, 233, 0.5));
        }
        
        .feature-card:nth-child(3) {
            color: var(--success);
        }
        
        .feature-card:nth-child(3) .feature-icon {
            background: linear-gradient(135deg, var(--success), #059669, #047857);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            filter: drop-shadow(0 0 20px rgba(34, 197, 94, 0.5));
        }
        
        .feature-card:hover .feature-icon {
            transform: scale(1.3) rotate(10deg);
            filter: drop-shadow(0 0 30px currentColor);
        }
        
        .feature-title {
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--light);
            letter-spacing: 0.5px;
            margin: 0;
            font-family: 'Space Grotesk', sans-serif;
        }
        
        /* Enhanced mobile responsiveness */
        @media (max-width: 768px) {
            .container {
                padding: 2rem 1.5rem;
            }
            
            .logo-wrapper {
                padding: 1.5rem 2.5rem;
            }
            
            .logo-icon {
                font-size: 3rem;
                margin-right: 1rem;
            }
            
            .logo-text {
                font-size: 2.5rem;
            }
            
            .welcome-title {
                font-size: 4rem;
            }
            
            .emoji {
                font-size: 3.5rem;
            }
            
            .subtitle {
                font-size: 1.4rem;
                margin-bottom: 3rem;
            }
            
            .main-content {
                padding: 3.5rem 2.5rem;
                border-radius: 30px;
            }
            
            .cta-button {
                padding: 1.2rem 3rem;
                font-size: 1.1rem;
            }
            
            .features-grid {
                grid-template-columns: 1fr;
                gap: 2rem;
                margin-top: 4rem;
            }
            
            .feature-card {
                padding: 2.5rem 2rem;
            }
        }
        
        @media (max-width: 480px) {
            .logo-wrapper {
                padding: 1rem 2rem;
            }
            
            .logo-icon {
                font-size: 2.5rem;
                margin-right: 0.8rem;
            }
            
            .logo-text {
                font-size: 2rem;
            }
            
            .welcome-title {
                font-size: 3rem;
            }
            
            .emoji {
                font-size: 2.5rem;
                margin-left: 0.8rem;
            }
            
            .subtitle {
                font-size: 1.2rem;
                margin-bottom: 2.5rem;
            }
            
            .main-content {
                padding: 3rem 2rem;
                border-radius: 25px;
            }
            
            .cta-button {
                padding: 1rem 2.5rem;
                font-size: 1rem;
            }
            
            .feature-card {
                padding: 2rem 1.5rem;
            }
            
            .feature-icon {
                font-size: 2.8rem;
            }
        }
        
        /* Advanced loading animations */
        .cosmic-entrance {
            opacity: 0;
            transform: translateY(50px) scale(0.8);
            animation: cosmicEntrance 1.2s ease-out forwards;
        }
        
        @keyframes cosmicEntrance {
            0% {
                opacity: 0;
                transform: translateY(50px) scale(0.8) rotateX(30deg);
            }
            70% {
                opacity: 0.8;
                transform: translateY(-10px) scale(1.05) rotateX(-5deg);
            }
            100% {
                opacity: 1;
                transform: translateY(0) scale(1) rotateX(0deg);
            }
        }
        
        /* Cursor trail effect */
        .cursor-trail {
            position: fixed;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(79,70,229,0.6), transparent);
            pointer-events: none;
            z-index: 9999;
            mix-blend-mode: screen;
            animation: cursorFade 1s ease-out forwards;
        }
        
        @keyframes cursorFade {
            0% {
                transform: scale(1);
                opacity: 1;
            }
            100% {
                transform: scale(0);
                opacity: 0;
            }
        }
    </style>
</head>
<body>
    <!-- Cosmic background -->
    <div class="cosmic-bg">
        <div class="stars"></div>
    </div>
    
    <!-- Enhanced neon particles -->
    <div class="neon-particles">
        <div class="neon-particle"></div>
        <div class="neon-particle"></div>
        <div class="neon-particle"></div>
        <div class="neon-particle"></div>
        <div class="neon-particle"></div>
        <div class="neon-particle"></div>
    </div>
    
    <div class="container">
        <div class="logo-container cosmic-entrance">
            <div class="logo-wrapper">
                <i class="fas fa-wallet logo-icon"></i>
                <span class="logo-text">Tqnia Wallet</span>
            </div>
        </div>
        
        <div class="main-content cosmic-entrance">
            <h1 class="welcome-title">
                Welcome<span class="emoji">🚀</span>
            </h1>
            <h2 class="subtitle">// to Tqnia Wallet Admin Panel</h2>
            <a href="{{ route('admin.login') }}" class="cta-button">
                Initialize Admin Access
                <i class="fas fa-arrow-right arrow-icon"></i>
            </a>
            
            <div class="features-grid">
                <div class="feature-card cosmic-entrance">
                    <i class="fas fa-shield-alt feature-icon"></i>
                    <h3 class="feature-title">Advanced Security</h3>
                </div>
                <div class="feature-card cosmic-entrance">
                    <i class="fas fa-bolt feature-icon"></i>
                    <h3 class="feature-title">Fast Transactions</h3>
                </div>
                <div class="feature-card cosmic-entrance">
                    <i class="fas fa-chart-line feature-icon"></i>
                    <h3 class="feature-title">Analytics Dashboard</h3>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Enhanced cursor trail effect
        document.addEventListener('DOMContentLoaded', function() {
            const body = document.querySelector('body');
            
            body.addEventListener('mousemove', function(e) {
                const trail = document.createElement('div');
                trail.className = 'cursor-trail';
                trail.style.left = e.clientX - 10 + 'px';
                trail.style.top = e.clientY - 10 + 'px';
                body.appendChild(trail);
                
                // Remove the trail element after animation completes
                setTimeout(function() {
                    trail.remove();
                }, 1000);
            });
        });
    </script>
</body>
</html>