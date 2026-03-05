<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - OrMin Heritage Museum</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Outfit:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --color-emerald-green: #284139;
            --color-egyptian-earth: #BB6830;
            --color-pale-gold: #F8D794;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Outfit', sans-serif;
            background: linear-gradient(135deg, var(--color-emerald-green) 0%, #2d4a40 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }

        .reset-container {
            background: rgba(255,255,255,0.95);
            backdrop-filter: blur(20px);
            border-radius: 24px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            padding: 3rem;
            max-width: 500px;
            width: 100%;
        }

        .reset-header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .reset-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, var(--color-emerald-green), var(--color-egyptian-earth));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            font-size: 2.5rem;
            filter: sepia(1) saturate(0.8) hue-rotate(330deg) brightness(0.5);
        }

        .reset-header h1 {
            font-family: 'Playfair Display', serif;
            font-size: 2rem;
            color: var(--color-emerald-green);
            margin-bottom: 0.5rem;
        }

        .reset-header p {
            color: #6c757d;
            font-size: 0.95rem;
            line-height: 1.6;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-label {
            display: block;
            font-weight: 600;
            color: var(--color-emerald-green);
            margin-bottom: 0.5rem;
            font-size: 0.95rem;
        }

        .form-input {
            width: 100%;
            padding: 0.875rem 1.25rem;
            border: 2px solid #e9ecef;
            border-radius: 12px;
            font-family: 'Outfit', sans-serif;
            font-size: 0.95rem;
            transition: all 0.3s ease;
            color: #1a2d28;
        }

        .form-input:focus {
            outline: none;
            border-color: var(--color-emerald-green);
            box-shadow: 0 0 0 4px rgba(40, 65, 57, 0.1);
        }

        .btn-reset {
            width: 100%;
            padding: 1rem;
            background: linear-gradient(135deg, var(--color-emerald-green), var(--color-egyptian-earth));
            color: white;
            border: none;
            border-radius: 12px;
            font-family: 'Outfit', sans-serif;
            font-weight: 700;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 1rem;
        }

        .btn-reset:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(40, 65, 57, 0.3);
        }

        .form-footer {
            text-align: center;
            margin-top: 2rem;
            padding-top: 2rem;
            border-top: 1px solid #e9ecef;
        }

        .form-footer a {
            color: var(--color-egyptian-earth);
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s ease;
        }

        .form-footer a:hover {
            color: var(--color-emerald-green);
        }

        .alert {
            padding: 1rem;
            border-radius: 12px;
            margin-bottom: 1.5rem;
            font-size: 0.95rem;
        }

        .alert-success {
            background: #d4edda;
            border: 1px solid #c3e6cb;
            color: #155724;
        }

        .alert-error {
            background: #f8d7da;
            border: 1px solid #f5c6cb;
            color: #721c24;
        }
    </style>
</head>
<body>
    <div class="reset-container">
        <div class="reset-header">
            <div class="reset-icon">🔒</div>
            <h1>Reset Password</h1>
            <p>Enter your email address and we'll send you a 6-digit code to reset your password</p>
        </div>

        <?php if(isset($success)): ?>
            <div class="alert alert-success">
                ✓ <?php echo $success; ?>
            </div>
            
            <?php if (isset($show_code_input) && $show_code_input): ?>
                <form method="POST" action="<?php echo BASE_URL; ?>auth/reset-password">
                    <input type="hidden" name="email" value="<?php echo $user_email; ?>">
                    
                    <div class="form-group">
                        <label class="form-label" for="code">Enter Reset Code</label>
                        <input type="text" id="code" name="code" class="form-input" required placeholder="Enter 6-digit code" maxlength="6" pattern="[0-9]{6}">
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="password">New Password</label>
                        <input type="password" id="password" name="password" class="form-input" required placeholder="Enter new password">
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="confirm_password">Confirm Password</label>
                        <input type="password" id="confirm_password" name="confirm_password" class="form-input" required placeholder="Confirm new password">
                    </div>

                    <button type="submit" class="btn-reset">Reset Password</button>
                </form>
            <?php endif; ?>
        <?php endif; ?>

        <?php if(isset($error)): ?>
            <div class="alert alert-error">
                ✗ <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <?php if (!isset($show_code_input) || !$show_code_input): ?>
        <form method="POST" action="<?php echo BASE_URL; ?>auth/forgot-password">
            <div class="form-group">
                <label class="form-label" for="email">Email Address</label>
                <input type="email" id="email" name="email" class="form-input" required placeholder="Enter your email">
            </div>

            <button type="submit" class="btn-reset">Send Reset Code</button>
        </form>
        <?php endif; ?>

        <div class="form-footer">
            <p><a href="<?php echo BASE_URL; ?>auth/login">← Back to Login</a></p>
        </div>
    </div>
</body>
</html>
