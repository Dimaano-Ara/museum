<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title : 'Admin Login - OrMin Heritage Museum'; ?></title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Outfit:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Outfit', sans-serif;
            height: 100vh;
            overflow: hidden;
            -webkit-font-smoothing: antialiased;
        }

        .login-wrapper {
            display: grid;
            grid-template-columns: 1fr 1fr;
            height: 100vh;
        }

        /* Left Side - Image */
        .login-left {
            position: relative;
            overflow: hidden;
            background: #1C2B27;
        }

        .login-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            opacity: 0.75;
        }

        .login-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to bottom, rgba(28,43,39,0.4) 0%, rgba(28,43,39,0.75) 100%);
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            padding: 3rem;
        }

        .login-overlay h1 {
            font-family: 'Playfair Display', serif;
            font-size: 2.25rem;
            color: #ffffff;
            margin-bottom: 0.75rem;
            font-weight: 600;
            letter-spacing: -0.02em;
            line-height: 1.2;
        }

        .login-overlay p {
            font-size: 0.9rem;
            color: rgba(255,255,255,0.65);
            line-height: 1.6;
        }

        /* Right Side - Form */
        .login-right {
            background: #FAFAF8;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2.5rem;
            overflow-y: auto;
        }

        .login-form-container {
            width: 100%;
            max-width: 400px;
        }

        .form-header {
            margin-bottom: 2.25rem;
        }

        .form-header h2 {
            font-family: 'Playfair Display', serif;
            font-size: 1.75rem;
            color: #1C2B27;
            margin-bottom: 0.4rem;
            font-weight: 600;
            letter-spacing: -0.02em;
        }

        .form-header p {
            color: #6B7B78;
            font-size: 0.875rem;
        }

        .form-group {
            margin-bottom: 1.25rem;
        }

        .form-label {
            display: block;
            font-weight: 500;
            color: #2C3D38;
            margin-bottom: 0.5rem;
            font-size: 0.875rem;
        }

        .form-input {
            width: 100%;
            padding: 0.8rem 1rem;
            border: 1.5px solid #D8E0DC;
            border-radius: 8px;
            font-family: 'Outfit', sans-serif;
            font-size: 0.9rem;
            color: #1C2B27;
            background: #ffffff;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }

        .form-input::placeholder {
            color: #A8B5B1;
        }

        .form-input:focus {
            outline: none;
            border-color: #284139;
            box-shadow: 0 0 0 3px rgba(40, 65, 57, 0.1);
        }

        .btn-login {
            width: 100%;
            padding: 0.875rem;
            background: #1C2B27;
            color: white;
            border: none;
            border-radius: 8px;
            font-family: 'Outfit', sans-serif;
            font-size: 0.9rem;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.15s ease;
            margin-top: 0.75rem;
            letter-spacing: 0.01em;
        }

        .btn-login:hover {
            background: #284139;
        }

        .alert {
            padding: 0.875rem 1rem;
            border-radius: 8px;
            margin-bottom: 1.25rem;
            font-size: 0.875rem;
        }

        .alert-error {
            background: #FEF2F2;
            color: #991B1B;
            border: 1px solid #FECACA;
        }

        .alert-success {
            background: #F0FDF4;
            color: #166534;
            border: 1px solid #BBF7D0;
        }

        .form-footer {
            text-align: center;
            margin-top: 1.5rem;
            padding-top: 1.25rem;
            border-top: 1px solid #E8EBE9;
        }

        .form-footer p {
            color: #6B7B78;
            font-size: 0.875rem;
            margin-bottom: 0;
        }

        .form-footer a {
            color: #1C2B27;
            text-decoration: none;
            font-weight: 600;
        }

        .form-footer a:hover {
            text-decoration: underline;
        }

        .back-link {
            display: inline-block;
            margin-top: 0.875rem;
            color: #6B7B78;
            text-decoration: none;
            font-size: 0.875rem;
            transition: color 0.15s ease;
        }

        .back-link:hover {
            color: #1C2B27;
        }

        /* Password toggle */
        .input-with-toggle { position: relative; }
        .input-with-toggle .pw-toggle {
            position: absolute; right: 12px; top: 50%; transform: translateY(-50%);
            background: transparent; border: none; color: #A8B5B1; cursor: pointer;
            padding: 4px; display: flex; align-items: center; justify-content: center;
            transition: color 0.15s ease;
        }
        .input-with-toggle .pw-toggle:hover { color: #1C2B27; }
        .input-with-toggle .pw-icon svg { display: block; width: 17px; height: 17px; }
        .input-with-toggle .form-input { padding-right: 44px; }

        /* Divider */
        .divider {
            display: flex; align-items: center; gap: 1rem;
            margin: 1.25rem 0; color: #A8B5B1; font-size: 0.8rem;
        }
        .divider::before, .divider::after {
            content: ''; flex: 1; height: 1px; background: #E8EBE9;
        }

        /* Google button */
        .btn-google {
            display: flex; align-items: center; justify-content: center; gap: 0.75rem;
            width: 100%; padding: 0.8rem;
            border: 1.5px solid #D8E0DC; border-radius: 8px;
            background: #ffffff; color: #2C3D38; font-weight: 500;
            font-size: 0.875rem; text-decoration: none; font-family: 'Outfit', sans-serif;
            transition: border-color 0.15s ease, background 0.15s ease;
        }
        .btn-google:hover {
            border-color: #A8B5B1; background: #F9FAFA;
        }

        @media (max-width: 968px) {
            .login-wrapper { grid-template-columns: 1fr; overflow: auto; height: auto; }
            .login-left { display: none; }
            .login-right { min-height: 100vh; }
            body { overflow: auto; }
        }
    </style>
</head>
<body>
    <div class="login-wrapper">
        <!-- Left Side - Image/Branding -->
        <div class="login-left">
            <img src="<?php echo BASE_URL; ?>loginbgpic.jpg" alt="OrMin Heritage Museum" class="login-image">
            <div class="login-overlay">
                <h1>OrMin Heritage<br>Museum</h1>
                <p>Museum Information System &mdash;<br>Preserving Culture Through Technology</p>
            </div>
        </div>

        <!-- Right Side - Login Form -->
        <div class="login-right">
            <div class="login-form-container">
                <div class="form-header">
                    <h2>Sign In</h2>
                    <p>Access the Heritage Management System</p>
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

                <form method="POST" action="<?php echo BASE_URL; ?>auth/login">
                    <div class="form-group">
                        <label class="form-label" for="email">Email Address</label>
                        <input type="email" id="email" name="email" class="form-input" required placeholder="you@example.com">
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="password">Password</label>
                        <div class="input-with-toggle">
                            <input type="password" id="password" name="password" class="form-input pw-input" required placeholder="Enter password" aria-describedby="password-toggle">
                            <button type="button" id="password-toggle" class="pw-toggle" aria-label="Show password" title="Show password">
                                <span class="pw-icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/><circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="1.6"/></svg>
                                </span>
                            </button>
                        </div>
                    </div>

                    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1.25rem;">
                        <div style="display: flex; align-items: center; gap: 0.5rem;">
                            <input type="checkbox" id="remember_me" name="remember_me" value="1" style="width:auto; margin:0; accent-color:#1C2B27;">
                            <label for="remember_me" style="margin:0; font-size:0.875rem; color:#2C3D38; cursor:pointer;">Remember me</label>
                        </div>
                        <a href="<?php echo BASE_URL; ?>auth/forgot-password" style="font-size:0.875rem; color:#6B7B78; text-decoration:none;" onmouseover="this.style.color='#1C2B27'" onmouseout="this.style.color='#6B7B78'">Forgot password?</a>
                    </div>

                    <button type="submit" class="btn-login">Sign In</button>
                </form>

                <div class="divider">or</div>

                <a href="<?php echo BASE_URL; ?>auth/google" class="btn-google">
                    <svg width="18" height="18" viewBox="0 0 24 24">
                        <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                        <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                        <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                        <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
                    </svg>
                    Continue with Google
                </a>

                <div class="form-footer">
                    <p>Don't have an account? <a href="<?php echo BASE_URL; ?>auth/signup">Sign up</a></p>
                    <a href="<?php echo BASE_URL; ?>" class="back-link">
                        &larr; Back to website
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>
<script>
(function(){
    var toggle = document.getElementById('password-toggle');
    var pwd = document.getElementById('password');
    if (!toggle || !pwd) return;
    var iconWrap = toggle.querySelector('.pw-icon');
    var eye = '<svg width="17" height="17" viewBox="0 0 24 24" fill="none"><path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/><circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="1.6"/></svg>';
    var eyeOff = '<svg width="17" height="17" viewBox="0 0 24 24" fill="none"><path d="M17.94 17.94A10.94 10.94 0 0 1 12 19c-7 0-11-7-11-7a19.92 19.92 0 0 1 2.8-3.6" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/><path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/><path d="M1 1l22 22" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>';
    toggle.addEventListener('click', function(){
        if (pwd.type === 'password') {
            pwd.type = 'text';
            if (iconWrap) iconWrap.innerHTML = eyeOff;
            toggle.setAttribute('aria-label','Hide password');
        } else {
            pwd.type = 'password';
            if (iconWrap) iconWrap.innerHTML = eye;
            toggle.setAttribute('aria-label','Show password');
        }
    });
})();
</script>
</html>
