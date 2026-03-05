<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title : 'My Reservations'; ?></title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Design System CSS -->
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>public/design-system/css/variables.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>public/design-system/css/typography.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>public/design-system/css/components.css">

    <style>
        :root {
            --color-emerald-green: #284139;
            --color-pale-gold: #f8d794;
            --color-egyptian-earth: #BB6830;
            --success: #27ae60;
            --warning: #e67e22;
            --danger: #c0392b;
            --info: #3498db;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        body {
            font-family: 'Outfit', sans-serif;
            background: linear-gradient(135deg, rgba(40, 65, 57, 0.03) 0%, rgba(248, 215, 148, 0.05) 100%);
            min-height: 100vh;
            position: relative;
        }

        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-image: radial-gradient(circle at 20% 50%, rgba(40, 65, 57, 0.02) 0%, transparent 50%),
                              radial-gradient(circle at 80% 80%, rgba(248, 215, 148, 0.03) 0%, transparent 50%);
            pointer-events: none;
            z-index: 0;
        }

        /* Animations */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes fadeInLeft {
            from { opacity: 0; transform: translateX(-30px); }
            to { opacity: 1; transform: translateX(0); }
        }

        @keyframes shimmer {
            0% { background-position: -1000px 0; }
            100% { background-position: 1000px 0; }
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }

        /* Navbar */
        .navbar {
            background: linear-gradient(135deg, var(--color-emerald-green) 0%, #1a2d28 100%);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
            position: sticky;
            top: 0;
            z-index: 1000;
            backdrop-filter: blur(10px);
        }

        .navbar-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 1.2rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .navbar-brand {
            font-family: 'Playfair Display', serif;
            font-size: 1.6rem;
            font-weight: 700;
            color: var(--color-pale-gold);
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .navbar-brand:hover {
            color: #fff;
        }

        .navbar-menu {
            display: flex;
            align-items: center;
            gap: 2rem;
        }

        .navbar-link {
            color: rgba(248, 215, 148, 0.8);
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
            padding: 0.5rem 1rem;
            border-radius: 8px;
        }

        .navbar-link:hover, .navbar-link.active {
            color: var(--color-pale-gold);
            background: rgba(248, 215, 148, 0.1);
        }

        .navbar-toggler {
            display: none;
            background: transparent;
            border: none;
            cursor: pointer;
            flex-direction: column;
            gap: 4px;
        }

        .navbar-toggler span {
            width: 25px;
            height: 3px;
            background: var(--color-pale-gold);
            border-radius: 3px;
            transition: all 0.3s ease;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 3rem 2rem;
            position: relative;
            z-index: 1;
        }

        .page-header {
            background: linear-gradient(135deg, var(--color-emerald-green) 0%, #1a2d28 100%);
            color: white;
            padding: 4rem 3rem;
            border-radius: 20px;
            margin-bottom: 3rem;
            box-shadow: 0 8px 30px rgba(40, 65, 57, 0.25);
            position: relative;
            overflow: hidden;
            animation: fadeInUp 0.8s ease-out;
        }

        .page-header::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -10%;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(248, 215, 148, 0.15) 0%, transparent 70%);
            border-radius: 50%;
            animation: pulse 6s ease-in-out infinite;
        }

        .page-header::after {
            content: '';
            position: absolute;
            bottom: -30%;
            left: -5%;
            width: 350px;
            height: 350px;
            background: radial-gradient(circle, rgba(187, 104, 48, 0.1) 0%, transparent 70%);
            border-radius: 50%;
        }

        .page-header h1 {
            font-family: 'Playfair Display', serif;
            font-size: 3rem;
            margin-bottom: 0.75rem;
            color: var(--color-pale-gold);
            position: relative;
            z-index: 1;
        }

        .page-header p {
            opacity: 0.95;
            font-size: 1.15rem;
            color: rgba(248, 215, 148, 0.9);
            position: relative;
            z-index: 1;
        }

        .action-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2.5rem;
            flex-wrap: wrap;
            gap: 1.5rem;
        }

        .btn {
            padding: 1rem 2rem;
            border-radius: 12px;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.6rem;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            font-family: 'Outfit', sans-serif;
            font-size: 1rem;
            white-space: nowrap;
        }

        .btn svg {
            flex-shrink: 0;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--color-egyptian-earth) 0%, #a35628 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(187, 104, 48, 0.3);
            position: relative;
            overflow: hidden;
        }

        .btn-primary::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s ease;
        }

        .btn-primary:hover::before {
            left: 100%;
        }

        .btn-primary:hover {
            transform: translateY(-3px) scale(1.02);
            box-shadow: 0 8px 25px rgba(187, 104, 48, 0.45);
        }

        .btn-primary:active {
            transform: translateY(-1px) scale(0.98);
        }

        .btn-danger {
            background: linear-gradient(135deg, #c0392b 0%, #a93226 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(192, 57, 43, 0.3);
            position: relative;
            overflow: hidden;
        }

        .btn-danger::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s ease;
        }

        .btn-danger:hover::before {
            left: 100%;
        }

        .btn-danger:hover {
            transform: translateY(-3px) scale(1.02);
            box-shadow: 0 8px 25px rgba(192, 57, 43, 0.45);
        }

        .btn-danger:active {
            transform: translateY(-1px) scale(0.98);
        }

        .btn-secondary {
            background: rgba(149, 165, 166, 0.2);
            color: rgba(248, 215, 148, 0.9);
            border: 1px solid rgba(248, 215, 148, 0.3);
        }

        .btn-secondary:hover {
            background: rgba(149, 165, 166, 0.3);
        }

        .alert {
            padding: 1.25rem 1.75rem;
            border-radius: 16px;
            margin-bottom: 2rem;
            display: flex;
            align-items: start;
            gap: 1rem;
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            animation: fadeInLeft 0.5s ease-out;
            position: relative;
            overflow: hidden;
        }

        .alert::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 5px;
        }

        .alert svg {
            flex-shrink: 0;
            width: 24px;
            height: 24px;
            filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.1));
        }

        .alert-success {
            background: linear-gradient(135deg, rgba(39, 174, 96, 0.15) 0%, rgba(39, 174, 96, 0.08) 100%);
            color: #1e7e34;
            border: 2px solid rgba(39, 174, 96, 0.3);
        }

        .alert-success::before {
            background: linear-gradient(180deg, #27ae60 0%, #2ecc71 100%);
        }

        .alert-error {
            background: linear-gradient(135deg, rgba(192, 57, 43, 0.15) 0%, rgba(192, 57, 43, 0.08) 100%);
            color: #a93226;
            border: 2px solid rgba(192, 57, 43, 0.3);
        }

        .alert-error::before {
            background: linear-gradient(180deg, #c0392b 0%, #e74c3c 100%);
        }

        .reservations-grid {
            display: grid;
            gap: 2rem;
        }

        .reservation-card {
            background: linear-gradient(135deg, #ffffff 0%, #fefefe 100%);
            border-radius: 20px;
            padding: 2.5rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            border-left: 5px solid var(--color-egyptian-earth);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
            animation: fadeInUp 0.6s ease-out backwards;
        }

        .reservation-card:nth-child(1) { animation-delay: 0.1s; }
        .reservation-card:nth-child(2) { animation-delay: 0.2s; }
        .reservation-card:nth-child(3) { animation-delay: 0.3s; }
        .reservation-card:nth-child(4) { animation-delay: 0.4s; }

        .reservation-card::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -10%;
            width: 250px;
            height: 250px;
            background: radial-gradient(circle, rgba(248, 215, 148, 0.12) 0%, transparent 70%);
            border-radius: 50%;
            transition: all 0.4s ease;
        }

        .reservation-card::after {
            content: '';
            position: absolute;
            bottom: 0;
            right: 0;
            width: 100px;
            height: 100px;
            background: url('data:image/svg+xml,<svg width="100" height="100" xmlns="http://www.w3.org/2000/svg"><path d="M0 50L50 0L100 50L50 100Z" fill="rgba(40,65,57,0.02)"/></svg>');
            opacity: 0.6;
        }

        .reservation-card:hover {
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
            transform: translateY(-4px);
        }

        .reservation-header {
            display: flex;
            justify-content: space-between;
            align-items: start;
            margin-bottom: 2rem;
            flex-wrap: wrap;
            gap: 1.5rem;
            position: relative;
            z-index: 1;
        }

        .reservation-title {
            font-family: 'Playfair Display', serif;
            font-size: 1.75rem;
            color: var(--color-emerald-green);
            margin-bottom: 0.5rem;
            font-weight: 700;
        }

        .reservation-id {
            font-size: 0.95rem;
            color: #95a5a6;
            font-weight: 500;
        }

        .status-badge {
            padding: 0.65rem 1.25rem;
            border-radius: 25px;
            font-size: 0.85rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.1);
        }

        .status-pending { 
            background: linear-gradient(135deg, #f39c12 0%, #e67e22 100%);
            color: white;
        }
        .status-approved { 
            background: linear-gradient(135deg, #2ecc71 0%, #27ae60 100%);
            color: white;
        }
        .status-cancelled_early { 
            background: linear-gradient(135deg, #bdc3c7 0%, #95a5a6 100%);
            color: white;
        }
        .status-cancelled_late { 
            background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%);
            color: white;
        }
        .status-no_show { 
            background: linear-gradient(135deg, #9b59b6 0%, #8e44ad 100%);
            color: white;
        }
        .status-completed { 
            background: linear-gradient(135deg, #1abc9c 0%, #16a085 100%);
            color: white;
        }

        .reservation-details {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
            padding: 2rem;
            background: linear-gradient(135deg, rgba(40, 65, 57, 0.04) 0%, rgba(248, 215, 148, 0.06) 100%);
            border-radius: 16px;
            position: relative;
            z-index: 1;
        }

        .detail-item {
            display: flex;
            flex-direction: column;
            position: relative;
            padding-left: 2.5rem;
        }

        .detail-item::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            width: 32px;
            height: 32px;
            background: linear-gradient(135deg, rgba(40, 65, 57, 0.1) 0%, rgba(248, 215, 148, 0.15) 100%);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .detail-label {
            font-size: 0.85rem;
            color: #95a5a6;
            margin-bottom: 0.5rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .detail-value {
            font-size: 1.2rem;
            font-weight: 700;
            color: var(--color-emerald-green);
        }

        .reservation-actions {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
            position: relative;
            z-index: 1;
        }

        .reservation-note {
            margin-top: 1.5rem;
            padding: 1.25rem;
            background: linear-gradient(135deg, rgba(40, 65, 57, 0.06) 0%, rgba(248, 215, 148, 0.08) 100%);
            border-left: 4px solid var(--color-pale-gold);
            border-radius: 12px;
            font-style: italic;
            color: #555;
            position: relative;
            z-index: 1;
        }

        .empty-state {
            text-align: center;
            padding: 5rem 3rem;
            background: linear-gradient(135deg, #ffffff 0%, #fefefe 100%);
            border-radius: 20px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            position: relative;
            overflow: hidden;
            animation: fadeInUp 0.8s ease-out;
        }

        .empty-state::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 300px;
            height: 300px;
            background: radial-gradient(circle, rgba(40, 65, 57, 0.03) 0%, transparent 70%);
            border-radius: 50%;
            animation: pulse 4s ease-in-out infinite;
        }

        .empty-state svg {
            width: 100px;
            height: 100px;
            margin-bottom: 2rem;
            opacity: 0.5;
            color: var(--color-emerald-green);
            filter: drop-shadow(0 4px 8px rgba(40, 65, 57, 0.15));
            position: relative;
            z-index: 1;
        }

        .empty-state h3 {
            font-family: 'Playfair Display', serif;
            color: var(--color-emerald-green);
            font-size: 2rem;
            margin-bottom: 1rem;
            position: relative;
            z-index: 1;
        }

        .empty-state p {
            color: #7f8c8d;
            font-size: 1.1rem;
            position: relative;
            z-index: 1;
        }

        .policy-info {
            background: linear-gradient(135deg, #fff9e6 0%, #fef5e7 100%);
            border-left: 5px solid #e67e22;
            padding: 1.25rem 1.5rem 1.25rem 3.5rem;
            border-radius: 12px;
            margin-top: 1.5rem;
            font-size: 0.95rem;
            color: #856404;
            box-shadow: 0 3px 12px rgba(230, 126, 34, 0.15);
            position: relative;
            z-index: 1;
        }

        .policy-info::before {
            content: '⚠️';
            position: absolute;
            left: 1.25rem;
            top: 50%;
            transform: translateY(-50%);
            font-size: 1.5rem;
        }

        footer {
            background: linear-gradient(180deg, rgba(40, 65, 57, 0.03) 0%, rgba(248, 215, 148, 0.05) 100%);
            padding: 3rem 2rem 2rem;
            border-top: 2px solid rgba(40, 65, 57, 0.1);
            margin-top: 5rem;
        }

        footer .container {
            padding: 2rem 0 0;
            border-top: 1px solid rgba(40, 65, 57, 0.1);
            text-align: center;
        }

        footer p {
            color: var(--color-emerald-green);
            font-size: 0.95rem;
            opacity: 0.7;
        }

        @media (max-width: 968px) {
            .navbar-menu {
                display: none;
                position: absolute;
                top: 100%;
                left: 0;
                right: 0;
                background: linear-gradient(135deg, var(--color-emerald-green) 0%, #1a2d28 100%);
                flex-direction: column;
                padding: 1rem;
                box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
            }

            .navbar-menu.active {
                display: flex;
            }

            .navbar-toggler {
                display: flex;
            }

            .page-header h1 {
                font-size: 2.2rem;
            }

            .container {
                padding: 2rem 1.5rem;
            }
        }

        @media (max-width: 768px) {
            .page-header {
                padding: 3rem 2rem;
            }

            .page-header h1 {
                font-size: 2rem;
            }

            .reservation-card {
                padding: 1.75rem;
            }

            .reservation-details {
                grid-template-columns: 1fr;
                padding: 1.5rem;
            }

            .reservation-title {
                font-size: 1.4rem;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="navbar-container">
            <a href="<?php echo BASE_URL; ?>" class="navbar-brand">OrMin Heritage Museum</a>
            <button class="navbar-toggler" id="navbarToggle"><span></span><span></span><span></span></button>
            <div class="navbar-menu" id="navbarMenu">
                <a href="<?php echo BASE_URL; ?>" class="navbar-link">Home</a>
                <a href="<?php echo BASE_URL; ?>artifacts" class="navbar-link">Artifacts</a>
                <a href="<?php echo BASE_URL; ?>my-reservations" class="navbar-link active">My Reservations</a>
                <a href="<?php echo BASE_URL; ?>group-reservation/logout" class="btn-secondary">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="page-header">
            <h1>My Reservations</h1>
            <p>Manage your group visit reservations to OrMin Heritage Museum</p>
        </div>

        <?php if (!empty($success)): ?>
            <div class="alert alert-success">
                <svg width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span>Reservation submitted successfully! You'll receive a confirmation email once approved.</span>
            </div>
        <?php endif; ?>

        <?php if (isset($flash_success) && $flash_success): ?>
            <div class="alert alert-success">
                <svg width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span><?php echo $flash_success; ?></span>
            </div>
        <?php endif; ?>

        <?php if (isset($flash_error) && $flash_error): ?>
            <div class="alert alert-error">
                <svg width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span><?php echo $flash_error; ?></span>
            </div>
        <?php endif; ?>

        <div class="action-bar">
            <div>
                <h2 style="color: var(--color-emerald-green); font-family: 'Playfair Display', serif; font-size: 2rem; font-weight: 700;">Your Reservations</h2>
            </div>
            <a href="<?php echo BASE_URL; ?>group-reservation" class="btn btn-primary">
                <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                    <path d="M12 5v14m7-7H5"/>
                </svg>
                New Reservation
            </a>
        </div>

        <?php if (!empty($reservations)): ?>
            <div class="reservations-grid">
                <?php foreach ($reservations as $reservation): ?>
                    <div class="reservation-card">
                        <div class="reservation-header">
                            <div>
                                <h3 class="reservation-title"><?php echo htmlspecialchars($reservation['organization_name']); ?></h3>
                                <p class="reservation-id">Reservation #<?php echo $reservation['id']; ?></p>
                            </div>
                            <?php 
                            $status_class = 'status-' . $reservation['status'];
                            $status_label = ucwords(str_replace('_', ' ', $reservation['status']));
                            ?>
                            <span class="status-badge <?php echo $status_class; ?>">
                                <?php echo $status_label; ?>
                            </span>
                        </div>

                        <div class="reservation-details">
                            <div class="detail-item">
                                <span class="detail-label">Visit Date</span>
                                <span class="detail-value"><?php echo date('F j, Y', strtotime($reservation['visit_date'])); ?></span>
                            </div>
                            <div class="detail-item">
                                <span class="detail-label">Time Slot</span>
                                <span class="detail-value"><?php echo date('g:i A', strtotime($reservation['visit_time'])); ?></span>
                            </div>
                            <div class="detail-item">
                                <span class="detail-label">Visitors</span>
                                <span class="detail-value"><?php echo $reservation['visitors_count']; ?> people</span>
                            </div>
                            <div class="detail-item">
                                <span class="detail-label">Submitted</span>
                                <span class="detail-value"><?php echo date('M j, Y', strtotime($reservation['created_at'])); ?></span>
                            </div>
                        </div>

                        <?php if (!empty($reservation['note'])): ?>
                            <div class="reservation-note">
                                <strong>Note:</strong> <?php echo htmlspecialchars($reservation['note']); ?>
                            </div>
                        <?php endif; ?>

                        <?php if (in_array($reservation['status'], ['pending', 'approved'])): ?>
                            <?php
                            // Calculate if cancellation is still allowed
                            $visit_datetime = strtotime($reservation['visit_date'] . ' ' . $reservation['visit_time']);
                            $hours_until_visit = ($visit_datetime - time()) / 3600;
                            $can_cancel = $hours_until_visit > 0; // Can cancel if visit hasn't passed
                            ?>
                            
                            <div class="reservation-actions">
                                <?php if ($can_cancel): ?>
                                    <a href="<?php echo BASE_URL; ?>group-reservation/cancel/<?php echo $reservation['id']; ?>" 
                                       class="btn btn-danger">
                                        Cancel Reservation
                                    </a>
                                <?php else: ?>
                                    <button class="btn btn-secondary" disabled>
                                        Cannot Cancel (Visit time passed)
                                    </button>
                                <?php endif; ?>
                            </div>

                            <?php if ($can_cancel && $hours_until_visit < $cancellation_hours): ?>
                                <div class="policy-info">
                                    ⚠️ <strong>Late Cancellation Warning:</strong> Cancelling now will incur a penalty as it's within <?php echo $cancellation_hours; ?> hours of your visit.
                                </div>
                            <?php endif; ?>
                        <?php endif; ?>

                        <?php if ($reservation['status'] == 'cancelled_late' && $reservation['penalty_applied']): ?>
                            <div class="policy-info">
                                💳 A late cancellation penalty of ₱<?php echo number_format($reservation['penalty_amount'], 2); ?> has been applied.
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
                <h3>No Reservations Yet</h3>
                <p style="color: #7f8c8d; margin-bottom: 2.5rem; font-size: 1.05rem;">You haven't made any group reservations. Start by creating your first reservation!</p>
            </div>
        <?php endif; ?>
    </div>

    <footer>
        <div class="container">
            <p>&copy; <?php echo date('Y'); ?> OrMin Heritage Museum. All rights reserved.</p>
        </div>
    </footer>

    <script>
        const navbarToggle = document.getElementById('navbarToggle');
        const navbarMenu = document.getElementById('navbarMenu');
        if (navbarToggle && navbarMenu) {
            navbarToggle.addEventListener('click', function() {
                navbarMenu.classList.toggle('active');
                navbarToggle.classList.toggle('active');
            });
        }
    </script>
</body>
</html>
