# Admin Panel Documentation

## Overview
A complete admin panel built with Laravel 10 and Vuexy template, featuring authentication, user management, and role/permission management with DataTables.

## Features

### ✅ Authentication System
- Login functionality with email and password
- Session-based authentication
- Remember me functionality
- Logout functionality
- Protected routes with middleware

### ✅ Dashboard
- Statistics cards showing:
  - Total Users
  - Total Roles
  - Active Users
- Quick action buttons
- Welcome message with user name

### ✅ User Management
- **List Users** - DataTables with server-side processing
- **Create User** - Form with validation
- **Edit User** - Update user details
- **Delete User** - Soft delete with confirmation
- **Assign Roles** - Multiple role assignment
- Fields: Name, Email, Password, Mobile Number, Roles

### ✅ Role Management
- **List Roles** - DataTables with server-side processing
- **Create Role** - Form with permission assignment
- **Edit Role** - Update role and permissions
- **Delete Role** - With confirmation
- **Assign Permissions** - Checkbox selection

## Login Credentials

### Admin User
```
Email: admin@admin.com
Password: password
```

## Routes

### Public Routes
```
GET  /login                 - Login page
POST /login                 - Process login
```

### Protected Routes (Require Authentication)
```
GET  /dashboard             - Dashboard page
GET  /                      - Redirects to dashboard

User Management:
GET    /users               - List all users
GET    /users/create        - Create user form
POST   /users               - Store new user
GET    /users/{id}/edit     - Edit user form
PUT    /users/{id}          - Update user
DELETE /users/{id}          - Delete user

Role Management:
GET    /roles               - List all roles
GET    /roles/create        - Create role form
POST   /roles               - Store new role
GET    /roles/{id}/edit     - Edit role form
PUT    /roles/{id}          - Update role
DELETE /roles/{id}          - Delete role
```

### Logout
```
POST /logout                - Logout (from navbar dropdown)
```

## Menu Structure

### Sidebar Menu
- **Dashboard** - Main dashboard with statistics
- **User Management** (Section Header)
  - Users - Manage users
  - Roles - Manage roles and permissions

### Navbar
- Style switcher (Light/Dark/System)
- User dropdown menu
  - My Profile
  - Logout

## DataTables Features

### Users Table
- Server-side processing
- Search functionality
- Pagination (10, 25, 50, 75, 100)
- Column sorting
- Role badges display
- Action buttons (Edit, Delete)
- "Add New User" button

### Roles Table
- Server-side processing
- Search functionality
- Pagination
- Column sorting
- Permission count badge
- Action buttons (Edit, Delete)
- "Add New Role" button

## Technologies Used

### Backend
- Laravel 10.x
- Spatie Laravel Permission (v6.23.0)
- Yajra DataTables (v10.11.4)

### Frontend
- Vuexy Admin Template
- Bootstrap 5.3.2
- jQuery 3.7.0
- DataTables 1.13.4
- SweetAlert2 11.7.12
- Tabler Icons

## File Structure

### Controllers
```
app/Http/Controllers/
├── Auth/
│   └── LoginController.php              # Authentication logic
├── Admin/
│   ├── DashboardController.php          # Dashboard
│   ├── UserManagementController.php     # User CRUD
│   └── RoleManagementController.php     # Role CRUD
```

### Views
```
resources/views/
├── content/
│   ├── authentications/
│   │   └── auth-login-basic.blade.php   # Login page
│   ├── dashboard/
│   │   └── index.blade.php              # Dashboard
│   ├── users/
│   │   ├── index.blade.php              # Users list
│   │   ├── create.blade.php             # Create user
│   │   └── edit.blade.php               # Edit user
│   └── roles/
│       ├── index.blade.php              # Roles list
│       ├── create.blade.php             # Create role
│       └── edit.blade.php               # Edit role
```

### Models
```
app/Models/
├── User.php                             # User model with HasRoles trait
├── Role.php                             # Custom Role model
└── Permission.php                       # Custom Permission model
```

### Routes
```
routes/
└── web.php                              # All web routes
```

### Database
```
database/
├── migrations/
│   ├── 2014_10_12_000000_create_users_table.php
│   └── 2025_12_03_145555_create_permission_tables.php
└── seeders/
    ├── RolePermissionSeeder.php         # Seed roles & permissions
    └── AdminUserSeeder.php              # Seed admin user
```

## Usage Examples

### Creating a New User
1. Navigate to **Users** → Click **Add New User** button
2. Fill in the form:
   - Name: Required
   - Email: Required, must be unique
   - Mobile Number: Optional
   - Roles: Select one or more roles (Ctrl+Click for multiple)
   - Password: Required, minimum 8 characters
   - Confirm Password: Required, must match
3. Click **Create User**

### Editing a User
1. Navigate to **Users** → Click **Edit** icon (pencil)
2. Update the desired fields
3. Leave password fields empty to keep current password
4. Click **Update User**

### Deleting a User
1. Navigate to **Users** → Click **Delete** icon (trash)
2. Confirm deletion in SweetAlert modal
3. User will be deleted and table will refresh

### Creating a Role
1. Navigate to **Roles** → Click **Add New Role** button
2. Enter role name
3. Select permissions by checking boxes
4. Click **Create Role**

### Editing a Role
1. Navigate to **Roles** → Click **Edit** icon
2. Update role name if needed
3. Check/uncheck permissions
4. Click **Update Role**

## Pre-configured Roles & Permissions

### Roles
1. **Super Admin** - All permissions
2. **Admin** - user-list, user-create, user-edit, role-list, permission-list
3. **Manager** - user-list, user-create, user-edit
4. **User** - user-list

### Permissions
- user-list, user-create, user-edit, user-delete
- role-list, role-create, role-edit, role-delete
- permission-list, permission-create, permission-edit, permission-delete

## Security Features

### Authentication
- Session-based authentication
- CSRF protection on all forms
- Password hashing with bcrypt
- Remember me functionality

### Authorization
- Middleware protection on all admin routes
- Role-based access control ready (can be implemented)
- Permission-based access control ready

### Form Validation
- Server-side validation on all forms
- Email uniqueness validation
- Password confirmation
- Required field validation

## Customization

### Adding New Menu Items
Edit `resources/menu/verticalMenu.json`:
```json
{
  "url": "your-route",
  "name": "Menu Name",
  "icon": "menu-icon tf-icons ti ti-icon-name",
  "slug": "route-name"
}
```

### Adding Section Headers
```json
{
  "menuHeader": "Section Name"
}
```

### Changing Admin Credentials
Edit `database/seeders/AdminUserSeeder.php` and run:
```bash
php artisan db:seed --class=AdminUserSeeder
```

### Adding More Permissions
Edit `database/seeders/RolePermissionSeeder.php` and add to `$permissions` array.

## Troubleshooting

### Can't Login
- Verify database connection in `.env`
- Run migrations: `php artisan migrate`
- Seed data: `php artisan db:seed --class=RolePermissionSeeder`
- Create admin: `php artisan db:seed --class=AdminUserSeeder`

### DataTables Not Loading
- Clear cache: `php artisan cache:clear`
- Check browser console for JavaScript errors
- Verify route is correct in DataTables ajax configuration

### Menu Not Showing
- Clear config cache: `php artisan config:clear`
- Verify `verticalMenu.json` is properly formatted JSON

### Style Issues
- Run: `npm install`
- Compile assets: `npm run dev` or `npm run prod`

## Performance Tips

1. **Cache Configuration**
   ```bash
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```

2. **Optimize Autoloader**
   ```bash
   composer dump-autoload --optimize
   ```

3. **Enable Query Caching** for better DataTables performance

## Future Enhancements

- [ ] Profile management page
- [ ] Password reset functionality
- [ ] Email verification
- [ ] Activity logs
- [ ] Export users to Excel/PDF
- [ ] Advanced filtering in DataTables
- [ ] Permission-based UI elements hiding
- [ ] Two-factor authentication
- [ ] API token management
- [ ] Bulk user import

## Support

For issues or questions:
- Check Laravel documentation: https://laravel.com/docs
- Spatie Permission: https://spatie.be/docs/laravel-permission
- Yajra DataTables: https://yajrabox.com/docs/laravel-datatables
- Vuexy Template: Check included documentation

## License

This project uses:
- Laravel Framework (MIT License)
- Vuexy Template (Commercial License)
- Spatie Laravel Permission (MIT License)
