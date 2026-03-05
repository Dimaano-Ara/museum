<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title : 'Artifacts - OrMin Heritage Museum'; ?></title>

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

        /* Page Header */
        .page-header {
            background: #1C2B27;
            padding: 4rem 2rem;
            text-align: center;
        }

        .page-header-content {
            max-width: 680px;
            margin: 0 auto;
        }

        .page-header h1 {
            font-family: 'Playfair Display', serif;
            font-size: clamp(2rem, 5vw, 2.75rem);
            font-weight: 600;
            color: #ffffff;
            margin-bottom: 0.75rem;
            letter-spacing: -0.02em;
            line-height: 1.15;
        }

        .page-header p {
            font-size: 1rem;
            color: rgba(255,255,255,0.6);
            line-height: 1.7;
        }

        /* Stats Bar */
        .stats-bar {
            background: white;
            padding: 2rem;
            margin: 0 auto 3rem;
            max-width: 900px;
            border-radius: 12px;
            box-shadow: 0 1px 4px rgba(0,0,0,0.07), 0 4px 16px rgba(0,0,0,0.05);
            border: 1px solid #E3E7E5;
            position: relative;
            z-index: 10;
            transform: translateY(-2rem);
        }

        .stats-container {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1.5rem;
            text-align: center;
        }

        .stat-item { padding: 0.5rem; }

        .stat-icon {
            width: 44px;
            height: 44px;
            margin: 0 auto 0.875rem;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #EFF4F1;
            border-radius: 10px;
            color: #284139;
        }

        .stat-number {
            font-family: 'Playfair Display', serif;
            font-size: 2rem;
            font-weight: 700;
            color: #1C2B27;
            display: block;
            margin-bottom: 0.3rem;
        }

        .stat-label {
            font-size: 0.72rem;
            color: #6B7B78;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.07em;
        }

        /* Enhanced Artifact Grid */
        .artifacts-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem 4rem;
        }

        .section-header {
            text-align: center;
            margin-bottom: 3rem;
            animation: fadeInUp 0.8s ease-out 0.6s both;
        }

        .section-header h2 {
            font-family: 'Playfair Display', serif;
            font-size: clamp(1.6rem, 3.5vw, 2.2rem);
            color: #1C2B27;
            margin-bottom: 0.5rem;
            font-weight: 600;
            letter-spacing: -0.02em;
        }

        .section-header p {
            font-size: 1.1rem;
            color: var(--color-text-secondary);
        }

        .artifact-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(360px, 1fr));
            gap: 2.5rem;
            animation: fadeIn 0.8s ease-out 0.8s both;
        }

        .artifact-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid #E3E7E5;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
            transition: box-shadow 0.2s ease, transform 0.2s ease;
        }

        .artifact-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(28,43,39,0.1);
        }

        .artifact-image-wrapper {
            position: relative;
            overflow: hidden;
            height: 280px;
            background: linear-gradient(135deg, #f5f6f5 0%, #e8e9e8 100%);
        }

        .artifact-card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.6s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .artifact-card:hover img {
            transform: scale(1.1);
        }

        .artifact-status-badge {
            position: absolute;
            top: 1rem;
            right: 1rem;
            padding: 0.5rem 1rem;
            background: rgba(40, 65, 57, 0.95);
            color: var(--color-pale-gold);
            font-size: 0.75rem;
            font-weight: 600;
            border-radius: 20px;
            backdrop-filter: blur(10px);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .artifact-info {
            padding: 2rem;
        }

        .artifact-badge {
            display: inline-block;
            padding: 4px 10px;
            background: #EFF4F1;
            color: #284139;
            font-size: 0.7rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            border-radius: 6px;
            margin-bottom: 0.875rem;
            border: 1px solid #D4E0D9;
        }

        .artifact-info h3 {
            font-family: 'Playfair Display', serif;
            font-size: 1.2rem;
            font-weight: 600;
            color: #1C2B27;
            margin-bottom: 0.5rem;
            line-height: 1.35;
        }

        .artifact-meta {
            display: flex;
            align-items: center;
            gap: 1.5rem;
            margin: 1rem 0;
            padding: 0.75rem 0;
            border-top: 1px solid rgba(40, 65, 57, 0.1);
            border-bottom: 1px solid rgba(40, 65, 57, 0.1);
        }

        .meta-item {
            display: flex;
            align-items: center;
            gap: 0.4rem;
            font-size: 0.8rem;
            color: #6B7B78;
        }

        .meta-icon { color: #A8B5B1; flex-shrink: 0; }

        .artifact-excerpt {
            font-size: 0.95rem;
            color: var(--color-text-secondary);
            line-height: 1.6;
            margin-bottom: 1.5rem;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            min-height: 3rem;
        }

        .btn-primary {
            display: block;
            width: 100%;
            padding: 0.75rem 1.25rem;
            background: #1C2B27;
            color: white;
            font-family: 'Outfit', sans-serif;
            font-size: 0.875rem;
            font-weight: 600;
            text-decoration: none;
            text-align: center;
            border-radius: 8px;
            transition: background 0.15s ease;
            border: none;
            cursor: pointer;
        }

        .btn-primary:hover { background: #284139; }

        /* Empty State */
        .empty-state {
            grid-column: 1 / -1;
            text-align: center;
            padding: 5rem 2rem;
            animation: fadeInUp 0.8s ease-out;
        }

        .empty-state-icon {
            width: 64px;
            height: 64px;
            margin: 0 auto 1.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #EFF4F1;
            border-radius: 12px;
            color: #284139;
        }

        .empty-state h3 {
            font-family: 'Playfair Display', serif;
            font-size: 1.75rem;
            color: #1C2B27;
            margin-bottom: 0.75rem;
            font-weight: 600;
        }

        .empty-state p {
            font-size: 1.1rem;
            color: var(--color-text-secondary);
        }

        /* Animations */
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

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

        /* Responsive Design */
        @media (max-width: 768px) {
            .navbar-menu { display: none; flex-direction: column; position: absolute; top: 64px; left: 0; right: 0; background: #1C2B27; padding: 1rem; gap: 0.25rem; z-index: 999; }
            .navbar-menu.active { display: flex; }
            .navbar { position: relative; }
            .navbar-toggler { display: block; }
            .artifact-grid { grid-template-columns: 1fr; gap: 1.5rem; }
            .stats-container { grid-template-columns: repeat(2, 1fr); }
            .stats-bar { transform: none; margin: 1.5rem 1rem 2rem; }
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
        <!-- Premium Page Header -->
        <div class="page-header">
            <div class="page-header-content">
                <h1>Heritage Collection</h1>
                <p>Discover the rich cultural tapestry of Calapan City through our meticulously curated artifacts, each telling a unique story of our shared history</p>
            </div>
        </div>

        <!-- Stats Bar -->
        <div class="stats-bar">
            <div class="stats-container">
                <div class="stat-item">
                    <div class="stat-icon">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/></svg>
                    </div>
                    <span class="stat-number"><?php echo isset($artifacts) ? count($artifacts) : 0; ?></span>
                    <span class="stat-label">Total Artifacts</span>
                </div>
                <div class="stat-item">
                    <div class="stat-icon">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
                    </div>
                    <span class="stat-number">4</span>
                    <span class="stat-label">Historical Periods</span>
                </div>
                <div class="stat-item">
                    <div class="stat-icon">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/></svg>
                    </div>
                    <span class="stat-number">8</span>
                    <span class="stat-label">Categories</span>
                </div>
                <div class="stat-item">
                    <div class="stat-icon">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="5" height="5"/><rect x="16" y="3" width="5" height="5"/><rect x="3" y="16" width="5" height="5"/><path d="M21 16h-3a2 2 0 0 0-2 2v3"/><line x1="21" y1="21" x2="21" y2="21"/></svg>
                    </div>
                    <span class="stat-number">100%</span>
                    <span class="stat-label">QR Enabled</span>
                </div>
            </div>
        </div>

        <!-- Artifacts Grid -->
        <div class="artifacts-container">
            <div class="section-header">
                <h2>Browse Our Collection</h2>
                <p>Each artifact is equipped with QR codes for detailed information and AR navigation</p>
            </div>

            <div class="artifact-grid">
                <?php if (isset($artifacts) && !empty($artifacts)): ?>
                    <?php foreach ($artifacts as $artifact): ?>
                        <div class="artifact-card">
                            <div class="artifact-info">
                                <span class="artifact-badge"><?php echo htmlspecialchars($artifact['category']); ?></span>
                                <h3><?php echo htmlspecialchars($artifact['name']); ?></h3>
                                
                                <div class="artifact-meta">
                                    <div class="meta-item">
                                        <span class="meta-icon"><svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg></span>
                                        <span><?php echo date('M d, Y', strtotime($artifact['date_added'])); ?></span>
                                    </div>
                                    <div class="meta-item">
                                        <span class="meta-icon"><svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg></span>
                                        <span><?php echo $artifact['condition_status']; ?></span>
                                    </div>
                                </div>

                                <p class="artifact-excerpt">
                                    <?php 
                                    $description = isset($artifact['description']) ? $artifact['description'] : 'No description available.';
                                    echo htmlspecialchars(substr($description, 0, 120) . (strlen($description) > 120 ? '...' : '')); 
                                    ?>
                                </p>
                                
                                <a href="<?php echo BASE_URL; ?>artifact/<?php echo $artifact['id']; ?>" class="btn-primary">
                                    View Details & QR Codes
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="empty-state">
                        <div class="empty-state-icon">
                            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg>
                        </div>
                        <h3>No Artifacts Found</h3>
                        <p>Our collection is currently being updated. Please check back soon.</p>
                    </div>
                <?php endif; ?>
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
