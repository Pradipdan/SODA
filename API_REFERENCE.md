# API Quick Reference

## Base URL
```
http://your-domain.com/api
```

## User Endpoints

### List Users
```http
GET /api/users
```
**Response:**
```json
{
  "data": [
    {
      "id": 1,
      "name": "John Doe",
      "email": "john@example.com",
      "mobile_number": "+1234567890",
      "roles": [...]
    }
  ]
}
```

### Create User
```http
POST /api/users
Content-Type: application/json

{
  "name": "John Doe",
  "email": "john@example.com",
  "mobile_number": "+1234567890",
  "password": "SecurePass123",
  "roles": ["Admin"]
}
```

### Get User Details
```http
GET /api/users/{id}
```

### Update User
```http
PUT /api/users/{id}
Content-Type: application/json

{
  "name": "John Updated",
  "email": "john.updated@example.com",
  "mobile_number": "+0987654321"
}
```

### Delete User
```http
DELETE /api/users/{id}
```

### Assign Roles to User
```http
POST /api/users/{id}/assign-roles
Content-Type: application/json

{
  "roles": ["Admin", "Manager"]
}
```

### Assign Permissions to User
```http
POST /api/users/{id}/assign-permissions
Content-Type: application/json

{
  "permissions": ["user-create", "user-edit"]
}
```

---

## Role Endpoints

### List Roles
```http
GET /api/roles
```

### Create Role
```http
POST /api/roles
Content-Type: application/json

{
  "name": "Editor",
  "permissions": ["user-list", "user-edit"]
}
```

### Get Role Details
```http
GET /api/roles/{id}
```

### Update Role
```http
PUT /api/roles/{id}
Content-Type: application/json

{
  "name": "Senior Editor",
  "permissions": ["user-list", "user-create", "user-edit"]
}
```

### Delete Role
```http
DELETE /api/roles/{id}
```

### Assign Permissions to Role
```http
POST /api/roles/{id}/assign-permissions
Content-Type: application/json

{
  "permissions": ["user-create", "user-edit", "user-delete"]
}
```

---

## Permission Endpoints

### List Permissions
```http
GET /api/permissions
```

### Create Permission
```http
POST /api/permissions
Content-Type: application/json

{
  "name": "post-create"
}
```

### Get Permission Details
```http
GET /api/permissions/{id}
```

### Update Permission
```http
PUT /api/permissions/{id}
Content-Type: application/json

{
  "name": "post-create-updated"
}
```

### Delete Permission
```http
DELETE /api/permissions/{id}
```

---

## Testing with cURL

### Create a User
```bash
curl -X POST http://localhost/api/users \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Test User",
    "email": "test@example.com",
    "mobile_number": "+1234567890",
    "password": "SecurePass123",
    "roles": ["User"]
  }'
```

### List All Roles
```bash
curl -X GET http://localhost/api/roles
```

### Assign Role to User
```bash
curl -X POST http://localhost/api/users/1/assign-roles \
  -H "Content-Type: application/json" \
  -d '{
    "roles": ["Admin"]
  }'
```

---

## Validation Rules

### User Creation/Update
- `name`: required, string, max 255 characters
- `email`: required, email format, unique
- `mobile_number`: optional, string, max 20 characters
- `password`: required (create only), minimum 8 characters
- `roles`: optional, array of existing role names

### Role Creation/Update
- `name`: required, string, unique
- `permissions`: optional, array of existing permission names

### Permission Creation/Update
- `name`: required, string, unique

---

## Response Codes

- `200` - Success (GET, PUT)
- `201` - Created (POST)
- `204` - No Content (DELETE)
- `400` - Bad Request (validation error)
- `404` - Not Found
- `422` - Unprocessable Entity (validation failed)
- `500` - Server Error
