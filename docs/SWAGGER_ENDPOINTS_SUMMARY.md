# TalentHub API Endpoints - Swagger Documentation Summary

## Overview
Comprehensive API documentation has been generated for all controllers in `app/Http/Controllers/Api/*` with proper tags, groupings, request/response schemas, and Bearer token authentication.

## Access Points
- **Swagger UI**: http://localhost/api/documentation
- **JSON Schema**: http://localhost/api/documentation/docs.json

## Authentication
All endpoints (except login) require Bearer token authentication:
```
Authorization: Bearer {your-token}
```

## Documented Endpoints by Role

### 🔐 Admin Authentication
- `POST /api/v1/admin/login` - Admin login with email/password
- `POST /api/v1/admin/logout` - Admin logout (revoke token)
- `GET /api/v1/admin/profile` - Get admin profile with roles/permissions

### 👤 Admin Management
- `GET /api/v1/admin/dashboard` - Admin dashboard with system metrics
- `GET /api/v1/admin/users` - List all users with pagination/search/filters
- `GET /api/v1/admin/users/{id}` - Get specific user details
- `POST /api/v1/admin/users` - Create new user
- `PUT /api/v1/admin/users/{id}` - Update user
- `DELETE /api/v1/admin/users/{id}` - Delete user
- `POST /api/v1/admin/users/bulk-action` - Bulk user operations
- `POST /api/v1/admin/users/{id}/toggle-status` - Toggle user status
- `GET /api/v1/admin/analytics` - Comprehensive analytics data
- `GET /api/v1/admin/analytics/revenue` - Revenue analytics
- `GET /api/v1/admin/analytics/users` - User analytics

### 🔐 Customer Authentication
- `POST /api/v1/customer/login` - Customer login
- `POST /api/v1/customer/logout` - Customer logout
- `GET /api/v1/customer/profile` - Get customer profile

### 👨‍💼 Customer Services
- `GET /api/v1/customer/dashboard` - Customer dashboard overview
- `GET /api/v1/customer/dashboard/stats` - Customer statistics
- `GET /api/v1/customer/resumes` - List user resumes with search/filters
- `GET /api/v1/customer/resumes/{id}` - Get resume details
- `POST /api/v1/customer/resumes` - Create new resume
- `PUT /api/v1/customer/resumes/{id}` - Update resume
- `DELETE /api/v1/customer/resumes/{id}` - Delete resume
- `POST /api/v1/customer/resumes/{id}/duplicate` - Duplicate resume
- `GET /api/v1/customer/resumes/{id}/download` - Download resume PDF
- `POST /api/v1/customer/resumes/{id}/ai-optimize` - AI optimize resume
- `GET /api/v1/customer/resume-templates` - List available templates
- `GET /api/v1/customer/jobs` - Browse available jobs with filters
- `GET /api/v1/customer/jobs/{id}` - Get job details
- `GET /api/v1/customer/jobs/{id}/similar` - Get similar jobs
- `POST /api/v1/customer/jobs/{id}/save` - Save job
- `DELETE /api/v1/customer/jobs/{id}/unsave` - Unsave job
- `GET /api/v1/customer/saved-jobs` - List saved jobs
- `GET /api/v1/customer/applications` - List job applications
- `GET /api/v1/customer/applications/{id}` - Get application details
- `POST /api/v1/customer/applications` - Submit job application
- `POST /api/v1/customer/applications/{id}/withdraw` - Withdraw application
- `GET /api/v1/customer/applications/{id}/status` - Get application status
- `GET /api/v1/customer/courses` - Browse available courses
- `GET /api/v1/customer/courses/{id}` - Get course details
- `GET /api/v1/customer/courses/{id}/preview` - Preview course
- `POST /api/v1/customer/courses/{id}/enroll` - Enroll in course

### 🔐 Instructor Authentication
- `POST /api/v1/instructor/login` - Instructor login
- `POST /api/v1/instructor/logout` - Instructor logout
- `GET /api/v1/instructor/profile` - Get instructor profile

### 👨‍🏫 Instructor Services
- `GET /api/v1/instructor/dashboard` - Instructor dashboard with course metrics
- `GET /api/v1/instructor/dashboard/stats` - Instructor statistics
- `GET /api/v1/instructor/courses` - List instructor courses
- `GET /api/v1/instructor/courses/{id}` - Get course details
- `POST /api/v1/instructor/courses` - Create new course
- `PUT /api/v1/instructor/courses/{id}` - Update course
- `DELETE /api/v1/instructor/courses/{id}` - Delete course
- `POST /api/v1/instructor/courses/{id}/publish` - Publish course
- `POST /api/v1/instructor/courses/{id}/unpublish` - Unpublish course
- `POST /api/v1/instructor/courses/{id}/duplicate` - Duplicate course
- `GET /api/v1/instructor/courses/{id}/preview` - Preview course
- `GET /api/v1/instructor/earnings` - Get earnings overview
- `GET /api/v1/instructor/earnings/summary` - Earnings summary
- `GET /api/v1/instructor/earnings/by-course` - Earnings by course

### 🔐 Vendor Authentication
- `POST /api/v1/vendor/login` - Vendor login
- `POST /api/v1/vendor/logout` - Vendor logout
- `GET /api/v1/vendor/profile` - Get vendor profile

### 🏢 Vendor Services
- `GET /api/v1/vendor/dashboard` - Vendor dashboard with hiring metrics
- `GET /api/v1/vendor/dashboard/stats` - Vendor statistics
- `GET /api/v1/vendor/jobs` - List company jobs
- `GET /api/v1/vendor/jobs/{id}` - Get job details
- `POST /api/v1/vendor/jobs` - Create new job posting
- `PUT /api/v1/vendor/jobs/{id}` - Update job
- `DELETE /api/v1/vendor/jobs/{id}` - Delete job
- `POST /api/v1/vendor/jobs/{id}/publish` - Publish job
- `POST /api/v1/vendor/jobs/{id}/unpublish` - Unpublish job
- `POST /api/v1/vendor/jobs/{id}/duplicate` - Duplicate job
- `GET /api/v1/vendor/jobs/{id}/analytics` - Job analytics
- `GET /api/v1/vendor/applications` - List job applications
- `GET /api/v1/vendor/applications/{id}` - Get application details
- `POST /api/v1/vendor/applications/{id}/shortlist` - Shortlist candidate
- `POST /api/v1/vendor/applications/{id}/reject` - Reject application
- `POST /api/v1/vendor/applications/{id}/hire` - Hire candidate
- `GET /api/v1/vendor/jobs/{job}/applications` - Applications by job

## Schema Definitions

### Core Schemas
- **User** - User model with profile, roles, and permissions
- **Resume** - Resume model with sections and template
- **Job** - Job posting with requirements, benefits, and company info
- **Application** - Job application with status tracking
- **Course** - Course model with instructor, chapters, and enrollment data

### Request/Response Features
- ✅ Consistent API response format with success/error states
- ✅ Comprehensive pagination with meta information
- ✅ Search and filtering parameters documented
- ✅ File upload specifications for images/documents
- ✅ Validation error responses with field-specific messages
- ✅ HTTP status codes properly documented (200, 201, 401, 403, 404, 422, 500)

## Authentication Flow
1. **Login**: Use role-specific login endpoint with email/password
2. **Get Token**: Extract token from successful login response
3. **Authorize**: Click "Authorize" in Swagger UI and enter `Bearer {token}`
4. **Test**: Use "Try it out" on any protected endpoint

## Key Features Implemented
- 🔐 **Bearer Token Authentication** - Global security scheme
- 🏷️ **Proper Tagging** - Organized by role and function
- 📝 **Request/Response Schemas** - Comprehensive data models
- 🔍 **Search & Filtering** - Documented query parameters
- 📄 **Pagination Support** - Consistent pagination format
- 📁 **File Uploads** - Multipart form data support
- ⚠️ **Error Handling** - Detailed error responses
- 🔄 **CRUD Operations** - Full create, read, update, delete support

## Testing in Swagger UI
1. Visit http://localhost/api/documentation
2. Use admin login: `admin@talenthub.com` / `password`
3. Copy token and authorize in UI
4. Test any endpoint with "Try it out" button
5. View request/response examples

## API Versioning
- **Current**: `/api/v1/` - All endpoints documented
- **Future**: `/api/v2/` - Ready for future versions

## Production Ready Features
- Rate limiting (60 requests/minute)
- Comprehensive error handling
- Input validation and sanitization
- Role-based access control
- Consistent response formatting
- Interactive documentation
- Schema validation
- Authentication security

The API documentation is now complete with all controllers scanned, endpoints documented, proper tagging, comprehensive schemas, and Bearer token authentication configured globally.