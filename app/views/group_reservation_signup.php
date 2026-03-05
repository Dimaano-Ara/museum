<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Group Reservation Signup - OrMin Heritage Museum</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Outfit:wght@300;400;500;600&display=swap" rel="stylesheet">

    <!-- Design System CSS -->
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>public/design-system/css/variables.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Outfit', sans-serif;
            height: 100vh;
            overflow: hidden;
        }

        .signup-wrapper {
            display: grid;
            grid-template-columns: 1fr 1fr;
            height: 100vh;
        }

        /* Left Side - Image */
        .signup-left {
            position: relative;
            overflow: hidden;
            background: linear-gradient(135deg, var(--color-emerald-green) 0%, #1a2d28 100%);
        }

        .signup-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            opacity: 0.9;
        }

        .signup-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(40, 65, 57, 0.7) 0%, rgba(26, 45, 40, 0.8) 100%);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 3rem;
            text-align: center;
        }

        .signup-overlay h1 {
            font-family: 'Playfair Display', serif;
            font-size: 3.5rem;
            color: var(--color-pale-gold);
            margin-bottom: 1rem;
            text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.5);
            animation: fadeInUp 0.8s ease-out;
        }

        .signup-overlay p {
            font-size: 1.3rem;
            color: rgba(248, 215, 148, 0.95);
            line-height: 1.6;
            max-width: 500px;
            animation: fadeInUp 0.8s ease-out 0.2s both;
        }

        /* Right Side - Form */
        .signup-right {
            background: linear-gradient(135deg, var(--color-emerald-green) 0%, #2d4a40 100%);
            display: flex;
            align-items: flex-start;
            justify-content: center;
            padding: 2rem;
            position: relative;
            overflow-y: auto;
        }

        .signup-right::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg width="100" height="100" xmlns="http://www.w3.org/2000/svg"><rect width="100" height="100" fill="none"/><path d="M0 0L100 100M100 0L0 100" stroke="rgba(248,215,148,0.03)" stroke-width="2"/></svg>');
            opacity: 0.5;
        }

        .signup-form-container {
            width: 100%;
            max-width: 500px;
            position: relative;
            z-index: 1;
            animation: fadeInRight 0.8s ease-out;
            padding: 3rem 0 2rem 0;
        }

        .form-header {
            text-align: center;
            margin-bottom: 2.5rem;
        }

        .form-header h2 {
            font-family: 'Playfair Display', serif;
            font-size: 2rem;
            color: var(--color-pale-gold);
            margin-bottom: 0.5rem;
        }

        .form-header p {
            
            color: rgba(248, 215, 148, 0.8);
            font-size: 1rem;
        }

        .form-group {
            margin-bottom: 1.2rem;
        }

        .form-label {
            display: block;
            font-weight: 500;
            color: var(--color-pale-gold);
            margin-bottom: 0.75rem;
            font-size: 0.95rem;
            opacity: 0.9;
        }

        .form-input {
            width: 100%;
            padding: 1.2rem 1.5rem;
            border: none;
            border-radius: 12px;
            font-family: 'Outfit', sans-serif;
            font-size: 1rem;
            color: #1a2d28;
            background: rgba(248, 215, 148, 0.15);
            backdrop-filter: blur(10px);
            transition: all 0.3s ease;
        }

        .form-input::placeholder {
            color: rgba(248, 215, 148, 0.5);
        }

        .form-input:focus {
            outline: none;
            background: rgba(248, 215, 148, 0.25);
            box-shadow: 0 0 0 4px rgba(248, 215, 148, 0.2);
            color: #1a2d28;
        }

        .password-hint {
            font-size: 0.8rem;
            color: rgba(248, 215, 148, 0.7);
            margin-top: 0.4rem;
        }

        .btn-signup {
            width: 100%;
            padding: 1.3rem;
            background: linear-gradient(135deg, var(--color-egyptian-earth) 0%, #a35628 100%);
            color: white;
            border: none;
            border-radius: 12px;
            font-family: 'Outfit', sans-serif;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 8px 20px rgba(187, 104, 48, 0.3);
            margin-top: 0.5rem;
        }

        .btn-signup:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 30px rgba(187, 104, 48, 0.4);
        }

        .alert {
            padding: 0.875rem;
            border-radius: 12px;
            margin-bottom: 1.2rem;
            font-size: 0.9rem;
            backdrop-filter: blur(10px);
        }

        .alert-error {
            background: rgba(220, 53, 69, 0.2);
            color: #ffdddd;
            border: 1px solid rgba(220, 53, 69, 0.4);
        }

        .form-footer {
            text-align: center;
            margin-top: 1.5rem;
            padding-top: 1.2rem;
            border-top: 1px solid rgba(248, 215, 148, 0.2);
        }

        .form-footer p {
            color: rgba(248, 215, 148, 0.8);
            margin-bottom: 0;
        }

        .form-footer a {
            color: var(--color-pale-gold);
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .form-footer a:hover {
            color: var(--color-egyptian-earth);
            text-decoration: underline;
        }

        .back-link {
            display: inline-block;
            margin-top: 1rem;
            color: rgba(248, 215, 148, 0.7);
            text-decoration: none;
            font-size: 0.95rem;
            transition: color 0.3s ease;
        }

        .back-link:hover {
            color: var(--color-pale-gold);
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
            .signup-wrapper {
                grid-template-columns: 1fr;
            }
            
            .signup-left {
                display: none;
            }
            
            .signup-right {
                padding: 2rem;
            }
        }

        @media (max-width: 576px) {
            .signup-overlay h1 {
                font-size: 2.5rem;
            }
            
            .form-header h2 {
                font-size: 1.75rem;
            }
            
            .signup-form-container {
                padding: 1.5rem;
            }
        }
        /* Password toggle improvements */
        .input-with-toggle { position: relative; }
        .input-with-toggle .pw-toggle { position: absolute; right:12px; top:50%; transform:translateY(-50%); background:transparent; border:none; color:var(--color-pale-gold); cursor:pointer; font-size:0.95rem; padding:6px; display:flex; align-items:center; justify-content:center; }
        .input-with-toggle .pw-toggle:focus { outline: 3px solid rgba(248,215,148,0.18); border-radius:6px; }
        .input-with-toggle .pw-icon svg { display:block; width:18px; height:18px; }
        .input-with-toggle .form-input { padding-right:44px; }
    </style>
</head>
<body>
    <div class="signup-wrapper">
        <!-- Left Side - Image/Branding -->
        <div class="signup-left">
            <img src="<?php echo BASE_URL; ?>loginbgpic.jpg" alt="OrMin Heritage Museum" class="signup-image">
            <div class="signup-overlay">
                <h1>Join Our Community</h1>
                <p>Create an account to manage group reservations and plan educational visits to OrMin Heritage Museum</p>
            </div>
        </div>

        <!-- Right Side - Signup Form -->
        <div class="signup-right">
            <div class="signup-form-container">
                <div class="form-header">
                    <h2>Create Account</h2>
                    <p>Register for Group Organizer Access</p>
                </div>

                <?php if (isset($error)): ?>
                    <div class="alert alert-error">
                        <?php echo $error; ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="<?php echo BASE_URL; ?>group-reservation/signup" id="signupForm">
                    <div class="form-group">
                        <label class="form-label" for="first_name">First Name</label>
                        <input type="text" id="first_name" name="first_name" class="form-input" required placeholder="John" value="<?php echo isset($first_name) ? htmlspecialchars($first_name) : ''; ?>">
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="last_name">Last Name</label>
                        <input type="text" id="last_name" name="last_name" class="form-input" required placeholder="Doe" value="<?php echo isset($last_name) ? htmlspecialchars($last_name) : ''; ?>">
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="organization">Organization/School Name</label>
                        <input type="text" id="organization" name="organization" class="form-input" required placeholder="Your organization name" value="<?php echo isset($organization) ? htmlspecialchars($organization) : ''; ?>">
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="email">Email Address</label>
                        <input type="email" id="email" name="email" class="form-input" required placeholder="your.email@example.com" value="<?php echo isset($email) ? htmlspecialchars($email) : ''; ?>">
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="phone">Phone Number</label>
                        <input type="tel" id="phone" name="phone" class="form-input" required placeholder="0912-345-6789" value="<?php echo isset($phone) ? htmlspecialchars($phone) : ''; ?>">
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="password">Password</label>
                        <div class="input-with-toggle">
                            <input type="password" id="password" name="password" class="form-input pw-input" required minlength="8" placeholder="Create a strong password" aria-describedby="password-toggle">
                            <button type="button" id="password-toggle" class="pw-toggle" aria-label="Show password" title="Show password">
                                <span class="pw-icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" focusable="false"><path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"></path><circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                </span>
                            </button>
                        </div>
                        <p class="password-hint">Minimum 8 characters required</p>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="confirm_password">Confirm Password</label>
                        <div class="input-with-toggle">
                            <input type="password" id="confirm_password" name="confirm_password" class="form-input pw-input" required placeholder="Re-enter your password" aria-describedby="confirm-password-toggle">
                            <button type="button" id="confirm-password-toggle" class="pw-toggle" aria-label="Show confirmed password" title="Show confirmed password">
                                <span class="pw-icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" focusable="false"><path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"></path><circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                </span>
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="btn-signup">Create Account</button>
                </form>

                <div class="form-footer">
                    <p>Already have an account? <a href="<?php echo BASE_URL; ?>group-reservation/login">Sign in here</a></p>
                    <a href="<?php echo BASE_URL; ?>" class="back-link">← Back to Museum Home</a>
                </div>
            </div>
        </div>
    </div>
</body>
<script>
// Toggle password visibility for signup form (icon buttons)
(function(){
    function attachToggle(btnId, inputId){
        var btn = document.getElementById(btnId);
        var inp = document.getElementById(inputId);
        if (!btn || !inp) return;
        var iconWrap = btn.querySelector('.pw-icon');
        var eye = '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" focusable="false"><path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"></path><circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>';
        var eyeOff = '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" focusable="false"><path d="M17.94 17.94A10.94 10.94 0 0 1 12 19c-7 0-11-7-11-7 .9-1.6 2.2-3 3.8-4.17" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/><path d="M9.88 9.88A3 3 0 0 0 14.12 14.12" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/><path d="M1 1l22 22" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>';
        if (iconWrap && iconWrap.innerHTML.trim() === '') iconWrap.innerHTML = eye;
        btn.addEventListener('click', function(){
            if (inp.type === 'password'){
                inp.type = 'text';
                if (iconWrap) iconWrap.innerHTML = eyeOff;
                btn.setAttribute('aria-label','Hide password');
            } else {
                inp.type = 'password';
                if (iconWrap) iconWrap.innerHTML = eye;
                btn.setAttribute('aria-label','Show password');
            }
        });
    }
    attachToggle('password-toggle','password');
    attachToggle('confirm-password-toggle','confirm_password');
})();

// Form validation
document.getElementById('signupForm').addEventListener('submit', function(e) {
    const password = document.getElementById('password').value;
    const confirmPassword = document.getElementById('confirm_password').value;

    if (password !== confirmPassword) {
        e.preventDefault();
        alert('Passwords do not match. Please try again.');
        return false;
    }

    if (password.length < 8) {
        e.preventDefault();
        alert('Password must be at least 8 characters long.');
        return false;
    }
});
</script>
</html>
