<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title : 'Scan QR Code - OrMin Heritage Museum'; ?></title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Outfit:wght@300;400;500;600&family=Cinzel:wght@400;600&display=swap" rel="stylesheet">

    <!-- Design System CSS -->
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>public/design-system/css/variables.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>public/design-system/css/typography.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>public/design-system/css/components.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Outfit', sans-serif;
            background: linear-gradient(135deg, #f8f9f8 0%, #ffffff 50%, #f5f6f5 100%);
            color: var(--color-text-primary);
            line-height: 1.6;
            overflow-x: hidden;
        }

        /* Enhanced Navigation */
        .navbar {
            background: linear-gradient(135deg, var(--color-emerald-green) 0%, #1a2d28 100%);
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.15);
            position: sticky;
            top: 0;
            z-index: 1000;
            backdrop-filter: blur(10px);
        }

        .navbar-brand {
            font-family: 'Playfair Display', serif;
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--color-pale-gold) !important;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        }

        .navbar-link {
            transition: all 0.3s ease;
            position: relative;
        }

        .navbar-link::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 2px;
            background-color: var(--color-pale-gold);
            transition: width 0.3s ease;
        }

        .navbar-link:hover::after,
        .navbar-link.active::after {
            width: 100%;
        }

        .navbar-link.active {
            color: var(--color-pale-gold) !important;
        }

        /* Hero Header */
        .hero-header {
            background: linear-gradient(135deg, var(--color-emerald-green) 0%, #1e3a32 100%);
            padding: 5rem 2rem;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .hero-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg width="100" height="100" xmlns="http://www.w3.org/2000/svg"><rect width="100" height="100" fill="none"/><path d="M0 0L100 100M100 0L0 100" stroke="rgba(248,215,148,0.05)" stroke-width="2"/></svg>');
            opacity: 0.3;
        }

        .hero-content {
            position: relative;
            z-index: 1;
            max-width: 800px;
            margin: 0 auto;
        }

        .hero-header h1 {
            font-family: 'Playfair Display', serif;
            font-size: 3.5rem;
            font-weight: 700;
            color: var(--color-pale-gold);
            margin-bottom: 1rem;
            text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.3);
            animation: fadeInUp 0.8s ease-out;
        }

        .hero-header p {
            font-size: 1.3rem;
            color: rgba(248, 215, 148, 0.9);
            line-height: 1.7;
            animation: fadeInUp 0.8s ease-out 0.2s both;
        }

        /* Scan Container */
        .scan-container {
            max-width: 1000px;
            margin: 0 auto;
            padding: 4rem 2rem;
        }

        /* Scanner Card */
        .scanner-card {
            background: white;
            padding: 3rem;
            border-radius: 24px;
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.08);
            margin-bottom: 3rem;
            text-align: center;
            animation: fadeInUp 0.8s ease-out;
        }

        .scanner-viewport {
            width: 100%;
            max-width: 500px;
            height: 500px;
            margin: 0 auto 2.5rem;
            background: linear-gradient(135deg, var(--color-emerald-green) 0%, var(--color-egyptian-earth) 100%);
            border-radius: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
        }

        .scanner-corners {
            position: absolute;
            top: 30px;
            left: 30px;
            right: 30px;
            bottom: 30px;
            pointer-events: none;
        }

        .corner {
            position: absolute;
            width: 80px;
            height: 80px;
            border: 5px solid var(--color-pale-gold);
        }

        .corner-tl {
            top: 0;
            left: 0;
            border-right: none;
            border-bottom: none;
            border-radius: 8px 0 0 0;
        }

        .corner-tr {
            top: 0;
            right: 0;
            border-left: none;
            border-bottom: none;
            border-radius: 0 8px 0 0;
        }

        .corner-bl {
            bottom: 0;
            left: 0;
            border-right: none;
            border-top: none;
            border-radius: 0 0 0 8px;
        }

        .corner-br {
            bottom: 0;
            right: 0;
            border-left: none;
            border-top: none;
            border-radius: 0 0 8px 0;
        }

        .scanner-content {
            color: white;
            text-align: center;
            z-index: 1;
        }

        .camera-icon {
            font-size: 5rem;
            margin-bottom: 1.5rem;
            animation: pulse 2s ease-in-out infinite;
        }

        .scanner-content h2 {
            font-family: 'Playfair Display', serif;
            font-size: 2rem;
            margin-bottom: 0.75rem;
        }

        .scanner-content p {
            font-size: 1.1rem;
            opacity: 0.95;
        }

        .btn-enable-camera {
            padding: 1.2rem 3rem;
            background: linear-gradient(135deg, var(--color-pale-gold) 0%, #d4a574 100%);
            color: var(--color-emerald-green);
            border: none;
            border-radius: 12px;
            font-family: 'Outfit', sans-serif;
            font-size: 1.2rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 8px 20px rgba(248, 215, 148, 0.3);
            display: inline-flex;
            align-items: center;
            gap: 0.75rem;
        }

        .btn-enable-camera:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 30px rgba(248, 215, 148, 0.4);
        }

        /* Instructions Card */
        .instructions-card {
            background: white;
            padding: 3rem;
            border-radius: 24px;
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.08);
            margin-bottom: 3rem;
            border-left: 6px solid var(--color-emerald-green);
            animation: fadeInUp 0.8s ease-out 0.2s both;
        }

        .instructions-card h2 {
            font-family: 'Playfair Display', serif;
            font-size: 2.2rem;
            color: var(--color-emerald-green);
            margin-bottom: 2.5rem;
            text-align: center;
        }

        .instructions-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 3rem;
        }

        .instruction-section {
            display: flex;
            flex-direction: column;
        }

        .instruction-header {
            display: flex;
            align-items: center;
            gap: 1.25rem;
            margin-bottom: 1.5rem;
        }

        .instruction-icon {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
            flex-shrink: 0;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        }

        .icon-info {
            background: linear-gradient(135deg, var(--color-emerald-green) 0%, #1e3a32 100%);
            filter: grayscale(100%) sepia(100%) saturate(200%) hue-rotate(10deg) brightness(0.9);
        }

        .icon-nav {
            background: linear-gradient(135deg, var(--color-egyptian-earth) 0%, #a35628 100%);
            filter: grayscale(100%) sepia(100%) saturate(200%) hue-rotate(10deg) brightness(0.9);
        }

        .instruction-header h3 {
            font-family: 'Playfair Display', serif;
            font-size: 1.5rem;
            color: var(--color-emerald-green);
        }

        .instruction-steps {
            list-style: none;
            counter-reset: step-counter;
            padding-left: 0;
        }

        .instruction-steps li {
            counter-increment: step-counter;
            padding-left: 3rem;
            margin-bottom: 1.25rem;
            position: relative;
            color: var(--color-text-secondary);
            line-height: 1.7;
        }

        .instruction-steps li::before {
            content: counter(step-counter);
            position: absolute;
            left: 0;
            top: 0;
            width: 32px;
            height: 32px;
            background: linear-gradient(135deg, var(--color-emerald-green) 0%, #1e3a32 100%);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 0.9rem;
        }

        /* Quick Links Card */
        .quick-links-card {
            background: linear-gradient(135deg, rgba(40, 65, 57, 0.05) 0%, rgba(187, 104, 48, 0.05) 100%);
            padding: 3rem;
            border-radius: 24px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.06);
            text-align: center;
            animation: fadeInUp 0.8s ease-out 0.4s both;
        }

        .quick-links-card h2 {
            font-family: 'Playfair Display', serif;
            font-size: 2rem;
            color: var(--color-emerald-green);
            margin-bottom: 2rem;
        }

        .quick-links {
            display: flex;
            gap: 1.5rem;
            justify-content: center;
            flex-wrap: wrap;
        }

        .btn-primary {
            padding: 1rem 2.5rem;
            background: linear-gradient(135deg, var(--color-emerald-green) 0%, #1e3a32 100%);
            color: white;
            border: none;
            border-radius: 12px;
            font-family: 'Outfit', sans-serif;
            font-size: 1.1rem;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 8px 20px rgba(40, 65, 57, 0.2);
            display: inline-block;
        }

        .btn-primary:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 30px rgba(40, 65, 57, 0.3);
        }

        .btn-secondary {
            padding: 1rem 2.5rem;
            background: white;
            color: var(--color-emerald-green);
            border: 2px solid var(--color-emerald-green);
            border-radius: 12px;
            font-family: 'Outfit', sans-serif;
            font-size: 1.1rem;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-block;
        }

        .btn-secondary:hover {
            background: var(--color-emerald-green);
            color: white;
            transform: translateY(-4px);
        }

        /* Animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes pulse {
            0%, 100% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.1);
            }
        }

        /* Responsive */
        @media (max-width: 768px) {
            .hero-header h1 {
                font-size: 2.5rem;
            }
            .hero-header p {
                font-size: 1.1rem;
            }
            .scanner-card,
            .instructions-card {
                padding: 2rem;
            }
            .scanner-viewport {
                height: 400px;
            }
            .instructions-grid {
                grid-template-columns: 1fr;
                gap: 2.5rem;
            }
            .quick-links {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="navbar-container">
            <a href="<?php echo BASE_URL; ?>" class="navbar-brand">OrMin Heritage Museum</a>
            <button class="navbar-toggler" id="navbarToggle">
                <span></span>
                <span></span>
                <span></span>
            </button>
            <div class="navbar-menu" id="navbarMenu">
                <?php $current_page = $_SERVER['REQUEST_URI']; ?>
                <a href="<?php echo BASE_URL; ?>" class="navbar-link <?php echo $current_page == '/' ? 'active' : ''; ?>">Home</a>
                <a href="<?php echo BASE_URL; ?>artifacts" class="navbar-link <?php echo strpos($current_page, 'artifact') !== false ? 'active' : ''; ?>">Artifacts</a>
                <a href="<?php echo BASE_URL; ?>about" class="navbar-link <?php echo strpos($current_page, 'about') !== false ? 'active' : ''; ?>">About</a>
                <a href="<?php echo BASE_URL; ?>contact" class="navbar-link <?php echo strpos($current_page, 'contact') !== false ? 'active' : ''; ?>">Contact</a>
                <a href="<?php echo BASE_URL; ?>scan" class="btn-secondary">Scan QR Code</a>
            </div>
        </div>
    </nav>

    <main>
        <!-- Hero Header -->
        <div class="hero-header">
            <div class="hero-content">
                <h1>Scan QR Code</h1>
                <p>Point your camera at any QR code in the museum to access artifact information or AR navigation</p>
            </div>
        </div>

        <!-- Scanner Content -->
        <div class="scan-container">
            <!-- Scanner Card -->
            <div class="scanner-card">
                <div class="scanner-viewport">
                    <div class="scanner-corners">
                        <div class="corner corner-tl"></div>
                        <div class="corner corner-tr"></div>
                        <div class="corner corner-bl"></div>
                        <div class="corner corner-br"></div>
                    </div>
                    
                    <div class="scanner-content">
                        <div class="camera-icon">📷</div>
                        <h2>QR Scanner</h2>
                        <p>Camera access required</p>
                    </div>
                </div>
                
                <button class="btn-enable-camera" onclick="alert('QR Scanner feature will be enabled in the next update! Stay tuned.')">
                    📷 Enable Camera
                </button>
            </div>

            <!-- Instructions Card -->
            <div class="instructions-card">
                <h2>How to Use QR Codes</h2>
                
                <div class="instructions-grid">
                    <!-- Information QR Code -->
                    <div class="instruction-section">
                        <div class="instruction-header">
                            <div class="instruction-icon icon-info">📱</div>
                            <div>
                                <h3>Information QR Code</h3>
                            </div>
                        </div>
                        <ol class="instruction-steps">
                            <li>Find the Information QR code near the artifact</li>
                            <li>Scan the code with your phone camera</li>
                            <li>View detailed artifact information, images, and history</li>
                            <li>Save or share the information with others</li>
                        </ol>
                    </div>
                    
                    <!-- AR Navigation QR Code -->
                    <div class="instruction-section">
                        <div class="instruction-header">
                            <div class="instruction-icon icon-nav">🗺️</div>
                            <div>
                                <h3>AR Navigation QR Code</h3>
                            </div>
                        </div>
                        <ol class="instruction-steps">
                            <li>Scan the Navigation QR code</li>
                            <li>Allow location and camera permissions</li>
                            <li>Follow AR arrows to locate the artifact</li>
                            <li>Arrive at your destination and explore!</li>
                        </ol>
                    </div>
                </div>
            </div>

            <!-- Quick Links Card -->
            <div class="quick-links-card">
                <h2>Or Browse Manually</h2>
                <div class="quick-links">
                    <a href="<?php echo BASE_URL; ?>artifacts" class="btn-primary">📚 Browse All Artifacts</a>
                    <a href="<?php echo BASE_URL; ?>about" class="btn-secondary">ℹ️ Learn About the Museum</a>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer style="background: linear-gradient(180deg, #f8f9f8 0%, #ffffff 100%); padding: 3rem 2rem 2rem; border-top: 1px solid rgba(40, 65, 57, 0.1); margin-top: 4rem;">
        <div class="container" style="max-width: 1200px; margin: 0 auto;">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 3rem; margin-bottom: 3rem;">
                <div>
                    <h3 style="font-family: 'Playfair Display', serif; font-size: 1.5rem; color: var(--color-emerald-green); margin-bottom: 1rem;">OrMin Heritage Museum</h3>
                    <p style="color: var(--color-text-secondary); line-height: 1.7; font-size: 0.95rem;">
                        Preserving and showcasing the rich cultural heritage of Calapan City through innovative technology.
                    </p>
                </div>
                <div>
                    <h4 style="font-family: 'Playfair Display', serif; font-size: 1.1rem; color: var(--color-emerald-green); margin-bottom: 1rem; font-weight: 600;">Quick Links</h4>
                    <ul style="list-style: none; padding: 0; margin: 0;">
                        <li style="margin-bottom: 0.75rem;"><a href="<?php echo BASE_URL; ?>" style="color: var(--color-egyptian-earth); text-decoration: none; transition: color 0.3s ease; font-size: 0.95rem;">Home</a></li>
                        <li style="margin-bottom: 0.75rem;"><a href="<?php echo BASE_URL; ?>artifacts" style="color: var(--color-egyptian-earth); text-decoration: none; transition: color 0.3s ease; font-size: 0.95rem;">Artifacts</a></li>
                        <li style="margin-bottom: 0.75rem;"><a href="<?php echo BASE_URL; ?>about" style="color: var(--color-egyptian-earth); text-decoration: none; transition: color 0.3s ease; font-size: 0.95rem;">About</a></li>
                        <li style="margin-bottom: 0.75rem;"><a href="<?php echo BASE_URL; ?>contact" style="color: var(--color-egyptian-earth); text-decoration: none; transition: color 0.3s ease; font-size: 0.95rem;">Contact</a></li>
                    </ul>
                </div>
                <div>
                    <h4 style="font-family: 'Playfair Display', serif; font-size: 1.1rem; color: var(--color-emerald-green); margin-bottom: 1rem; font-weight: 600;">Visit Us</h4>
                    <p style="color: var(--color-text-secondary); line-height: 1.7; font-size: 0.95rem;">
                        Calapan City Museum<br>
                        Calapan City, Oriental Mindoro<br>
                        Philippines
                    </p>
                </div>
                <div>
                    <h4 style="font-family: 'Playfair Display', serif; font-size: 1.1rem; color: var(--color-emerald-green); margin-bottom: 1rem; font-weight: 600;">Contact</h4>
                    <p style="color: var(--color-text-secondary); line-height: 1.7; font-size: 0.95rem;">
                        Email: info@calapanheritage.ph<br>
                        Phone: (043) XXX-XXXX<br>
                        Hours: Mon-Sat, 9AM-5PM
                    </p>
                </div>
            </div>
            <div style="border-top: 1px solid rgba(40, 65, 57, 0.1); padding-top: 1.5rem; text-align: center;">
                <p style="color: var(--color-text-secondary); font-size: 0.9rem;">
                    &copy; 2025 OrMin Heritage Museum. All rights reserved.
                </p>
            </div>
        </div>
    </footer>

    <!-- Mobile Navigation Toggle Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const navbarToggle = document.getElementById('navbarToggle');
            const navbarMenu = document.getElementById('navbarMenu');
            if (navbarToggle && navbarMenu) {
                navbarToggle.addEventListener('click', function() {
                    navbarMenu.classList.toggle('active');
                    navbarToggle.classList.toggle('active');
                });
            }
        });
    </script>
</body>
</html>
