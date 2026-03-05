# Separate Authentication System for Group Reservations

## Overview
The group reservation system now has its **own independent login and signup**, completely separate from the main museum authentication system. This allows group organizers to manage their reservations without interfering with regular user accounts.

## Key Changes

### 1. **Separate Session Variables**
Group reservation users have their own session namespace:

| Session Variable | Purpose |
|-----------------|---------|
| `group_user_logged_in` | Boolean - authentication status |
| `group_user_id` | User ID from database |
| `group_user_email` | User's email address |
| `group_user_name` | User's full name |
| `group_user_organization` | Organization/school name |

This is **completely independent** from the main auth system which uses:
- `user_logged_in`, `user_id`, `user_email`, etc.

### 2. **User Type Distinction**
Added `user_type` column to the `users` table:
- `regular` - Normal museum website users
- `group_organizer` - Group reservation system users
- `admin` - Administrative users

### 3. **Separate Login/Signup Pages**

#### Login Page
- **URL:** `/group-reservation/login`
- **View:** `app/views/group_reservation_login.php`
- **Method:** `GroupReservation::login()`
- **Features:**
  - Email/password authentication
  - Only allows `group_organizer` user type
  - Redirects to intended page after login
  - Shows user-friendly error messages

#### Signup Page
- **URL:** `/group-reservation/signup`
- **View:** `app/views/group_reservation_signup.php`
- **Method:** `GroupReservation::signup()`
- **Features:**
  - Collects: First Name, Last Name, Organization, Email, Phone, Password
  - Automatic username generation from email
  - Sets `user_type` to `group_organizer`
  - Auto-login after successful registration
  - Password confirmation validation

### 4. **Independent Logout**
- **URL:** `/group-reservation/logout`
- **Method:** `GroupReservation::logout()`
- **Behavior:** Clears only group session variables, doesn't affect main auth

## Database Schema Changes

### Migration: `20260126_add_user_type_for_group_reservations.sql`

```sql
ALTER TABLE `users` 
ADD COLUMN `user_type` ENUM('regular', 'group_organizer', 'admin') DEFAULT 'regular' AFTER `email`,
ADD COLUMN `organization` VARCHAR(255) NULL AFTER `full_name`,
ADD COLUMN `phone` VARCHAR(20) NULL AFTER `organization`,
ADD INDEX `idx_user_type` (`user_type`);
```

**New Columns:**
- `user_type` - Distinguishes user categories
- `organization` - School/organization name for group organizers
- `phone` - Contact number for group organizers

## Authentication Flow

### New User Registration Flow:
```
1. User visits /group-reservation (not logged in)
   ↓
2. Redirected to /group-reservation/login
   ↓
3. Clicks "Create Account" → /group-reservation/signup
   ↓
4. Fills registration form (name, org, email, phone, password)
   ↓
5. System creates user with user_type='group_organizer'
   ↓
6. Auto-login with group session variables
   ↓
7. Redirected to /group-reservation form
```

### Existing User Login Flow:
```
1. User visits /group-reservation (not logged in)
   ↓
2. Redirected to /group-reservation/login
   ↓
3. Enters email and password
   ↓
4. System verifies:
   - User exists
   - Password matches
   - user_type = 'group_organizer'
   ↓
5. Sets group session variables
   ↓
6. Redirected to original intended page
```

### Logout Flow:
```
1. User clicks "Logout" in navigation
   ↓
2. Calls /group-reservation/logout
   ↓
3. Clears group_user_* session variables
   ↓
4. Redirected to /group-reservation/login with success message
```

## Routes Configuration

### Authentication Routes:
```php
$router->get('/group-reservation/login', 'GroupReservation::login');
$router->post('/group-reservation/login', 'GroupReservation::login');
$router->get('/group-reservation/signup', 'GroupReservation::signup');
$router->post('/group-reservation/signup', 'GroupReservation::signup');
$router->get('/group-reservation/logout', 'GroupReservation::logout');
```

### Protected Routes (Require Group Auth):
```php
$router->get('/group-reservation', 'GroupReservation::index');
$router->post('/group-reservation', 'GroupReservation::submit');
$router->get('/my-reservations', 'GroupReservation::my_reservations');
$router->get('/group-reservation/cancel/{id}', 'GroupReservation::cancel');
$router->post('/group-reservation/cancel/{id}', 'GroupReservation::cancel');
```

## Controller Methods

### `GroupReservation::check_login()`
```php
private function check_login() {
    if (!$this->session->userdata('group_user_logged_in')) {
        $this->session->set_userdata('redirect_after_login', $_SERVER['REQUEST_URI']);
        header('Location: ' . BASE_URL . 'group-reservation/login');
        exit();
    }
}
```
- Checks for `group_user_logged_in` session
- Saves intended URL for post-login redirect
- Redirects to **group reservation login** (not main auth)

### `GroupReservation::login()`
- Validates email/password
- Checks `user_type = 'group_organizer'`
- Sets group session variables
- Redirects to intended page or `/my-reservations`

### `GroupReservation::signup()`
- Validates all required fields
- Checks password length (min 8 chars)
- Verifies passwords match
- Checks email uniqueness
- Creates user with `user_type='group_organizer'`
- Auto-login after registration

### `GroupReservation::logout()`
- Clears all `group_user_*` session variables
- Redirects to login with success message

## Security Features

### 1. **User Type Verification**
Only users with `user_type = 'group_organizer'` can login through group reservation system.

### 2. **Session Isolation**
Group reservation sessions are completely separate from main auth - no interference.

### 3. **Password Security**
- Minimum 8 characters
- Hashed with `PASSWORD_DEFAULT`
- Confirmation required during signup

### 4. **Ownership Verification**
Users can only view and cancel their own reservations (checked via `user_id`).

### 5. **Redirect Protection**
Stores intended URL and redirects after login to prevent access loss.

## UI Features

### Login Page (`group_reservation_login.php`)
- **Design:** Professional with museum branding
- **Colors:** Primary green (#284139) and gold (#f8d794)
- **Features:**
  - Email and password fields
  - Error message display
  - Success message display (for logout)
  - Link to signup page
  - Back to home link
  - Info box explaining this is for group organizers

### Signup Page (`group_reservation_signup.php`)
- **Design:** Matches login page styling
- **Features:**
  - Two-column layout for first/last name
  - Organization field (required)
  - Phone number field
  - Password requirements display
  - Password confirmation
  - Client-side validation
  - Link to login page
  - Back to home link

### Navigation Updates
All group reservation views now use:
```html
<a href="<?php echo BASE_URL; ?>group-reservation/logout" class="btn-secondary">Logout</a>
```

## Testing the System

### Test Scenario 1: New User Registration
1. Visit: `http://localhost/app-dev-hihi/group-reservation`
2. Should redirect to login page
3. Click "Create Account"
4. Fill form:
   - First Name: Maria
   - Last Name: Santos
   - Organization: San Juan Elementary School
   - Email: maria@sanjuan.edu.ph
   - Phone: 0912-345-6789
   - Password: test1234
   - Confirm Password: test1234
5. Submit → should create account and auto-login
6. Should redirect to group reservation form

### Test Scenario 2: Existing User Login
1. Visit: `http://localhost/app-dev-hihi/group-reservation/login`
2. Enter credentials from Test 1
3. Submit → should login and redirect to form

### Test Scenario 3: Wrong User Type
1. Try to login with a regular user account
2. Should show error: "This account is not registered for group reservations"

### Test Scenario 4: Session Persistence
1. Login as group organizer
2. Create a reservation
3. Check "My Reservations"
4. Logout
5. Visit `/group-reservation` → should redirect to login
6. Login again → should maintain access

### Test Scenario 5: Independent Sessions
1. Login as group organizer in one browser tab
2. Visit main museum site → should NOT be logged in there
3. Login to main site in another tab
4. Both sessions should work independently

## Verification Queries

### Check User Type:
```sql
SELECT id, full_name, email, user_type, organization, phone 
FROM users 
WHERE user_type = 'group_organizer';
```

### Check Group Reservations with User Info:
```sql
SELECT 
    gr.id,
    gr.organization_name,
    u.full_name AS created_by,
    u.email,
    u.organization AS user_org,
    gr.status,
    gr.visit_date
FROM group_reservations gr
LEFT JOIN users u ON gr.user_id = u.id
WHERE u.user_type = 'group_organizer'
ORDER BY gr.created_at DESC;
```

### Check Sessions:
```sql
SELECT * FROM sessions WHERE data LIKE '%group_user%';
```

## Troubleshooting

### Issue: "Unknown column 'first_name'"
**Solution:** The users table uses `full_name`, not separate first/last names. The controller now combines them.

### Issue: Regular users can't login to group reservations
**Expected Behavior:** This is by design. Only accounts created through `/group-reservation/signup` have `user_type='group_organizer'`.

### Issue: Session not persisting
**Solution:** Check `app/config/config.php` for session configuration. Ensure session library is loaded.

### Issue: Redirect loop
**Solution:** Clear browser cookies and session data. Restart Apache/PHP.

## File Summary

### Created Files:
- `app/views/group_reservation_login.php`
- `app/views/group_reservation_signup.php`
- `database/migrations/20260126_add_user_type_for_group_reservations.sql`
- `SEPARATE_AUTH_SYSTEM.md` (this file)

### Modified Files:
- `app/controllers/GroupReservation.php` - Added login/signup/logout methods
- `app/config/routes.php` - Added auth routes
- `app/views/user_reservations.php` - Updated logout link

### Database Changes:
- `users` table: Added `user_type`, `organization`, `phone` columns
- Index on `user_type` for faster queries

## Comparison: Main Auth vs Group Auth

| Feature | Main Auth (`/auth/*`) | Group Auth (`/group-reservation/*`) |
|---------|----------------------|-------------------------------------|
| **Session Prefix** | `user_*` | `group_user_*` |
| **User Type** | `regular`, `admin` | `group_organizer` |
| **Login URL** | `/auth/login` | `/group-reservation/login` |
| **Signup URL** | `/auth/signup` | `/group-reservation/signup` |
| **Logout URL** | `/auth/logout` | `/group-reservation/logout` |
| **Purpose** | General museum access | Group reservation management |
| **Extra Fields** | - | Organization, Phone |
| **Auto-redirect** | Dashboard/Home | Group reservation form |

## Benefits of Separate System

1. **Clear Separation:** Group organizers don't mix with regular users
2. **Focused Experience:** Dedicated UI for reservation management
3. **Custom Fields:** Organization and phone specific to group users
4. **Independent Sessions:** No conflicts between systems
5. **Easier Management:** Can track and manage group organizers separately
6. **Better Security:** Type-based access control

---

**Implementation Date:** January 26, 2026  
**Status:** ✅ Complete and Ready to Test  
**Next Steps:** Test all scenarios and verify session isolation
