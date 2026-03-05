# Group Reservation Penalty System Documentation

## Overview
This document describes the 30-day ban penalty system implemented for group reservations in the Calapan Heritage Museum system. When an approved reservation group fails to arrive, administrators can penalize the user account, preventing them from making any new reservations for 30 days.

## Features Implemented

### 1. Database Schema Changes
- **Migration File**: `database/migrations/20260127_add_user_ban_system.sql`
- **New Column**: `banned_until` (DATETIME) added to the `users` table
- **Index**: Added `idx_banned_until` for faster ban checks
- The column stores the date/time until which a user is banned from making reservations

### 2. Admin Interface Updates

#### New Buttons for Approved Reservations
When a reservation status is "approved", two new action buttons appear:

1. **Arrived Button** (Green)
   - Marks the group as arrived
   - Completes the reservation successfully
   - No penalty is applied

2. **Not Arrived Button** (Red)
   - Displays a warning confirmation dialog
   - Applies a 30-day ban to the user account
   - Marks the reservation as "No Show"
   - Logs the penalty action in the audit trail

### 3. Controller Methods

#### Admin Controller (`app/controllers/Admin.php`)

##### `mark_arrived_reservation($id)`
- **Route**: `POST /admin/reservations/mark-arrived/{id}`
- **Purpose**: Mark group as arrived and complete the reservation
- **Validation**: Only works for reservations with "approved" status
- **Action**: Updates reservation status to "completed"
- **Response**: JSON with success/error message

##### `mark_not_arrived_reservation($id)`
- **Route**: `POST /admin/reservations/mark-not-arrived/{id}`
- **Purpose**: Apply 30-day ban penalty for no-show
- **Validation**: Only works for reservations with "approved" status
- **Actions**:
  - Calculates ban end date (30 days from current time)
  - Updates user's `banned_until` field
  - Marks reservation as "no_show"
  - Logs penalty in audit trail
- **Response**: JSON with success/error message and ban expiry date

### 4. Model Methods

#### Group_reservation_model (`app/models/Group_reservation_model.php`)

##### `is_user_banned($user_id)`
- **Purpose**: Check if a user is currently banned
- **Returns**: 
  - `false` if user is not banned
  - Ban expiry date string if user is banned
- **Auto-cleanup**: Automatically clears expired bans
- **Used in**: Reservation form display and submission

### 5. Ban Enforcement

#### Reservation Form Protection
**File**: `app/controllers/GroupReservation.php`

The ban check is enforced in two places:

1. **Form Display** (`index()` method)
   - Checks ban status when user visits the reservation form
   - Displays error message with ban expiry date
   - Prevents form interaction if banned

2. **Form Submission** (`submit()` method)
   - Validates ban status before processing reservation
   - Returns error message if user is banned
   - Prevents reservation creation during ban period

#### Ban Message Example
```
Your account is currently banned from making reservations until February 26, 2026 3:45 PM. 
This ban was applied due to a no-show on a previous reservation.
```

### 6. JavaScript Functions

**File**: `app/views/admin_group_reservation_management.php`

#### `markArrived(id)`
- Confirms user action
- Sends POST request to mark group as arrived
- Reloads page on success

#### `markNotArrived(id)`
- Shows warning confirmation with penalty details
- Explicitly warns about:
  - 30-day ban application
  - Reservation prevention during ban
  - No-show status
- Sends POST request to apply penalty
- Reloads page on success

### 7. Routes Configuration

**File**: `app/config/routes.php`

New routes added:
```php
$router->post('/admin/reservations/mark-arrived/{id}', 'Admin::mark_arrived_reservation');
$router->post('/admin/reservations/mark-not-arrived/{id}', 'Admin::mark_not_arrived_reservation');
```

## Installation Steps

### 1. Run Database Migration
Execute the migration SQL to add the `banned_until` column:

```bash
# Using MySQL command line
mysql -u root -p calapan_heritage < database/migrations/20260127_add_user_ban_system.sql

# Or via phpMyAdmin
# Import the SQL file: database/migrations/20260127_add_user_ban_system.sql
```

### 2. Clear Cache (if applicable)
If your application uses caching, clear the cache to ensure new routes are recognized.

### 3. Test the Feature
1. Log in as admin
2. Navigate to Group Reservation Management
3. Approve a test reservation
4. Click "Not Arrived" and confirm
5. Verify:
   - User's `banned_until` field is set in database
   - Reservation status changed to "no_show"
   - User cannot create new reservations

## Workflow Example

### Happy Path (Group Arrives)
1. Admin approves reservation → Status: "approved"
2. Group arrives on scheduled date
3. Admin clicks "Arrived" button
4. System marks reservation as "completed"
5. User can make future reservations normally

### Penalty Path (No Show)
1. Admin approves reservation → Status: "approved"
2. Group does NOT arrive on scheduled date
3. Admin clicks "Not Arrived" button
4. System shows warning confirmation
5. Admin confirms action
6. System:
   - Sets `banned_until` = current_time + 30 days
   - Changes reservation status to "no_show"
   - Logs penalty in audit trail
7. User is blocked from making reservations for 30 days
8. After 30 days, ban automatically expires

## Database Fields Reference

### users table
| Column | Type | Description |
|--------|------|-------------|
| banned_until | DATETIME | Date/time until user cannot make reservations. NULL = not banned |

### group_reservations table (existing)
| Column | Type | Description |
|--------|------|-------------|
| status | ENUM | Includes 'no_show' for penalized reservations |
| user_id | INT | Links to users table for ban tracking |

### group_reservation_audit (existing)
Logs all penalty actions with:
- Action: 'penalty_applied'
- Old status: previous status
- New status: 'no_show'
- Performed by: admin username
- Notes: Details about 30-day ban

## Security Considerations

1. **Admin Authorization**: Only authenticated admins can apply penalties
2. **Status Validation**: Penalties only apply to "approved" reservations
3. **Confirmation Dialog**: Prevents accidental penalty application
4. **Audit Trail**: All penalty actions are logged for accountability
5. **Auto-expiry**: Bans automatically expire after 30 days

## User Impact

### For Banned Users
- Cannot submit new reservation requests
- See clear error message with ban expiry date
- Existing approved reservations (if any) remain valid
- Ban automatically lifts after 30 days

### For Administrators
- Clear visual indication of penalty actions
- Confirmation dialog prevents mistakes
- Success/error feedback after actions
- Can track penalties through audit logs

## Troubleshooting

### Ban Not Working
- Verify database migration ran successfully
- Check `banned_until` column exists in `users` table
- Verify user_id is correctly linked in reservations

### User Still Banned After 30 Days
- Check server time vs database time
- Verify ban expiry logic in `is_user_banned()` method
- Manually clear ban: `UPDATE users SET banned_until = NULL WHERE id = {user_id}`

### Buttons Not Appearing
- Verify reservation status is "approved"
- Check JavaScript console for errors
- Ensure routes are properly configured
- Clear browser cache

## Future Enhancements

Potential improvements to consider:
1. Configurable ban duration (not hardcoded to 30 days)
2. Warning system before ban (first offense warning)
3. Ban appeal process for users
4. Email notification when ban is applied
5. Admin interface to view all banned users
6. Option to manually lift bans early
7. Different penalty levels based on frequency

## Code Files Modified

1. `database/migrations/20260127_add_user_ban_system.sql` - New migration
2. `app/views/admin_group_reservation_management.php` - UI buttons and JavaScript
3. `app/controllers/Admin.php` - New controller methods
4. `app/controllers/GroupReservation.php` - Ban validation
5. `app/models/Group_reservation_model.php` - Ban checking logic
6. `app/config/routes.php` - New routes

## Testing Checklist

- [ ] Database migration executes without errors
- [ ] Arrived button marks reservation as completed
- [ ] Not Arrived button shows confirmation dialog
- [ ] Not Arrived applies 30-day ban to user
- [ ] Banned user cannot access reservation form
- [ ] Banned user cannot submit reservation via API
- [ ] Ban expires automatically after 30 days
- [ ] Audit log records penalty actions
- [ ] Admin sees success messages
- [ ] Error handling works for invalid requests

---

**Version**: 1.0  
**Date**: January 27, 2026  
**Author**: System Development Team
