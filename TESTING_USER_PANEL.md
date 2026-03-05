# Quick Start Guide - User Panel for Group Reservations

## Testing the New User Panel

### Step 1: Create a User Account
1. Open your browser and navigate to: `http://localhost/app-dev-hihi/auth/signup`
2. Fill in the registration form:
   - Full Name: John Doe
   - Email: john@example.com
   - Password: test123
3. Click "Sign Up"
4. You should be logged in automatically

### Step 2: Create a Group Reservation
1. Navigate to: `http://localhost/app-dev-hihi/group-reservation`
2. Fill out the form:
   - **Organization Name:** Sample School
   - **Contact Person:** John Doe
   - **Contact Email:** john@example.com
   - **Contact Phone:** 0912-345-6789
   - **Visit Date:** Select a future date
   - **Time Slot:** Select available slot
   - **Number of Visitors:** 25
   - **Purpose:** Educational tour
3. Click "Submit Reservation"
4. You should be redirected to `/my-reservations` with success message

### Step 3: View Your Reservations
1. You should now see your reservation in the dashboard
2. Notice the status badge showing "PENDING"
3. You should see:
   - Organization name
   - Visit date and time
   - Number of visitors
   - Reservation ID
   - "Cancel Reservation" button

### Step 4: Test Cancellation (Early - No Penalty)
1. Since your reservation is in the future (more than 48 hours away), click "Cancel Reservation"
2. You'll see the cancellation confirmation page with:
   - Green "Free Cancellation" banner
   - Reservation details
   - Optional reason field
   - Confirmation checkbox
3. Check the confirmation box
4. Click "Confirm Cancellation"
5. You'll be redirected back with a success message
6. Status should now show "CANCELLED EARLY"

### Step 5: Test Late Cancellation (With Penalty)

To test this, you'll need to either:
- Create a reservation with a visit time within 48 hours, OR
- Temporarily modify the settings in the database

**Option A: Create a near-future reservation**
1. Go back to `/group-reservation`
2. Select tomorrow's date or a date within 48 hours
3. Submit the form
4. Try to cancel it
5. You should see a RED penalty warning showing ₱500.00

**Option B: Modify settings temporarily**
```sql
UPDATE reservation_settings 
SET setting_value = '9999' 
WHERE setting_key = 'cancellation_hours_threshold';
```
This makes all cancellations "late". Don't forget to revert it after testing!

### Step 6: Test Access Control
1. Logout: `http://localhost/app-dev-hihi/auth/logout`
2. Try to access: `http://localhost/app-dev-hihi/group-reservation`
3. You should be redirected to the login page
4. Try to access: `http://localhost/app-dev-hihi/my-reservations`
5. Should also redirect to login

### Step 7: Test Admin Functions (If you have admin access)
1. Login as admin
2. Go to: `http://localhost/app-dev-hihi/admin/group-reservations`
3. You should see ALL reservations from all users
4. Test approving the pending reservation
5. User should receive email notification

## Quick Verification Checklist

✅ **Authentication:**
- [ ] Can signup new user
- [ ] Can login
- [ ] Cannot access reservation without login
- [ ] Redirect works properly

✅ **Reservation Creation:**
- [ ] Form displays correctly
- [ ] Can select date and time
- [ ] Submission captures user_id
- [ ] Redirect to /my-reservations works
- [ ] Success message shows

✅ **User Dashboard:**
- [ ] Shows all user's reservations
- [ ] Correct status badges
- [ ] Details display properly
- [ ] Cancel button appears for pending/approved
- [ ] Empty state shows if no reservations

✅ **Cancellation:**
- [ ] Can only cancel own reservations
- [ ] Cannot cancel completed/no-show/cancelled
- [ ] Early cancellation: no penalty
- [ ] Late cancellation: shows penalty
- [ ] Confirmation required
- [ ] Status updates correctly

✅ **Navigation:**
- [ ] "My Reservations" link appears
- [ ] Active state highlights correctly
- [ ] Mobile responsive

✅ **Email Notifications:**
- [ ] Confirmation email on submission
- [ ] Approval email from admin
- [ ] Cancellation confirmation email

## Database Verification

Check if user_id is being captured:
```sql
SELECT id, user_id, organization_name, status, created_at 
FROM group_reservations 
ORDER BY created_at DESC 
LIMIT 5;
```

Check audit log:
```sql
SELECT * FROM reservation_audit_log 
ORDER BY created_at DESC 
LIMIT 10;
```

## Common Issues & Solutions

### Issue: "Page not found" on /my-reservations
**Solution:** Clear routing cache or restart Apache

### Issue: user_id is NULL in database
**Solution:** Make sure you're logged in when creating reservation
```sql
-- Check session
SELECT * FROM sessions WHERE user_id IS NOT NULL;
```

### Issue: Cannot cancel reservation
**Solution:** Check reservation status and ownership
```sql
SELECT id, user_id, status FROM group_reservations WHERE id = YOUR_ID;
```

### Issue: Email not sending
**Solution:** Check email configuration in `app/config/email.php`

### Issue: Migration failed
**Solution:** Run migration manually:
```sql
USE calapan_heritage;
ALTER TABLE group_reservations 
ADD COLUMN user_id INT UNSIGNED DEFAULT NULL AFTER id,
ADD INDEX idx_user_id (user_id);
```

## Test Accounts

Create these test accounts for different scenarios:

1. **Regular User**
   - Email: user@test.com
   - Password: test123
   - Use: Create and manage reservations

2. **Admin User** (if not already exists)
   - Check existing admin in database
   - Use: Approve/manage all reservations

## Expected Behavior Summary

| Action | Not Logged In | Logged In (User) | Admin |
|--------|---------------|------------------|-------|
| View /group-reservation | Redirect to login | ✅ Can view | ✅ Can view |
| Submit reservation | Redirect to login | ✅ Can submit | ✅ Can submit |
| View /my-reservations | Redirect to login | ✅ See own only | ❌ Use admin panel |
| Cancel own reservation | Redirect to login | ✅ With policy | ✅ Full control |
| Cancel other's reservation | Redirect to login | ❌ Forbidden | ✅ Can do via admin |

## UI Features to Verify

1. **Hero Header:** Green gradient with museum name
2. **Status Badges:** Color-coded (orange=pending, green=approved, red=cancelled_late, gray=cancelled_early)
3. **Cards:** Professional design with left border accent
4. **Buttons:** Hover effects and disabled states
5. **Alerts:** Success/error messages with icons
6. **Responsive:** Works on mobile (try browser DevTools)

## Performance Checks

- [ ] Page loads under 2 seconds
- [ ] No console errors (F12)
- [ ] AJAX slot checking works
- [ ] Form validation responsive
- [ ] Images/fonts load properly

---

**Need Help?**
- Check logs: `c:\xampp\htdocs\app-dev-hihi\runtime\logs\`
- Verify database: Use phpMyAdmin at `http://localhost/phpmyadmin`
- Test email: Use test tool in `tools/smtp_test_cli.php`

**Ready to Go!** 🚀
Your group reservation system now has a complete user authentication and management panel!
