# Quick Setup Guide

## 🚀 Getting Started

Your admin panel is now ready! Follow these steps to access it:

### 1. Access the Login Page
Open your browser and navigate to:
```
http://localhost/axis-laravel/login
```
Or if using a virtual host:
```
http://your-domain.test/login
```

### 2. Login with Admin Credentials
```
Email: admin@admin.com
Password: password
```

### 3. After Login
You'll be redirected to the **Dashboard** where you can:
- View statistics (Total Users, Roles, Active Users)
- Access quick action buttons
- Navigate using the sidebar menu

## 📋 What You Can Do

### Dashboard
- View system statistics
- Quick access to create users and roles
- Welcome message with your name

### User Management
1. **View Users**: Click "Users" in the sidebar
   - See all users in a DataTable
   - Search, sort, and paginate
   - See user roles as badges

2. **Create User**: Click "Add New User" button
   - Fill in name, email, mobile number
   - Set password
   - Assign roles (can select multiple)

3. **Edit User**: Click the edit icon (pencil) in the users table
   - Update user information
   - Change roles
   - Update password (optional)

4. **Delete User**: Click the delete icon (trash)
   - Confirm deletion in the popup
   - User will be removed

### Role Management
1. **View Roles**: Click "Roles" in the sidebar
   - See all roles with permission counts
   - Search and filter

2. **Create Role**: Click "Add New Role" button
   - Enter role name
   - Select permissions by checking boxes
   - 12 permissions available across users, roles, and permissions

3. **Edit Role**: Click the edit icon
   - Change role name
   - Add/remove permissions

4. **Delete Role**: Click the delete icon
   - Confirm deletion

## 🎨 Features

### DataTables Features
- ✅ Server-side processing for fast loading
- ✅ Search functionality
- ✅ Sortable columns
- ✅ Pagination (10, 25, 50, 75, 100 per page)
- ✅ Responsive design
- ✅ Action buttons (Edit, Delete)
- ✅ Add New button in table header

### Security
- ✅ Login required for all admin pages
- ✅ CSRF protection
- ✅ Password hashing
- ✅ Session management
- ✅ Remember me functionality

### UI/UX
- ✅ Vuexy template design
- ✅ Responsive layout
- ✅ Dark/Light mode switcher
- ✅ SweetAlert2 confirmations
- ✅ Success/Error messages
- ✅ Validation error display
- ✅ User-friendly forms

## 🔑 Default Roles

Your system comes with 4 pre-configured roles:

1. **Super Admin** (12 permissions)
   - Full access to everything
   - Can manage users, roles, and permissions

2. **Admin** (5 permissions)
   - Can list, create, and edit users
   - Can view roles and permissions

3. **Manager** (3 permissions)
   - Can list, create, and edit users

4. **User** (1 permission)
   - Can only list users

## 📝 Default Permissions

12 permissions organized in 3 groups:

**User Permissions:**
- user-list
- user-create
- user-edit
- user-delete

**Role Permissions:**
- role-list
- role-create
- role-edit
- role-delete

**Permission Permissions:**
- permission-list
- permission-create
- permission-edit
- permission-delete

## 🛠️ Sidebar Menu

Your navigation menu includes:

```
📊 Dashboard         - Main dashboard with stats
👥 User Management   - Section header
  ├── 👤 Users      - User CRUD operations
  └── 🛡️ Roles      - Role & permission management
```

## 🔐 Logout

To logout:
1. Click on your avatar/name in the top-right corner
2. Click "Logout" from the dropdown menu
3. You'll be redirected to the login page

## ⚡ Quick Tips

1. **Multiple Role Selection**: Hold Ctrl (Windows) or Cmd (Mac) while clicking to select multiple roles

2. **Password Update**: When editing a user, leave password fields empty to keep the current password

3. **Table Actions**: Hover over icons to see tooltips (Edit, Delete)

4. **Search**: Use the search box in DataTables to filter results instantly

5. **Dark Mode**: Toggle between Light/Dark/System mode using the icon in the navbar

## 📱 Responsive Design

The admin panel works perfectly on:
- 💻 Desktop
- 📱 Tablet
- 📱 Mobile devices

## 🎯 Next Steps

Now that your admin panel is set up, you can:

1. **Create More Users**
   - Add team members
   - Assign appropriate roles

2. **Customize Roles**
   - Create new roles for your organization
   - Assign specific permissions

3. **Add More Permissions**
   - Edit `database/seeders/RolePermissionSeeder.php`
   - Add custom permissions for your application

4. **Customize the Design**
   - The Vuexy template is fully customizable
   - Modify colors, layouts in the theme settings

## 📖 Documentation Files

For more detailed information, check:
- `ADMIN_PANEL_GUIDE.md` - Complete admin panel documentation
- `ROLE_PERMISSION_GUIDE.md` - Role & permission system guide
- `API_REFERENCE.md` - API endpoints reference

## 🆘 Need Help?

If you encounter any issues:
1. Check the browser console for errors
2. Verify database connection in `.env`
3. Clear cache: `php artisan cache:clear`
4. Check logs: `storage/logs/laravel.log`

## ✅ Success Checklist

- [x] Spatie Laravel Permission installed
- [x] Yajra DataTables installed
- [x] Database migrated
- [x] Roles & permissions seeded
- [x] Admin user created
- [x] Authentication working
- [x] Dashboard accessible
- [x] Users CRUD working
- [x] Roles CRUD working
- [x] DataTables functioning
- [x] Menu configured
- [x] Logout working

---

**🎉 Congratulations! Your admin panel is ready to use!**

Start by logging in at: `http://localhost/axis-laravel/login`

Email: `admin@admin.com`
Password: `password`
