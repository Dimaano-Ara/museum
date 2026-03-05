<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title : 'Artifact Details - OrMin Heritage Museum'; ?></title>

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

        /* Back Button */
        .detail-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 3rem 2rem;
            animation: fadeIn 0.8s ease-out;
        }

        /* Back Button */
        .back-button {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.75rem 1.5rem;
            background: white;
            color: var(--color-emerald-green);
            border: 2px solid var(--color-emerald-green);
            border-radius: 12px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            margin-bottom: 2rem;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }

        .back-button:hover {
            background: var(--color-emerald-green);
            color: white;
            transform: translateX(-4px);
        }

        /* Main Grid */
        .artifact-detail-grid {
            display: grid;
            grid-template-columns: 1.2fr 1fr;
            gap: 3rem;
            margin-top: 2rem;
        }

        /* Image Gallery */
        .gallery-section {
            animation: fadeInLeft 0.8s ease-out;
        }

        .main-image-container {
            position: relative;
            background: white;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.1);
            margin-bottom: 1.5rem;
        }

        .main-image-container img {
            width: 100%;
            height: 600px;
            object-fit: cover;
            transition: transform 0.6s ease;
        }

        .main-image-container:hover img {
            transform: scale(1.05);
        }

        .status-badge {
            position: absolute;
            top: 1.5rem;
            right: 1.5rem;
            padding: 0.75rem 1.5rem;
            background: rgba(40, 65, 57, 0.95);
            color: var(--color-pale-gold);
            font-size: 0.85rem;
            font-weight: 600;
            border-radius: 24px;
            backdrop-filter: blur(10px);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        }

        /* Thumbnail Gallery */
        .thumbnail-gallery {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .thumbnail {
            height: 120px;
            border-radius: 16px;
            overflow: hidden;
            cursor: pointer;
            border: 3px solid transparent;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }

        .thumbnail:hover {
            border-color: var(--color-emerald-green);
            transform: translateY(-4px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
        }

        .thumbnail img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* QR Codes Card */
        .qr-card {
            background: white;
            padding: 2.5rem;
            border-radius: 24px;
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.08);
        }

        .qr-card h3 {
            font-family: 'Playfair Display', serif;
            font-size: 1.75rem;
            color: var(--color-emerald-green);
            margin-bottom: 2rem;
            text-align: center;
        }

        .qr-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
        }

        .qr-item {
            text-align: center;
            padding: 1.5rem;
            background: linear-gradient(135deg, rgba(40, 65, 57, 0.03) 0%, rgba(187, 104, 48, 0.03) 100%);
            border-radius: 20px;
            transition: all 0.3s ease;
        }

        .qr-item:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.1);
        }

        .qr-placeholder {
            width: 160px;
            height: 160px;
            background: white;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
        }

        .qr-placeholder span {
            font-size: 5rem;
            filter: grayscale(100%) sepia(100%) saturate(200%) hue-rotate(10deg) brightness(0.7);
        }

        .qr-label {
            font-family: 'Outfit', sans-serif;
            font-weight: 600;
            font-size: 1.1rem;
            color: var(--color-emerald-green);
            margin-bottom: 0.5rem;
        }

        .qr-caption {
            font-size: 0.9rem;
            color: var(--color-text-secondary);
        }

        /* Info Section */
        .info-section {
            animation: fadeInRight 0.8s ease-out;
        }

        .category-badge {
            display: inline-block;
            padding: 0.75rem 1.5rem;
            background: linear-gradient(135deg, var(--color-emerald-green) 0%, #1e3a32 100%);
            color: var(--color-pale-gold);
            font-size: 0.85rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-radius: 24px;
            margin-bottom: 1.5rem;
            box-shadow: 0 4px 12px rgba(40, 65, 57, 0.2);
        }

        .artifact-title {
            font-family: 'Playfair Display', serif;
            font-size: 3rem;
            font-weight: 700;
            color: var(--color-emerald-green);
            line-height: 1.2;
            margin-bottom: 1.5rem;
        }

        .artifact-description {
            font-size: 1.15rem;
            line-height: 1.8;
            color: var(--color-text-secondary);
            margin-bottom: 2.5rem;
        }

        /* Info Cards */
        .info-card {
            background: white;
            padding: 2.5rem;
            border-radius: 24px;
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.08);
            margin-bottom: 2rem;
            border-left: 4px solid var(--color-emerald-green);
        }

        .info-card h3 {
            font-family: 'Playfair Display', serif;
            font-size: 1.75rem;
            color: var(--color-emerald-green);
            margin-bottom: 1.5rem;
        }

        .detail-row {
            display: grid;
            grid-template-columns: 160px 1fr;
            gap: 1.5rem;
            padding: 1rem 0;
            border-bottom: 1px solid rgba(40, 65, 57, 0.1);
        }

        .detail-row:last-child {
            border-bottom: none;
        }

        .detail-label {
            font-weight: 600;
            color: var(--color-text-secondary);
            font-size: 0.95rem;
        }

        .detail-value {
            font-size: 1rem;
            color: var(--color-text-primary);
        }

        /* Action Buttons */
        .action-buttons {
            display: flex;
            gap: 1rem;
            margin-top: 2.5rem;
            flex-wrap: wrap;
        }

        .btn-primary {
            flex: 1;
            min-width: 200px;
            padding: 1rem 2rem;
            background: linear-gradient(135deg, var(--color-emerald-green) 0%, #1e3a32 100%);
            color: white;
            border: none;
            border-radius: 12px;
            font-family: 'Outfit', sans-serif;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 8px 20px rgba(40, 65, 57, 0.2);
        }

        .btn-primary:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 30px rgba(40, 65, 57, 0.3);
        }

        .btn-secondary {
            flex: 1;
            min-width: 200px;
            padding: 1rem 2rem;
            background: white;
            color: var(--color-emerald-green);
            border: 2px solid var(--color-emerald-green);
            border-radius: 12px;
            font-family: 'Outfit', sans-serif;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-secondary:hover {
            background: var(--color-emerald-green);
            color: white;
            transform: translateY(-4px);
        }

        /* Animations */
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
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
        @media (max-width: 1024px) {
            .artifact-detail-grid {
                grid-template-columns: 1fr;
                gap: 2rem;
            }
            .artifact-title {
                font-size: 2.5rem;
            }
            .thumbnail-gallery {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        @media (max-width: 768px) {
            .detail-container {
                padding: 2rem 1rem;
            }
            .artifact-title {
                font-size: 2rem;
            }
            .thumbnail-gallery {
                grid-template-columns: repeat(2, 1fr);
            }
            .qr-grid {
                grid-template-columns: 1fr;
            }
            .detail-row {
                grid-template-columns: 1fr;
                gap: 0.5rem;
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
        <div class="detail-container">
            <a href="<?php echo BASE_URL; ?>artifacts" class="back-button">
                ← Back to Artifacts
            </a>

            <div class="artifact-detail-grid">
                <!-- Left Column: QR Codes -->
                <div class="gallery-section">
                    <!-- QR Codes Card -->
                    <div class="qr-card">
                        <h3>QR Codes</h3>
                        <?php
                        // Build the link that should be encoded in the QR code.
                        // Prefer stored full URL fields (they may contain ngrok or external links),
                        // otherwise fall back to token-based `/ar?token=` links.
                        $info_link = '';
                        // Prefer token-based URL (guaranteed to be correct for current BASE_URL)
                        if (!empty($artifact['qr_token_info'])) {
                            $info_link = rtrim(BASE_URL, '/') . '/ar?token=' . urlencode($artifact['qr_token_info']);
                        } elseif (!empty($artifact['qr_code_info'])) {
                            // If stored value is absolute use it, otherwise prefix with BASE_URL
                            if (preg_match('#^https?://#i', $artifact['qr_code_info'])) {
                                $info_link = $artifact['qr_code_info'];
                            } else {
                                $info_link = rtrim(BASE_URL, '/') . '/' . ltrim($artifact['qr_code_info'], '/');
                            }
                        } else {
                            $info_link = rtrim(BASE_URL, '/') . '/artifacts/view/' . intval($artifact['id']);
                        }

                        $ar_link = '';
                        // Prefer token-based AR navigation link if available
                        if (!empty($artifact['qr_token_ar'])) {
                            $ar_link = rtrim(BASE_URL, '/') . '/ar?token=' . urlencode($artifact['qr_token_ar']);
                        } elseif (!empty($artifact['qr_code_ar'])) {
                            if (preg_match('#^https?://#i', $artifact['qr_code_ar'])) {
                                $ar_link = $artifact['qr_code_ar'];
                            } else {
                                $ar_link = rtrim(BASE_URL, '/') . '/' . ltrim($artifact['qr_code_ar'], '/');
                            }
                        } else {
                            $ar_link = rtrim(BASE_URL, '/') . '/ar?artifact_id=' . intval($artifact['id']);
                        }

                        // QR image generator preview (external). Size adjusted for layout.
                        $info_qr_img = 'https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=' . urlencode($info_link);
                        $ar_qr_img = 'https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=' . urlencode($ar_link);
                        ?>

                        <div class="qr-grid">
                            <div class="qr-item">
                                <div style="margin:0 auto 1rem; width:160px; height:160px; border-radius:16px; overflow:hidden; background:white; display:flex; align-items:center; justify-content:center; box-shadow:0 8px 20px rgba(0,0,0,0.06);">
                                    <img src="<?php echo $info_qr_img; ?>" alt="Info QR" style="width:100%; height:100%; object-fit:cover; display:block;">
                                </div>
                                <p class="qr-label">Artifact Information</p>
                                <p class="qr-caption">Scan for details</p>
                                <div style="margin-top:0.75rem; display:flex; gap:0.5rem; justify-content:center;">
                                    <button onclick="copyToClipboard('<?php echo htmlspecialchars($info_link, ENT_QUOTES); ?>')" class="btn-secondary" style="padding:0.5rem 0.75rem; min-width:unset;">Copy Link</button>
                                    <a href="<?php echo $info_qr_img; ?>" download="artifact-info-<?php echo intval($artifact['id']); ?>.png" class="btn-secondary" style="padding:0.5rem 0.75rem; text-decoration:none;">Download</a>
                                </div>
                            </div>

                            <div class="qr-item">
                                <div style="margin:0 auto 1rem; width:160px; height:160px; border-radius:16px; overflow:hidden; background:white; display:flex; align-items:center; justify-content:center; box-shadow:0 8px 20px rgba(0,0,0,0.06);">
                                    <img src="<?php echo $ar_qr_img; ?>" alt="AR QR" style="width:100%; height:100%; object-fit:cover; display:block;">
                                </div>
                                <p class="qr-label">AR Navigation</p>
                                <p class="qr-caption">Scan to locate</p>
                                <div style="margin-top:0.75rem; display:flex; gap:0.5rem; justify-content:center;">
                                    <button onclick="copyToClipboard('<?php echo htmlspecialchars($ar_link, ENT_QUOTES); ?>')" class="btn-secondary" style="padding:0.5rem 0.75rem; min-width:unset;">Copy Link</button>
                                    <a href="<?php echo $ar_qr_img; ?>" download="artifact-ar-<?php echo intval($artifact['id']); ?>.png" class="btn-secondary" style="padding:0.5rem 0.75rem; text-decoration:none;">Download</a>
                                </div>
                            </div>
                        </div>

                        <script>
                            function copyToClipboard(text) {
                                if (!navigator.clipboard) {
                                    var ta = document.createElement('textarea');
                                    ta.value = text;
                                    document.body.appendChild(ta);
                                    ta.select();
                                    try { document.execCommand('copy'); alert('Link copied to clipboard'); } catch(e) { alert('Copy failed'); }
                                    document.body.removeChild(ta);
                                    return;
                                }
                                navigator.clipboard.writeText(text).then(function() {
                                    alert('Link copied to clipboard');
                                }, function() {
                                    alert('Copy failed');
                                });
                            }
                        </script>
                    </div>
                </div>

                <!-- Right Column: Artifact Information -->
                <div class="info-section">
                    <span class="category-badge"><?php echo htmlspecialchars($artifact['category'] ?? 'N/A'); ?></span>
                    <h1 class="artifact-title"><?php echo htmlspecialchars($artifact['name'] ?? 'Untitled'); ?></h1>
                    <?php if (isset($artifact['additional_message']) && !empty($artifact['additional_message'])): ?>
                        <p class="artifact-description" style="font-style: italic; color: #6c757d; margin-top: 0.5rem;">
                            <?php echo htmlspecialchars($artifact['additional_message']); ?>
                        </p>
                    <?php endif; ?>

                    <!-- Artifact Details Card -->
                    <div class="info-card">
                        <h3>Artifact Details</h3>
                        <div class="detail-row">
                            <span class="detail-label">Material:</span>
                            <span class="detail-value"><?php echo htmlspecialchars($artifact['material'] ?? 'N/A'); ?></span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Origin:</span>
                            <span class="detail-value"><?php echo htmlspecialchars($artifact['origin'] ?? 'N/A'); ?></span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Condition:</span>
                            <span class="detail-value"><?php echo isset($artifact['condition_status']) ? htmlspecialchars($artifact['condition_status']) : 'N/A'; ?></span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Date Added:</span>
                            <span class="detail-value"><?php echo date('F d, Y', strtotime($artifact['date_added'])); ?></span>
                        </div>
                        <?php if (isset($artifact['location_in_museum']) && !empty($artifact['location_in_museum'])): ?>
                        <div class="detail-row">
                            <span class="detail-label">Location:</span>
                            <span class="detail-value"><?php echo htmlspecialchars($artifact['location_in_museum']); ?></span>
                        </div>
                        <?php endif; ?>
                    </div>

                    <!-- Description Card -->
                    <div class="info-card">
                        <h3>Description</h3>
                        <p style="font-size: 1rem; line-height: 1.8; color: var(--color-text-secondary);">
                            <?php echo htmlspecialchars($artifact['description'] ?? 'No description available.'); ?>
                        </p>
                    </div>

                    <!-- Action Buttons -->
                    <div class="action-buttons">
                        <button class="btn-primary" onclick="alert('AR Navigation feature coming soon!')">
                            📍 Locate Me (AR Navigation)
                        </button>
                        <button class="btn-secondary" onclick="window.print()">
                            🖨️ Print Info
                        </button>
                    </div>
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

    <script>
        function changeImage(imageSrc) {
            const mainImage = document.getElementById('mainImage');
            mainImage.style.opacity = '0';
            setTimeout(() => {
                mainImage.src = imageSrc;
                mainImage.style.transition = 'opacity 0.3s ease';
                mainImage.style.opacity = '1';
            }, 150);
        }

        // Mobile Navigation Toggle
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
