<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title : 'About - OrMin Heritage Museum'; ?></title>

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
            background: #FAFAF8;
            color: #1C2B27;
            line-height: 1.6;
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
        }

        /* Navbar */
        .navbar {
            background: #1C2B27;
            height: 64px;
            display: flex;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .navbar-brand {
            font-family: 'Playfair Display', serif;
            font-size: 1.2rem;
            font-weight: 600;
            color: #ffffff !important;
            text-decoration: none;
        }

        .navbar-link {
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            font-size: 0.875rem;
            padding: 0.4rem 0.75rem;
            border-radius: 6px;
            transition: background 0.15s ease, color 0.15s ease;
        }

        .navbar-link:hover, .navbar-link.active {
            background: rgba(255,255,255,0.1);
            color: #ffffff;
        }

        .btn-secondary {
            background: #C9A96E;
            color: #1C2B27;
            font-size: 0.875rem;
            font-weight: 600;
            padding: 0.5rem 1.1rem;
            border-radius: 6px;
            text-decoration: none;
            margin-left: 0.5rem;
            transition: background 0.15s ease;
        }

        .btn-secondary:hover { background: #B8944F; }

        /* Hero Header */
        .hero-header {
            background: #1C2B27;
            padding: 4rem 2rem;
            text-align: center;
        }

        .hero-content {
            max-width: 680px;
            margin: 0 auto;
        }

        .hero-header h1 {
            font-family: 'Playfair Display', serif;
            font-size: clamp(2rem, 5vw, 2.75rem);
            font-weight: 600;
            color: #ffffff;
            margin-bottom: 0.75rem;
            letter-spacing: -0.02em;
            line-height: 1.15;
        }

        .hero-header p {
            font-size: 1rem;
            color: rgba(255,255,255,0.6);
            line-height: 1.7;
        }

        /* Content Container */
        .about-container {
            max-width: 1100px;
            margin: 0 auto;
            padding: 4rem 2rem;
        }

        /* Content Cards */
        .content-card {
            background: white;
            padding: 2.5rem;
            border-radius: 12px;
            border: 1px solid #E3E7E5;
            box-shadow: 0 1px 4px rgba(0,0,0,0.06);
            margin-bottom: 2rem;
        }

        .content-card h2 {
            font-family: 'Playfair Display', serif;
            font-size: 1.6rem;
            color: #1C2B27;
            margin-bottom: 1.25rem;
            font-weight: 600;
            letter-spacing: -0.01em;
        }

        .content-card p {
            font-size: 0.95rem;
            line-height: 1.8;
            color: #6B7B78;
            margin-bottom: 1.25rem;
        }

        /* Technology Grid */
        .tech-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.5rem;
            margin-top: 1.5rem;
        }

        .tech-item {
            padding: 1.75rem;
            background: #F7F9F8;
            border-radius: 10px;
            border: 1px solid #E8EBE9;
        }

        .tech-icon {
            width: 48px;
            height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #EFF4F1;
            border-radius: 10px;
            color: #284139;
            margin-bottom: 1.1rem;
        }

        .tech-item h3 {
            font-family: 'Playfair Display', serif;
            font-size: 1.05rem;
            color: #1C2B27;
            margin-bottom: 0.6rem;
            font-weight: 600;
        }

        .tech-item p {
            font-size: 0.875rem;
            line-height: 1.65;
            color: #6B7B78;
            margin-bottom: 0;
        }

        /* Timeline List */
        .timeline-list {
            list-style: none;
            padding: 0;
            margin-top: 1.5rem;
        }

        .timeline-item {
            padding: 1.25rem 1.5rem;
            margin-bottom: 1rem;
            border-left: 3px solid #284139;
            background: #F7F9F8;
            border-radius: 0 8px 8px 0;
        }

        .timeline-item:nth-child(even) {
            border-left-color: #BB6830;
        }

        .timeline-title {
            font-family: 'Outfit', sans-serif;
            font-weight: 600;
            font-size: 0.95rem;
            color: #1C2B27;
            margin-bottom: 0.35rem;
        }

        .timeline-description {
            font-size: 0.875rem;
            color: #6B7B78;
            line-height: 1.65;
        }

        /* Visit Info Grid */
        .visit-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 3rem;
            margin: 2rem 0;
        }

        .visit-item h3 {
            font-family: 'Outfit', sans-serif;
            font-size: 0.875rem;
            font-weight: 600;
            color: #6B7B78;
            text-transform: uppercase;
            letter-spacing: 0.07em;
            margin-bottom: 0.75rem;
        }

        .visit-item p {
            font-size: 0.95rem;
            line-height: 1.8;
            color: #2C3D38;
        }

        /* CTA Buttons */
        .cta-buttons {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
            flex-wrap: wrap;
        }

        .btn-primary {
            padding: 0.875rem 2rem;
            background: #1C2B27;
            color: white;
            border: none;
            border-radius: 8px;
            font-family: 'Outfit', sans-serif;
            font-size: 0.9rem;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition: background 0.15s ease;
            display: inline-block;
        }

        .btn-primary:hover { background: #284139; }

        .btn-secondary-outline {
            padding: 0.875rem 2rem;
            background: transparent;
            color: #1C2B27;
            border: 1.5px solid #C4CEC9;
            border-radius: 8px;
            font-family: 'Outfit', sans-serif;
            font-size: 0.9rem;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition: border-color 0.15s ease, background 0.15s ease;
            display: inline-block;
        }

        .btn-secondary-outline:hover { border-color: #1C2B27; background: rgba(28,43,39,0.04); }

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

        /* Responsive */
        @media (max-width: 768px) {
            .navbar-menu { display: none; flex-direction: column; position: absolute; top: 64px; left: 0; right: 0; background: #1C2B27; padding: 1rem; gap: 0.25rem; z-index: 999; }
            .navbar-menu.active { display: flex; }
            .navbar { position: relative; }
            .navbar-toggler { display: block; }
            .tech-grid, .visit-grid { grid-template-columns: 1fr; }
            .cta-buttons { flex-direction: column; }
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
                <h1>About OrMin Heritage Museum</h1>
                <p>Preserving and showcasing the rich cultural heritage of Calapan City through innovative technology and dedicated stewardship</p>
            </div>
        </div>

        <!-- Content -->
        <div class="about-container">
            <!-- Mission Card -->
            <div class="content-card">
                <h2>Our Mission</h2>
                <p>
                    The OrMin Heritage Museum is dedicated to preserving, documenting, and sharing the rich cultural and historical heritage of Calapan City and Oriental Mindoro. Through innovative technology and comprehensive artifact management, we make history accessible to everyone.
                </p>
                <p>
                    We believe that understanding our past is essential to building a better future. By providing interactive and engaging experiences, we inspire curiosity and foster appreciation for the diverse cultural tapestry that defines our community.
                </p>
            </div>

            <!-- Technology Card -->
            <div class="content-card">
                <h2>Our Technology</h2>
                <p>
                    We utilize cutting-edge AR and QR technology to enhance the visitor experience and make our collection accessible to a global audience:
                </p>
                
                <div class="tech-grid">
                    <div class="tech-item">
                        <div class="tech-icon">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="5" height="5"/><rect x="16" y="3" width="5" height="5"/><rect x="3" y="16" width="5" height="5"/><path d="M21 16h-3a2 2 0 0 0-2 2v3"/><line x1="21" y1="21" x2="21" y2="21"/></svg>
                        </div>
                        <h3>Information QR Codes</h3>
                        <p>
                            Each artifact has a dedicated QR code providing comprehensive information, historical context, and high-resolution images accessible instantly on your smartphone.
                        </p>
                    </div>
                    
                    <div class="tech-item">
                        <div class="tech-icon">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76"/></svg>
                        </div>
                        <h3>AR Navigation</h3>
                        <p>
                            Augmented reality navigation guides visitors directly to artifacts throughout the museum using their smartphones, creating an immersive wayfinding experience.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Collection Card -->
            <div class="content-card">
                <h2>Our Collection</h2>
                <p>
                    Our museum houses over 200 artifacts spanning multiple historical periods, each carefully curated to tell the story of Calapan City's rich heritage:
                </p>
                
                <ul class="timeline-list">
                    <li class="timeline-item">
                        <div class="timeline-title">Pre-colonial Era (10th-16th Century)</div>
                        <div class="timeline-description">Ancient pottery, tools, and artifacts from early settlers showcasing the sophisticated craftsmanship and daily life of pre-colonial communities.</div>
                    </li>
                    <li class="timeline-item">
                        <div class="timeline-title">Spanish Colonial Period (1565-1898)</div>
                        <div class="timeline-description">Religious artifacts, documents, and cultural fusion items that reflect the complex interplay between indigenous traditions and Spanish colonial influence.</div>
                    </li>
                    <li class="timeline-item">
                        <div class="timeline-title">American Period (1898-1946)</div>
                        <div class="timeline-description">Educational materials, photographs, and documents chronicling the modernization and transformation of Calapan during American administration.</div>
                    </li>
                    <li class="timeline-item">
                        <div class="timeline-title">Modern Era</div>
                        <div class="timeline-description">Contemporary cultural artifacts and local heritage items that connect our historical roots to present-day identity and future aspirations.</div>
                    </li>
                </ul>
            </div>

            <!-- Visit Us Card -->
            <div class="content-card">
                <h2>Visit Us</h2>
                <div class="visit-grid">
                    <div class="visit-item">
                        <h3>Location</h3>
                        <p>
                            Calapan City Museum<br>
                            Calapan City, Oriental Mindoro<br>
                            Philippines
                        </p>
                    </div>
                    <div class="visit-item">
                        <h3>Hours</h3>
                        <p>
                            Monday - Saturday: 9:00 AM - 5:00 PM<br>
                            Sunday: Closed<br>
                            Public Holidays: Closed
                        </p>
                    </div>
                </div>
                
                <div class="cta-buttons">
                    <a href="<?php echo BASE_URL; ?>contact" class="btn-primary">Contact Us</a>
                    <a href="<?php echo BASE_URL; ?>artifacts" class="btn-secondary-outline">View Collection</a>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer style="background: #1C2B27; padding: 3.5rem 2rem 2rem; margin-top: 2rem;">
        <div style="max-width: 1200px; margin: 0 auto; display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 2.5rem; margin-bottom: 2.5rem;">
            <div>
                <p style="font-size:0.7rem; text-transform:uppercase; letter-spacing:0.12em; color:rgba(255,255,255,0.35); font-weight:600; margin-bottom:0.875rem;">About</p>
                <p style="font-family:'Playfair Display',serif; font-size:1rem; font-weight:600; color:#fff; margin-bottom:0.75rem;">OrMin Heritage Museum</p>
                <p style="font-size:0.875rem; color:rgba(255,255,255,0.55); line-height:1.7;">Preserving the rich cultural heritage of Calapan City through innovative technology.</p>
            </div>
            <div>
                <p style="font-size:0.7rem; text-transform:uppercase; letter-spacing:0.12em; color:rgba(255,255,255,0.35); font-weight:600; margin-bottom:0.875rem;">Navigation</p>
                <ul style="list-style:none; padding:0; margin:0;">
                    <li style="margin-bottom:0.6rem;"><a href="<?php echo BASE_URL; ?>" style="font-size:0.875rem; color:rgba(255,255,255,0.55); text-decoration:none;">Home</a></li>
                    <li style="margin-bottom:0.6rem;"><a href="<?php echo BASE_URL; ?>artifacts" style="font-size:0.875rem; color:rgba(255,255,255,0.55); text-decoration:none;">Artifacts</a></li>
                    <li style="margin-bottom:0.6rem;"><a href="<?php echo BASE_URL; ?>about" style="font-size:0.875rem; color:rgba(255,255,255,0.55); text-decoration:none;">About</a></li>
                    <li style="margin-bottom:0.6rem;"><a href="<?php echo BASE_URL; ?>contact" style="font-size:0.875rem; color:rgba(255,255,255,0.55); text-decoration:none;">Contact</a></li>
                </ul>
            </div>
            <div>
                <p style="font-size:0.7rem; text-transform:uppercase; letter-spacing:0.12em; color:rgba(255,255,255,0.35); font-weight:600; margin-bottom:0.875rem;">Visit Us</p>
                <p style="font-size:0.875rem; color:rgba(255,255,255,0.55); line-height:1.7;">Calapan City Museum<br>Calapan City, Oriental Mindoro<br>Philippines</p>
            </div>
            <div>
                <p style="font-size:0.7rem; text-transform:uppercase; letter-spacing:0.12em; color:rgba(255,255,255,0.35); font-weight:600; margin-bottom:0.875rem;">Contact</p>
                <p style="font-size:0.875rem; color:rgba(255,255,255,0.55); line-height:1.7;">info@calapanheritage.ph<br>(043) XXX-XXXX<br>Mon&ndash;Sat, 9AM&ndash;5PM</p>
            </div>
        </div>
        <div style="max-width:1200px; margin:0 auto; border-top:1px solid rgba(255,255,255,0.08); padding-top:1.25rem;">
            <p style="font-size:0.8rem; color:rgba(255,255,255,0.35);">&copy; 2025 OrMin Heritage Museum. All rights reserved.</p>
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
