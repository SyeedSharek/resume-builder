# Authentication Integration Test Guide

## Overview
This guide provides comprehensive testing instructions for the TalentHub API authentication system.

## Test Setup

### 1. Test User Credentials
- **Admin**: admin@talenthub.com / password
- **Customer**: Create via registration or seed
- **Instructor**: Create via registration or seed  
- **Vendor**: Create via registration or seed

### 2. API Base URL
```
http://localhost/api/v1
```

## Authentication Flow Tests

### Admin Authentication

#### Login Test
```bash
curl -X POST http://localhost/api/v1/admin/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "admin@talenthub.com",
    "password": "password"
  }'
```

**Expected Response:**
```json
{
  "success": true,
  "message": "Login successful",
  "data": {
    "user": {
      "id": 1,
      "name": "Admin User",
      "email": "admin@talenthub.com",
      "role": "admin"
    },
    "token": "1|abc123...",
    "token_type": "Bearer"
  }
}
```

#### Profile Test (Protected Route)
```bash
curl -X GET http://localhost/api/v1/admin/profile \
  -H "Authorization: Bearer YOUR_TOKEN_HERE" \
  -H "Content-Type: application/json"
```

#### Logout Test
```bash
curl -X POST http://localhost/api/v1/admin/logout \
  -H "Authorization: Bearer YOUR_TOKEN_HERE" \
  -H "Content-Type: application/json"
```

### Customer Authentication

#### Login Test
```bash
curl -X POST http://localhost/api/v1/customer/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "customer@example.com",
    "password": "password"
  }'
```

#### Access Customer Dashboard
```bash
curl -X GET http://localhost/api/v1/customer/dashboard \
  -H "Authorization: Bearer YOUR_TOKEN_HERE" \
  -H "Content-Type: application/json"
```

### Instructor Authentication

#### Login Test
```bash
curl -X POST http://localhost/api/v1/instructor/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "instructor@example.com",
    "password": "password"
  }'
```

#### Access Instructor Dashboard
```bash
curl -X GET http://localhost/api/v1/instructor/dashboard \
  -H "Authorization: Bearer YOUR_TOKEN_HERE" \
  -H "Content-Type: application/json"
```

### Vendor Authentication

#### Login Test
```bash
curl -X POST http://localhost/api/v1/vendor/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "vendor@example.com",
    "password": "password"
  }'
```

#### Access Vendor Dashboard
```bash
curl -X GET http://localhost/api/v1/vendor/dashboard \
  -H "Authorization: Bearer YOUR_TOKEN_HERE" \
  -H "Content-Type: application/json"
```

## Error Scenarios

### Invalid Credentials
```bash
curl -X POST http://localhost/api/v1/admin/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "admin@talenthub.com",
    "password": "wrongpassword"
  }'
```

**Expected Response:**
```json
{
  "success": false,
  "message": "Invalid credentials",
  "data": null,
  "errors": null,
  "meta": {
    "timestamp": "2024-01-01T00:00:00.000000Z",
    "request_id": "unique-id",
    "version": "v1"
  }
}
```

### Wrong Role Access
```bash
# Try to access admin endpoint with customer token
curl -X GET http://localhost/api/v1/admin/dashboard \
  -H "Authorization: Bearer CUSTOMER_TOKEN_HERE" \
  -H "Content-Type: application/json"
```

**Expected Response:**
```json
{
  "success": false,
  "message": "Unauthorized access",
  "data": null,
  "errors": {
    "role": "Insufficient permissions"
  },
  "meta": {
    "timestamp": "2024-01-01T00:00:00.000000Z",
    "request_id": "unique-id",
    "version": "v1"
  }
}
```

### Missing Token
```bash
curl -X GET http://localhost/api/v1/admin/profile \
  -H "Content-Type: application/json"
```

**Expected Response:**
```json
{
  "message": "Unauthenticated."
}
```

### Rate Limiting Test
```bash
# Make 61+ requests within a minute to test rate limiting
for i in {1..65}; do
  curl -X POST http://localhost/api/v1/admin/login \
    -H "Content-Type: application/json" \
    -d '{"email":"admin@talenthub.com","password":"password"}'
  echo "Request $i"
done
```

## Postman Collection

### Environment Variables
```json
{
  "base_url": "http://localhost/api/v1",
  "admin_token": "",
  "customer_token": "",
  "instructor_token": "",
  "vendor_token": ""
}
```

### Collection Structure
```
TalentHub API Tests/
├── Admin/
│   ├── Login
│   ├── Profile
│   ├── Dashboard
│   └── Logout
├── Customer/
│   ├── Login
│   ├── Profile
│   ├── Dashboard
│   └── Logout
├── Instructor/
│   ├── Login
│   ├── Profile
│   ├── Dashboard
│   └── Logout
└── Vendor/
    ├── Login
    ├── Profile
    ├── Dashboard
    └── Logout
```

## Security Validation

### Token Validation
1. **Token Format**: Verify tokens follow Sanctum format
2. **Token Expiry**: Test token expiration (if configured)
3. **Token Revocation**: Verify logout properly revokes tokens
4. **Token Scope**: Ensure tokens are role-specific

### CORS Testing
```bash
curl -X OPTIONS http://localhost/api/v1/admin/login \
  -H "Origin: http://localhost:3000" \
  -H "Access-Control-Request-Method: POST" \
  -H "Access-Control-Request-Headers: Content-Type,Authorization"
```

### Rate Limiting Validation
- Verify 60 requests per minute limit
- Test different endpoints have same limit
- Verify rate limit headers in response

## Database Verification

### Check User Roles
```sql
SELECT u.name, u.email, r.name as role_name 
FROM users u 
JOIN model_has_roles mhr ON u.id = mhr.model_id 
JOIN roles r ON mhr.role_id = r.id 
WHERE mhr.model_type = 'App\\Models\\User';
```

### Check Permissions
```sql
SELECT r.name as role_name, p.name as permission_name 
FROM roles r 
JOIN role_has_permissions rhp ON r.id = rhp.role_id 
JOIN permissions p ON rhp.permission_id = p.id;
```

### Check Active Tokens
```sql
SELECT tokenable_id, name, abilities, last_used_at, created_at 
FROM personal_access_tokens 
WHERE tokenable_type = 'App\\Models\\User';
```

## Troubleshooting

### Common Issues

1. **Migration Errors**
   ```bash
   php artisan migrate:fresh
   php artisan db:seed --class=SimpleRoleSeeder
   ```

2. **Permission Cache Issues**
   ```bash
   php artisan permission:cache-reset
   php artisan config:clear
   php artisan cache:clear
   ```

3. **Token Issues**
   ```bash
   php artisan sanctum:prune-expired
   ```

4. **Role Assignment Issues**
   ```php
   // In tinker
   $user = User::find(1);
   $user->assignRole('admin');
   ```

### Debug Commands
```bash
# Check routes
php artisan route:list --path=api

# Check middleware
php artisan route:list --middleware=auth:sanctum

# Test database connection
php artisan tinker
>>> DB::connection()->getPdo();
```

## Performance Testing

### Load Testing with Apache Bench
```bash
# Test login endpoint
ab -n 100 -c 10 -p login.json -T application/json http://localhost/api/v1/admin/login

# Test authenticated endpoint
ab -n 100 -c 10 -H "Authorization: Bearer TOKEN" http://localhost/api/v1/admin/profile
```

### Memory Usage
```bash
# Monitor memory during authentication
php -d memory_limit=128M artisan serve --host=0.0.0.0 --port=8000
```

## Success Criteria

✅ **Authentication**
- All role logins work correctly
- Tokens are generated and validated
- Role-based access control functions

✅ **Authorization**
- Users can only access their role's endpoints
- Proper error messages for unauthorized access
- Permission system works correctly

✅ **Security**
- Rate limiting is enforced
- Tokens are properly secured
- CORS is configured correctly

✅ **Performance**
- Login response time < 500ms
- Token validation < 100ms
- Database queries optimized

## Next Steps

After successful authentication testing:
1. Implement registration endpoints
2. Add password reset functionality
3. Implement email verification
4. Add two-factor authentication
5. Set up API documentation with authentication examples