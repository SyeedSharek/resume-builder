<?php
namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Models\Plan;
use App\Models\UserPlanUsage;
use App\Models\UserSubscription;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasApiTokens, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role_id',
        'avatar',
        'phone',
        'status',
        'is_admin',
        'company_id',
        'location',
        'bio',
        'expertise',
        'experience_years',
        'company_name',
        'company_size',
        'industry',
        'website',
        'email_verified_at',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string,string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password'          => 'hashed',
    ];

    public function socialAccounts(): HasMany
    {
        return $this->hasMany(SocialAccount::class);
    }

    public function resumes(): HasMany
    {
        return $this->hasMany(Resume::class);
    }

    public function companies(): HasMany
    {
        return $this->hasMany(Company::class);
    }

    public function jobApplications(): HasMany
    {
        return $this->hasMany(JobApplication::class);
    }

    public function savedJobs(): HasMany
    {
        return $this->hasMany(SavedJob::class);
    }

    public function companyReviews(): HasMany
    {
        return $this->hasMany(CompanyReview::class);
    }

    public function employeeReviews(): HasMany
    {
        return $this->hasMany(EmployeeReview::class);
    }

    public function bookmarks(): HasMany
    {
        return $this->hasMany(Bookmark::class);
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    public function courses(): HasMany
    {
        return $this->hasMany(Course::class, 'instructor_id');
    }

    public function courseEnrollments(): HasMany
    {
        return $this->hasMany(CourseEnrollment::class);
    }

    public function progress(): HasMany
    {
        return $this->hasMany(Progress::class);
    }

    public function cart(): HasOne
    {
        return $this->hasOne(Cart::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class);
    }

    public function subscriptions(): HasMany
    {
        return $this->hasMany(UserSubscription::class);
    }

    public function planUsage(): HasMany
    {
        return $this->hasMany(UserPlanUsage::class);
    }

    public function currentSubscription(): HasOne
    {
        return $this->hasOne(UserSubscription::class)
            ->where('status', 'active')
            ->where('end_date', '>', now())
            ->latest();
    }

    public function getCurrentPlan()
    {
        $subscription = $this->currentSubscription()->with('plan')->first();
        return $subscription ? $subscription->plan : Plan::where('is_free', true)->first();
    }

    public function blogPosts(): HasMany
    {
        return $this->hasMany(BlogPost::class);
    }

    public function supportTickets(): HasMany
    {
        return $this->hasMany(SupportTicket::class);
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(Notification::class);
    }

    public function conversations(): HasMany
    {
        return $this->hasMany(Conversation::class);
    }

    public function messages(): HasMany
    {
        return $this->hasMany(Message::class);
    }

    public function activityLogs(): HasMany
    {
        return $this->hasMany(ActivityLog::class);
    }

    public function views(): HasMany
    {
        return $this->hasMany(View::class);
    }

    public function downloads(): HasMany
    {
        return $this->hasMany(Download::class);
    }

    public function searchHistories(): HasMany
    {
        return $this->hasMany(SearchHistory::class);
    }

    public function interviews(): HasMany
    {
        return $this->hasMany(Interview::class, 'job_application_id', 'id')
            ->join('job_applications', 'interviews.job_application_id', '=', 'job_applications.id')
            ->where('job_applications.user_id', $this->id);
    }

    /**
     * Profile (one-to-one) for the user
     */
    public function profile(): HasOne
    {
        return $this->hasOne(Profile::class, 'user_id');
    }

    /**
     * Experiences (one-to-many)
     */
    public function experiences(): HasMany
    {
        return $this->hasMany(Experience::class, 'user_id');
    }

    /**
     * Skills (one-to-many)
     */
    public function skills(): HasMany
    {
        return $this->hasMany(Skill::class, 'user_id');
    }

    /**
     * Educations (one-to-many)
     */
    public function educations(): HasMany
    {
        return $this->hasMany(Education::class, 'user_id');
    }

    /**
     * Projects (one-to-many)
     */
    public function projects(): HasMany
    {
        return $this->hasMany(Project::class, 'user_id');
    }

    // certificates
    public function certificates(): HasMany
    {
        return $this->hasMany(Certificate::class, 'user_id');
    }

    /**
     * Certifications (one-to-many)
     */
    public function certifications(): HasMany
    {
        return $this->hasMany(Certificate::class, 'user_id');
    }

    /**
     * Get user's primary role name
     */
    public function getRoleName(): ?string
    {
        return $this->roles->first()?->name;
    }

    /**
     * Check if user has specific role
     */
    public function isRole(string $role): bool
    {
        return $this->hasRole($role);
    }

    /**
     * Legacy/shortcut relationship for applications that rely on a role_id column.
     * This avoids accidentally invoking Spatie's scopeRole named scope when code
     * calls whereHas('role', ...) or with('role').
     */
    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class, 'role_id');
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }
    
    /**
     * Todos (one-to-many)
     */
    public function todos(): HasMany
    {
        return $this->hasMany(Todo::class, 'user_id');
    }
    
    /**
     * Calendar Events (one-to-many)
     */
    public function calendarEvents(): HasMany
    {
        return $this->hasMany(CalendarEvent::class, 'user_id');
    }

    /**
     * Quiz Attempts (one-to-many)
     */
    public function quizAttempts(): HasMany
    {
        return $this->hasMany(QuizAttempt::class, 'student_id');
    }
}
