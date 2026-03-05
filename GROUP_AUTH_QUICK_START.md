# Quick Start - Separate Group Reservation Authentication

## ✅ What's Done

Your group reservation system now has **its own independent login/signup** - completely separate from the main museum authentication!

## 🚀 How to Test

### Step 1: Create a Group Organizer Account
1. Open browser: `http://localhost/app-dev-hihi/group-reservation`
2. You'll be redirected to: `/group-reservation/login`
3. Click **"Create Account"**
4. Fill the signup form:
   ```
   First Name: Maria
   Last Name: Cruz
   Organization: Calapan National High School
   Email: maria.cruz@cnhs.edu.ph
   Phone: 0912-345-6789
   Password: password123
   Confirm Password: password123
   ```
5. Click **"Create Account"**
6. ✅ You'll be auto-logged in and redirected to the reservation form!

### Step 2: Create a Reservation
1. Fill out the group reservation form
2. Submit
3. You'll be redirected to `/my-reservations` (your dashboard)
4. See your pending reservation!

### Step 3: Test Logout & Login
1. Click **"Logout"** in the top navigation
2. You'll be logged out and see a success message
3. Try to access: `http://localhost/app-dev-hihi/group-reservation`
4. ✅ Redirected back to login!
5. Login with your credentials:
   ```
   Email: maria.cruz@cnhs.edu.ph
   Password: password123
   ```
6. ✅ You're back in!

### Step 4: Verify Independence
1. Open another tab
2. Visit the main museum site: `http://localhost/app-dev-hihi/auth/login`
3. Notice you're NOT logged in there
4. ✅ **Separate authentication systems working!**

## 📋 Key URLs

| Purpose | URL |
|---------|-----|
| **Group Login** | `/group-reservation/login` |
| **Group Signup** | `/group-reservation/signup` |
| **New Reservation** | `/group-reservation` (requires login) |
| **My Dashboard** | `/my-reservations` (requires login) |
| **Cancel Reservation** | `/group-reservation/cancel/{id}` |
| **Logout** | `/group-reservation/logout` |

## 🔐 How It Works

### Session Variables (Group Auth)
- `group_user_logged_in` - Are you logged in?
- `group_user_id` - Your user ID
- `group_user_email` - Your email
- `group_user_name` - Your full name
- `group_user_organization` - Your organization

### User Types in Database
- `regular` - Normal website users
- `group_organizer` - ⭐ Group reservation users (you!)
- `admin` - Museum administrators

## 🎨 UI Features

### Login Page
- Clean, professional design
- Museum branding (green & gold colors)
- Error/success messages
- Link to signup
- Info box: "This login is for group organizers"

### Signup Page
- Two-column layout for names
- Organization field (required for group organizers)
- Phone number collection
- Password strength requirements
- Real-time validation

### Dashboard
- All your reservations in one place
- Status badges (pending, approved, cancelled)
- Cancel buttons (with policy warnings)
- Empty state if no reservations

## 🔄 Complete Flow

```
┌─────────────────────────────────────┐
│ User visits /group-reservation      │
│ (not logged in)                     │
└──────────────┬──────────────────────┘
               │
               ▼
┌─────────────────────────────────────┐
│ Redirected to                       │
│ /group-reservation/login            │
└──────────────┬──────────────────────┘
               │
        ┌──────┴──────┐
        │             │
        ▼             ▼
┌──────────┐   ┌──────────┐
│  Login   │   │  Signup  │
└────┬─────┘   └────┬─────┘
     │              │
     │         ┌────▼──────────────────┐
     │         │ Create account with   │
     │         │ user_type='group_     │
     │         │ organizer'            │
     │         └────┬──────────────────┘
     │              │
     └──────┬───────┘
            ▼
┌─────────────────────────────────────┐
│ Set group_user_* session vars       │
└──────────────┬──────────────────────┘
               ▼
┌─────────────────────────────────────┐
│ Access granted to:                  │
│ • /group-reservation (form)         │
│ • /my-reservations (dashboard)      │
│ • /group-reservation/cancel/X       │
└─────────────────────────────────────┘
```

## ✨ What Makes This Special

### 1. **Completely Independent**
- Group auth doesn't affect main website auth
- Can be logged into both simultaneously
- Different session variables

### 2. **User Type Security**
- Only `group_organizer` type can access
- Regular users see error message
- Type-based access control

### 3. **Custom Fields**
- Organization name (for group context)
- Phone number (for contact)
- Stored in users table

### 4. **Smart Redirects**
- Saves intended URL before login
- Returns you to where you wanted to go
- Auto-login after signup

## 🧪 Testing Scenarios

### ✅ Scenario 1: First-Time User
1. Visit group reservation
2. Get redirected to login
3. Click signup
4. Fill form → Create account
5. Auto-logged in
6. See reservation form
7. **PASS if you can submit a reservation**

### ✅ Scenario 2: Returning User
1. Visit `/group-reservation/login`
2. Enter email/password
3. Click login
4. **PASS if you reach the reservation form**

### ✅ Scenario 3: Wrong User Type
1. Try logging in with a regular user account
2. **PASS if you see:** "This account is not registered for group reservations"

### ✅ Scenario 4: Session Persistence
1. Login as group organizer
2. Create a reservation
3. Visit `/my-reservations`
4. See your reservation
5. Logout
6. Try `/group-reservation`
7. **PASS if redirected to login**

### ✅ Scenario 5: Independent Sessions
1. Login to group reservations in Tab 1
2. Visit main site in Tab 2
3. **PASS if Tab 2 shows you're NOT logged in**

## 🛠️ Database Setup

The migration has been run! Your `users` table now has:
- ✅ `user_type` column (ENUM)
- ✅ `organization` column (VARCHAR)
- ✅ `phone` column (VARCHAR)
- ✅ Index on `user_type`

## 📊 Verify in Database

```sql
-- Check your group organizer account
SELECT id, full_name, email, user_type, organization, phone
FROM users
WHERE user_type = 'group_organizer';

-- Check your reservations
SELECT 
    gr.id,
    gr.organization_name,
    gr.visit_date,
    gr.status,
    u.full_name AS created_by,
    u.organization AS user_org
FROM group_reservations gr
LEFT JOIN users u ON gr.user_id = u.id
WHERE u.user_type = 'group_organizer';
```

## 🎯 Success Criteria

You'll know it's working when:
- ✅ Can signup with organization info
- ✅ Auto-logged in after signup
- ✅ Can create reservations
- ✅ Can see your reservations in dashboard
- ✅ Can logout and login back
- ✅ Redirected to login when not authenticated
- ✅ Main auth and group auth work independently

## 📝 Next Steps

After testing the basic flow:

1. **Create Multiple Reservations**
   - Test different dates and times
   - Check the dashboard updates

2. **Test Cancellation**
   - Cancel a future reservation
   - See the policy warning

3. **Test Late Cancellation**
   - Create reservation for tomorrow
   - Try to cancel (should show penalty)

4. **Check Email Notifications**
   - Verify confirmation emails
   - Test notification system

5. **Admin Integration**
   - Have admin approve a reservation
   - Check if you receive approval email

## 🆘 Troubleshooting

### Can't access login page?
- Check Apache is running
- Verify URL: `http://localhost/app-dev-hihi/group-reservation/login`

### Signup fails?
- Check all fields are filled
- Ensure passwords match
- Try a different email

### Login fails?
- Verify you signed up through `/group-reservation/signup`
- Check password is correct
- Ensure account has `user_type='group_organizer'`

### Session not working?
- Clear browser cookies
- Restart Apache
- Check session configuration

---

## 🎉 You're All Set!

Your group reservation system now has **professional, independent authentication** that's completely separate from the main museum system. 

**Start testing at:** `http://localhost/app-dev-hihi/group-reservation`

Happy testing! 🚀
