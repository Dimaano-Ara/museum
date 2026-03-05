# ⚡ Quick Start - Authentication Features

## Run This First! 🚀

### Step 1: Database Migration (REQUIRED)

Open phpMyAdmin or MySQL Workbench and run:

```sql
-- Copy the entire contents of database_migration_auth_features.sql and execute
```

Or via command line:
```bash
cd c:\xampp\htdocs\app-dev hihi
mysql -u root -p calapan_heritage < database_migration_auth_features.sql
```

**This adds:**
- 4 new tables (password_reset_tokens, remember_tokens, backup_codes, login_history)
- 3 new columns to users table (google_id, mfa_enabled, mfa_secret)

---

### Step 2: Test Features (NO Setup Needed)

#### ✅ Remember Me (Works Immediately After DB Migration)
1. Go to login page
2. Check "Remember me for 30 days" box
3. Login
4. Close browser
5. Reopen and visit site
6. **You'll be auto-logged in!** 🎉

#### ✅ Role-Based Permissions (Works Now)
All existing users have "Admin" role by default. To test:

```sql
-- Create test users with different roles
UPDATE users SET role = 'Viewer' WHERE id = 2;
UPDATE users SET role = 'Curator' WHERE id = 3;
```

Then add to your Admin controller:

```php
// At top of file
$this->call->library('Permissions');

// In any method
public function delete_artifact($id) {
    Permissions::require('Curator'); // Only Curator and Admin can delete
    // ... rest of code
}
```

---

### Step 3: Google OAuth (Optional - Requires Setup)

**Only if you want Google login:**

1. Go to [Google Cloud Console](https://console.cloud.google.com/)
2. Create project: "Calapan Heritage"
3. Enable Google+ API
4. Create OAuth credentials
5. Add redirect URI: `http://localhost/app-dev%20hihi/auth/google/callback`
6. Copy Client ID and Secret
7. Update `app/controllers/Auth.php`:

```php
private $google_client_id = 'YOUR_CLIENT_ID_HERE';
private $google_client_secret = 'YOUR_CLIENT_SECRET_HERE';
```

**Test:**
- Click "Continue with Google" on login page
- Should redirect to Google
- Select account
- Redirects back to your admin dashboard

---

### Step 4: Password Reset (Optional - Requires Email)

**Only if you want forgot password emails:**

#### Quick Test Setup (Mailtrap - Free)

1. Sign up at [Mailtrap.io](https://mailtrap.io)
2. Get inbox SMTP credentials
3. Create `app/config/email.php`:

```php
<?php
return [
    'protocol' => 'smtp',
    'smtp_host' => 'smtp.mailtrap.io',
    'smtp_port' => 2525,
    'smtp_user' => 'YOUR_MAILTRAP_USER',
    'smtp_pass' => 'YOUR_MAILTRAP_PASS',
    'mailtype' => 'html',
    'charset' => 'utf-8'
];
```

4. Update `Auth.php` forgot_password() method to actually send email

**Note:** Password reset page works, but won't send emails until SMTP configured.

---

## What Works Right Now (After DB Migration)

### ✅ Fully Functional
- ✅ Remember Me checkbox and auto-login
- ✅ Forgot Password page (UI ready)
- ✅ Reset Password page (token validation works)
- ✅ Role-based permissions (Admin/Curator/Viewer)
- ✅ Enhanced login/signup UI

### ⚙️ Needs Configuration
- ⚙️ Google OAuth button (needs API credentials)
- ⚙️ Email sending (needs SMTP setup)

---

## Quick Permission Examples

### In Controller (app/controllers/Admin.php)

```php
public function __construct() {
    parent::__construct();
    $this->call->library('session');
    $this->call->library('Permissions'); // Add this
    
    // Require login
    if (!$this->session->userdata('admin_logged_in')) {
        header('Location: ' . BASE_URL . 'auth/login');
        exit();
    }
}

public function delete_artifact($id) {
    // Only Curator and Admin can delete
    if (!Permissions::check('Curator')) {
        $_SESSION['error'] = 'Access denied. Curator role required.';
        header('Location: ' . BASE_URL . 'admin/artifacts');
        exit();
    }
    
    // Delete logic here
}

public function reports() {
    // Only Admin can view reports
    Permissions::require('Admin', 'admin');
    
    // Reports logic here
}
```

### In View (app/views/admin_artifacts.php)

```php
<!-- Show delete button only to Curators and Admins -->
<?php if (Permissions::can('delete_artifact')): ?>
    <button class="btn-danger" onclick="confirmDelete(<?= $artifact['id'] ?>)">
        Delete
    </button>
<?php endif; ?>

<!-- Show role badge in header -->
<div style="display: flex; align-items: center; gap: 12px;">
    <span>Welcome, <?= $_SESSION['username'] ?></span>
    <?= Permissions::getRoleBadge() ?>
</div>
```

---

## Test Different Roles

```sql
-- Set user as Viewer (read-only)
UPDATE users SET role = 'Viewer' WHERE email = 'test@example.com';

-- Set user as Curator (can edit)
UPDATE users SET role = 'Curator' WHERE email = 'curator@example.com';

-- Set user as Admin (full access)
UPDATE users SET role = 'Admin' WHERE email = 'admin@example.com';
```

Then login as each user and test:
- **Viewer**: Can't see edit/delete buttons
- **Curator**: Can edit/delete artifacts, can't manage users
- **Admin**: Can do everything

---

## Common Issues

### "Table 'remember_tokens' doesn't exist"
**Fix:** Run the database migration SQL file!

### Google OAuth says "redirect_uri_mismatch"
**Fix:** Make sure redirect URI in Google Console matches EXACTLY:
```
http://localhost/app-dev%20hihi/auth/google/callback
```
Note the `%20` for spaces!

### Remember Me not working?
**Check:**
1. Did you run database migration?
2. Did you check the "Remember me" box?
3. Are cookies enabled in browser?
4. Check database: `SELECT * FROM remember_tokens;`

### Permission checks not working?
**Check:**
1. Load library: `$this->call->library('Permissions');`
2. Check session has role: `var_dump($_SESSION['role']);`
3. Update users: `UPDATE users SET role = 'Admin';`

---

## Next Steps

1. ✅ **Run database migration** ← Do this first!
2. ✅ **Test remember me** (works immediately)
3. ✅ **Add permission checks** to your controllers
4. ⚙️ **Set up Google OAuth** (if you want it)
5. ⚙️ **Configure email** (if you want password reset)

---

## Files to Read

- `AUTH_SETUP_GUIDE.md` - Full setup instructions
- `AUTHENTICATION_FEATURES_SUMMARY.md` - Complete overview
- `database_migration_auth_features.sql` - Database changes
- `app/libraries/Permissions.php` - Role checking code

---

## 🎯 The Absolute Minimum

If you're short on time:

1. **Run database migration** (5 minutes)
2. **Test remember me** (1 minute)
3. **Add one permission check** to see it work (5 minutes)

```php
// In Admin.php delete_artifact method
Permissions::require('Admin');
```

That's it! Everything else is optional enhancements.

---

**Good luck with your capstone!** 🏛️

*Questions? Check the detailed guides or test locally first.*
