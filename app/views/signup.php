<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title : 'Sign Up - OrMin Heritage Museum'; ?></title>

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
            align-items: center;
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
            padding: 5rem 0 2rem 0;
        }

        .form-header {
            text-align: center;
            margin-bottom: 3rem;
            margin-top: 4rem;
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

        .alert-success {
            background: rgba(40, 167, 69, 0.2);
            color: #ddffdd;
            border: 1px solid rgba(40, 167, 69, 0.4);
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
                <h1>Join Our Team</h1>
                <p>Create an admin account to manage the OrMin Heritage Museum collection and preserve our cultural legacy</p>
            </div>
        </div>

        <!-- Right Side - Signup Form -->
        <div class="signup-right">
            <div class="signup-form-container">
                <div class="form-header">
                    <h2>Create Account</h2>
                    <p>Register for Admin Access</p>
                </div>

                <?php if (isset($error)): ?>
                    <div class="alert alert-error">
                        <?php echo $error; ?>
                    </div>
                <?php endif; ?>

                <?php if (isset($success)): ?>
                    <div class="alert alert-success">
                        <?php echo $success; ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="<?php echo BASE_URL; ?>auth/signup">
                    <div class="form-group">
                        <label class="form-label" for="username">Username</label>
                        <input type="text" id="username" name="username" class="form-input" required minlength="3" placeholder="Choose a username">
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="email">Email Address</label>
                        <input type="email" id="email" name="email" class="form-input" required placeholder="your.email@example.com">
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="password">Password</label>
                        <div class="input-with-toggle" style="position:relative;">
                            <input type="password" id="password" name="password" class="form-input pw-input" required minlength="6" placeholder="Create a strong password" aria-describedby="password-toggle">
                            <button type="button" id="password-toggle" class="pw-toggle" aria-label="Show password" title="Show password">
                                <span class="pw-icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" focusable="false"><path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"></path><circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                </span>
                            </button>
                        </div>
                        <p class="password-hint">Minimum 6 characters required</p>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="confirm_password">Confirm Password</label>
                        <div class="input-with-toggle" style="position:relative;">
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

                <!-- Google Sign-Up -->
                <div style="margin: 1.2rem 0;">
                    <div style="text-align: center; margin-bottom: 1rem; color: rgba(255,255,255,0.7); font-size: 0.9rem; position: relative;">
                        <span style="background: rgba(255,255,255,0.1); padding: 0 1rem; position: relative; z-index: 1; backdrop-filter: blur(10px);">Or sign up with</span>
                        <div style="position: absolute; top: 50%; left: 0; right: 0; height: 1px; background: rgba(255,255,255,0.2); z-index: 0;"></div>
                    </div>
                    <a href="<?php echo BASE_URL; ?>auth/google" 
                       style="display: flex; align-items: center; justify-content: center; gap: 0.75rem; width: 100%; padding: 0.875rem; border: 2px solid rgba(255,255,255,0.2); border-radius: 12px; background: rgba(255,255,255,0.1); backdrop-filter: blur(10px); color: white; font-weight: 600; text-decoration: none; transition: all 0.3s ease; font-family: 'Outfit', sans-serif;" 
                       onmouseover="this.style.borderColor='rgba(255,255,255,0.4)'; this.style.backgroundColor='rgba(255,255,255,0.15)'" 
                       onmouseout="this.style.borderColor='rgba(255,255,255,0.2)'; this.style.backgroundColor='rgba(255,255,255,0.1)'">
                        <svg width="20" height="20" viewBox="0 0 24 24">
                            <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                            <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                            <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                            <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
                        </svg>
                        Sign up with Google
                    </a>
                </div>

                <div class="form-footer">
                    <p>Already have an account? <a href="<?php echo BASE_URL; ?>auth/login">Sign in here</a></p>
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
</script>
</html>
