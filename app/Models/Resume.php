<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Resume extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'template_id', 'title', 'first_name', 'last_name',
        'email', 'phone', 'address', 'city', 'country', 'postal_code',
        'linkedin_url', 'website_url', 'summary', 'profile_image',
        'status', 'custom_sections', 'is_public', 'share_token',
        'file_path', 'file_name', 'views_count', 'downloads_count',
        'view_count', 'ats_score',
    ];

    protected $casts = [
        'custom_sections' => 'array',
        'is_public'       => 'boolean',
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($resume) {
            if (! $resume->share_token) {
                $resume->share_token = Str::random(32);
            }
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function template(): BelongsTo
    {
        return $this->belongsTo(ResumeTemplate::class, 'template_id');
    }

    public function resumeEducations(): HasMany
    {
        return $this->hasMany(ResumeEducation::class)->orderBy('sort_order');
    }

    public function resumeExperiences(): HasMany
    {
        return $this->hasMany(ResumeExperience::class)->orderBy('sort_order');
    }

    public function resumeSkills(): HasMany
    {
        return $this->hasMany(ResumeSkill::class)->orderBy('sort_order');
    }

    public function resumeProjects(): HasMany
    {
        return $this->hasMany(ResumeProject::class)->orderBy('sort_order');
    }

    public function resumeCertifications(): HasMany
    {
        return $this->hasMany(ResumeCertification::class)->orderBy('sort_order');
    }

    public function resumeLanguages(): HasMany
    {
        return $this->hasMany(ResumeLanguage::class)->orderBy('sort_order');
    }

    public function resumeAwards(): HasMany
    {
        return $this->hasMany(ResumeAward::class)->orderBy('sort_order');
    }

    public function resumeReferences(): HasMany
    {
        return $this->hasMany(ResumeReference::class)->orderBy('sort_order');
    }

    public function resumePublications(): HasMany
    {
        return $this->hasMany(ResumePublication::class)->orderBy('sort_order');
    }

    public function resumeVolunteering(): HasMany
    {
        return $this->hasMany(ResumeVolunteering::class)->orderBy('sort_order');
    }

    public function resumeHobbies(): HasMany
    {
        return $this->hasMany(ResumeHobby::class)->orderBy('sort_order');
    }

    public function views(): HasMany
    {
        return $this->hasMany(ResumeView::class);
    }

    public function downloads(): HasMany
    {
        return $this->hasMany(ResumeDownload::class);
    }

    public function getShareUrlAttribute()
    {
        return route('resume.share', $this->share_token);
    }

    public function incrementViews()
    {
        $this->increment('view_count');
    }
}
