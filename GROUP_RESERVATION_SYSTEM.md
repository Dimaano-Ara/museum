# Group Reservation System - Complete Implementation Guide

## Overview

The Enhanced Group Reservation System for Calapan Heritage Museum provides a comprehensive solution for managing group visits with strict time slot control, intelligent cancellation policies, and professional admin management.

## Features Implemented

### 1. **Time Slot Management**
- ✅ Exclusive time slots (only one group per slot)
- ✅ Predefined time slots: 9:00 AM, 11:00 AM, 1:00 PM, 3:00 PM
- ✅ Real-time availability checking
- ✅ Automatic conflict prevention
- ✅ 2-hour duration per slot

### 2. **Reservation Statuses**
- **Pending**: Initial state when request is submitted
- **Approved**: Admin has approved the reservation (slot is locked)
- **Cancelled (Early)**: Cancelled before the deadline (slot released)
- **Cancelled (Late)**: Cancelled after deadline (slot blocked, penalty applied)
- **No-Show**: Group didn't arrive (tracked for analytics)
- **Completed**: Visit successfully completed

### 3. **Cancellation Policy**
- ✅ 48-hour minimum cancellation notice (configurable)
- ✅ Early cancellations: Slot automatically released for other groups
- ✅ Late cancellations: Penalty applied, slot remains blocked
- ✅ Emergency override: Admin can bypass penalties for valid reasons
- ✅ Audit trail for all cancellation actions

### 4. **Smart Booking Rules**
- ✅ Minimum 3-day advance booking requirement
- ✅ Maximum 60 visitors per group (configurable)
- ✅ Duplicate booking prevention
- ✅ Date/time validation
- ✅ Real-time slot availability

### 5. **Admin Management**
- ✅ Comprehensive dashboard with statistics
- ✅ Approve/reject reservations
- ✅ Cancel with reason tracking
- ✅ Mark no-shows and completions
- ✅ Filter by status and date range
- ✅ Complete audit log
- ✅ Emergency override capability

### 6. **Email Notifications**
- ✅ Confirmation on submission
- ✅ Approval notification with details
- ✅ Cancellation notice with penalty info
- ✅ Professional HTML email templates
- ✅ Includes cancellation policy

### 7. **Professional UI**
- ✅ Modern, responsive design
- ✅ Intuitive time slot selector
- ✅ Real-time validation feedback
- ✅ Loading states and animations
- ✅ Accessible and mobile-friendly
- ✅ Consistent with museum branding

## Database Schema

### Main Tables

#### `group_reservations`
```sql
- id (PRIMARY KEY)
- organization_name
- contact_person
- contact_email
- contact_phone
- visitors_count
- visit_date
- visit_time
- status (ENUM)
- time_slot_id (GENERATED, UNIQUE INDEX)
- cancelled_at
- cancelled_by
- cancellation_reason
- is_emergency_override
- penalty_applied
- penalty_amount
- approved_by
- approved_at
- admin_notes
- note
- created_at
- updated_at
```

#### `reservation_settings`
```sql
- id (PRIMARY KEY)
- setting_key (UNIQUE)
- setting_value
- description
- updated_at
```

#### `reservation_audit_log`
```sql
- id (PRIMARY KEY)
- reservation_id (FOREIGN KEY)
- action
- old_status
- new_status
- performed_by
- notes
- created_at
```

## Installation Steps

### 1. Run Database Migration
```bash
# Execute the migration file
mysql -u your_user -p your_database < database/migrations/20260126_enhance_group_reservations.sql
```

### 2. Update Routes (if needed)
Add these routes to your routing configuration:

```php
// Public routes
$route['group-reservation'] = 'GroupReservation/index';
$route['group-reservation/submit'] = 'GroupReservation/submit';
$route['group-reservation/check-availability'] = 'GroupReservation/check_availability';

// Admin routes
$route['admin/group-reservations'] = 'Admin/group_reservations';
$route['admin/reservations/approve/(:num)'] = 'Admin/approve_reservation/$1';
$route['admin/reservations/cancel/(:num)'] = 'Admin/cancel_reservation/$1';
$route['admin/reservations/no-show/(:num)'] = 'Admin/no_show_reservation/$1';
$route['admin/reservations/completed/(:num)'] = 'Admin/complete_reservation/$1';
$route['admin/reservations/view/(:num)'] = 'Admin/view_reservation/$1';
```

### 3. Configure Settings
Default settings are inserted automatically, but you can modify them:

- `cancellation_hours_threshold`: 48 (hours before visit)
- `max_visitors_per_group`: 60
- `late_cancellation_penalty`: 500.00 (PHP)
- `time_slot_duration_minutes`: 120
- `advance_booking_days`: 3

## Usage Guide

### For Visitors

1. **Submit Reservation Request**
   - Fill out the online form
   - Select preferred date (minimum 3 days advance)
   - Choose available time slot
   - Provide contact information
   - Submit for admin approval

2. **Receive Confirmation**
   - Email notification on submission
   - Approval email when admin confirms
   - Reservation ID for reference

3. **Cancel if Needed**
   - Contact admin before deadline
   - Avoid penalties by canceling early
   - Emergency situations handled case-by-case

### For Administrators

1. **Review Pending Requests**
   - Access admin panel at `/admin/group-reservations`
   - View all pending reservations
   - Check conflict with existing bookings

2. **Approve Reservations**
   - Click "Approve" button
   - System locks the time slot
   - Automatic email sent to visitor

3. **Handle Cancellations**
   - Accept cancellation requests
   - System calculates if early/late
   - Applies penalties automatically for late cancellations
   - Use emergency override for valid cases

4. **Track Visits**
   - Mark no-shows if group doesn't arrive
   - Mark completed after successful visit
   - View complete audit history

5. **Manage System Settings**
   - Adjust cancellation deadline
   - Modify visitor limits
   - Update penalty amounts

## Business Logic

### Slot Availability Algorithm
```
1. Check if date is valid (min 3 days from today)
2. Query for existing reservations with status 'pending' or 'approved'
3. If no conflict found → Slot AVAILABLE
4. If conflict exists → Slot UNAVAILABLE
```

### Cancellation Policy Logic
```
1. Calculate hours between now and visit datetime
2. Compare with cancellation_hours_threshold (default 48)
3. If hours >= threshold OR emergency_override:
   - Status = 'cancelled_early'
   - Slot released (available for others)
   - No penalty
4. If hours < threshold:
   - Status = 'cancelled_late'
   - Slot remains blocked
   - Penalty applied
   - Admin notified
```

### Approval Workflow
```
1. Admin reviews pending request
2. System verifies slot still available
3. If available:
   - Update status to 'approved'
   - Lock time slot
   - Send approval email
4. If conflict detected:
   - Prevent approval
   - Notify admin of conflict
```

## API Endpoints

### Public Endpoints
- `GET /group-reservation` - Display reservation form
- `POST /group-reservation/submit` - Submit new reservation
- `GET /group-reservation/check-availability?date=YYYY-MM-DD` - Check slot availability

### Admin Endpoints (Requires Authentication)
- `GET /admin/group-reservations` - List all reservations
- `POST /admin/reservations/approve/{id}` - Approve reservation
- `POST /admin/reservations/cancel/{id}` - Cancel reservation
- `POST /admin/reservations/no-show/{id}` - Mark as no-show
- `POST /admin/reservations/completed/{id}` - Mark as completed
- `GET /admin/reservations/view/{id}` - View reservation details

## Security Considerations

1. **Authentication**: Admin routes protected by session check
2. **Authorization**: Only authenticated admins can manage reservations
3. **Input Validation**: All inputs sanitized and validated
4. **SQL Injection Prevention**: Parameterized queries via Lava framework
5. **CSRF Protection**: Implement CSRF tokens for admin actions
6. **XSS Prevention**: All outputs escaped with htmlspecialchars()

## Performance Optimization

1. **Database Indexes**:
   - `idx_visit_date` on visit_date
   - `idx_status` on status
   - `idx_time_slot` on time_slot_id
   - `unique_time_slot` prevents double booking

2. **Caching**: Consider caching available slots for popular dates

3. **Async Operations**: Email sending doesn't block user response

## Testing Checklist

- [ ] Submit reservation with valid data
- [ ] Try booking same slot twice (should fail)
- [ ] Book within 3-day minimum (should fail)
- [ ] Book with >60 visitors (should cap at 60)
- [ ] Admin approves pending reservation
- [ ] Try approving already-taken slot (should fail)
- [ ] Early cancellation releases slot
- [ ] Late cancellation applies penalty
- [ ] Emergency override bypasses penalty
- [ ] No-show marking works
- [ ] Completed marking works
- [ ] Email notifications send correctly
- [ ] Audit log tracks all actions
- [ ] Mobile responsive design works
- [ ] Time slot availability updates in real-time

## Future Enhancements

1. **Calendar View**: Visual calendar showing available/booked slots
2. **SMS Notifications**: Text message reminders
3. **Payment Integration**: Online payment for deposits
4. **Visitor Portal**: Self-service cancellation and rescheduling
5. **Analytics Dashboard**: Visitor trends and statistics
6. **Multi-language Support**: Tagalog and English options
7. **Automated Reminders**: Email/SMS day before visit
8. **Waitlist System**: Automatic notification when slots open
9. **Group Size Recommendations**: Suggest optimal visit times
10. **Integration with Staff Scheduling**: Ensure adequate staffing

## Troubleshooting

### Issue: Slot shows as unavailable but should be free
- Check for cancelled_late status blocking the slot
- Verify database time_slot_id constraint
- Check for orphaned pending reservations

### Issue: Email notifications not sending
- Verify email configuration in `app/config/email.php`
- Check Email_sender library is properly loaded
- Review email fallback logs

### Issue: Penalty not calculating correctly
- Verify `cancellation_hours_threshold` setting
- Check server timezone configuration
- Ensure visit_time includes seconds (HH:MM:SS)

## Support

For questions or issues with the reservation system:
- Review this documentation
- Check audit logs for reservation history
- Examine error logs in `app/runtime/logs/`
- Contact system administrator

## License

Part of Calapan Heritage Museum Management System
© 2026 All Rights Reserved

---

**System Version**: 2.0
**Last Updated**: January 26, 2026
**Migration File**: `20260126_enhance_group_reservations.sql`
