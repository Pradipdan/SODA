# Staff Attendance Module Documentation

## Overview
The Staff Attendance module allows users to track staff work hours, payments, and attendance records. All authenticated users can add records, but only Admin, Super Admin, and Manager roles can edit or delete them.

## Features

### ✅ Access Control
- **All Users**: Can view and create staff attendance records
- **Admin/Super Admin/Manager**: Can edit, update, and delete records
- **Soft Deletes**: Deleted records are preserved in database

### ✅ Fields
- **Name**: Staff member or client name
- **Mobile Number**: Contact number
- **In Time**: Check-in time (HH:MM format)
- **Out Time**: Check-out time (HH:MM format)
- **Duration**: Auto-calculated work duration
- **Staff Name**: Name of the staff member
- **Created By**: Automatically set to logged-in user
- **Payment Mode**: Cash or Online
- **Amount**: Payment amount (₹)

### ✅ UI Features
- **DataTables**: Server-side processing with search, sort, pagination
- **SweetAlert2**: Beautiful confirmation dialogs for delete actions
- **Toastr**: Toast notifications for success/error messages
- **Responsive Design**: Works on all devices
- **Export Options**: Print, CSV, Excel, PDF, Copy

## Routes

```php
Route::resource('staff-attendance', StaffAttendanceController::class);
```

### Available Routes:
- `GET /staff-attendance` - List all records
- `GET /staff-attendance/create` - Show create form
- `POST /staff-attendance` - Store new record
- `GET /staff-attendance/{id}/edit` - Show edit form (Admin/Manager only)
- `PUT /staff-attendance/{id}` - Update record (Admin/Manager only)
- `DELETE /staff-attendance/{id}` - Delete record (Admin/Manager only)

## Database Schema

### Table: `staff_attendances`
```sql
- id (bigint, primary key)
- name (varchar)
- mobile_number (varchar, 20)
- in_time (time)
- out_time (time)
- duration (varchar, nullable)
- staff_name (varchar)
- created_by (foreign key -> users.id)
- payment_mode (enum: 'cash', 'online')
- amount (decimal 10,2)
- created_at (timestamp)
- updated_at (timestamp)
- deleted_at (timestamp, nullable) -- Soft delete
```

## Usage Examples

### Create a Record
1. Navigate to "Staff Attendance" from sidebar menu
2. Click "Add New Record" button
3. Fill in all required fields:
   - Name
   - Mobile Number
   - In Time (e.g., 09:00)
   - Out Time (e.g., 17:00)
   - Staff Name
   - Payment Mode (Cash/Online)
   - Amount
4. Duration is auto-calculated (displays in Toastr)
5. Click "Save Record"

### Edit a Record (Admin/Manager Only)
1. Go to Staff Attendance list
2. Click edit icon (pencil) on any record
3. Modify fields as needed
4. Click "Update Record"

### Delete a Record (Admin/Manager Only)
1. Go to Staff Attendance list
2. Click delete icon (trash) on any record
3. Confirm deletion in SweetAlert dialog
4. Record is soft-deleted (preserved in database)

## Validation Rules

```php
'name' => 'required|string|max:255'
'mobile_number' => 'required|string|max:20'
'in_time' => 'required|date_format:H:i'
'out_time' => 'required|date_format:H:i|after:in_time'
'staff_name' => 'required|string|max:255'
'payment_mode' => 'required|in:cash,online'
'amount' => 'required|numeric|min:0'
```

## Dashboard Statistics

The dashboard now shows:
- **Staff Records**: Total count of attendance records
- Quick action button to add new staff records
- Quick action button to view all staff attendance

## Notifications

### Success Messages (Toastr - Green)
- "Staff attendance record created successfully!"
- "Staff attendance record updated successfully!"
- "Staff attendance record deleted successfully!"

### Error Messages (Toastr - Red)
- "You do not have permission to edit records!"
- "You do not have permission to update records!"
- "You do not have permission to delete records!"

### Info Messages (Toastr - Blue)
- "Duration: XX:XX hours" (when selecting times)
- "New duration will be: XX:XX hours" (when editing)

### Warning Messages (Toastr - Orange)
- "Out time must be after in time!"

## Files Created/Modified

### New Files:
```
app/Models/StaffAttendance.php
app/Http/Controllers/Admin/StaffAttendanceController.php
database/migrations/2025_12_03_152620_create_staff_attendances_table.php
resources/views/content/staff-attendance/index.blade.php
resources/views/content/staff-attendance/create.blade.php
resources/views/content/staff-attendance/edit.blade.php
```

### Modified Files:
```
routes/web.php - Added staff-attendance resource route
resources/menu/verticalMenu.json - Added Staff Management section
resources/views/layouts/sections/styles.blade.php - Added Toastr & SweetAlert2 CSS
resources/views/layouts/sections/scripts.blade.php - Added Toastr & SweetAlert2 JS
app/Http/Controllers/Admin/DashboardController.php - Added staff attendance count
resources/views/content/dashboard/index.blade.php - Added staff statistics card
resources/views/content/users/index.blade.php - Updated to use Toastr
resources/views/content/roles/index.blade.php - Updated to use Toastr
resources/views/content/branches/index.blade.php - Updated to use Toastr
```

## Global Enhancements

### Toastr Integration
All modules now use Toastr for notifications with:
- Auto-close after 5 seconds
- Progress bar
- Close button
- Top-right positioning
- Smooth animations

### SweetAlert2 Integration
All delete confirmations use SweetAlert2 with:
- Warning icon
- Confirm/Cancel buttons
- Custom styling
- Consistent user experience

## Testing

### Test as Regular User:
1. Login with any user account
2. Navigate to Staff Attendance
3. Create new records ✅
4. Try to edit - Should see "View Only" badge ✅
5. Try to delete - Button should not appear ✅

### Test as Admin/Manager:
1. Login with admin@admin.com / password
2. Navigate to Staff Attendance
3. Create records ✅
4. Edit existing records ✅
5. Delete records (with confirmation) ✅
6. See success notifications ✅

## Duration Calculation

Duration is automatically calculated:
```javascript
// Formula: out_time - in_time
// Example: 17:00 - 09:00 = 08:00 (8 hours)
```

Displayed in format: `HH:MM`

## Payment Modes

- **Cash**: Green badge
- **Online**: Blue badge

## Best Practices

1. **Always verify times**: Ensure out_time is after in_time
2. **Check permissions**: Edit/delete buttons only shown to authorized users
3. **Use soft deletes**: Records can be recovered if needed
4. **Monitor notifications**: Toastr provides immediate feedback
5. **Confirm deletions**: SweetAlert prevents accidental deletions

## Future Enhancements (Optional)

- Add date field for multi-day tracking
- Export attendance reports
- Filter by date range
- Calculate total payments
- Add branch assignment
- SMS notifications for staff
- Overtime calculation
- Attendance analytics

---

**Module Status**: ✅ Fully Functional
**Created**: December 3, 2025
**Laravel Version**: 10.x
**Dependencies**: Yajra DataTables, Toastr, SweetAlert2, Spatie Permissions
