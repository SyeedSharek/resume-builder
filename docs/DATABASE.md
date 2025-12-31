# Database Documentation - AI CV Maker

## Database Overview

The AI CV Maker application uses a comprehensive database schema with **99 tables** organized into 10 functional categories, supporting a multi-role SaaS platform with AI integration, job marketplace, and learning management system.

### Database Engine
- **Primary Database**: MySQL 8.0+
- **Caching Layer**: Redis 6.0+
- **Character Set**: utf8mb4_unicode_ci
- **Storage Engine**: InnoDB

## Database Categories & Tables

### 1. User Management (7 Tables)

#### Core User Tables
- **`roles`** - User role definitions (Admin, Customer, Vendor, Instructor)
- **`users`** - Main user authentication and basic information
- **`customers`** - Extended customer profile data
- **`companies`** - Company/organization profiles for vendors
- **`profiles`** - Additional user profile information
- **`social_accounts`** - Social media account integrations
- **`user_preferences`** - User-specific settings and preferences

### 2. Resume Builder (15 Tables)

#### Resume Core
- **`resumes`** - Main resume documents
- **`resume_templates`** - Available resume templates
- **`resume_styles`** - Styling options for resumes
- **`summaries`** - Professional summaries and objectives

#### Resume Sections
- **`education`** - Academic background and qualifications
- **`experiences`** - Work history and professional experience
- **`projects`** - Portfolio projects and achievements
- **`skills`** - Technical and soft skills with proficiency levels
- **`certificates`** - Professional certifications and licenses
- **`languages`** - Language skills and proficiency levels
- **`achievements`** - Awards, honors, and recognitions
- **`references`** - Professional and academic references
- **`publications`** - Research papers, articles, and publications
- **`volunteer_works`** - Community service and volunteer activities
- **`cover_letters`** - Cover letter documents
- **`cover_letter_templates`** - Available cover letter templates

### 3. AI Integration (8 Tables)

#### AI Tools & Configuration
- **`ai_tools`** - Available AI tools and services
- **`api_keys`** - API keys for external AI services
- **`ai_quotas`** - Usage limits and quota management
- **`ai_providers`** - AI service provider configurations

#### AI Analytics & Results
- **`ai_analyses`** - AI analysis results and recommendations
- **`ai_suggestions`** - AI-generated content suggestions
- **`ai_request_logs`** - API request logging and monitoring
- **`resume_scores`** - AI-generated resume quality scores
- **`ats_scan_results`** - ATS compatibility scan results
- **`skill_recommendations`** - AI-powered skill suggestions

### 4. Job Marketplace (12 Tables)

#### Job Management
- **`job_types`** - Job type classifications (Full-time, Part-time, Contract)
- **`job_categories`** - Industry and role categorizations
- **`job_listings`** - Job postings and descriptions
- **`industries`** - Industry classifications

#### Application Process
- **`job_applications`** - Job application submissions
- **`interviews`** - Interview scheduling and management
- **`offers`** - Job offers and negotiations
- **`offer_activities`** - Offer-related activity tracking
- **`saved_jobs`** - User bookmarked job listings

#### Reviews & Feedback
- **`company_reviews`** - Company reviews by employees
- **`employee_reviews`** - Employee performance reviews
- **`bookmarks`** - General bookmarking system

### 5. Learning Management System (15 Tables)

#### Course Structure
- **`course_categories`** - Course subject categorization
- **`courses`** - Course information and metadata
- **`chapters`** - Course content organization
- **`lessons`** - Individual learning units
- **`videos`** - Video content and streaming

#### Assessment System
- **`quizzes`** - Knowledge assessment tools
- **`questions`** - Quiz and assessment questions
- **`answers`** - Question answer options
- **`assignments`** - Practical exercises and projects
- **`assignment_submissions`** - Student assignment submissions
- **`quiz_attempts`** - Quiz attempt tracking and scoring

#### Student Management
- **`enrollments`** - Course enrollment records
- **`course_enrollments`** - Detailed enrollment information
- **`progress`** - Learning progress tracking
- **`certificate_issues`** - Course completion certificates
- **`course_reviews`** - Student course feedback
- **`discussion_forums`** - Course discussion and collaboration
- **`testimonials`** - Success stories and recommendations

### 6. E-commerce & Payment System (11 Tables)

#### Shopping & Orders
- **`carts`** - Shopping cart management
- **`cart_items`** - Individual cart items
- **`orders`** - Purchase transactions
- **`order_items`** - Detailed order line items
- **`invoices`** - Billing and invoice generation

#### Payment Processing
- **`payments`** - Payment transaction records
- **`plans`** - Subscription plans and pricing
- **`subscriptions`** - User subscription management
- **`refunds`** - Refund processing and tracking

#### Promotions & Payouts
- **`coupons`** - Discount codes and promotions
- **`discounts`** - Promotional pricing rules
- **`payouts`** - Instructor and affiliate payments

### 7. Communication System (6 Tables)

#### Messaging
- **`conversations`** - Message thread management
- **`messages`** - Individual messages and content
- **`notifications`** - System-wide notification delivery

#### Support System
- **`support_tickets`** - Customer service tickets
- **`ticket_replies`** - Support conversation management
- **`contact_messages`** - General contact form submissions

### 8. Content Management (8 Tables)

#### Blog & Articles
- **`blog_categories`** - Blog content categorization
- **`blog_posts`** - Article publishing and management
- **`pages`** - Static page content management

#### Help & Documentation
- **`faqs`** - Frequently asked questions
- **`tutorials`** - Step-by-step guides and tutorials
- **`help_articles`** - Comprehensive help documentation

#### System Content
- **`email_templates`** - Automated email templates
- **`settings`** - Application configuration settings

### 9. Analytics & Logging (6 Tables)

#### User Analytics
- **`activity_logs`** - User action tracking and audit trails
- **`views`** - Content view tracking and analytics
- **`downloads`** - File download tracking
- **`search_histories`** - User search behavior analysis

#### System Monitoring
- **`security_logs`** - Security event logging and monitoring
- **`revenues`** - Financial performance tracking and analytics

### 10. System Tables (4 Tables)

#### Laravel Framework
- **`cache`** - Application caching system
- **`jobs`** - Queue job management
- **`personal_access_tokens`** - API authentication tokens
- **`categories`** - General categorization system

## Key Relationships

### User Relationships
```sql
users (1) -> (many) customers
users (1) -> (many) companies  
users (1) -> (many) profiles
users (1) -> (many) social_accounts
users (1) -> (many) resumes
users (1) -> (many) job_applications
users (1) -> (many) enrollments
```

### Resume Relationships
```sql
resumes (1) -> (many) education
resumes (1) -> (many) experiences
resumes (1) -> (many) projects
resumes (1) -> (many) skills
resumes (1) -> (many) certificates
resumes (1) -> (many) languages
resumes (1) -> (many) achievements
```

### Course Relationships
```sql
courses (1) -> (many) chapters
chapters (1) -> (many) lessons
lessons (1) -> (many) videos
courses (1) -> (many) quizzes
quizzes (1) -> (many) questions
questions (1) -> (many) answers
```

### Job Relationships
```sql
job_listings (1) -> (many) job_applications
job_applications (1) -> (many) interviews
interviews (1) -> (many) offers
companies (1) -> (many) job_listings
```

## Database Indexes

### Performance Indexes
```sql
-- User indexes
INDEX idx_users_email (email)
INDEX idx_users_role_id (role_id)
INDEX idx_users_created_at (created_at)

-- Resume indexes
INDEX idx_resumes_user_id (user_id)
INDEX idx_resumes_template_id (template_id)
INDEX idx_resumes_created_at (created_at)

-- Job indexes
INDEX idx_job_listings_category_id (category_id)
INDEX idx_job_listings_company_id (company_id)
INDEX idx_job_listings_status (status)
INDEX idx_job_listings_created_at (created_at)

-- Course indexes
INDEX idx_courses_category_id (category_id)
INDEX idx_courses_instructor_id (instructor_id)
INDEX idx_courses_status (status)

-- Application indexes
INDEX idx_job_applications_user_id (user_id)
INDEX idx_job_applications_job_id (job_listing_id)
INDEX idx_job_applications_status (status)
```

### Composite Indexes
```sql
-- User activity tracking
INDEX idx_activity_user_date (user_id, created_at)

-- Course progress tracking
INDEX idx_progress_user_course (user_id, course_id)

-- Payment tracking
INDEX idx_payments_user_status (user_id, status)

-- Search optimization
INDEX idx_job_search (category_id, location, status)
INDEX idx_course_search (category_id, status, created_at)
```

## Data Types & Constraints

### Common Field Types
```sql
-- Primary Keys
id: BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY

-- Foreign Keys
user_id: BIGINT UNSIGNED, FOREIGN KEY REFERENCES users(id)
course_id: BIGINT UNSIGNED, FOREIGN KEY REFERENCES courses(id)

-- Text Fields
title: VARCHAR(255)
description: TEXT
content: LONGTEXT

-- Status Fields
status: ENUM('active', 'inactive', 'pending', 'completed')
is_active: BOOLEAN DEFAULT TRUE

-- Timestamps
created_at: TIMESTAMP DEFAULT CURRENT_TIMESTAMP
updated_at: TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
deleted_at: TIMESTAMP NULL (for soft deletes)

-- Monetary Fields
price: DECIMAL(10,2)
amount: DECIMAL(10,2)

-- JSON Fields (MySQL 5.7+)
metadata: JSON
settings: JSON
```

### Validation Constraints
```sql
-- Email validation
email: VARCHAR(255) UNIQUE NOT NULL

-- Required fields
name: VARCHAR(255) NOT NULL
title: VARCHAR(255) NOT NULL

-- Enum constraints
status: ENUM('draft', 'published', 'archived')
type: ENUM('free', 'paid', 'premium')

-- Numeric constraints
rating: DECIMAL(3,2) CHECK (rating >= 0 AND rating <= 5)
percentage: TINYINT CHECK (percentage >= 0 AND percentage <= 100)
```

## Migration Files

### Migration Naming Convention
```
2025_01_01_000001_create_roles_table.php
2025_01_01_000011_create_users_table.php
2025_01_01_000021_create_cache_table.php
...
```

### Key Migration Features
- **Incremental timestamps** for proper ordering
- **Foreign key constraints** with cascade options
- **Indexes** for performance optimization
- **Default values** for required fields
- **Soft deletes** for data preservation

## Database Seeding

### Seeder Classes
```php
// Core seeders
RoleSeeder::class
UserSeeder::class
SettingSeeder::class

// Content seeders
CourseCategorySeeder::class
JobCategorySeeder::class
ResumeTemplateSeeder::class

// Sample data seeders
CustomerSeeder::class
CourseSeeder::class
JobListingSeeder::class
```

### Seeding Order
1. **Roles and permissions**
2. **System settings**
3. **Categories and templates**
4. **Sample users**
5. **Sample content**
6. **Relationships and associations**

## Backup & Maintenance

### Backup Strategy
```bash
# Daily full backup
mysqldump -u username -p ai_cv_maker > backup_$(date +%Y%m%d).sql

# Incremental backup (binary logs)
mysqlbinlog --start-datetime="2024-01-01 00:00:00" mysql-bin.000001

# Automated backup script
#!/bin/bash
BACKUP_DIR="/var/backups/mysql"
DATE=$(date +%Y%m%d_%H%M%S)
mysqldump -u backup_user -p ai_cv_maker | gzip > $BACKUP_DIR/ai_cv_maker_$DATE.sql.gz
```

### Maintenance Tasks
```sql
-- Optimize tables
OPTIMIZE TABLE users, resumes, job_listings, courses;

-- Analyze table statistics
ANALYZE TABLE users, job_applications, enrollments;

-- Check table integrity
CHECK TABLE users, resumes, courses;

-- Repair corrupted tables
REPAIR TABLE table_name;
```

### Performance Monitoring
```sql
-- Query performance analysis
SHOW PROCESSLIST;
SHOW STATUS LIKE 'Slow_queries';

-- Index usage analysis
SHOW INDEX FROM users;
EXPLAIN SELECT * FROM job_listings WHERE category_id = 1;

-- Table size monitoring
SELECT 
    table_name,
    ROUND(((data_length + index_length) / 1024 / 1024), 2) AS 'Size (MB)'
FROM information_schema.tables 
WHERE table_schema = 'ai_cv_maker'
ORDER BY (data_length + index_length) DESC;
```

## Security Considerations

### Data Protection
- **Encryption**: Sensitive data encrypted at rest
- **Access Control**: Role-based database permissions
- **Audit Logging**: All data modifications tracked
- **Backup Encryption**: Encrypted backup storage

### SQL Injection Prevention
- **Prepared Statements**: All queries use parameter binding
- **Input Validation**: Server-side validation for all inputs
- **Eloquent ORM**: Laravel's built-in protection mechanisms
- **Query Logging**: Suspicious query pattern detection

### GDPR Compliance
- **Data Anonymization**: User data anonymization tools
- **Right to Deletion**: Soft delete with permanent removal options
- **Data Export**: User data export functionality
- **Consent Tracking**: User consent and preference management

## Troubleshooting

### Common Issues
```sql
-- Connection issues
SHOW VARIABLES LIKE 'max_connections';
SHOW STATUS LIKE 'Threads_connected';

-- Lock issues
SHOW ENGINE INNODB STATUS;
SELECT * FROM INFORMATION_SCHEMA.INNODB_LOCKS;

-- Disk space issues
SHOW VARIABLES LIKE 'datadir';
SELECT SUM(data_length + index_length) / 1024 / 1024 AS 'Total Size (MB)' 
FROM information_schema.tables;
```

### Performance Optimization
```sql
-- Query cache optimization
SET GLOBAL query_cache_size = 268435456;
SET GLOBAL query_cache_type = ON;

-- InnoDB optimization
SET GLOBAL innodb_buffer_pool_size = 1073741824;
SET GLOBAL innodb_log_file_size = 268435456;

-- Connection optimization
SET GLOBAL max_connections = 200;
SET GLOBAL wait_timeout = 600;
```

For additional database support, consult the [Configuration Guide](CONFIGURATION.md) or contact the development team.