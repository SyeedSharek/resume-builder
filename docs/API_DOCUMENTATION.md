# TalentHub API Documentation

## Overview
This document provides comprehensive API documentation for the TalentHub platform, covering all endpoints for Admin, Customer, Instructor, and Vendor roles.

## Base URL
```
https://your-domain.com/api/v1
```

## Authentication
All API endpoints require authentication using Laravel Sanctum tokens.

### Headers
```
Authorization: Bearer {token}
Content-Type: application/json
Accept: application/json
```

## Response Format
All API responses follow a consistent format:

```json
{
    "success": true,
    "message": "Success message",
    "data": {},
    "errors": null,
    "meta": {
        "timestamp": "2024-01-01T00:00:00.000000Z",
        "request_id": "unique-request-id",
        "version": "v1",
        "pagination": {
            "current_page": 1,
            "last_page": 10,
            "per_page": 15,
            "total": 150,
            "from": 1,
            "to": 15,
            "has_more_pages": true
        }
    }
}
```

## HTTP Status Codes
- `200` - OK
- `201` - Created
- `400` - Bad Request
- `401` - Unauthorized
- `403` - Forbidden
- `404` - Not Found
- `422` - Validation Error
- `500` - Internal Server Error

## Rate Limiting
All API endpoints are rate limited to 60 requests per minute per user.

## Pagination
List endpoints support pagination with the following query parameters:
- `page` - Page number (default: 1)
- `per_page` - Items per page (default: 15, max: 100)

## Search & Filtering
List endpoints support search and filtering:
- `search` - Search term
- `sort_by` - Field to sort by (default: created_at)
- `sort_order` - Sort order: asc/desc (default: desc)
- Additional filters vary by endpoint

---

## Admin API Endpoints

### Dashboard & Analytics
- `GET /admin/dashboard` - Get dashboard overview
- `GET /admin/analytics` - Get comprehensive analytics
- `GET /admin/analytics/revenue` - Get revenue analytics
- `GET /admin/analytics/users` - Get user analytics

### User Management
- `GET /admin/users` - List all users
- `GET /admin/users/{id}` - Get user details
- `POST /admin/users` - Create new user
- `PUT /admin/users/{id}` - Update user
- `DELETE /admin/users/{id}` - Delete user
- `POST /admin/users/bulk-action` - Bulk user actions
- `POST /admin/users/{id}/toggle-status` - Toggle user status

### Role Management
- `GET /admin/roles` - List roles
- `POST /admin/roles` - Create role
- `PUT /admin/roles/{id}` - Update role
- `DELETE /admin/roles/{id}` - Delete role
- `POST /admin/roles/bulk-action` - Bulk role actions

### Subscription Management
- `GET /admin/plans` - List subscription plans
- `POST /admin/plans` - Create plan
- `PUT /admin/plans/{id}` - Update plan
- `DELETE /admin/plans/{id}` - Delete plan
- `GET /admin/subscriptions` - List subscriptions
- `POST /admin/subscriptions/{id}/cancel` - Cancel subscription

### Financial Management
- `GET /admin/revenue` - List revenue records
- `GET /admin/revenue/summary` - Revenue summary
- `GET /admin/payouts` - List payouts
- `POST /admin/payouts/{id}/approve` - Approve payout
- `POST /admin/payouts/{id}/reject` - Reject payout
- `GET /admin/invoices` - List invoices
- `GET /admin/refunds` - List refunds

---

## Customer API Endpoints

### Dashboard
- `GET /customer/dashboard` - Get dashboard overview
- `GET /customer/dashboard/stats` - Get detailed statistics

### Profile Management
- `GET /customer/profile` - Get profile
- `PUT /customer/profile` - Update profile
- `POST /customer/profile/avatar` - Upload avatar
- `DELETE /customer/profile/avatar` - Delete avatar

### Resume Management
- `GET /customer/resumes` - List user resumes
- `GET /customer/resumes/{id}` - Get resume details
- `POST /customer/resumes` - Create resume
- `PUT /customer/resumes/{id}` - Update resume
- `DELETE /customer/resumes/{id}` - Delete resume
- `POST /customer/resumes/{id}/duplicate` - Duplicate resume
- `GET /customer/resumes/{id}/download` - Download resume PDF
- `POST /customer/resumes/{id}/ai-optimize` - AI optimize resume
- `GET /customer/resume-templates` - List available templates

### Job Marketplace
- `GET /customer/jobs` - Browse jobs
- `GET /customer/jobs/{id}` - Get job details
- `GET /customer/jobs/{id}/similar` - Get similar jobs
- `POST /customer/jobs/{id}/save` - Save job
- `DELETE /customer/jobs/{id}/unsave` - Unsave job
- `GET /customer/saved-jobs` - List saved jobs

### Job Applications
- `GET /customer/applications` - List applications
- `GET /customer/applications/{id}` - Get application details
- `POST /customer/applications` - Submit application
- `POST /customer/applications/{id}/withdraw` - Withdraw application
- `GET /customer/applications/{id}/status` - Get application status

### Learning Management
- `GET /customer/courses` - Browse courses
- `GET /customer/courses/{id}` - Get course details
- `GET /customer/courses/{id}/preview` - Preview course
- `POST /customer/courses/{id}/enroll` - Enroll in course
- `GET /customer/my-courses` - List enrolled courses
- `GET /customer/progress/{enrollment}` - Get learning progress
- `POST /customer/progress/{enrollment}/lesson/{lesson}` - Mark lesson complete
- `GET /customer/certificates` - List certificates

---

## Instructor API Endpoints

### Dashboard
- `GET /instructor/dashboard` - Get dashboard overview
- `GET /instructor/dashboard/stats` - Get detailed statistics

### Course Management
- `GET /instructor/courses` - List instructor courses
- `GET /instructor/courses/{id}` - Get course details
- `POST /instructor/courses` - Create course
- `PUT /instructor/courses/{id}` - Update course
- `DELETE /instructor/courses/{id}` - Delete course
- `POST /instructor/courses/{id}/publish` - Publish course
- `POST /instructor/courses/{id}/unpublish` - Unpublish course
- `POST /instructor/courses/{id}/duplicate` - Duplicate course
- `GET /instructor/courses/{id}/preview` - Preview course

### Chapter & Lesson Management
- `GET /instructor/courses/{course}/chapters` - List chapters
- `POST /instructor/courses/{course}/chapters` - Create chapter
- `PUT /instructor/chapters/{id}` - Update chapter
- `DELETE /instructor/chapters/{id}` - Delete chapter
- `GET /instructor/chapters/{chapter}/lessons` - List lessons
- `POST /instructor/chapters/{chapter}/lessons` - Create lesson
- `PUT /instructor/lessons/{id}` - Update lesson
- `DELETE /instructor/lessons/{id}` - Delete lesson

### Student Management
- `GET /instructor/students` - List students
- `GET /instructor/students/{id}` - Get student details
- `GET /instructor/enrollments` - List enrollments
- `GET /instructor/courses/{course}/progress` - Course progress

### Earnings & Payouts
- `GET /instructor/earnings` - Get earnings overview
- `GET /instructor/earnings/summary` - Earnings summary
- `GET /instructor/earnings/by-course` - Earnings by course
- `GET /instructor/payouts` - List payouts
- `POST /instructor/payouts` - Request payout

---

## Vendor API Endpoints

### Dashboard
- `GET /vendor/dashboard` - Get dashboard overview
- `GET /vendor/dashboard/stats` - Get detailed statistics

### Company Management
- `GET /vendor/company` - Get company profile
- `PUT /vendor/company` - Update company
- `POST /vendor/company/logo` - Upload company logo

### Job Management
- `GET /vendor/jobs` - List company jobs
- `GET /vendor/jobs/{id}` - Get job details
- `POST /vendor/jobs` - Create job
- `PUT /vendor/jobs/{id}` - Update job
- `DELETE /vendor/jobs/{id}` - Delete job
- `POST /vendor/jobs/{id}/publish` - Publish job
- `POST /vendor/jobs/{id}/unpublish` - Unpublish job
- `POST /vendor/jobs/{id}/duplicate` - Duplicate job
- `GET /vendor/jobs/{id}/analytics` - Job analytics

### Application Management
- `GET /vendor/applications` - List applications
- `GET /vendor/applications/{id}` - Get application details
- `POST /vendor/applications/{id}/shortlist` - Shortlist candidate
- `POST /vendor/applications/{id}/reject` - Reject application
- `POST /vendor/applications/{id}/hire` - Hire candidate
- `GET /vendor/jobs/{job}/applications` - Applications by job

### Candidate Management
- `GET /vendor/candidates` - Browse candidates
- `GET /vendor/candidates/{id}` - Get candidate details
- `POST /vendor/candidates/{id}/save` - Save candidate
- `GET /vendor/saved-candidates` - List saved candidates
- `POST /vendor/candidates/search` - Search candidates

### Analytics & Reports
- `GET /vendor/analytics` - Get hiring analytics
- `GET /vendor/reports` - List available reports
- `GET /vendor/reports/job-performance` - Job performance report
- `GET /vendor/reports/hiring-funnel` - Hiring funnel report

---

## Common Query Parameters

### Pagination
- `page` - Page number
- `per_page` - Items per page (max 100)

### Search & Sort
- `search` - Search term
- `sort_by` - Field to sort by
- `sort_order` - asc or desc

### Filters (vary by endpoint)
- `status` - Filter by status
- `role` - Filter by user role
- `category_id` - Filter by category
- `job_type` - Filter by job type
- `level` - Filter by level/experience
- `location` - Filter by location
- `date_from` - Filter from date
- `date_to` - Filter to date

## Error Handling

### Validation Errors (422)
```json
{
    "success": false,
    "message": "Validation failed",
    "data": null,
    "errors": {
        "field_name": ["Error message"]
    },
    "meta": {...}
}
```

### Authentication Errors (401)
```json
{
    "success": false,
    "message": "Unauthorized",
    "data": null,
    "errors": null,
    "meta": {...}
}
```

### Authorization Errors (403)
```json
{
    "success": false,
    "message": "Forbidden",
    "data": null,
    "errors": {
        "role": "Insufficient permissions"
    },
    "meta": {...}
}
```

## File Uploads

### Supported Formats
- **Images**: jpeg, png, jpg, gif (max 2MB)
- **Videos**: mp4, mov, avi (max 50MB)
- **Documents**: pdf, doc, docx (max 10MB)

### Upload Endpoints
- `POST /customer/profile/avatar` - Profile avatar
- `POST /instructor/courses/{id}/thumbnail` - Course thumbnail
- `POST /instructor/lessons/{id}/video` - Lesson video
- `POST /vendor/company/logo` - Company logo

## Webhooks (Future Implementation)
- Application status changes
- Course enrollments
- Payment notifications
- Payout completions

## SDK & Libraries
- JavaScript SDK (planned)
- PHP SDK (planned)
- Python SDK (planned)

## Support
For API support, contact: api-support@talenthub.com