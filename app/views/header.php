<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title : 'OrMin Heritage Museum'; ?></title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Outfit:wght@300;400;500;600&display=swap" rel="stylesheet">
    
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
        
        html { scroll-behavior: smooth; }
        
        body {
            font-family: 'Outfit', sans-serif;
            background-color: #FAFAF8;
            color: #1C2B27;
            line-height: 1.6;
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
        }
        
        .main-content {
            min-height: calc(100vh - 200px);
        }
        
        /* ── Navbar ──────────────────────────────── */
        .navbar {
            background: #1C2B27;
            position: sticky;
            top: 0;
            z-index: 1000;
            border-bottom: 1px solid rgba(255,255,255,0.06);
        }
        
        .navbar-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 2rem;
            height: 64px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        
        .navbar-brand {
            font-family: 'Playfair Display', serif;
            font-size: 1.2rem;
            font-weight: 600;
            color: #ffffff !important;
            text-decoration: none;
            letter-spacing: -0.01em;
        }
        
        .navbar-menu {
            display: flex;
            align-items: center;
            gap: 0.25rem;
            list-style: none;
            margin: 0;
            padding: 0;
        }
        
        .navbar-link {
            font-size: 0.875rem;
            font-weight: 500;
            color: rgba(255,255,255,0.7) !important;
            text-decoration: none;
            padding: 0.5rem 0.875rem;
            border-radius: 6px;
            transition: color 0.15s ease, background 0.15s ease;
        }
        
        .navbar-link:hover {
            color: #ffffff !important;
            background: rgba(255,255,255,0.08);
        }
        
        .navbar-link.active {
            color: #ffffff !important;
            background: rgba(255,255,255,0.1);
        }

        .navbar-cta {
            background: #C9A96E;
            color: #1C2B27 !important;
            font-weight: 600;
            font-size: 0.82rem;
            padding: 0.45rem 1.1rem;
            border-radius: 6px;
            text-decoration: none;
            transition: background 0.15s ease;
            letter-spacing: 0.01em;
            margin-left: 0.5rem;
        }
        
        .navbar-cta:hover {
            background: #B8944F;
        }
        
        .navbar-toggler {
            display: none;
            flex-direction: column;
            gap: 4px;
            background: transparent;
            border: none;
            cursor: pointer;
            padding: 4px;
        }
        
        .navbar-toggler span {
            width: 22px;
            height: 2px;
            background-color: rgba(255,255,255,0.8);
            display: block;
            transition: all 0.2s ease;
        }

        @media (max-width: 768px) {
            .navbar-menu {
                display: none;
                position: absolute;
                top: 64px;
                left: 0;
                right: 0;
                background: #1C2B27;
                flex-direction: column;
                align-items: stretch;
                padding: 0.75rem;
                gap: 0.25rem;
                border-bottom: 1px solid rgba(255,255,255,0.06);
            }
            .navbar-menu.active { display: flex; }
            .navbar-toggler { display: flex; }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="navbar-container">
            <a href="<?php echo BASE_URL; ?>" class="navbar-brand">
                OrMin Heritage Museum
            </a>
            
            <button class="navbar-toggler" id="navbarToggle">
                <span></span>
                <span></span>
                <span></span>
            </button>
            
            <div class="navbar-menu" id="navbarMenu">
                <?php 
                $current_path = $_SERVER['REQUEST_URI'];

                $current_path = str_replace('/app-dev hihi/', '', $current_path);
                $current_path = trim($current_path, '/');
                ?>
                <a href="<?php echo BASE_URL; ?>" class="navbar-link <?php echo (empty($current_path) || $current_path == 'index.php') ? 'active' : ''; ?>">Home</a>
                <a href="<?php echo BASE_URL; ?>artifacts" class="navbar-link <?php echo (strpos($current_path, 'artifact') !== false) ? 'active' : ''; ?>">Artifacts</a>
                <a href="<?php echo BASE_URL; ?>about" class="navbar-link <?php echo ($current_path == 'about') ? 'active' : ''; ?>">About</a>
                <a href="<?php echo BASE_URL; ?>contact" class="navbar-link <?php echo ($current_path == 'contact') ? 'active' : ''; ?>">Contact</a>
                <a href="<?php echo BASE_URL; ?>group-reservation" class="navbar-link <?php echo ($current_path == 'group-reservation') ? 'active' : ''; ?>">Group Reservation</a>
                <a href="<?php echo BASE_URL; ?>scan" class="navbar-cta">Scan QR Code</a>
            </div>
        </div>
    </nav>
    
    <main class="main-content">
