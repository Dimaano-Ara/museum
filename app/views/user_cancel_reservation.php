<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cancel Reservation - OrMin Heritage Museum</title>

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
            --danger: #c0392b;
            --warning: #e67e22;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        body {
            font-family: 'Outfit', sans-serif;
            background: linear-gradient(135deg, #f8f9f8 0%, #ffffff 50%, #f5f6f5 100%);
            min-height: 100vh;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
            padding: 2rem;
        }

        .page-header {
            background: linear-gradient(135deg, var(--danger) 0%, #a03129 100%);
            color: white;
            padding: 3rem 2rem;
            border-radius: 16px;
            margin-bottom: 2rem;
            box-shadow: 0 4px 16px rgba(192, 57, 43, 0.2);
        }

        .page-header h1 {
            font-family: 'Playfair Display', serif;
            font-size: 2.5rem;
            margin-bottom: 0.5rem;
        }

        .card {
            background: white;
            border-radius: 16px;
            padding: 2.5rem;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
            margin-bottom: 2rem;
        }

        .warning-box {
            background: linear-gradient(135deg, #fff3e0 0%, #ffe0b2 100%);
            border: 2px solid var(--warning);
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            display: flex;
            gap: 1rem;
            align-items: start;
        }

        .warning-box svg {
            flex-shrink: 0;
            color: var(--warning);
            margin-top: 0.2rem;
        }

        .warning-content h3 {
            color: #e65100;
            margin-bottom: 0.5rem;
        }

        .warning-content p {
            color: #bf360c;
            line-height: 1.6;
        }

        .penalty-box {
            background: linear-gradient(135deg, #ffebee 0%, #ffcdd2 100%);
            border: 2px solid var(--danger);
            border-radius: 12px;
            padding: 1.5rem;
            margin: 2rem 0;
        }

        .penalty-box h4 {
            color: var(--danger);
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .penalty-amount {
            font-size: 2rem;
            font-weight: 700;
            color: var(--danger);
            margin: 1rem 0;
        }

        .reservation-summary {
            background: #f8f9fa;
            border-radius: 12px;
            padding: 1.5rem;
            margin: 2rem 0;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            padding: 0.75rem 0;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        }

        .summary-row:last-child {
            border-bottom: none;
        }

        .summary-label {
            color: #7f8c8d;
            font-weight: 500;
        }

        .summary-value {
            color: var(--primary-green);
            font-weight: 600;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        label {
            display: block;
            margin-bottom: 0.5rem;
            color: var(--primary-green);
            font-weight: 600;
        }

        textarea {
            width: 100%;
            padding: 1rem;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-family: 'Outfit', sans-serif;
            font-size: 1rem;
            transition: border-color 0.3s ease;
            resize: vertical;
            min-height: 100px;
        }

        textarea:focus {
            outline: none;
            border-color: var(--danger);
        }

        .checkbox-group {
            display: flex;
            align-items: start;
            gap: 1rem;
            padding: 1rem;
            background: #fff9e6;
            border-radius: 8px;
            margin: 2rem 0;
        }

        .checkbox-group input[type="checkbox"] {
            margin-top: 0.3rem;
            width: 20px;
            height: 20px;
            cursor: pointer;
        }

        .checkbox-group label {
            cursor: pointer;
            margin: 0;
            font-weight: 500;
        }

        .btn-group {
            display: flex;
            gap: 1rem;
            justify-content: flex-end;
            margin-top: 2rem;
        }

        .btn {
            padding: 1rem 2rem;
            border-radius: 8px;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            font-size: 1rem;
            font-family: 'Outfit', sans-serif;
        }

        .btn-danger {
            background: var(--danger);
            color: white;
        }

        .btn-danger:hover:not(:disabled) {
            background: #a03129;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(192, 57, 43, 0.3);
        }

        .btn-secondary {
            background: #95a5a6;
            color: white;
        }

        .btn-secondary:hover {
            background: #7f8c8d;
        }

        .btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        @media (max-width: 768px) {
            .page-header h1 {
                font-size: 1.8rem;
            }

            .btn-group {
                flex-direction: column-reverse;
            }

            .btn {
                width: 100%;
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="page-header">
            <h1>Cancel Reservation</h1>
            <p>Review the cancellation details and penalty information</p>
        </div>

        <div class="card">
            <div class="warning-box">
                <svg width="32" height="32" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
                <div class="warning-content">
                    <h3>Cancellation Policy</h3>
                    <p>Please review our cancellation policy before proceeding. <?php echo ($is_late) ? 'This is a late cancellation and will incur a penalty fee.' : 'You are cancelling within the free cancellation period.'; ?></p>
                </div>
            </div>

            <div class="reservation-summary">
                <h3 style="color: var(--primary-green); margin-bottom: 1rem; font-family: 'Playfair Display', serif;">Reservation Details</h3>
                <div class="summary-row">
                    <span class="summary-label">Reservation ID</span>
                    <span class="summary-value">#<?php echo $reservation['id']; ?></span>
                </div>
                <div class="summary-row">
                    <span class="summary-label">Organization</span>
                    <span class="summary-value"><?php echo htmlspecialchars($reservation['organization_name']); ?></span>
                </div>
                <div class="summary-row">
                    <span class="summary-label">Visit Date & Time</span>
                    <span class="summary-value">
                        <?php echo date('F j, Y', strtotime($reservation['visit_date'])); ?> at 
                        <?php echo date('g:i A', strtotime($reservation['visit_time'])); ?>
                    </span>
                </div>
                <div class="summary-row">
                    <span class="summary-label">Number of Visitors</span>
                    <span class="summary-value"><?php echo $reservation['visitors_count']; ?> people</span>
                </div>
                <div class="summary-row">
                    <span class="summary-label">Hours Until Visit</span>
                    <span class="summary-value"><?php echo round($hours_until_visit, 1); ?> hours</span>
                </div>
            </div>

            <?php if ($is_late): ?>
                <div class="penalty-box">
                    <h4>
                        <svg width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Late Cancellation Penalty
                    </h4>
                    <p style="color: #b71c1c; margin-bottom: 0.5rem;">
                        You are cancelling within <?php echo $cancellation_hours; ?> hours of your scheduled visit.
                    </p>
                    <div class="penalty-amount">₱<?php echo number_format($penalty, 2); ?></div>
                    <p style="color: #c62828; font-size: 0.9rem;">
                        This penalty fee will be charged to ensure fairness to other groups who may have wanted this time slot.
                    </p>
                </div>
            <?php else: ?>
                <div style="background: #e8f5e9; border: 2px solid #4caf50; border-radius: 12px; padding: 1.5rem; margin: 2rem 0;">
                    <h4 style="color: #2e7d32; margin-bottom: 0.5rem;">Free Cancellation</h4>
                    <p style="color: #1b5e20;">You are cancelling more than <?php echo $cancellation_hours; ?> hours in advance. No penalty will be applied.</p>
                </div>
            <?php endif; ?>

            <form method="POST" action="<?php echo BASE_URL; ?>group-reservation/cancel/<?php echo $reservation['id']; ?>" id="cancelForm">
                <div class="form-group">
                    <label for="reason">Reason for Cancellation (Optional)</label>
                    <textarea 
                        name="reason" 
                        id="reason" 
                        placeholder="Please let us know why you're cancelling..."
                    ></textarea>
                </div>

                <div class="checkbox-group">
                    <input 
                        type="checkbox" 
                        name="confirm" 
                        id="confirm" 
                        required
                    >
                    <label for="confirm">
                        I understand and agree to the cancellation terms<?php echo ($is_late) ? ' and accept the penalty fee of ₱' . number_format($penalty, 2) : ''; ?>.
                    </label>
                </div>

                <div class="btn-group">
                    <a href="<?php echo BASE_URL; ?>my-reservations" class="btn btn-secondary">Go Back</a>
                    <button type="submit" class="btn btn-danger" id="submitBtn" disabled>
                        Confirm Cancellation
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const confirmCheckbox = document.getElementById('confirm');
        const submitBtn = document.getElementById('submitBtn');
        
        confirmCheckbox.addEventListener('change', function() {
            submitBtn.disabled = !this.checked;
        });

        document.getElementById('cancelForm').addEventListener('submit', function(e) {
            if (!confirmCheckbox.checked) {
                e.preventDefault();
                alert('Please confirm that you understand the cancellation terms.');
                return false;
            }
            return confirm('Are you absolutely sure you want to cancel this reservation? This action cannot be undone.');
        });
    </script>
</body>
</html>
