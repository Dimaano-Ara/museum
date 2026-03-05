<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title : 'Group Reservation - OrMin Heritage Museum'; ?></title>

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
            --primary-green: #284139;
            --primary-gold: #f8d794;
            --success-green: #0b4d33;
            --error-red: #b02a37;
            --text-primary: #2c3e50;
            --text-secondary: #6c757d;
            --border-light: rgba(40, 65, 57, 0.12);
            --shadow-sm: 0 2px 8px rgba(0, 0, 0, 0.04);
            --shadow-md: 0 4px 16px rgba(0, 0, 0, 0.08);
            --shadow-lg: 0 12px 40px rgba(0, 0, 0, 0.12);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        body { 
            font-family: 'Outfit', sans-serif; 
            background: linear-gradient(135deg, #f8f9f8 0%, #ffffff 50%, #f5f6f5 100%); 
            color: var(--text-primary);
            line-height: 1.6;
            min-height: 100vh;
        }

        /* Hero Header */
        .hero-header { 
            background: linear-gradient(135deg, var(--primary-green) 0%, #1e3a32 100%); 
            padding: 5rem 2rem 4rem; 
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
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120"><path d="M0,0V46.29c47.79,22.2,103.59,32.17,158,28,70.36-5.37,136.33-33.31,206.8-37.5C438.64,32.43,512.34,53.67,583,72.05c69.27,18,138.3,24.88,209.4,13.08,36.15-6,69.85-17.84,104.45-29.34C989.49,25,1113-14.29,1200,52.47V0Z" opacity=".1" fill="%23ffffff"/></svg>') no-repeat bottom;
            background-size: 100% 60px;
            opacity: 0.1;
        }

        .hero-header h1 { 
            font-family: 'Playfair Display', serif; 
            font-size: 3.2rem; 
            font-weight: 700;
            color: var(--primary-gold); 
            margin-bottom: 0.75rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
            position: relative;
            z-index: 1;
        }

        .hero-header p { 
            color: rgba(248,215,148,0.95); 
            font-size: 1.15rem; 
            max-width: 700px; 
            margin: 0 auto;
            position: relative;
            z-index: 1;
            font-weight: 400;
        }

        /* Container */
        .container { 
            max-width: 1100px; 
            margin: 0 auto; 
            padding: 3rem 2rem 4rem; 
            position: relative;
            z-index: 10;
        }

        /* Card Styles */
        .card { 
            background: white; 
            border-radius: 24px; 
            padding: 3rem; 
            box-shadow: var(--shadow-lg);
            border: 1px solid rgba(40, 65, 57, 0.08);
            position: relative;
            overflow: hidden;
        }

        .card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 6px;
            height: 100%;
            background: linear-gradient(180deg, var(--primary-green) 0%, var(--primary-gold) 100%);
        }

        /* Info Banner */
        .info-banner {
            background: linear-gradient(135deg, #e6f6ef 0%, #f0f9f5 100%);
            border-left: 4px solid var(--primary-green);
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 2rem;
        }

        .info-banner h3 {
            color: var(--primary-green);
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 0.75rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .info-banner ul {
            list-style: none;
            padding-left: 0;
        }

        .info-banner li {
            padding: 0.4rem 0;
            color: var(--text-secondary);
            display: flex;
            align-items: start;
            gap: 0.5rem;
        }

        .info-banner li::before {
            content: '✓';
            color: var(--success-green);
            font-weight: bold;
            flex-shrink: 0;
        }

        /* Form Styles */
        .form-section {
            margin-bottom: 2rem;
        }

        .form-section-title {
            font-family: 'Playfair Display', serif;
            font-size: 1.5rem;
            color: var(--primary-green);
            margin-bottom: 1.5rem;
            padding-bottom: 0.75rem;
            border-bottom: 2px solid rgba(40, 65, 57, 0.1);
        }

        .form-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 1.5rem;
        }

        .form-group { 
            margin-bottom: 1.5rem; 
        }

        .form-label { 
            display: block; 
            color: var(--primary-green); 
            font-weight: 600; 
            margin-bottom: 0.625rem;
            font-size: 0.95rem;
            letter-spacing: 0.01em;
        }

        .form-label .required {
            color: var(--error-red);
            margin-left: 0.25rem;
        }

        .form-input, .form-textarea, .form-select { 
            width: 100%; 
            padding: 0.875rem 1.125rem; 
            border-radius: 12px; 
            border: 2px solid var(--border-light); 
            font-size: 1rem;
            font-family: 'Outfit', sans-serif;
            transition: all 0.3s ease;
            background: white;
        }

        .form-input:focus, .form-textarea:focus, .form-select:focus { 
            outline: none; 
            border-color: var(--primary-green); 
            box-shadow: 0 0 0 4px rgba(40, 65, 57, 0.08); 
        }

        .form-input:hover, .form-textarea:hover, .form-select:hover {
            border-color: rgba(40, 65, 57, 0.25);
        }

        .form-textarea {
            min-height: 120px;
            resize: vertical;
        }

        .input-error { 
            border-color: var(--error-red) !important; 
            box-shadow: 0 0 0 4px rgba(231, 76, 60, 0.06); 
        }

        .field-error-message { 
            color: var(--error-red); 
            font-size: 0.875rem; 
            margin-top: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.375rem;
        }

        .field-hint {
            display: block;
            margin-top: 0.5rem;
            color: var(--text-secondary);
            font-size: 0.875rem;
        }

        /* Time Slot Selector */
        .time-slots {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-top: 0.75rem;
        }

        .time-slot-option {
            position: relative;
        }

        .time-slot-radio {
            position: absolute;
            opacity: 0;
        }

        .time-slot-label {
            display: block;
            padding: 1rem 1.25rem;
            border: 2px solid var(--border-light);
            border-radius: 12px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            background: white;
            font-weight: 500;
        }

        .time-slot-label:hover {
            border-color: var(--primary-green);
            background: rgba(40, 65, 57, 0.02);
            transform: translateY(-2px);
            box-shadow: var(--shadow-sm);
        }

        .time-slot-radio:checked + .time-slot-label {
            border-color: var(--primary-green);
            background: linear-gradient(135deg, rgba(40, 65, 57, 0.08) 0%, rgba(40, 65, 57, 0.04) 100%);
            font-weight: 600;
            color: var(--primary-green);
        }

        .time-slot-radio:disabled + .time-slot-label {
            opacity: 0.4;
            cursor: not-allowed;
            background: #f5f5f5;
        }

        .time-slot-label .slot-time {
            font-size: 1.1rem;
            display: block;
            margin-bottom: 0.25rem;
        }

        .time-slot-label .slot-status {
            font-size: 0.8rem;
            color: var(--text-secondary);
        }

        .time-slot-radio:disabled + .time-slot-label .slot-status {
            color: var(--error-red);
        }

        /* Button Styles */
        .btn-primary { 
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            padding: 1rem 2.5rem; 
            background: linear-gradient(135deg, var(--primary-green) 0%, #1e3a32 100%); 
            color: white; 
            border-radius: 12px; 
            border: none; 
            cursor: pointer; 
            font-weight: 600;
            font-size: 1.05rem;
            transition: all 0.3s ease;
            box-shadow: var(--shadow-md);
            letter-spacing: 0.02em;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(40, 65, 57, 0.25);
        }

        .btn-primary:active {
            transform: translateY(0);
        }

        .btn-primary:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
        }

        /* Notice Styles */
        .notice { 
            padding: 1.25rem 1.5rem; 
            border-radius: 12px; 
            margin-bottom: 2rem;
            display: flex;
            align-items: start;
            gap: 1rem;
            animation: slideIn 0.4s ease;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .notice.success { 
            background: linear-gradient(135deg, #e6f6ef 0%, #f0f9f5 100%); 
            color: var(--success-green); 
            border: 2px solid rgba(11, 77, 51, 0.2);
        }

        .notice.error { 
            background: linear-gradient(135deg, #fdecea 0%, #fef5f5 100%); 
            color: var(--error-red); 
            border: 2px solid rgba(176, 42, 55, 0.2);
        }

        /* Modal Styles */
        .modal-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.6);
            z-index: 2000;
            align-items: center;
            justify-content: center;
            backdrop-filter: blur(4px);
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .modal-content {
            background: white;
            padding: 2rem;
            border-radius: 16px;
            max-width: 520px;
            width: 90%;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            animation: slideUp 0.3s ease;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .modal-content h3 {
            margin-top: 0;
            color: var(--primary-green);
            font-family: 'Playfair Display', serif;
            font-size: 1.75rem;
            margin-bottom: 1rem;
        }

        .modal-content p {
            color: var(--text-secondary);
            line-height: 1.6;
        }

        .modal-actions {
            text-align: right;
            margin-top: 1.5rem;
        }

        /* Footer */
        footer {
            background: linear-gradient(180deg, #f8f9f8 0%, #ffffff 100%);
            padding: 3rem 2rem 2rem;
            border-top: 1px solid rgba(40, 65, 57, 0.1);
            margin-top: 4rem;
        }

        footer .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 1.5rem 0 0;
            border-top: 1px solid rgba(40, 65, 57, 0.1);
            text-align: center;
        }

        footer p {
            color: var(--text-secondary);
            font-size: 0.9rem;
        }

        /* Loading State */
        .loading-spinner {
            display: none;
            width: 20px;
            height: 20px;
            border: 3px solid rgba(255, 255, 255, 0.3);
            border-top-color: white;
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        .form-loading .loading-spinner {
            display: inline-block;
        }

        .form-loading .btn-text {
            display: none;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .hero-header h1 {
                font-size: 2.2rem;
            }

            .hero-header p {
                font-size: 1rem;
            }

            .card {
                padding: 2rem 1.5rem;
            }

            .container {
                padding: 0 1rem 3rem;
            }

            .form-row {
                grid-template-columns: 1fr;
                gap: 1rem;
            }

            .time-slots {
                grid-template-columns: 1fr;
            }
        }

        /* Custom Alert Modal */
        .custom-alert-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.65);
            z-index: 9999;
            align-items: center;
            justify-content: center;
            backdrop-filter: blur(8px);
            animation: fadeIn 0.3s ease;
        }

        .custom-alert-content {
            background: white;
            padding: 2.5rem;
            border-radius: 20px;
            max-width: 500px;
            width: 90%;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.4);
            animation: slideUp 0.3s ease;
            border: 1px solid rgba(40, 65, 57, 0.1);
        }

        .custom-alert-icon {
            width: 60px;
            height: 60px;
            margin: 0 auto 1.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            font-size: 2rem;
        }

        .custom-alert-icon.success {
            background: linear-gradient(135deg, #e6f6ef 0%, #d4edda 100%);
            color: #27ae60;
        }

        .custom-alert-icon.error {
            background: linear-gradient(135deg, #ffe5e5 0%, #f8d7da 100%);
            color: #e74c3c;
        }

        .custom-alert-icon.warning {
            background: linear-gradient(135deg, #fff9e6 0%, #fff3cd 100%);
            color: #f39c12;
        }

        .custom-alert-title {
            font-family: 'Playfair Display', serif;
            font-size: 1.75rem;
            color: var(--primary-green);
            text-align: center;
            margin-bottom: 1rem;
            font-weight: 700;
        }

        .custom-alert-message {
            color: var(--text-secondary);
            text-align: center;
            line-height: 1.7;
            margin-bottom: 2rem;
            font-size: 1rem;
        }

        .custom-alert-actions {
            display: flex;
            gap: 1rem;
            justify-content: center;
        }

        .custom-alert-btn {
            padding: 0.875rem 2rem;
            border-radius: 12px;
            border: none;
            cursor: pointer;
            font-weight: 600;
            font-size: 1rem;
            font-family: 'Outfit', sans-serif;
            transition: all 0.3s ease;
            min-width: 120px;
        }

        .custom-alert-btn.primary {
            background: linear-gradient(135deg, var(--primary-green) 0%, #1e3a32 100%);
            color: white;
            box-shadow: 0 4px 12px rgba(40, 65, 57, 0.2);
        }

        .custom-alert-btn.primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(40, 65, 57, 0.3);
        }

        .custom-alert-btn.secondary {
            background: #f8f9fa;
            color: var(--text-primary);
            border: 2px solid #e9ecef;
        }

        .custom-alert-btn.secondary:hover {
            background: #e9ecef;
            transform: translateY(-2px);
        }
    </style>
</head>
<body>
    <!-- Navigation (copied pattern) -->
    <nav class="navbar">
        <div class="navbar-container">
            <a href="<?php echo BASE_URL; ?>" class="navbar-brand">OrMin Heritage Museum</a>
            <button class="navbar-toggler" id="navbarToggle"><span></span><span></span><span></span></button>
            <div class="navbar-menu" id="navbarMenu">
                <?php $current_page = $_SERVER['REQUEST_URI']; ?>
                <a href="<?php echo BASE_URL; ?>" class="navbar-link <?php echo $current_page == '/' ? 'active' : ''; ?>">Home</a>
                <a href="<?php echo BASE_URL; ?>artifacts" class="navbar-link <?php echo strpos($current_page, 'artifact') !== false ? 'active' : ''; ?>">Artifacts</a>
                <a href="<?php echo BASE_URL; ?>about" class="navbar-link <?php echo strpos($current_page, 'about') !== false ? 'active' : ''; ?>">About</a>
                <a href="<?php echo BASE_URL; ?>contact" class="navbar-link <?php echo strpos($current_page, 'contact') !== false ? 'active' : ''; ?>">Contact</a>
                <a href="<?php echo BASE_URL; ?>my-reservations" class="navbar-link <?php echo strpos($current_page, 'my-reservations') !== false ? 'active' : ''; ?>">My Reservations</a>
                <a href="<?php echo BASE_URL; ?>scan" class="btn-secondary">Scan QR Code</a>
            </div>
        </div>
    </nav>

    <main>
        <div class="hero-header">
            <h1>Group Reservation</h1>
            <p>Schedule your educational or cultural visit to OrMin Heritage Museum. Experience the rich history and cultural heritage of Calapan City with your group.</p>
        </div>

        <div class="container">
            <div class="card">
                <?php if (!empty($success)): ?>
                    <div class="notice success">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" style="flex-shrink: 0;">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <div>
                            <strong>Reservation Submitted Successfully!</strong>
                            <p style="margin: 0.5rem 0 0; font-size: 0.95rem;">Thank you for your reservation request. Our team will review and contact you within 24-48 hours to confirm your booking.</p>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if (!empty($error) && empty($banned)): ?>
                    <div class="notice error">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" style="flex-shrink: 0;">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <div><?php echo htmlspecialchars($error); ?></div>
                    </div>
                <?php endif; ?>

                <?php if (!empty($banned) && !empty($ban_until)): ?>
                <!-- Ban Notice -->
                <div class="notice error" style="background: linear-gradient(135deg, #ffe5e5 0%, #fff0f0 100%); border-color: #dc3545;">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" style="flex-shrink: 0;">
                        <circle cx="12" cy="12" r="10" stroke-width="2"/>
                        <line x1="4.93" y1="4.93" x2="19.07" y2="19.07" stroke-width="2"/>
                    </svg>
                    <div>
                        <strong style="font-size: 1.1rem; display: block; margin-bottom: 0.5rem;">⛔ Account Temporarily Banned</strong>
                        <p style="margin: 0.5rem 0; font-size: 0.95rem; line-height: 1.6;">
                            Your account has been suspended from making reservations until <strong><?php echo date('F j, Y g:i A', strtotime($ban_until)); ?></strong>. 
                            This penalty was applied due to a no-show on a previous reservation.
                        </p>
                        <p style="margin: 0.75rem 0 0; font-size: 0.9rem; color: #721c24;">
                             Ban will be automatically lifted on: <strong><?php echo date('l, F j, Y', strtotime($ban_until)); ?></strong><br>
                             Time remaining: <strong><?php 
                                $now = time();
                                $ban_time = strtotime($ban_until);
                                $diff = $ban_time - $now;
                                $days = floor($diff / 86400);
                                $hours = floor(($diff % 86400) / 3600);
                                echo $days . ' days, ' . $hours . ' hours';
                            ?></strong>
                        </p>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Information Banner -->
                <?php if (empty($banned)): ?>
                <div class="info-banner">
                    <h3>📋 Reservation Guidelines</h3>
                    <ul>
                        <li>Reservations must be made at least <?php echo isset($cancellation_hours) ? ($cancellation_hours/24) : 2; ?> days in advance</li>
                        <li>Maximum of <?php echo isset($max_visitors) ? $max_visitors : 60; ?> visitors per group</li>
                        <li>Each time slot is 2 hours long and exclusive to one group</li>
                        <li>Cancellations must be made <?php echo isset($cancellation_hours) ? $cancellation_hours : 48; ?> hours before your visit</li>
                        <li>Late cancellations may incur penalties to ensure fair access</li>
                    </ul>
                </div>
                <?php endif; ?>

                <!-- Modal for visitor limit exceeded -->
                <div id="exceedModal" class="modal-overlay">
                    <div class="modal-content">
                        <h3>👥 Visitor Limit</h3>
                        <p>The museum accepts a maximum of <strong><?php echo isset($max_visitors) ? $max_visitors : 60; ?> visitors</strong> for group reservations. Your number has been adjusted. For larger groups, please contact us directly to discuss special arrangements.</p>
                        <div class="modal-actions">
                            <button id="exceedOk" class="btn-primary">Understood</button>
                        </div>
                    </div>
                </div>

                <!-- Custom Alert Modal -->
                <div id="customAlertOverlay" class="custom-alert-overlay">
                    <div class="custom-alert-content">
                        <div id="customAlertIcon" class="custom-alert-icon">
                            <!-- Icon will be injected here -->
                        </div>
                        <h3 id="customAlertTitle" class="custom-alert-title"></h3>
                        <p id="customAlertMessage" class="custom-alert-message"></p>
                        <div class="custom-alert-actions" id="customAlertActions">
                            <!-- Buttons will be injected here -->
                        </div>
                    </div>
                </div>

                <form method="POST" action="<?php echo BASE_URL; ?>group-reservation" id="groupReservationForm" <?php if (!empty($banned)): ?>style="opacity: 0.5; pointer-events: none; position: relative;"<?php endif; ?>>
                    <!-- Contact Information Section -->
                    <div class="form-section">
                        <h2 class="form-section-title">Contact Information</h2>
                        
                        <div class="form-group">
                            <label class="form-label" for="organization_name">
                                Organization / School Name
                                <span class="required">*</span>
                            </label>
                            <input 
                                id="organization_name" 
                                name="organization_name" 
                                class="form-input" 
                                required 
                                placeholder="e.g. San Isidro High School" 
                                value="<?php echo isset($old['organization_name']) ? htmlspecialchars($old['organization_name']) : ''; ?>">
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label" for="contact_person">
                                    Contact Person
                                    <span class="required">*</span>
                                </label>
                                <input 
                                    id="contact_person" 
                                    name="contact_person" 
                                    class="form-input" 
                                    required 
                                    placeholder="Teacher / Coordinator Name" 
                                    value="<?php echo isset($old['contact_person']) ? htmlspecialchars($old['contact_person']) : ''; ?>">
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="contact_email">
                                    Email Address
                                    <span class="required">*</span>
                                </label>
                                <input 
                                    id="contact_email" 
                                    name="contact_email" 
                                    type="email" 
                                    class="form-input" 
                                    required 
                                    placeholder="your.email@example.com" 
                                    value="<?php echo isset($old['contact_email']) ? htmlspecialchars($old['contact_email']) : ''; ?>">
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label" for="contact_phone">
                                    Phone Number
                                    <span class="required">*</span>
                                </label>
                                <input 
                                    id="contact_phone" 
                                    name="contact_phone" 
                                    class="form-input" 
                                    required 
                                    placeholder="(043) 9XX-XXXXXX" 
                                    value="<?php echo isset($old['contact_phone']) ? htmlspecialchars($old['contact_phone']) : ''; ?>">
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="visitors_count">
                                    Number of Visitors
                                    <span class="required">*</span>
                                </label>
                                <input 
                                    id="visitors_count" 
                                    name="visitors_count" 
                                    type="number" 
                                    min="1" 
                                    max="<?php echo isset($max_visitors) ? $max_visitors : 60; ?>" 
                                    class="form-input <?php echo !empty($field_errors['visitors_count']) ? 'input-error' : ''; ?>" 
                                    required 
                                    placeholder="e.g. 30" 
                                    value="<?php echo isset($old['visitors_count']) ? htmlspecialchars($old['visitors_count']) : ''; ?>">
                                <small class="field-hint">Maximum: <?php echo isset($max_visitors) ? $max_visitors : 60; ?> visitors per group</small>
                                <div id="visitors_exceed_error" class="field-error-message" style="display: none;">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/>
                                    </svg>
                                    You have exceeded the maximum number of visitors (<?php echo isset($max_visitors) ? $max_visitors : 60; ?>). The value has been adjusted.
                                </div>
                                <?php if (!empty($field_errors['visitors_count'])): ?>
                                    <div class="field-error-message">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                                            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/>
                                        </svg>
                                        <?php echo htmlspecialchars($field_errors['visitors_count']); ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Visit Schedule Section -->
                    <div class="form-section">
                        <h2 class="form-section-title">Visit Schedule</h2>
                        
                        <div class="form-group">
                            <label class="form-label" for="visit_date">
                                Preferred Visit Date
                                <span class="required">*</span>
                            </label>
                            <input 
                                id="visit_date" 
                                name="visit_date" 
                                type="date" 
                                class="form-input <?php echo !empty($field_errors['visit_date']) ? 'input-error' : ''; ?>" 
                                required 
                                value="<?php echo isset($old['visit_date']) ? htmlspecialchars($old['visit_date']) : ''; ?>" 
                                min="<?php echo date('Y-m-d', strtotime('+3 days')); ?>">
                            <small class="field-hint">Must be at least 3 days from today</small>
                            <?php if (!empty($field_errors['visit_date'])): ?>
                                <div class="field-error-message">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/>
                                    </svg>
                                    <?php echo htmlspecialchars($field_errors['visit_date']); ?>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="form-group">
                            <label class="form-label">
                                Preferred Time Slot
                                <span class="required">*</span>
                            </label>
                            <div class="time-slots" id="timeSlots">
                                <?php 
                                $time_slots_display = isset($time_slots) ? $time_slots : [
                                    '09:00' => '9:00 AM - 11:00 AM',
                                    '11:00' => '11:00 AM - 1:00 PM',
                                    '13:00' => '1:00 PM - 3:00 PM',
                                    '15:00' => '3:00 PM - 5:00 PM'
                                ];
                                foreach ($time_slots_display as $value => $label): 
                                    $checked = (isset($old['visit_time']) && $old['visit_time'] == $value) ? 'checked' : '';
                                ?>
                                    <div class="time-slot-option">
                                        <input 
                                            type="radio" 
                                            id="slot_<?php echo $value; ?>" 
                                            name="visit_time" 
                                            value="<?php echo $value; ?>" 
                                            class="time-slot-radio" 
                                            <?php echo $checked; ?>
                                            required>
                                        <label for="slot_<?php echo $value; ?>" class="time-slot-label">
                                            <span class="slot-time"><?php echo htmlspecialchars($label); ?></span>
                                            <span class="slot-status">Available</span>
                                        </label>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            <?php if (!empty($field_errors['visit_time'])): ?>
                                <div class="field-error-message" style="margin-top: 1rem;">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/>
                                    </svg>
                                    <?php echo htmlspecialchars($field_errors['visit_time']); ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Additional Information Section -->
                    <div class="form-section">
                        <h2 class="form-section-title">Additional Information</h2>
                        
                        <div class="form-group">
                            <label class="form-label" for="note">
                                Special Notes or Requirements
                            </label>
                            <textarea 
                                id="note" 
                                name="note" 
                                class="form-textarea" 
                                placeholder="Please include any accessibility needs, age group information, special requests, or other relevant details..."><?php echo isset($old['note']) ? htmlspecialchars($old['note']) : ''; ?></textarea>
                            <small class="field-hint">Examples: wheelchair accessibility, young children, specific artifacts of interest</small>
                        </div>
                    </div>

                    <div style="margin-top: 2.5rem; padding-top: 2rem; border-top: 1px solid rgba(40, 65, 57, 0.1);">
                        <button type="submit" class="btn-primary" id="submitBtn">
                            <span class="btn-text">Submit Reservation Request</span>
                            <div class="loading-spinner"></div>
                        </button>
                        <p style="margin-top: 1rem; color: var(--text-secondary); font-size: 0.9rem;">
                            By submitting this form, you agree to our cancellation policy and terms of service.
                        </p>
                    </div>
                </form>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer>
        <div class="container">
            <p>&copy; <?php echo date('Y'); ?> OrMin Heritage Museum. All rights reserved.</p>
        </div>
    </footer>

    <script>
        // Custom Alert System
        function showCustomAlert(title, message, type = 'success', buttons = null) {
            const overlay = document.getElementById('customAlertOverlay');
            const icon = document.getElementById('customAlertIcon');
            const titleEl = document.getElementById('customAlertTitle');
            const messageEl = document.getElementById('customAlertMessage');
            const actionsEl = document.getElementById('customAlertActions');

            // Set content
            titleEl.textContent = title;
            messageEl.textContent = message;

            // Set icon
            icon.className = 'custom-alert-icon ' + type;
            if (type === 'success') {
                icon.innerHTML = '✓';
            } else if (type === 'error') {
                icon.innerHTML = '✕';
            } else if (type === 'warning') {
                icon.innerHTML = '⚠';
            }

            // Set buttons
            actionsEl.innerHTML = '';
            if (buttons && buttons.length > 0) {
                buttons.forEach(btn => {
                    const button = document.createElement('button');
                    button.className = 'custom-alert-btn ' + (btn.type || 'primary');
                    button.textContent = btn.text;
                    button.onclick = () => {
                        hideCustomAlert();
                        if (btn.onClick) btn.onClick();
                    };
                    actionsEl.appendChild(button);
                });
            } else {
                const button = document.createElement('button');
                button.className = 'custom-alert-btn primary';
                button.textContent = 'OK';
                button.onclick = hideCustomAlert;
                actionsEl.appendChild(button);
            }

            // Show modal
            overlay.style.display = 'flex';
        }

        function hideCustomAlert() {
            const overlay = document.getElementById('customAlertOverlay');
            overlay.style.display = 'none';
        }

        // Close on overlay click
        document.addEventListener('click', function(e) {
            if (e.target.id === 'customAlertOverlay') {
                hideCustomAlert();
            }
        });

        document.addEventListener('DOMContentLoaded', function() {
            // Check if user is banned and disable form
            const isBanned = <?php echo !empty($banned) ? 'true' : 'false'; ?>;
            const form = document.getElementById('groupReservationForm');
            
            if (isBanned && form) {
                // Disable all form inputs
                const inputs = form.querySelectorAll('input, textarea, button, select');
                inputs.forEach(input => {
                    input.disabled = true;
                });
                
                // Add visual indicator
                const overlay = document.createElement('div');
                overlay.style.cssText = 'position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: rgba(255,255,255,0.7); z-index: 10; cursor: not-allowed; border-radius: 24px;';
                overlay.title = 'Form disabled - Account is temporarily banned';
                form.style.position = 'relative';
                form.appendChild(overlay);
            }
            
            // Navbar toggle
            const navbarToggle = document.getElementById('navbarToggle');
            const navbarMenu = document.getElementById('navbarMenu');
            if (navbarToggle && navbarMenu) {
                navbarToggle.addEventListener('click', function() { 
                    navbarMenu.classList.toggle('active'); 
                    navbarToggle.classList.toggle('active'); 
                });
            }

            // Visitor limit validation and modal
            const visitorsInput = document.getElementById('visitors_count');
            const exceedModal = document.getElementById('exceedModal');
            const exceedOk = document.getElementById('exceedOk');
            const exceedErrorMessage = document.getElementById('visitors_exceed_error');
            const maxVisitors = <?php echo isset($max_visitors) ? $max_visitors : 60; ?>;

            function showExceedError() {
                if (visitorsInput) {
                    visitorsInput.classList.add('input-error');
                }
                if (exceedErrorMessage) {
                    exceedErrorMessage.style.display = 'flex';
                    // Auto-hide after 5 seconds
                    setTimeout(function() {
                        exceedErrorMessage.style.display = 'none';
                        if (visitorsInput) {
                            visitorsInput.classList.remove('input-error');
                        }
                    }, 5000);
                }
                // Also show the modal
                if (exceedModal) {
                    exceedModal.style.display = 'flex';
                    exceedModal.style.opacity = '1';
                }
            }

            function hideExceedModal() {
                if (exceedModal) {
                    exceedModal.style.display = 'none';
                    exceedModal.style.opacity = '0';
                }
            }

            if (visitorsInput) {
                // Validate on input
                visitorsInput.addEventListener('input', function(e) {
                    const val = parseInt(this.value, 10);
                    if (val > maxVisitors) {
                        this.value = maxVisitors;
                        showExceedError();
                    }
                });
                
                // Also validate on change (for arrow buttons and direct input)
                visitorsInput.addEventListener('change', function(e) {
                    const val = parseInt(this.value, 10);
                    if (val > maxVisitors) {
                        this.value = maxVisitors;
                        showExceedError();
                    }
                });
                
                // Validate on blur (when user leaves the field)
                visitorsInput.addEventListener('blur', function(e) {
                    const val = parseInt(this.value, 10);
                    if (val > maxVisitors) {
                        this.value = maxVisitors;
                        showExceedError();
                    }
                });
            }

            if (exceedOk) {
                exceedOk.addEventListener('click', function(e) {
                    hideExceedModal();
                });
            }
            
            // Close modal on overlay click
            if (exceedModal) {
                exceedModal.addEventListener('click', function(e) {
                    if (e.target === exceedModal) {
                        hideExceedModal();
                    }
                });
            }

            // Show modal if server-side validation flagged exceed
            <?php if (!empty($exceed)): ?>
                showExceedError();
            <?php endif; ?>

            // Check available time slots when date changes
            const visitDateInput = document.getElementById('visit_date');
            const timeSlotsContainer = document.getElementById('timeSlots');

            function checkTimeSlotAvailability(selectedDate) {
                if (!selectedDate || !timeSlotsContainer) {
                    console.log('Cannot check availability - missing date or container');
                    return;
                }

                console.log('=== CHECKING AVAILABILITY FOR DATE: ' + selectedDate + ' ===');

                // Check slot availability via AJAX
                fetch('<?php echo BASE_URL; ?>group-reservation/check-availability?date=' + encodeURIComponent(selectedDate))
                    .then(response => {
                        if (!response.ok) {
                            throw new Error('Network response was not ok');
                        }
                        return response.json();
                    })
                    .then(data => {
                        console.log('=== AVAILABILITY CHECK RESPONSE ===');
                        console.log('Date:', data.date);
                        console.log('Available slots:', data.available);
                        console.log('===================================');
                        
                        if (data.available && Array.isArray(data.available)) {
                            // Update slot availability UI
                            const radioInputs = timeSlotsContainer.querySelectorAll('.time-slot-radio');
                            console.log('Total radio inputs found:', radioInputs.length);
                            
                            radioInputs.forEach(radio => {
                                const slotValue = radio.value;
                                const label = radio.nextElementSibling;
                                const statusSpan = label ? label.querySelector('.slot-status') : null;
                                const isAvailable = data.available.includes(slotValue);
                                
                                console.log(`Slot ${slotValue}: ${isAvailable ? 'AVAILABLE' : 'BOOKED'}`)
                                console.log(`Slot ${slotValue}: ${isAvailable ? 'AVAILABLE' : 'BOOKED'}`);
                                
                                if (isAvailable) {
                                    // Slot is available
                                    radio.disabled = false;
                                    if (label) {
                                        label.style.opacity = '1';
                                        label.style.cursor = 'pointer';
                                    }
                                    if (statusSpan) {
                                        statusSpan.textContent = 'Available';
                                        statusSpan.style.color = '#0b4d33';
                                    }
                                } else {
                                    // Slot is booked
                                    radio.disabled = true;
                                    radio.checked = false;
                                    if (label) {
                                        label.style.opacity = '0.5';
                                        label.style.cursor = 'not-allowed';
                                    }
                                    if (statusSpan) {
                                        statusSpan.textContent = 'Booked';
                                        statusSpan.style.color = '#b02a37';
                                    }
                                }
                            });
                        } else {
                            console.error('Invalid data format:', data);
                        }
                    })
                    .catch(error => {
                        console.error('Error checking availability:', error);
                    });
            }

            if (visitDateInput && timeSlotsContainer) {
                // Check availability on date change
                visitDateInput.addEventListener('change', function() {
                    checkTimeSlotAvailability(this.value);
                });

                // Also check on page load if date is already selected
                if (visitDateInput.value) {
                    checkTimeSlotAvailability(visitDateInput.value);
                }
                
                // IMPORTANT: Check immediately on page load even if no date selected
                // to ensure slots show correct initial state
                setTimeout(function() {
                    if (visitDateInput.value) {
                        checkTimeSlotAvailability(visitDateInput.value);
                    }
                }, 500);
            }

            // Form submission with loading state
            const submitBtn = document.getElementById('submitBtn');

            if (form && submitBtn) {
                form.addEventListener('submit', function(e) {
                    // Add loading state
                    submitBtn.disabled = true;
                    submitBtn.classList.add('form-loading');
                    
                    // Re-enable after 5 seconds as fallback
                    setTimeout(function() {
                        submitBtn.disabled = false;
                        submitBtn.classList.remove('form-loading');
                    }, 5000);
                });
            }

            // Smooth scroll to errors if present
            <?php if (!empty($field_errors)): ?>
                const firstError = document.querySelector('.input-error, .field-error-message');
                if (firstError) {
                    setTimeout(function() {
                        firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    }, 300);
                }
            <?php endif; ?>
        });
    </script>
</body>
</html>
