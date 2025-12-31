# TalentHub API Test Suite Documentation

## Overview
Comprehensive test suite covering all API endpoints for Admin, Customer, Instructor, and Vendor roles with authentication, authorization, validation, and edge case scenarios.

## Test Structure

### Test File Location
```
tests/Feature/Api/ApiTestSuite.php
```

### Test Coverage

#### 🔐 Authentication Tests
- **admin_authentication_flow()** - Complete admin login/logout flow
- **customer_authentication_and_authorization()** - Customer auth + role restrictions
- **authentication_failure_scenarios()** - Invalid credentials, missing tokens

#### 👤 Admin Role Tests
- **admin_user_management_flow()** - CRUD operations on users
- Dashboard access and metrics validation
- User creation, update, deletion with proper responses
- Bulk operations and status toggles

#### 👨💼 Customer Role Tests
- **customer_resume_management_flow()** - Complete resume lifecycle
- Resume creation, update, duplication, deletion
- Job browsing and application submission
- Profile management and file uploads

#### 👨🏫 Instructor Role Tests
- **instructor_course_management_flow()** - Course creation and management
- Dashboard metrics validation
- Course publishing workflow
- Earnings tracking and analytics

#### 🏢 Vendor Role Tests
- **vendor_job_posting_flow()** - Job posting and management
- Dashboard hiring metrics
- Job creation, publishing, analytics
- Application management workflow

#### 🛡️ Security Tests
- **authorization_failure_scenarios()** - Cross-role access prevention
- Role-based endpoint restrictions
- Data isolation between users
- Token validation and expiration

#### ✅ Validation Tests
- **validation_error_scenarios()** - Input validation
- Required field validation
- Email format validation
- File upload restrictions

#### 📊 API Standards Tests
- **api_response_format_consistency()** - Response format validation
- Pagination structure validation
- Error response format consistency
- Meta information validation

## Running Tests

### Single Test Suite
```bash
php artisan test tests/Feature/Api/ApiTestSuite.php
```

### Specific Test Method
```bash
php artisan test --filter admin_authentication_flow
```

### All API Tests
```bash
php artisan test tests/Feature/Api/
```

### With Coverage
```bash
php artisan test --coverage
```

## Test Scenarios Covered

### Authentication Scenarios
✅ **Success Cases**
- Valid login with correct credentials
- Token generation and validation
- Profile access with valid token
- Successful logout and token revocation

✅ **Failure Cases**
- Invalid email/password combinations
- Missing authentication headers
- Expired or invalid tokens
- Malformed authorization headers

### Authorization Scenarios
✅ **Role-Based Access**
- Admin accessing admin endpoints ✓
- Customer accessing customer endpoints ✓
- Instructor accessing instructor endpoints ✓
- Vendor accessing vendor endpoints ✓

✅ **Access Restrictions**
- Customer accessing admin endpoints ✗ (403)
- Instructor accessing vendor endpoints ✗ (403)
- Vendor accessing instructor endpoints ✗ (403)
- Cross-role data access prevention ✗ (403)

### CRUD Operation Tests
✅ **Admin User Management**
- List users with pagination/search/filters
- Create users with role assignment
- Update user information
- Delete users with proper cleanup
- Bulk operations (activate/deactivate/delete)

✅ **Customer Resume Management**
- List personal resumes
- Create resume with template and sections
- Update resume content
- Duplicate existing resumes
- Delete resumes with cleanup

✅ **Instructor Course Management**
- List instructor courses
- Create courses with content
- Publish/unpublish courses
- Track earnings and analytics

✅ **Vendor Job Management**
- List company jobs
- Create job postings
- Publish/unpublish jobs
- Manage applications and candidates

### Validation Test Cases
✅ **Required Fields**
- Empty title in resume creation
- Missing email in user creation
- Invalid job posting data

✅ **Format Validation**
- Email format validation
- Date format validation
- Numeric field validation
- File type restrictions

✅ **Business Logic Validation**
- Salary range validation (min <= max)
- Date range validation (start <= end)
- Role assignment restrictions
- Status transition rules

### Edge Cases
✅ **Data Isolation**
- Users can only access their own data
- Role-based data filtering
- Company-specific job access
- Student-instructor boundaries

✅ **Rate Limiting**
- Login attempt limitations
- API request throttling
- Bulk operation limits

✅ **File Handling**
- Avatar upload validation
- File size restrictions
- Supported file formats
- Storage cleanup on deletion

## Test Data Setup

### User Creation
```php
$adminUser = User::factory()->create(['email' => 'admin@test.com']);
$adminUser->assignRole('admin');

$customerUser = User::factory()->create(['email' => 'customer@test.com']);
$customerUser->assignRole('customer');
```

### Test Authentication
```php
// Using Sanctum for authenticated requests
Sanctum::actingAs($this->adminUser);

// Or using token-based auth
$token = $response->json('data.token');
$this->withHeaders(['Authorization' => "Bearer $token"])
```

## Expected Response Formats

### Success Response
```json
{
  "success": true,
  "message": "Operation successful",
  "data": { ... },
  "errors": null,
  "meta": {
    "timestamp": "2024-01-01T00:00:00.000000Z",
    "request_id": "unique-id",
    "version": "v1"
  }
}
```

### Error Response
```json
{
  "success": false,
  "message": "Validation failed",
  "data": null,
  "errors": {
    "field": ["Error message"]
  },
  "meta": { ... }
}
```

### Paginated Response
```json
{
  "success": true,
  "data": [...],
  "meta": {
    "pagination": {
      "current_page": 1,
      "total": 100,
      "per_page": 15,
      "has_more_pages": true
    }
  }
}
```

## Test Assertions

### Status Code Assertions
```php
$response->assertStatus(200);  // Success
$response->assertStatus(201);  // Created
$response->assertStatus(401);  // Unauthorized
$response->assertStatus(403);  // Forbidden
$response->assertStatus(422);  // Validation Error
```

### JSON Structure Assertions
```php
$response->assertJsonStructure([
    'success',
    'data' => [
        'id',
        'name',
        'email'
    ]
]);
```

### JSON Content Assertions
```php
$response->assertJson(['success' => true]);
$response->assertJsonValidationErrors(['email']);
```

## Continuous Integration

### GitHub Actions
```yaml
- name: Run API Tests
  run: php artisan test tests/Feature/Api/
```

### Test Database
```php
// Uses RefreshDatabase trait
use Illuminate\Foundation\Testing\RefreshDatabase;
```

## Performance Considerations

### Test Optimization
- Database transactions for faster tests
- Factory usage for test data creation
- Minimal data setup per test
- Proper cleanup after tests

### Memory Management
- Avoid large dataset creation
- Use database truncation instead of migration refresh
- Optimize factory relationships

## Security Testing

### Authentication Security
- Token expiration handling
- Invalid token rejection
- Session management
- Password hashing validation

### Authorization Security
- Role-based access control
- Data ownership validation
- Cross-tenant data isolation
- Permission inheritance

### Input Security
- SQL injection prevention
- XSS attack prevention
- File upload security
- Input sanitization

## Maintenance

### Adding New Tests
1. Create test method with descriptive name
2. Follow existing naming conventions
3. Include success and failure scenarios
4. Add proper assertions and cleanup

### Updating Tests
1. Update when API changes
2. Maintain backward compatibility
3. Update documentation
4. Verify all scenarios still work

This comprehensive test suite ensures the TalentHub API is robust, secure, and maintains consistent behavior across all user roles and scenarios.