<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title : 'Contact - OrMin Heritage Museum'; ?></title>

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

        /* Contact Container */
        .contact-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 4rem 2rem;
        }

        .contact-grid {
            display: grid;
            grid-template-columns: 1.1fr 0.9fr;
            gap: 3rem;
            align-items: start;
        }

        /* Form Card */
        .form-card {
            background: white;
            padding: 2.5rem;
            border-radius: 12px;
            box-shadow: 0 1px 4px rgba(0,0,0,0.06), 0 4px 16px rgba(0,0,0,0.05);
            border: 1px solid #E3E7E5;
        }

        .form-card h2 {
            font-family: 'Playfair Display', serif;
            font-size: 1.6rem;
            color: #1C2B27;
            margin-bottom: 0.4rem;
            font-weight: 600;
            letter-spacing: -0.01em;
        }

        .form-card p {
            color: #6B7B78;
            margin-bottom: 2rem;
            font-size: 0.9rem;
        }

        /* Form Styles */
        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-label {
            display: block;
            font-weight: 500;
            color: #2C3D38;
            margin-bottom: 0.5rem;
            font-size: 0.875rem;
        }

        .form-input,
        .form-textarea {
            width: 100%;
            padding: 0.8rem 1rem;
            border: 1.5px solid #D8E0DC;
            border-radius: 8px;
            font-family: 'Outfit', sans-serif;
            font-size: 0.9rem;
            color: #1C2B27;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
            background: white;
        }

        .form-input:focus,
        .form-textarea:focus {
            outline: none;
            border-color: #284139;
            box-shadow: 0 0 0 3px rgba(40, 65, 57, 0.1);
        }

        .form-textarea {
            resize: vertical;
            min-height: 160px;
        }

        .btn-submit {
            width: 100%;
            padding: 0.875rem 2rem;
            background: #1C2B27;
            color: white;
            border: none;
            border-radius: 8px;
            font-family: 'Outfit', sans-serif;
            font-size: 0.9rem;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.15s ease;
            margin-top: 0.75rem;
        }

        .btn-submit:hover { background: #284139; }

        /* Contact Info Cards */
        .contact-info {
            display: flex;
            flex-direction: column;
            gap: 1.25rem;
        }

        .info-card {
            background: white;
            padding: 1.5rem 1.75rem;
            border-radius: 12px;
            border: 1px solid #E3E7E5;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
            display: flex;
            align-items: flex-start;
            gap: 1.25rem;
            transition: box-shadow 0.2s ease;
        }

        .info-card:hover {
            box-shadow: 0 4px 14px rgba(0,0,0,0.08);
        }

        .info-icon {
            width: 40px;
            height: 40px;
            flex-shrink: 0;
            background: #EFF4F1;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #284139;
        }

        .info-content h3 {
            font-family: 'Playfair Display', serif;
            font-size: 1rem;
            color: #1C2B27;
            margin-bottom: 0.35rem;
            font-weight: 600;
        }

        .info-content p {
            color: #6B7B78;
            line-height: 1.7;
            font-size: 0.875rem;
        }

        .info-content a {
            color: #BB6830;
            text-decoration: none;
            transition: color 0.15s ease;
        }

        .info-content a:hover { color: #1C2B27; }

        /* Map Card */
        .map-card {
            background: white;
            padding: 1.5rem;
            border-radius: 12px;
            border: 1px solid #E3E7E5;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
            margin-top: 1.25rem;
        }

        .map-card h3 {
            font-family: 'Playfair Display', serif;
            font-size: 1rem;
            color: #1C2B27;
            margin-bottom: 1rem;
            font-weight: 600;
        }

        .map-placeholder {
            width: 100%;
            height: 280px;
            background: #F0F3F1;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #6B7B78;
            font-size: 1rem;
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

        @keyframes fadeInLeft {
            from {
                opacity: 0;
                transform: translateX(-30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes fadeInRight {
            from {
                opacity: 0;
                transform: translateX(30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        /* Responsive */
        @media (max-width: 968px) {
            .navbar-menu { display: none; flex-direction: column; position: absolute; top: 64px; left: 0; right: 0; background: #1C2B27; padding: 1rem; gap: 0.25rem; z-index: 999; }
            .navbar-menu.active { display: flex; }
            .navbar { position: relative; }
            .navbar-toggler { display: block; }
            .contact-grid { grid-template-columns: 1fr; }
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
                <h1>Get In Touch</h1>
                <p>We'd love to hear from you. Send us a message or visit us at the museum</p>
            </div>
        </div>

        <!-- Contact Content -->
        <div class="contact-container">
            <div class="contact-grid">
                <!-- Contact Form -->
                <div class="form-card">
                    <h2>Send us a Message</h2>
                    <p>Have a question or feedback? Fill out the form below and we'll get back to you as soon as possible.</p>
                    
                    <?php if (isset($success_message)): ?>
                        <div style="background:#F0FDF4; color:#166534; padding:0.875rem 1rem; border-radius:8px; margin-bottom:1.25rem; border:1px solid #BBF7D0; font-size:0.875rem;">
                            <?php echo $success_message; ?>
                        </div>
                    <?php endif; ?>
                    
                    <?php if (isset($error_message)): ?>
                        <div style="background:#FEF2F2; color:#991B1B; padding:0.875rem 1rem; border-radius:8px; margin-bottom:1.25rem; border:1px solid #FECACA; font-size:0.875rem;">
                            <?php echo $error_message; ?>
                        </div>
                    <?php endif; ?>
                    
                    <form method="POST" action="<?php echo BASE_URL; ?>contact" id="contactForm">
                        <div class="form-group">
                            <label class="form-label" for="name">Your Name *</label>
                            <input type="text" id="name" name="name" class="form-input" required placeholder="Juan Dela Cruz" value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>">
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label" for="email">Email Address *</label>
                            <input type="email" id="email" name="email" class="form-input" required placeholder="your@email.com" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label" for="subject">Subject *</label>
                            <input type="text" id="subject" name="subject" class="form-input" required placeholder="What is this regarding?" value="<?php echo isset($_POST['subject']) ? htmlspecialchars($_POST['subject']) : ''; ?>">
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label" for="message">Message *</label>
                            <textarea id="message" name="message" class="form-textarea" required placeholder="Tell us more about your inquiry..."><?php echo isset($_POST['message']) ? htmlspecialchars($_POST['message']) : ''; ?></textarea>
                        </div>
                        
                        <button type="submit" class="btn-submit">Send Message</button>
                    </form>
                </div>
                
                <!-- Contact Information -->
                <div>
                    <div class="contact-info">
                        <div class="info-card">
                            <div class="info-icon">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                            </div>
                            <div class="info-content">
                                <h3>Location</h3>
                                <p>
                                    Calapan City Museum<br>
                                    Calapan City, Oriental Mindoro<br>
                                    Philippines
                                </p>
                            </div>
                        </div>
                        
                        <div class="info-card">
                            <div class="info-icon">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 12 19.79 19.79 0 0 1 1.61 3.18 2 2 0 0 1 3.6 1h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L7.91 8.6a16 16 0 0 0 6 6l.96-.94a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                            </div>
                            <div class="info-content">
                                <h3>Phone</h3>
                                <p>
                                    <a href="tel:+63431234567">(043) XXX-XXXX</a><br>
                                    <span style="font-size: 0.9rem; color: var(--color-text-tertiary);">Monday - Saturday, 9AM - 5PM</span>
                                </p>
                            </div>
                        </div>
                        
                        <div class="info-card">
                            <div class="info-icon">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                            </div>
                            <div class="info-content">
                                <h3>Email</h3>
                                <p>
                                    <a href="mailto:info@calapanheritage.ph">info@calapanheritage.ph</a><br>
                                    <a href="mailto:support@calapanheritage.ph">support@calapanheritage.ph</a>
                                </p>
                            </div>
                        </div>
                        
                        <div class="info-card">
                            <div class="info-icon">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                            </div>
                            <div class="info-content">
                                <h3>Operating Hours</h3>
                                <p>
                                    <strong>Monday - Saturday</strong><br>
                                    9:00 AM - 5:00 PM<br>
                                    <span style="font-size: 0.9rem; color: var(--color-text-tertiary);">Closed on Sundays and Public Holidays</span>
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Map Card -->
                    <div class="map-card">
                        <h3>Find Us</h3>
                        <div class="map-placeholder">
                            <!-- Embedded Google Map (works without API key for simple embed using query) -->
                            <iframe
                                src="https://www.google.com/maps?q=Oriental%20Mindoro%20Heritage%20Museum%2C%20Calapan%20City%2C%20Oriental%20Mindoro&output=embed"
                                width="100%"
                                height="100%"
                                style="border:0; border-radius:12px;"
                                allowfullscreen=""
                                loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade"></iframe>
                        </div>
                        <p style="margin-top:0.75rem; font-size:0.95rem; color:var(--color-text-secondary);">Open in <a href="https://www.google.com/maps/search/?api=1&query=Oriental+Mindoro+Heritage+Museum%2C+Calapan+City%2C+Oriental+Mindoro" target="_blank">Google Maps</a></p>
                    </div>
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
