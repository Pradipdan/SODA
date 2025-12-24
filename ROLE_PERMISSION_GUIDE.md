# Role & Permission Module with User Management

## Overview
This project now includes a complete Role and Permission management system using **Spatie Laravel Permission** package, along with an enhanced User module.

## Features Implemented

### 1. User Module
The User model has been enhanced with the following fields:
- `name` - User's full name
- `email` - User's email address (unique)
- `password` - Hashed password
- `mobile_number` - User's mobile number (nullable)

### 2. Role & Permission System
Using Spatie Laravel Permission package for robust role and permission management:
- **Roles**: Groups of permissions (e.g., Super Admin, Admin, Manager, User)
- **Permissions**: Specific access rights (e.g., user-create, role-edit)
- **User-Role Relationship**: Users can have multiple roles
- **Role-Permission Relationship**: Roles can have multiple permissions

## Database Structure

### Users Table
- id
- name
- email (unique)
- mobile_number (nullable)
- email_verified_at
- password
- remember_token
- timestamps

### Spatie Permission Tables (auto-created)
- `roles` - Stores roles
- `permissions` - Stores permissions
- `model_has_roles` - User-Role pivot table
- `model_has_permissions` - User-Permission pivot table
- `role_has_permissions` - Role-Permission pivot table

## Pre-seeded Roles & Permissions

### Permissions
- **User Management**: user-list, user-create, user-edit, user-delete
- **Role Management**: role-list, role-create, role-edit, role-delete
- **Permission Management**: permission-list, permission-create, permission-edit, permission-delete

### Roles
1. **Super Admin** - All permissions
2. **Admin** - user-list, user-create, user-edit, role-list, permission-list
3. **Manager** - user-list, user-create, user-edit
4. **User** - user-list

## API Endpoints

### User Management
```
GET    /api/users                           - List all users
POST   /api/users                           - Create new user
GET    /api/users/{user}                    - Show user details
PUT    /api/users/{user}                    - Update user
DELETE /api/users/{user}                    - Delete user
POST   /api/users/{user}/assign-roles       - Assign roles to user
POST   /api/users/{user}/assign-permissions - Assign permissions to user
```

### Role Management
```
GET    /api/roles                           - List all roles
POST   /api/roles                           - Create new role
GET    /api/roles/{role}                    - Show role details
PUT    /api/roles/{role}                    - Update role
DELETE /api/roles/{role}                    - Delete role
POST   /api/roles/{role}/assign-permissions - Assign permissions to role
```

### Permission Management
```
GET    /api/permissions                     - List all permissions
POST   /api/permissions                     - Create new permission
GET    /api/permissions/{permission}        - Show permission details
PUT    /api/permissions/{permission}        - Update permission
DELETE /api/permissions/{permission}        - Delete permission
```

## Usage Examples

### 1. Create a User
```json
POST /api/users
{
    "name": "John Doe",
    "email": "john@example.com",
    "mobile_number": "+1234567890",
    "password": "SecurePassword123",
    "roles": ["Admin"]
}
```

### 2. Create a Role
```json
POST /api/roles
{
    "name": "Editor",
    "permissions": ["user-list", "user-edit"]
}
```

### 3. Create a Permission
```json
POST /api/permissions
{
    "name": "post-create"
}
```

### 4. Assign Roles to User
```json
POST /api/users/1/assign-roles
{
    "roles": ["Admin", "Manager"]
}
```

### 5. Assign Permissions to Role
```json
POST /api/roles/1/assign-permissions
{
    "permissions": ["user-create", "user-edit", "user-delete"]
}
```

## User Model Methods (via HasRoles trait)

### Check Permissions
```php
$user->hasPermissionTo('user-create');
$user->can('user-edit');
```

### Check Roles
```php
$user->hasRole('Admin');
$user->hasAnyRole(['Admin', 'Manager']);
$user->hasAllRoles(['Admin', 'Super Admin']);
```

### Assign/Remove Roles
```php
$user->assignRole('Admin');
$user->assignRole(['Admin', 'Manager']);
$user->removeRole('Admin');
$user->syncRoles(['Admin', 'Manager']); // Sync (removes old, adds new)
```

### Assign/Remove Permissions
```php
$user->givePermissionTo('user-edit');
$user->revokePermissionTo('user-delete');
$user->syncPermissions(['user-list', 'user-edit']);
```

## Middleware Usage

Protect routes using middleware:

```php
// In routes/api.php or routes/web.php
Route::group(['middleware' => ['role:Super Admin']], function () {
    // Routes only for Super Admin
});

Route::group(['middleware' => ['permission:user-create']], function () {
    // Routes only for users with user-create permission
});

Route::group(['middleware' => ['role:Admin|Manager']], function () {
    // Routes for Admin OR Manager
});
```

## Files Created/Modified

### Created Files
- `app/Models/Role.php` - Custom Role model
- `app/Models/Permission.php` - Custom Permission model
- `app/Http/Controllers/UserController.php` - User CRUD controller
- `app/Http/Controllers/RoleController.php` - Role management controller
- `app/Http/Controllers/PermissionController.php` - Permission management controller
- `database/seeders/RolePermissionSeeder.php` - Seed initial roles and permissions

### Modified Files
- `app/Models/User.php` - Added HasRoles trait and mobile_number field
- `database/migrations/2014_10_12_000000_create_users_table.php` - Added mobile_number column
- `routes/api.php` - Added all API routes for users, roles, and permissions
- `composer.json` - Added spatie/laravel-permission package

## Next Steps

1. **Add Middleware Protection**: Add role/permission middleware to routes
2. **Create Views**: Build frontend views for user, role, and permission management
3. **Add Validation Rules**: Enhance validation for mobile numbers
4. **Add User Profile**: Create user profile management endpoints
5. **Implement Audit Log**: Track who made what changes
6. **Add API Authentication**: Implement Sanctum or Passport for API authentication

## Running Migrations

If you need to run migrations again:

```bash
php artisan migrate:fresh --seed
php artisan db:seed --class=RolePermissionSeeder
```

## Cache Clearing

After making changes to roles/permissions:

```bash
php artisan permission:cache-reset
# or
php artisan optimize:clear
```

## Documentation

For more information about Spatie Laravel Permission:
- [Official Documentation](https://spatie.be/docs/laravel-permission)
- [GitHub Repository](https://github.com/spatie/laravel-permission)
