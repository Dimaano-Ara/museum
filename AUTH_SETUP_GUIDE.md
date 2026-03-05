# 🔐 Authentication Features Setup Guide
## Calapan Heritage System

This guide will help you set up and configure the new authentication features added to your system.

---

## ✅ What's Been Added

### 1. **Google OAuth Login** 🔵
- Sign in with Google account
- Automatic user creation
- No password needed

### 2. **Password Reset** 🔑
- Forgot password link on login page
- Secure token-based reset system
- 1-hour expiration for security

### 3. **Remember Me** ☑️
- Stay logged in for 30 days
- Secure cookie-based storage
- Auto-login on return visits

### 4. **User Roles** 👥
- **Admin**: Full system access
- **Curator**: Manage artifacts and content
- **Viewer**: Read-only access

### 5. **Multi-Factor Authentication (MFA)** 🔒
- Database structure ready
- Email or authenticator app codes
- Backup codes for recovery

---

## 📋 Setup Steps

### Step 1: Database Migration

Run the SQL migration file to add required tables and columns:

```bash
# In MySQL Workbench or phpMyAdmin:
# Open and execute: database_migration_auth_features.sql
```

Or run via command line:

```bash
mysql -u root -p calapan_heritage < database_migration_auth_features.sql
```

**This will create:**
- `password_reset_tokens` table
- `remember_tokens` table
- `backup_codes` table (for MFA)
- `login_history` table (security audit log)
- New columns in `users` table: `google_id`, `mfa_enabled`, `mfa_secret`

---

### Step 2: Google OAuth Setup (Optional but Recommended)

#### A. Create Google Cloud Project

1. Go to [Google Cloud Console](https://console.cloud.google.com/)
2. Create a new project or select existing
3. Name it: "Calapan Heritage"

#### B. Configure OAuth Consent Screen (REQUIRED FIRST)

1. In left menu, click "APIs & Services" → "OAuth consent screen"
2. Select **"External"** (unless you have a Google Workspace)
3. Click "Create"
4. Fill in the required fields:
   - **App name**: Calapan Heritage
   - **User support email**: Your email
   - **Developer contact email**: Your email
5. Click "Save and Continue"
6. On "Scopes" page, click "Save and Continue" (default is fine)
7. On "Test users" page, add your Gmail address as a test user
8. Click "Save and Continue"
9. Review and click "Back to Dashboard"

#### C. Enable Google+ API (Optional)

1. In left menu, click "APIs & Services" → "Library"
2. Search for "Google+ API" or "People API"
3. Click "Enable"

**Note:** You may also need to enable "Google People API" instead of Google+ API

#### D. Create OAuth Credentials

1. Go to "APIs & Services" → "Credentials"
2. Click "Create Credentials" → "OAuth client ID"
3. Choose "Web application"
4. Name it: "Calapan Heritage Web"

#### E. Configure Redirect URIs

Add these authorized redirect URIs:
```
http://localhost/app-dev%20hihi/auth/google/callback
http://127.0.0.1/app-dev%20hihi/auth/google/callback
```

**For production (when deployed):**
```
https://yourdomain.com/auth/google/callback
```

#### F. Update Auth.php

Open `app/controllers/Auth.php` and replace:

```php
private $google_client_id = 'YOUR_GOOGLE_CLIENT_ID';
private $google_client_secret = 'YOUR_GOOGLE_CLIENT_SECRET';
```

With your actual credentials from Google Cloud Console.

---

### Step 3: Email Configuration (For Password Reset)

Password reset requires sending emails. Configure SMTP settings:

#### Option A: Gmail SMTP (Easiest for Testing)

1. Go to your Gmail settings
2. Enable 2-factor authentication
3. Generate an "App Password"
4. Update `app/config/email.php` (or create if doesn't exist):

```php
<?php
return [
    'protocol' => 'smtp',
    'smtp_host' => 'smtp.gmail.com',
    'smtp_port' => 587,
    'smtp_user' => 'your-email@gmail.com',
    'smtp_pass' => 'your-app-password',
    'mailtype' => 'html',
    'charset' => 'utf-8',
    'newline' => "\r\n"
];
```

#### Option B: Use Mailtrap (for testing)

1. Sign up at [Mailtrap.io](https://mailtrap.io) (free)
2. Get SMTP credentials
3. Update config with Mailtrap settings

#### Option C: Production Email Services

For production, use:
- **SendGrid** (free tier: 100 emails/day)
- **Mailgun** (free tier: 5,000 emails/month)
- **AWS SES** (pay-as-you-go)

---

### Step 4: Test the Features

#### Test Google OAuth:
1. Click "Continue with Google" on login page
2. Select your Google account
3. Grant permissions
4. Should redirect to admin dashboard

#### Test Password Reset:
1. Click "Forgot password?" on login page
2. Enter your email
3. Check email for reset link (or check Mailtrap inbox)
4. Click link and set new password
5. Login with new password

#### Test Remember Me:
1. Check "Remember me for 30 days" box when logging in
2. Close browser completely
3. Reopen and visit site
4. Should auto-login without entering credentials

---

## 🔧 Configuration Options

### Customize Remember Me Duration

Edit `app/controllers/Auth.php`, find this line:

```php
$expires = time() + (30 * 24 * 60 * 60); // 30 days
```

Change `30` to any number of days you want.

### Customize Password Reset Token Expiration

Edit `app/controllers/Auth.php`, find:

```php
$expires = date('Y-m-d H:i:s', strtotime('+1 hour'));
```

Change `+1 hour` to `+2 hours`, `+30 minutes`, etc.

### Customize Password Requirements

Edit `app/views/reset_password.php` to add/remove requirements:

```html
<ul>
    <li>At least 8 characters long</li>
    <li>Contains uppercase letter</li>
    <li>Contains lowercase letter</li>
    <li>Contains number</li>
    <!-- Add: Contains special character -->
</ul>
```

Then enforce in `Auth.php` reset_password method.

---

## 🔒 Security Best Practices

### 1. Always Use HTTPS in Production
Without HTTPS, cookies and passwords can be intercepted.

### 2. Set Secure Cookie Flags

For production, update cookie creation:

```php
setcookie('remember_token', $token, $expires, '/', '', true, true);
// 3rd parameter true = Secure flag (HTTPS only)
```

### 3. Implement Rate Limiting

Add to `Auth.php` login method to prevent brute force:

```php
// After failed login:
$_SESSION['login_attempts'] = ($_SESSION['login_attempts'] ?? 0) + 1;
if ($_SESSION['login_attempts'] >= 5) {
    // Lock for 15 minutes
    $_SESSION['login_locked_until'] = time() + 900;
}
```

### 4. Clean Up Expired Tokens

Create a scheduled task (cron job) to run daily:

```sql
DELETE FROM password_reset_tokens WHERE expires_at < NOW();
DELETE FROM remember_tokens WHERE expires_at < NOW();
```

### 5. Use Environment Variables

Never commit credentials to Git. Use `.env` file:

```env
GOOGLE_CLIENT_ID=your_id_here
GOOGLE_CLIENT_SECRET=your_secret_here
SMTP_USER=your_email
SMTP_PASS=your_password
```

---

## 🎯 User Roles Implementation

### Define Permissions

Create `app/libraries/Permissions.php`:

```php
<?php
class Permissions {
    public static function check($required_role) {
        $user_role = $_SESSION['role'] ?? null;
        
        $hierarchy = ['Viewer' => 1, 'Curator' => 2, 'Admin' => 3];
        
        return ($hierarchy[$user_role] ?? 0) >= $hierarchy[$required_role];
    }
}
```

### Protect Admin Actions

In `Admin.php` controller:

```php
public function delete_artifact($id) {
    if (!Permissions::check('Curator')) {
        die('Access denied. Curator role required.');
    }
    // ... delete logic
}
```

### Hide UI Elements by Role

In views:

```php
<?php if ($_SESSION['role'] === 'Admin'): ?>
    <button>Delete Artifact</button>
<?php endif; ?>
```

---

## 📊 Multi-Factor Authentication (Future)

The database structure is ready for MFA. To implement:

### Option 1: Email-Based MFA (Simpler)

1. After login, generate 6-digit code
2. Send via email
3. Require code entry before granting access
4. Code expires in 10 minutes

### Option 2: TOTP (Google Authenticator)

1. Install library: `composer require phpgangsta/googleauthenticator`
2. Generate QR code for user
3. User scans with authenticator app
4. Verify code on each login

### Implementation Guide (Email MFA)

Add to `Auth.php` login method after password verification:

```php
if ($user['mfa_enabled']) {
    $code = sprintf("%06d", mt_rand(1, 999999));
    $_SESSION['mfa_pending_user'] = $user['id'];
    $_SESSION['mfa_code'] = $code;
    $_SESSION['mfa_expires'] = time() + 600; // 10 minutes
    
    // Send email with code
    $this->send_mfa_code($user['email'], $code);
    
    header('Location: ' . BASE_URL . 'auth/verify-mfa');
    exit();
}
```

---

## 🐛 Troubleshooting

### Google OAuth not working?

**Error: "redirect_uri_mismatch"**
- Check that redirect URI in Google Console matches EXACTLY
- Include URL encoding: `%20` for spaces

**Error: "invalid_client"**
- Verify Client ID and Client Secret are correct
- Check credentials in `Auth.php`

### Password reset email not sending?

1. Check SMTP credentials
2. Test with Mailtrap first
3. Check spam folder
4. Enable error reporting: `error_reporting(E_ALL);`

### Remember me not working?

- Check if cookies are enabled in browser
- Verify cookie path: `setcookie(..., '/', ...)`
- Check database: `SELECT * FROM remember_tokens;`

### Roles not working?

- Run migration to ensure `role` column exists
- Check session: `var_dump($_SESSION['role']);`
- Update existing users: `UPDATE users SET role = 'Admin';`

---

## 📝 Summary Checklist

- [ ] Run database migration SQL
- [ ] Set up Google OAuth credentials (optional)
- [ ] Configure email/SMTP settings
- [ ] Test Google login
- [ ] Test password reset
- [ ] Test remember me
- [ ] Assign roles to users
- [ ] Implement role-based permissions
- [ ] Add rate limiting for security
- [ ] Set up token cleanup cron job
- [ ] Use HTTPS in production
- [ ] Use environment variables for secrets

---

## 📞 Need Help?

If you encounter issues:

1. Check PHP error log: `runtime/logs/log.txt`
2. Enable debug mode in `app/config/config.php`
3. Test with simpler features first (Remember Me before OAuth)
4. Use browser DevTools Network tab to see errors

---

## 🎉 You're All Set!

Your authentication system now has:
- ✅ Google OAuth
- ✅ Password Reset
- ✅ Remember Me
- ✅ User Roles (ready to implement)
- ✅ MFA Support (ready to implement)

**Next Steps:**
1. Run the database migration
2. Test all features locally
3. Configure Google OAuth
4. Set up email for production
5. Implement role-based permissions
6. Add MFA if needed

Good luck with your capstone project! 🏛️
