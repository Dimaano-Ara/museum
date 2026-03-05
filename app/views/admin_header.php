<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title : 'Admin - OrMin Heritage Museum'; ?></title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Outfit:wght@300;400;500;600&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --color-emerald-green: #1C2B27;
            --color-emerald-mid: #284139;
            --color-egyptian-earth: #BB6830;
            --color-pale-gold: #C9A96E;
            --color-surface: #ffffff;
            --color-bg: #F4F6F5;
            --color-border: #E3E7E5;
            --color-text-primary: #1C2B27;
            --color-text-secondary: #6B7B78;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Outfit', sans-serif;
            background: var(--color-bg);
            color: var(--color-text-primary);
            -webkit-font-smoothing: antialiased;
        }
        
        .admin-layout {
            display: flex;
            min-height: 100vh;
        }
        
        /* ── Sidebar ─────────────────────────────── */
        .sidebar {
            width: 260px;
            background: var(--color-emerald-green);
            position: fixed;
            height: 100vh;
            overflow-y: auto;
            z-index: 100;
            display: flex;
            flex-direction: column;
        }
        
        .sidebar-header {
            padding: 1.75rem 1.5rem 1.25rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.07);
        }
        
        .sidebar-header h2 {
            font-family: 'Playfair Display', serif;
            color: #ffffff;
            font-size: 1.15rem;
            font-weight: 600;
            letter-spacing: -0.01em;
            margin-bottom: 0.2rem;
            line-height: 1.3;
        }
        
        .sidebar-header p {
            color: rgba(255, 255, 255, 0.4);
            font-size: 0.72rem;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            font-weight: 500;
        }
        
        .sidebar-nav {
            padding: 1rem 0.75rem;
            flex: 1;
        }

        .sidebar-nav-label {
            font-size: 0.65rem;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: rgba(255, 255, 255, 0.3);
            font-weight: 600;
            padding: 0.75rem 0.75rem 0.4rem;
        }
        
        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.65rem 0.75rem;
            color: rgba(255, 255, 255, 0.65);
            text-decoration: none;
            border-radius: 8px;
            transition: all 0.15s ease;
            font-weight: 500;
            font-size: 0.875rem;
            margin-bottom: 0.2rem;
        }

        .sidebar-link svg {
            flex-shrink: 0;
            opacity: 0.75;
            transition: opacity 0.15s ease;
        }
        
        .sidebar-link.active {
            background: rgba(255, 255, 255, 0.1);
            color: #ffffff;
        }

        .sidebar-link.active svg {
            opacity: 1;
        }
        
        .sidebar-link:hover {
            background: rgba(255, 255, 255, 0.07);
            color: rgba(255, 255, 255, 0.9);
        }

        .sidebar-link:hover svg {
            opacity: 1;
        }
        
        .sidebar-footer {
            border-top: 1px solid rgba(255, 255, 255, 0.07);
            padding: 0.75rem;
        }
        
        /* ── Main Content ────────────────────────── */
        .admin-content {
            flex: 1;
            margin-left: 260px;
            padding: 2rem;
            min-height: 100vh;
        }
        
        /* ── Top Bar ─────────────────────────────── */
        .admin-topbar {
            background: var(--color-surface);
            padding: 1.25rem 1.75rem;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.06), 0 1px 2px rgba(0, 0, 0, 0.04);
            margin-bottom: 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border: 1px solid var(--color-border);
        }
        
        .admin-topbar h1 {
            font-family: 'Playfair Display', serif;
            color: var(--color-text-primary);
            font-size: 1.6rem;
            font-weight: 600;
            margin: 0;
            letter-spacing: -0.02em;
        }
        
        .admin-topbar p {
            color: var(--color-text-secondary);
            margin-top: 0.2rem;
            font-size: 0.875rem;
        }
        
        .user-info {
            display: flex;
            align-items: center;
            gap: 0.875rem;
        }
        
        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: var(--color-emerald-green);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            font-size: 0.95rem;
            font-family: 'Outfit', sans-serif;
        }
        
        .user-details {
            text-align: right;
        }
        
        .user-name {
            font-weight: 600;
            color: var(--color-text-primary);
            font-size: 0.9rem;
        }
        
        .user-role {
            font-size: 0.7rem;
            color: var(--color-text-secondary);
            text-transform: uppercase;
            letter-spacing: 0.8px;
            font-weight: 500;
        }
        
        /* ── Stats Grid ──────────────────────────── */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 1.25rem;
            margin-bottom: 2rem;
        }
        
        .stats-card {
            background: var(--color-surface);
            border-radius: 12px;
            padding: 1.5rem 1.75rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.06), 0 1px 2px rgba(0, 0, 0, 0.04);
            border: 1px solid var(--color-border);
            transition: box-shadow 0.2s ease;
            display: flex;
            align-items: center;
            gap: 1.25rem;
        }
        
        .stats-card:hover {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }
        
        .stats-icon {
            width: 52px;
            height: 52px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #F0F4F2;
            border-radius: 10px;
            flex-shrink: 0;
            color: var(--color-emerald-mid);
        }
        
        .stats-value {
            font-family: 'Playfair Display', serif;
            font-size: 2.25rem;
            font-weight: 700;
            color: var(--color-text-primary);
            line-height: 1;
            margin-bottom: 0.35rem;
        }
        
        .stats-label {
            color: var(--color-text-secondary);
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        /* ── Mini Stats Cards ────────────────────── */
        .stats-card-mini {
            background: var(--color-surface);
            border-radius: 10px;
            padding: 1.25rem 1.5rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
            border: 1px solid var(--color-border);
            transition: box-shadow 0.2s ease;
        }
        
        .stats-card-mini:hover {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.07);
        }
        
        .stats-label-mini {
            color: var(--color-text-secondary);
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 0.5rem;
        }
        
        .stats-value-mini {
            font-family: 'Playfair Display', serif;
            font-size: 1.75rem;
            font-weight: 700;
            color: var(--color-text-primary);
            line-height: 1;
        }
        
        /* ── Forms ───────────────────────────────── */
        input[type="text"]:focus,
        select:focus {
            outline: none;
            border-color: var(--color-emerald-mid) !important;
            box-shadow: 0 0 0 3px rgba(40, 65, 57, 0.1);
        }
        
        /* ── Buttons ─────────────────────────────── */
        .btn-danger {
            background: #DC2626;
            color: white;
            border: none;
            border-radius: 8px;
            padding: 0.5rem 1rem;
            font-family: 'Outfit', sans-serif;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.15s ease;
            text-decoration: none;
            display: inline-block;
            font-size: 0.875rem;
        }
        
        .btn-danger:hover {
            background: #B91C1C;
        }
        
        .card {
            background: var(--color-surface);
            border-radius: 12px;
            padding: 1.75rem 2rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.06), 0 1px 2px rgba(0, 0, 0, 0.04);
            border: 1px solid var(--color-border);
            margin-bottom: 2rem;
        }
        
        .card h2 {
            font-family: 'Playfair Display', serif;
            color: var(--color-text-primary);
            font-size: 1.35rem;
            margin-bottom: 1.5rem;
            font-weight: 600;
            letter-spacing: -0.01em;
        }
        
        /* Buttons */
        .btn-primary {
            padding: 0.75rem 1.5rem;
            background: var(--color-emerald-mid);
            color: white;
            border: none;
            border-radius: 8px;
            font-family: 'Outfit', sans-serif;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.15s ease, box-shadow 0.15s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            text-align: center;
            font-size: 0.875rem;
        }
        
        .btn-primary:hover {
            background: #1C2B27;
            box-shadow: 0 2px 8px rgba(40, 65, 57, 0.2);
        }
        
        .btn-secondary {
            padding: 0.75rem 1.5rem;
            background: var(--color-surface);
            color: var(--color-emerald-mid);
            border: 1.5px solid var(--color-border);
            border-radius: 8px;
            font-family: 'Outfit', sans-serif;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.15s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            text-align: center;
            font-size: 0.875rem;
        }
        
        .btn-secondary:hover {
            background: #F0F4F2;
            border-color: var(--color-emerald-mid);
            color: var(--color-emerald-mid);
        }
        
        .btn-small {
            padding: 0.4rem 0.875rem;
            font-size: 0.8rem;
        }
        
        .btn-large {
            padding: 0.875rem 1.5rem;
            font-size: 0.9rem;
        }
        
        /* ── Table ───────────────────────────────── */
        .data-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
        }
        
        .data-table thead {
            background: #F7F9F8;
        }
        
        .data-table th {
            padding: 0.875rem 1.25rem;
            text-align: left;
            color: var(--color-text-secondary);
            font-weight: 600;
            font-size: 0.72rem;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            border-bottom: 1px solid var(--color-border);
        }
        
        .data-table th:first-child { border-top-left-radius: 8px; }
        .data-table th:last-child { border-top-right-radius: 8px; }
        
        .data-table td {
            padding: 1rem 1.25rem;
            border-bottom: 1px solid #F0F2F1;
            font-size: 0.9rem;
            color: var(--color-text-primary);
        }
        
        .data-table tbody tr {
            transition: background 0.1s ease;
        }
        
        .data-table tbody tr:hover {
            background: #FAFBFA;
        }
        
        /* ── Badges ──────────────────────────────── */
        .badge {
            padding: 0.3rem 0.75rem;
            border-radius: 100px;
            font-size: 0.7rem;
            font-weight: 600;
            display: inline-block;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }
        
        .badge-success {
            background: #ECFDF5;
            color: #059669;
            border: 1px solid #A7F3D0;
        }
        
        .badge-warning {
            background: #FFFBEB;
            color: #D97706;
            border: 1px solid #FDE68A;
        }
        .badge-pending {
            background: #FFFBEB;
            color: #D97706;
            border: 1px solid #FDE68A;
        }
        .badge-draft {
            background: #F3F4F6;
            color: #6B7280;
            border: 1px solid #E5E7EB;
        }
        
        /* ── Responsive ──────────────────────────── */
        @media (max-width: 968px) {
            .sidebar { transform: translateX(-100%); }
            .admin-content { margin-left: 0; padding: 1.25rem; }
            .stats-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <div class="admin-layout">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <h2>OrMin Heritage<br>Museum</h2>
                <p>Admin Panel</p>
            </div>
            
            <nav class="sidebar-nav">
                <?php 
                $current_path = $_SERVER['REQUEST_URI'];
                $current_path = str_replace('/app-dev hihi/', '', $current_path);
                $current_path = trim($current_path, '/');
                ?>
                <div class="sidebar-nav-label">Main</div>
                <a href="<?php echo BASE_URL; ?>admin" class="sidebar-link <?php echo ($current_path == 'admin' || $current_path == 'admin/dashboard') ? 'active' : ''; ?>">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
                    Dashboard
                </a>
                <a href="<?php echo BASE_URL; ?>admin/artifacts" class="sidebar-link <?php echo (strpos($current_path, 'admin/artifact') !== false) ? 'active' : ''; ?>">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/></svg>
                    Manage Artifacts
                </a>
                <a href="<?php echo BASE_URL; ?>admin/qr-codes" class="sidebar-link <?php echo (strpos($current_path, 'admin/qr') !== false) ? 'active' : ''; ?>">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="5" height="5" rx="0.5"/><rect x="16" y="3" width="5" height="5" rx="0.5"/><rect x="3" y="16" width="5" height="5" rx="0.5"/><rect x="4.5" y="4.5" width="2" height="2" fill="currentColor" stroke="none"/><rect x="17.5" y="4.5" width="2" height="2" fill="currentColor" stroke="none"/><rect x="4.5" y="17.5" width="2" height="2" fill="currentColor" stroke="none"/><path d="M16 16h2v2h-2z" fill="currentColor" stroke="none"/><path d="M16 20h2"/><path d="M20 16v2"/><path d="M20 20h1"/></svg>
                    QR Codes
                </a>

                <div class="sidebar-nav-label" style="margin-top:0.5rem;">Operations</div>
                <a href="<?php echo BASE_URL; ?>admin/group-reservations" class="sidebar-link <?php echo (strpos($current_path, 'admin/group-reservations') !== false) ? 'active' : ''; ?>">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                    Group Reservations
                </a>
                <a href="<?php echo BASE_URL; ?>admin/remarks" class="sidebar-link <?php echo (strpos($current_path, 'admin/remark') !== false) ? 'active' : ''; ?>">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14c0 1.1.9 2 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                    Daily Remarks
                </a>
                <a href="<?php echo BASE_URL; ?>admin/reports" class="sidebar-link <?php echo (strpos($current_path, 'admin/report') !== false) ? 'active' : ''; ?>">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>
                    Reports
                </a>
            </nav>
            
            <div class="sidebar-footer">
                <a href="<?php echo BASE_URL; ?>auth/logout" class="sidebar-link">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                    Logout
                </a>
            </div>
        </aside>
        
        <!-- Main Content -->
        <main class="admin-content">
