# Models Documentation - AI CV Maker

## Model Overview

The AI CV Maker application contains **99+ Eloquent models** organized by functional domains. Each model represents a database table and includes relationships, attributes, and business logic.

## Model Categories

### 1. User Management Models

#### User.php
**Primary user authentication and profile model**
```php
class User extends Authenticatable
{
    protected $fillable = [
        'name', 'email', 'password', 'role_id', 'status', 'email_verified_at'
    ];

    // Relationships
    public function role() { return $this->belongsTo(Role::class); }
    public function customer() { return $this->hasOne(Customer::class); }
    public function company() { return $this->hasOne(Company::class); }
    public function profile() { return $this->hasOne(Profile::class); }
    public function resumes() { return $this->hasMany(Resume::class); }
    public function jobApplications() { return $this->hasMany(JobApplication::class); }
    public function enrollments() { return $this->hasMany(Enrollment::class); }
    public function socialAccounts() { return $this->hasMany(SocialAccount::class); }
    
    // Scopes
    public function scopeActive($query) { return $query->where('status', 'active'); }
    public function scopeByRole($query, $role) { return $query->whereHas('role', fn($q) => $q->where('name', $role)); }
}
```

#### Role.php
**User role and permission management**
```php
class Role extends Model
{
    protected $fillable = ['name', 'display_name', 'description', 'permissions'];
    protected $casts = ['permissions' => 'array'];

    public function users() { return $this->hasMany(User::class); }
    
    public function hasPermission($permission) {
        return in_array($permission, $this->permissions ?? []);
    }
}
```

#### Customer.php
**Extended customer profile information**
```php
class Customer extends Model
{
    protected $fillable = [
        'user_id', 'phone', 'address', 'city', 'state', 'country', 
        'postal_code', 'date_of_birth', 'gender', 'linkedin_url'
    ];

    public function user() { return $this->belongsTo(User::class); }
    public function resumes() { return $this->hasMany(Resume::class, 'user_id', 'user_id'); }
}
```

#### Company.php
**Company/organization profiles for vendors**
```php
class Company extends Model
{
    protected $fillable = [
        'user_id', 'name', 'description', 'industry_id', 'size', 
        'website', 'logo', 'address', 'city', 'state', 'country'
    ];

    public function user() { return $this->belongsTo(User::class); }
    public function industry() { return $this->belongsTo(Industry::class); }
    public function jobListings() { return $this->hasMany(JobListing::class); }
    public function reviews() { return $this->hasMany(CompanyReview::class); }
}
```

### 2. Resume Builder Models

#### Resume.php
**Main resume document model**
```php
class Resume extends Model
{
    protected $fillable = [
        'user_id', 'title', 'template_id', 'style_id', 'content', 
        'status', 'is_public', 'download_count', 'last_updated'
    ];
    
    protected $casts = [
        'content' => 'array',
        'last_updated' => 'datetime'
    ];

    // Relationships
    public function user() { return $this->belongsTo(User::class); }
    public function template() { return $this->belongsTo(ResumeTemplate::class); }
    public function style() { return $this->belongsTo(ResumeStyle::class); }
    public function experiences() { return $this->hasMany(Experience::class); }
    public function education() { return $this->hasMany(Education::class); }
    public function skills() { return $this->hasMany(Skill::class); }
    public function projects() { return $this->hasMany(Project::class); }
    public function certificates() { return $this->hasMany(Certificate::class); }
    public function languages() { return $this->hasMany(Language::class); }
    public function achievements() { return $this->hasMany(Achievement::class); }
    public function references() { return $this->hasMany(Reference::class); }
    public function publications() { return $this->hasMany(Publication::class); }
    public function volunteerWorks() { return $this->hasMany(VolunteerWork::class); }
    public function aiAnalyses() { return $this->hasMany(AIAnalysis::class); }
    public function resumeScores() { return $this->hasMany(ResumeScore::class); }
    
    // Scopes
    public function scopePublished($query) { return $query->where('status', 'published'); }
    public function scopeByUser($query, $userId) { return $query->where('user_id', $userId); }
}
```

#### Experience.php
**Work experience and employment history**
```php
class Experience extends Model
{
    protected $fillable = [
        'resume_id', 'user_id', 'job_title', 'company_name', 'location',
        'start_date', 'end_date', 'is_current', 'description', 'order'
    ];
    
    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'is_current' => 'boolean'
    ];

    public function resume() { return $this->belongsTo(Resume::class); }
    public function user() { return $this->belongsTo(User::class); }
    
    public function getDurationAttribute() {
        $start = $this->start_date;
        $end = $this->is_current ? now() : $this->end_date;
        return $start->diffInMonths($end);
    }
}
```

#### Education.php
**Academic background and qualifications**
```php
class Education extends Model
{
    protected $fillable = [
        'resume_id', 'user_id', 'institution', 'degree', 'field_of_study',
        'start_date', 'end_date', 'grade', 'description', 'order'
    ];
    
    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date'
    ];

    public function resume() { return $this->belongsTo(Resume::class); }
    public function user() { return $this->belongsTo(User::class); }
}
```

#### Skill.php
**Technical and soft skills with proficiency levels**
```php
class Skill extends Model
{
    protected $fillable = [
        'resume_id', 'user_id', 'name', 'category', 'proficiency_level', 
        'years_of_experience', 'is_featured', 'order'
    ];
    
    protected $casts = ['is_featured' => 'boolean'];

    public function resume() { return $this->belongsTo(Resume::class); }
    public function user() { return $this->belongsTo(User::class); }
    
    public function scopeFeatured($query) { return $query->where('is_featured', true); }
    public function scopeByCategory($query, $category) { return $query->where('category', $category); }
}
```

### 3. AI Integration Models

#### AIAnalysis.php
**AI analysis results and recommendations**
```php
class AIAnalysis extends Model
{
    protected $fillable = [
        'resume_id', 'user_id', 'ai_tool_id', 'analysis_type', 
        'input_data', 'output_data', 'score', 'recommendations', 'status'
    ];
    
    protected $casts = [
        'input_data' => 'array',
        'output_data' => 'array',
        'recommendations' => 'array'
    ];

    public function resume() { return $this->belongsTo(Resume::class); }
    public function user() { return $this->belongsTo(User::class); }
    public function aiTool() { return $this->belongsTo(AiTool::class); }
}
```

#### AiTool.php
**Available AI tools and services**
```php
class AiTool extends Model
{
    protected $fillable = [
        'name', 'description', 'provider', 'api_endpoint', 'model_name',
        'cost_per_request', 'is_active', 'configuration'
    ];
    
    protected $casts = [
        'is_active' => 'boolean',
        'configuration' => 'array',
        'cost_per_request' => 'decimal:4'
    ];

    public function analyses() { return $this->hasMany(AIAnalysis::class); }
    public function requestLogs() { return $this->hasMany(AIRequestLog::class); }
    
    public function scopeActive($query) { return $query->where('is_active', true); }
}
```

#### ResumeScore.php
**AI-generated resume quality scores**
```php
class ResumeScore extends Model
{
    protected $fillable = [
        'resume_id', 'overall_score', 'content_score', 'format_score',
        'ats_score', 'keyword_score', 'suggestions', 'analyzed_at'
    ];
    
    protected $casts = [
        'suggestions' => 'array',
        'analyzed_at' => 'datetime'
    ];

    public function resume() { return $this->belongsTo(Resume::class); }
}
```

### 4. Job Marketplace Models

#### JobListing.php
**Job postings and descriptions**
```php
class JobListing extends Model
{
    protected $fillable = [
        'company_id', 'title', 'description', 'requirements', 'job_type_id',
        'job_category_id', 'location', 'salary_min', 'salary_max', 'currency',
        'is_remote', 'experience_level', 'status', 'expires_at'
    ];
    
    protected $casts = [
        'requirements' => 'array',
        'is_remote' => 'boolean',
        'expires_at' => 'datetime',
        'salary_min' => 'decimal:2',
        'salary_max' => 'decimal:2'
    ];

    public function company() { return $this->belongsTo(Company::class); }
    public function jobType() { return $this->belongsTo(JobType::class); }
    public function jobCategory() { return $this->belongsTo(JobCategory::class); }
    public function applications() { return $this->hasMany(JobApplication::class); }
    public function savedJobs() { return $this->hasMany(SavedJob::class); }
    
    public function scopeActive($query) { return $query->where('status', 'active')->where('expires_at', '>', now()); }
    public function scopeRemote($query) { return $query->where('is_remote', true); }
}
```

#### JobApplication.php
**Job application submissions and tracking**
```php
class JobApplication extends Model
{
    protected $fillable = [
        'user_id', 'job_listing_id', 'resume_id', 'cover_letter', 
        'status', 'applied_at', 'notes'
    ];
    
    protected $casts = ['applied_at' => 'datetime'];

    public function user() { return $this->belongsTo(User::class); }
    public function jobListing() { return $this->belongsTo(JobListing::class); }
    public function resume() { return $this->belongsTo(Resume::class); }
    public function interviews() { return $this->hasMany(Interview::class); }
    public function offers() { return $this->hasMany(Offer::class); }
    
    public function scopeByStatus($query, $status) { return $query->where('status', $status); }
}
```

### 5. Learning Management Models

#### Course.php
**Course information and metadata**
```php
class Course extends Model
{
    protected $fillable = [
        'instructor_id', 'category_id', 'title', 'description', 'thumbnail',
        'price', 'currency', 'duration_hours', 'difficulty_level', 
        'status', 'is_featured', 'enrollment_count'
    ];
    
    protected $casts = [
        'price' => 'decimal:2',
        'is_featured' => 'boolean'
    ];

    public function instructor() { return $this->belongsTo(User::class, 'instructor_id'); }
    public function category() { return $this->belongsTo(CourseCategory::class); }
    public function chapters() { return $this->hasMany(Chapter::class); }
    public function lessons() { return $this->hasMany(Lesson::class); }
    public function enrollments() { return $this->hasMany(Enrollment::class); }
    public function reviews() { return $this->hasMany(CourseReview::class); }
    public function quizzes() { return $this->hasMany(Quiz::class); }
    
    public function scopePublished($query) { return $query->where('status', 'published'); }
    public function scopeFeatured($query) { return $query->where('is_featured', true); }
}
```

#### Enrollment.php
**Course enrollment and progress tracking**
```php
class Enrollment extends Model
{
    protected $fillable = [
        'user_id', 'course_id', 'enrolled_at', 'completed_at', 
        'progress_percentage', 'status', 'certificate_issued'
    ];
    
    protected $casts = [
        'enrolled_at' => 'datetime',
        'completed_at' => 'datetime',
        'certificate_issued' => 'boolean'
    ];

    public function user() { return $this->belongsTo(User::class); }
    public function course() { return $this->belongsTo(Course::class); }
    public function progress() { return $this->hasMany(Progress::class); }
    public function certificates() { return $this->hasMany(CertificateIssue::class); }
    
    public function isCompleted() { return $this->progress_percentage >= 100; }
}
```

### 6. E-commerce Models

#### Order.php
**Purchase transactions and order management**
```php
class Order extends Model
{
    protected $fillable = [
        'user_id', 'order_number', 'total_amount', 'currency', 'status',
        'payment_method', 'payment_status', 'billing_address', 'notes'
    ];
    
    protected $casts = [
        'total_amount' => 'decimal:2',
        'billing_address' => 'array'
    ];

    public function user() { return $this->belongsTo(User::class); }
    public function orderItems() { return $this->hasMany(OrderItem::class); }
    public function payments() { return $this->hasMany(Payment::class); }
    public function invoice() { return $this->hasOne(Invoice::class); }
    
    public function scopePaid($query) { return $query->where('payment_status', 'paid'); }
}
```

#### Subscription.php
**User subscription management**
```php
class Subscription extends Model
{
    protected $fillable = [
        'user_id', 'plan_id', 'status', 'starts_at', 'ends_at', 
        'trial_ends_at', 'auto_renew', 'stripe_subscription_id'
    ];
    
    protected $casts = [
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
        'trial_ends_at' => 'datetime',
        'auto_renew' => 'boolean'
    ];

    public function user() { return $this->belongsTo(User::class); }
    public function plan() { return $this->belongsTo(Plan::class); }
    
    public function isActive() { return $this->status === 'active' && $this->ends_at > now(); }
    public function isOnTrial() { return $this->trial_ends_at && $this->trial_ends_at > now(); }
}
```

### 7. Communication Models

#### Message.php
**Messaging system for user communication**
```php
class Message extends Model
{
    protected $fillable = [
        'conversation_id', 'sender_id', 'receiver_id', 'content', 
        'message_type', 'is_read', 'read_at', 'attachments'
    ];
    
    protected $casts = [
        'is_read' => 'boolean',
        'read_at' => 'datetime',
        'attachments' => 'array'
    ];

    public function conversation() { return $this->belongsTo(Conversation::class); }
    public function sender() { return $this->belongsTo(User::class, 'sender_id'); }
    public function receiver() { return $this->belongsTo(User::class, 'receiver_id'); }
    
    public function scopeUnread($query) { return $query->where('is_read', false); }
}
```

#### Notification.php
**System-wide notification delivery**
```php
class Notification extends Model
{
    protected $fillable = [
        'user_id', 'title', 'message', 'type', 'data', 
        'is_read', 'read_at', 'action_url'
    ];
    
    protected $casts = [
        'data' => 'array',
        'is_read' => 'boolean',
        'read_at' => 'datetime'
    ];

    public function user() { return $this->belongsTo(User::class); }
    
    public function scopeUnread($query) { return $query->where('is_read', false); }
    public function scopeByType($query, $type) { return $query->where('type', $type); }
}
```

## Model Traits & Interfaces

### Common Traits
```php
// Soft deletes for data preservation
use SoftDeletes;

// UUID primary keys
use HasUuids;

// Activity logging
use LogsActivity;

// File uploads
use HasMediaTrait;

// Search functionality
use Searchable;
```

### Custom Traits
```php
trait HasOwner
{
    public function owner() { return $this->belongsTo(User::class, 'user_id'); }
    public function scopeOwnedBy($query, $userId) { return $query->where('user_id', $userId); }
}

trait HasStatus
{
    public function scopeActive($query) { return $query->where('status', 'active'); }
    public function scopeInactive($query) { return $query->where('status', 'inactive'); }
    public function isActive() { return $this->status === 'active'; }
}

trait Orderable
{
    public function scopeOrdered($query) { return $query->orderBy('order'); }
    public function moveUp() { $this->decrement('order'); }
    public function moveDown() { $this->increment('order'); }
}
```

## Model Factories

### User Factory
```php
class UserFactory extends Factory
{
    public function definition()
    {
        return [
            'name' => $this->faker->name(),
            'email' => $this->faker->unique()->safeEmail(),
            'password' => bcrypt('password'),
            'role_id' => Role::factory(),
            'status' => 'active',
            'email_verified_at' => now(),
        ];
    }
    
    public function admin() { return $this->state(['role_id' => 1]); }
    public function customer() { return $this->state(['role_id' => 2]); }
}
```

### Resume Factory
```php
class ResumeFactory extends Factory
{
    public function definition()
    {
        return [
            'user_id' => User::factory(),
            'title' => $this->faker->jobTitle() . ' Resume',
            'template_id' => ResumeTemplate::factory(),
            'status' => 'draft',
            'content' => [
                'personal_info' => [
                    'name' => $this->faker->name(),
                    'email' => $this->faker->email(),
                    'phone' => $this->faker->phoneNumber(),
                ]
            ],
        ];
    }
}
```

## Model Observers

### Resume Observer
```php
class ResumeObserver
{
    public function creating(Resume $resume)
    {
        $resume->last_updated = now();
    }
    
    public function updated(Resume $resume)
    {
        $resume->last_updated = now();
        
        // Trigger AI analysis on content changes
        if ($resume->isDirty('content')) {
            AIAnalysisJob::dispatch($resume);
        }
    }
}
```

### User Observer
```php
class UserObserver
{
    public function created(User $user)
    {
        // Create associated profile
        $user->profile()->create([]);
        
        // Send welcome email
        WelcomeEmailJob::dispatch($user);
    }
}
```

## Model Scopes

### Global Scopes
```php
class ActiveScope implements Scope
{
    public function apply(Builder $builder, Model $model)
    {
        $builder->where('status', 'active');
    }
}

// Usage in model
protected static function booted()
{
    static::addGlobalScope(new ActiveScope);
}
```

### Local Scopes
```php
// In Resume model
public function scopePublic($query)
{
    return $query->where('is_public', true);
}

public function scopeByTemplate($query, $templateId)
{
    return $query->where('template_id', $templateId);
}

// Usage
$publicResumes = Resume::public()->get();
$templateResumes = Resume::byTemplate(1)->get();
```

## Model Relationships Summary

### One-to-One Relationships
- User → Customer
- User → Company  
- User → Profile
- Order → Invoice
- Enrollment → CertificateIssue

### One-to-Many Relationships
- User → Resumes
- Resume → Experiences
- Course → Lessons
- Company → JobListings
- User → JobApplications

### Many-to-Many Relationships
- Users ↔ Courses (through Enrollments)
- JobListings ↔ Users (through Applications)
- Courses ↔ Users (through Reviews)

### Polymorphic Relationships
- Comments (commentable_type, commentable_id)
- Files (fileable_type, fileable_id)
- Activities (subject_type, subject_id)

## Performance Considerations

### Eager Loading
```php
// Avoid N+1 queries
$resumes = Resume::with(['user', 'experiences', 'education'])->get();

// Conditional eager loading
$courses = Course::when($includeInstructor, function($query) {
    return $query->with('instructor');
})->get();
```

### Query Optimization
```php
// Use select to limit columns
$users = User::select('id', 'name', 'email')->get();

// Use chunks for large datasets
User::chunk(1000, function($users) {
    foreach ($users as $user) {
        // Process user
    }
});
```

### Caching
```php
// Model caching
public function getPopularCoursesAttribute()
{
    return Cache::remember('popular_courses', 3600, function() {
        return Course::where('enrollment_count', '>', 100)->get();
    });
}
```

For additional model information, see the [Database Documentation](DATABASE.md) and [API Routes](ROUTES.md).