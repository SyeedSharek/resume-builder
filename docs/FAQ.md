# Frequently Asked Questions (FAQ) - AI CV Maker

## General Questions

### What is AI CV Maker?
AI CV Maker is a comprehensive SaaS platform that combines AI-powered resume building, job marketplace functionality, and a complete learning management system. It helps users create professional resumes, find job opportunities, and develop skills through online courses.

### What technologies does the platform use?
- **Backend**: Laravel 11.x (PHP 8.1+)
- **Frontend**: Blade Templates with Bootstrap 5
- **Database**: MySQL 8.0 with Redis caching
- **AI Integration**: OpenAI GPT models
- **Payment Processing**: Stripe API
- **File Storage**: Local/AWS S3 support

### Who can use this platform?
The platform serves four main user types:
- **Job Seekers/Learners**: Create resumes and take courses
- **Employers/Recruiters**: Post jobs and find candidates
- **Instructors**: Create and sell courses
- **Administrators**: Manage the entire platform

## Installation & Setup

### What are the system requirements?
**Minimum Requirements:**
- PHP 8.1+ with required extensions
- MySQL 8.0+
- Redis 6.0+
- 2GB RAM
- 10GB storage space

**Recommended:**
- 4GB+ RAM
- SSD storage
- CDN for global users

### How do I install the application?
1. Clone the repository
2. Run `composer install`
3. Copy `.env.example` to `.env`
4. Configure database and other settings
5. Run `php artisan migrate --seed`
6. Set up web server (Nginx/Apache)

See the [Installation Guide](INSTALLATION.md) for detailed instructions.

### Why am I getting permission errors?
Ensure proper file permissions:
```bash
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

### How do I configure the AI features?
Add your AI service credentials to `.env`:
```env
OPENAI_API_KEY=your_openai_api_key
OPENAI_ORGANIZATION=your_organization_id
OPENAI_MODEL=gpt-4
```

## User Management

### How do I create an admin user?
```bash
php artisan tinker
$user = new App\Models\User();
$user->name = 'Admin User';
$user->email = 'wrappernetwork@gmail.com';
$user->password = bcrypt('secure_password');
$user->role_id = 1; // Admin role
$user->save();
```

### How do user roles work?
- **Admin**: Full system access and management
- **Customer**: Resume building, job applications, course enrollment
- **Vendor**: Job posting, candidate management
- **Instructor**: Course creation, student management

### Can users have multiple roles?
No, each user has one primary role. However, you can modify the system to support multiple roles by updating the user-role relationship.

### How do I reset a user's password?
Through admin panel:
1. Go to Users management
2. Select the user
3. Click "Reset Password"

Or via command line:
```bash
php artisan tinker
$user = User::where('email', 'user@example.com')->first();
$user->password = bcrypt('new_password');
$user->save();
```

## Resume Builder

### How does the AI resume analysis work?
The AI analyzes resumes for:
- Content quality and relevance
- ATS (Applicant Tracking System) compatibility
- Keyword optimization
- Format consistency
- Industry-specific recommendations

### What resume templates are available?
Default templates include:
- Modern Professional
- Classic Traditional
- Creative Design
- Minimal Clean
- Executive Level

### Can I add custom resume templates?
Yes, create new template files in `resources/views/resume/templates/` and add entries to the `resume_templates` table.

### How do I export resumes to PDF?
The system uses DomPDF for PDF generation. Users can download resumes directly from the preview page.

### Why is my resume not generating properly?
Common issues:
- Missing template files
- PDF generation library not installed
- Insufficient server memory
- Template syntax errors

## Job Marketplace

### How do employers post jobs?
1. Register as a Vendor
2. Complete company profile
3. Navigate to Jobs section
4. Click "Post New Job"
5. Fill in job details and requirements

### How does the job matching algorithm work?
The system matches jobs based on:
- Skills compatibility
- Experience level
- Location preferences
- Industry background
- Salary expectations

### Can job seekers save jobs for later?
Yes, users can bookmark jobs using the "Save Job" feature and access them from their dashboard.

### How do I manage job applications?
Employers can:
- View all applications for their jobs
- Filter by status (pending, reviewed, shortlisted)
- Schedule interviews
- Send offers
- Communicate with candidates

## Learning Management System

### How do instructors create courses?
1. Register as an Instructor
2. Go to Instructor Dashboard
3. Click "Create New Course"
4. Add course details, chapters, and lessons
5. Upload videos and materials
6. Set pricing and publish

### What file formats are supported for course content?
- **Videos**: MP4, WebM, AVI
- **Documents**: PDF, DOC, DOCX
- **Images**: JPG, PNG, GIF, SVG
- **Audio**: MP3, WAV

### How does the certification system work?
Students receive certificates when they:
- Complete all course lessons
- Pass required quizzes (if any)
- Meet minimum progress requirements

### Can I track student progress?
Yes, instructors can monitor:
- Lesson completion rates
- Quiz scores
- Assignment submissions
- Overall course progress
- Time spent on content

## Payment & Subscriptions

### What payment methods are supported?
- Credit/Debit Cards (via Stripe)
- PayPal (optional integration)
- Bank transfers (for enterprise)

### How do subscription plans work?
The platform offers tiered subscriptions:
- **Free**: Basic resume builder
- **Premium**: Advanced AI features, unlimited resumes
- **Enterprise**: Custom solutions for organizations

### How are instructor payouts calculated?
- Instructors receive 70% of course sales
- Platform retains 30% commission
- Minimum payout threshold: $50
- Payouts processed monthly

### Can I offer discounts and coupons?
Yes, create discount codes in the admin panel with:
- Percentage or fixed amount discounts
- Expiration dates
- Usage limits
- Specific course or plan restrictions

## Technical Issues

### The application is running slowly. What can I do?
1. **Enable caching**:
   ```bash
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```

2. **Optimize database**:
   ```bash
   php artisan db:optimize
   ```

3. **Check server resources** (CPU, RAM, disk space)

4. **Enable Redis caching** for sessions and cache

### Queue jobs are not processing. How do I fix this?
1. **Check queue worker status**:
   ```bash
   php artisan queue:work --verbose
   ```

2. **Restart queue workers**:
   ```bash
   sudo supervisorctl restart ai_cv_maker-worker:*
   ```

3. **Check failed jobs**:
   ```bash
   php artisan queue:failed
   ```

### I'm getting "Class not found" errors. What should I do?
1. **Clear and regenerate autoloader**:
   ```bash
   composer dump-autoload
   ```

2. **Clear application cache**:
   ```bash
   php artisan cache:clear
   php artisan config:clear
   ```

3. **Check namespace declarations** in your classes

### Database connection is failing. How do I troubleshoot?
1. **Verify database credentials** in `.env`
2. **Test connection**:
   ```bash
   php artisan tinker
   DB::connection()->getPdo();
   ```
3. **Check MySQL service status**:
   ```bash
   sudo systemctl status mysql
   ```

### File uploads are not working. What's wrong?
1. **Check file permissions**:
   ```bash
   chmod -R 775 storage/app/public
   ```

2. **Verify storage link**:
   ```bash
   php artisan storage:link
   ```

3. **Check upload limits** in `php.ini`:
   ```ini
   upload_max_filesize = 100M
   post_max_size = 100M
   ```

## AI Integration

### Why are AI features not working?
1. **Check API key configuration** in `.env`
2. **Verify API quota limits** with your provider
3. **Check network connectivity** to AI services
4. **Review error logs** for specific issues

### How do I configure different AI providers?
Update `config/ai.php`:
```php
'providers' => [
    'openai' => [
        'api_key' => env('OPENAI_API_KEY'),
        'model' => 'gpt-4',
    ],
    'google' => [
        'api_key' => env('GOOGLE_AI_API_KEY'),
        'model' => 'gemini-pro',
    ],
],
```

### Can I customize AI prompts?
Yes, modify prompts in the AI service classes or create custom prompt templates in the database.

### How do I monitor AI usage and costs?
- Check the `ai_request_logs` table for usage statistics
- Monitor API quotas in the admin panel
- Set up alerts for usage thresholds

## Security

### How do I secure the application?
1. **Use HTTPS** with valid SSL certificates
2. **Keep software updated** (Laravel, PHP, dependencies)
3. **Configure firewall** to restrict access
4. **Use strong passwords** and enable 2FA
5. **Regular security audits** and vulnerability scans

### What should I do if I suspect a security breach?
1. **Immediately change** all passwords and API keys
2. **Review access logs** for suspicious activity
3. **Update all software** to latest versions
4. **Notify users** if personal data may be compromised
5. **Contact security experts** for forensic analysis

### How do I backup user data?
1. **Database backups**:
   ```bash
   mysqldump -u username -p database_name > backup.sql
   ```

2. **File backups**:
   ```bash
   tar -czf storage_backup.tar.gz storage/
   ```

3. **Automated backups** using cron jobs
4. **Off-site storage** (AWS S3, Google Cloud)

## Performance Optimization

### How can I improve application performance?
1. **Enable OPcache** in PHP
2. **Use Redis** for caching and sessions
3. **Optimize database** queries and indexes
4. **Enable Gzip compression** in web server
5. **Use CDN** for static assets
6. **Implement lazy loading** for images

### What caching strategies should I use?
- **Application cache**: Config, routes, views
- **Database cache**: Query results, model data
- **Session cache**: User sessions in Redis
- **HTTP cache**: Browser and proxy caching
- **CDN cache**: Static assets globally

### How do I monitor application performance?
- **Laravel Telescope** for development debugging
- **New Relic** or **DataDog** for production monitoring
- **MySQL slow query log** for database optimization
- **Nginx access logs** for traffic analysis

## Customization

### How do I customize the user interface?
1. **Modify Blade templates** in `resources/views/`
2. **Update CSS** in `resources/css/`
3. **Customize JavaScript** in `resources/js/`
4. **Override Bootstrap variables** for theming

### Can I add custom fields to resumes?
Yes, create database migrations for new fields and update:
- Resume model relationships
- Form validation rules
- Blade templates
- PDF generation templates

### How do I integrate with external APIs?
1. **Create service classes** for API interactions
2. **Add configuration** in `config/services.php`
3. **Store credentials** in `.env`
4. **Implement error handling** and rate limiting

### Can I white-label the platform?
Yes, customize:
- Logo and branding in templates
- Color scheme in CSS variables
- Email templates
- Terms of service and privacy policy
- Domain and subdomain configuration

## Troubleshooting Common Errors

### "TokenMismatchException" errors
- Clear browser cache and cookies
- Check CSRF token configuration
- Verify session configuration

### "Class 'Redis' not found"
- Install Redis PHP extension
- Configure Redis connection in `.env`
- Check Redis server status

### "SQLSTATE[HY000] [2002] Connection refused"
- Verify MySQL service is running
- Check database credentials
- Confirm database host and port

### "The stream or file could not be opened"
- Fix storage directory permissions
- Check disk space availability
- Verify log file paths

### "Maximum execution time exceeded"
- Increase `max_execution_time` in PHP
- Optimize long-running processes
- Use queue jobs for heavy tasks

## Getting Help

### Where can I find more documentation?
- [Installation Guide](INSTALLATION.md)
- [Configuration Guide](CONFIGURATION.md)
- [Database Documentation](DATABASE.md)
- [API Documentation](ROUTES.md)
- [Testing Guide](TESTING.md)
- [Deployment Guide](DEPLOYMENT.md)

### How do I report bugs?
1. **Check existing issues** in the repository
2. **Provide detailed information**:
   - Steps to reproduce
   - Expected vs actual behavior
   - Error messages and logs
   - Environment details
3. **Include code samples** if relevant

### How do I request new features?
1. **Search existing feature requests**
2. **Create detailed proposal** with:
   - Use case description
   - Expected functionality
   - Potential implementation approach
   - Benefits to users

### Where can I get community support?
- GitHub Discussions for general questions
- Stack Overflow with appropriate tags
- Laravel community forums
- Discord/Slack channels (if available)

### Do you offer professional support?
Contact the development team for:
- Custom development services
- Priority bug fixes
- Dedicated support contracts
- Training and consultation

---

**Still have questions?** Check our [GitHub repository](https://github.com/your-repo/ai_cv_maker) or contact our support team.