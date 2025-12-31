<?php

namespace App\Http\Controllers\Customer;

use App\Models\Resume;
use App\Models\ResumeAward;
use App\Models\ResumeHobby;
use App\Models\ResumeSkill;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\ResumeProject;
use App\Models\ResumeLanguage;
use App\Models\ResumeTemplate;
use App\Models\ResumeEducation;
use App\Models\ResumeReference;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\ResumeExperience;
use App\Models\ResumePublication;
use App\Models\ResumeVolunteering;
use App\Models\ResumeCertification;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;

class ResumeController extends Controller
{
    private $sectionModels = [
        'experience'     => ResumeExperience::class,
        'education'      => ResumeEducation::class,
        'skills'         => ResumeSkill::class,
        'projects'       => ResumeProject::class,
        'certifications' => ResumeCertification::class,
        'languages'      => ResumeLanguage::class,
        'awards'         => ResumeAward::class,
        'references'     => ResumeReference::class,
        'publications'   => ResumePublication::class,
        'volunteering'   => ResumeVolunteering::class,
        'hobbies'        => ResumeHobby::class,
    ];



    public function index(Request $request)
    {


        $userId = Auth::id();
        if (!$userId) {
            abort(403, "User not authenticated");
        }

        $query = Resume::where('user_id', $userId)
            ->with(['template']); // eager load template relation

        // Search
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                    ->orWhere('first_name', 'like', '%' . $request->search . '%')
                    ->orWhere('last_name', 'like', '%' . $request->search . '%')
                    ->orWhere('email', 'like', '%' . $request->search . '%')
                    ->orWhere('summary', 'like', '%' . $request->search . '%');
            });
        }

        // Status filter
        if ($request->filled('status')) {
            if ($request->status === 'public') {
                $query->where('is_public', true);
            } else {
                $query->where('status', $request->status);
            }
        }

        // Sorting
        $sort = $request->get('sort', 'latest');
        switch ($sort) {
            case 'oldest':
                $query->orderBy('created_at', 'asc');
                break;
            case 'title':
                $query->orderBy('title', 'asc');
                break;
            default:
                $query->orderBy('updated_at', 'desc');
        }

        $resumes = $query->paginate(12);

        // dd debug


        $templates = ResumeTemplate::where('is_active', true)->get();

        return view('frontend.customer.resume.index', compact('resumes', 'templates'));
    }


    public function preview3($id)
    {

        $resume   = Resume::findOrFail($id);
        $template = ResumeTemplate::where('id', $resume->template_id)->first();

        return view('frontend.page.template-preview', compact('template', 'resume'));
    }

    public function testPreview($id)
    {

        $resume   = Resume::find($id);
        $template = ResumeTemplate::where('id', $resume->template_id)->first();

        return view('frontend.page.template-preview', compact('template', 'resume'));
    }

    public function create()
    {


        $templates = ResumeTemplate::where('is_active', true)->get();

        // Create default templates if none exist
        if ($templates->isEmpty()) {
            $defaultTemplates = [
                ['name' => 'Modern', 'slug' => 'modern', 'description' => 'A clean and modern resume template', 'is_active' => true, 'is_premium' => false],
                ['name' => 'Classic', 'slug' => 'classic', 'description' => 'A traditional resume template', 'is_active' => true, 'is_premium' => false],
                ['name' => 'Professional', 'slug' => 'professional', 'description' => 'A professional resume template', 'is_active' => true, 'is_premium' => false],
            ];

            foreach ($defaultTemplates as $template) {
                ResumeTemplate::create($template);
            }

            $templates = ResumeTemplate::where('is_active', true)->get();
        }

        return view('frontend.customer.resume.create', compact('templates'));
    }

    public function store(Request $request)
    {
        // Handle validation
        $validator = Validator::make($request->all(), [
            'title'       => 'required|string|max:255',
            'template_id' => 'nullable|integer',
            'first_name'  => 'required|string|max:255',
            'last_name'   => 'required|string|max:255',
            'email'       => 'required|email',
            'phone'       => 'nullable|string|max:20',
        ]);

        if ($validator->fails()) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }
            return back()->withErrors($validator)->withInput();
        }

        try {
            $resume = Resume::create([
                'user_id'     => Auth::id(),
                'template_id' => $request->template_id ?: null,
                'title'       => $request->title,
                'first_name'  => $request->first_name,
                'last_name'   => $request->last_name,
                'email'       => $request->email,
                'phone'       => $request->phone,
                'status'      => 'draft',
                'share_token' => Str::random(32),
            ]);

            Session::put('current_resume_id', $resume->id);

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Resume created successfully!',
                    'redirect' => route('customer.resumes.edit', $resume->id)
                ]);
            }
            
            return redirect()->route('customer.resumes.edit', $resume->id)
                ->with('success', 'Resume created successfully!');
        } catch (\Exception $e) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to create resume: ' . $e->getMessage()
                ], 500);
            }
            return back()->withInput()->withErrors(['error' => 'Failed to create resume: ' . $e->getMessage()]);
        }
    }

    public function edit($id)
    {

        $resume = Resume::with([
            'resumeEducations',
            'resumeExperiences',
            'resumeSkills',
            'resumeProjects',
            'resumeCertifications',
            'resumeLanguages',
            'resumeAwards',
            'resumeReferences',
            'resumePublications',
            'resumeVolunteering',
            'resumeHobbies',
        ])->where('user_id', Auth::id())->findOrFail($id);

        Session::put('current_resume_id', $resume->id);

        return view('frontend.customer.resume.edit', compact('resume'));
    }

    public function update(Request $request, $id)
    {
        $resume = Resume::where('user_id', Auth::id())->findOrFail($id);

        $request->validate([
            'first_name'   => 'required|string|max:255',
            'last_name'    => 'required|string|max:255',
            'email'        => 'required|email',
            'phone'        => 'nullable|string|max:20',
            'address'      => 'nullable|string',
            'city'         => 'nullable|string',
            'country'      => 'nullable|string',
            'postal_code'  => 'nullable|string',
            'linkedin_url' => 'nullable|url',
            'website_url'  => 'nullable|url',
            'summary'      => 'nullable|string',
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $updateData = $request->only([
            'first_name',
            'last_name',
            'email',
            'phone',
            'address',
            'city',
            'country',
            'postal_code',
            'linkedin_url',
            'website_url',
            'summary',
        ]);

        // Handle image upload
        if ($request->hasFile('profile_image')) {
            // Create directory if it doesn't exist
            $uploadPath = public_path('assets/images/resume');
            if (!file_exists($uploadPath)) {
                mkdir($uploadPath, 0755, true);
            }

            // Delete old image if exists
            if ($resume->profile_image && file_exists(public_path($resume->profile_image))) {
                unlink(public_path($resume->profile_image));
            }

            $image = $request->file('profile_image');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $image->move($uploadPath, $imageName);
            $updateData['profile_image'] = 'assets/images/resume/' . $imageName;
        }

        $resume->update($updateData);

        if ($request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Resume updated successfully']);
        }

        return redirect()->route('customer.resumes.edit', $id)->with('success', 'Resume updated successfully');
    }

    // Generic section data retrieval
    public function getSectionData($id, $section)
    {
        $resume = Resume::where('user_id', Auth::id())->findOrFail($id);

        if (! isset($this->sectionModels[$section])) {
            return response()->json([]);
        }

        $relationMethods = [
            'experience'     => 'resumeExperiences',
            'education'      => 'resumeEducations',
            'skills'         => 'resumeSkills',
            'projects'       => 'resumeProjects',
            'certifications' => 'resumeCertifications',
            'languages'      => 'resumeLanguages',
            'awards'         => 'resumeAwards',
            'references'     => 'resumeReferences',
            'publications'   => 'resumePublications',
            'volunteering'   => 'resumeVolunteering',
            'hobbies'        => 'resumeHobbies',
        ];

        $relationMethod = $relationMethods[$section] ?? null;
        if (! $relationMethod) {
            return response()->json([]);
        }

        $data = $resume->$relationMethod()->orderBy('sort_order')->get();

        return response()->json($data);
    }

    // Generic section item creation
    public function storeSection(Request $request, $id, $section)
    {
        try {
            $resume = Resume::where('user_id', Auth::id())->findOrFail($id);

            if (! isset($this->sectionModels[$section])) {
                return response()->json(['success' => false, 'message' => 'Invalid section'], 404);
            }

            $validationRules = $this->getValidationRules($section);
            $validator       = Validator::make($request->all(), $validationRules);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'errors'  => $validator->errors(),
                ], 422);
            }

            $relationMethods = [
                'experience'     => 'resumeExperiences',
                'education'      => 'resumeEducations',
                'skills'         => 'resumeSkills',
                'projects'       => 'resumeProjects',
                'certifications' => 'resumeCertifications',
                'languages'      => 'resumeLanguages',
                'awards'         => 'resumeAwards',
                'references'     => 'resumeReferences',
                'publications'   => 'resumePublications',
                'volunteering'   => 'resumeVolunteering',
                'hobbies'        => 'resumeHobbies',
            ];

            $relationMethod = $relationMethods[$section] ?? null;
            if (! $relationMethod) {
                return response()->json(['success' => false, 'message' => 'Invalid section method'], 404);
            }

            $maxOrder = $resume->$relationMethod()->max('sort_order') ?? 0;

            $data               = $request->all();
            $data['sort_order'] = $maxOrder + 1;

            // Convert boolean fields
            if (isset($data['is_current'])) {
                $data['is_current'] = filter_var($data['is_current'], FILTER_VALIDATE_BOOLEAN);
            }
            if (isset($data['never_expires'])) {
                $data['never_expires'] = filter_var($data['never_expires'], FILTER_VALIDATE_BOOLEAN);
            }

            $item = $resume->$relationMethod()->create($data);

            return response()->json(['success' => true, 'item' => $item]);
        } catch (\Exception $e) {
            Log::error('Error storing section: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    // Generic section item update
    public function updateSection(Request $request, $id, $section, $itemId)
    {
        try {
            $resume = Resume::where('user_id', Auth::id())->findOrFail($id);

            if (! isset($this->sectionModels[$section])) {
                return response()->json(['success' => false, 'message' => 'Invalid section'], 404);
            }

            $validationRules = $this->getValidationRules($section);
            $validator       = Validator::make($request->all(), $validationRules);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'errors'  => $validator->errors(),
                ], 422);
            }

            $relationMethods = [
                'experience'     => 'resumeExperiences',
                'education'      => 'resumeEducations',
                'skills'         => 'resumeSkills',
                'projects'       => 'resumeProjects',
                'certifications' => 'resumeCertifications',
                'languages'      => 'resumeLanguages',
                'awards'         => 'resumeAwards',
                'references'     => 'resumeReferences',
                'publications'   => 'resumePublications',
                'volunteering'   => 'resumeVolunteering',
                'hobbies'        => 'resumeHobbies',
            ];

            $relationMethod = $relationMethods[$section] ?? null;
            if (! $relationMethod) {
                return response()->json(['success' => false, 'message' => 'Invalid section method'], 404);
            }

            $item = $resume->$relationMethod()->findOrFail($itemId);

            $data = $request->all();

            // Convert boolean fields
            if (isset($data['is_current'])) {
                $data['is_current'] = filter_var($data['is_current'], FILTER_VALIDATE_BOOLEAN);
            }
            if (isset($data['never_expires'])) {
                $data['never_expires'] = filter_var($data['never_expires'], FILTER_VALIDATE_BOOLEAN);
            }

            $item->update($data);

            return response()->json(['success' => true, 'item' => $item]);
        } catch (\Exception $e) {
            Log::error('Error updating section: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while updating. Please try again.',
            ], 500);
        }
    }

    // Generic section item retrieval for editing
    public function getSection($id, $section, $itemId)
    {
        $resume = Resume::where('user_id', Auth::id())->findOrFail($id);

        if (! isset($this->sectionModels[$section])) {
            return response()->json(['success' => false], 404);
        }

        $relationMethods = [
            'experience'     => 'resumeExperiences',
            'education'      => 'resumeEducations',
            'skills'         => 'resumeSkills',
            'projects'       => 'resumeProjects',
            'certifications' => 'resumeCertifications',
            'languages'      => 'resumeLanguages',
            'awards'         => 'resumeAwards',
            'references'     => 'resumeReferences',
            'publications'   => 'resumePublications',
            'volunteering'   => 'resumeVolunteering',
            'hobbies'        => 'resumeHobbies',
        ];

        $relationMethod = $relationMethods[$section] ?? null;
        if (! $relationMethod) {
            return response()->json(['success' => false], 404);
        }

        $item = $resume->$relationMethod()->findOrFail($itemId);

        return response()->json($item);
    }

    // Generic section item deletion
    public function deleteSection($id, $section, $itemId)
    {
        $resume = Resume::where('user_id', Auth::id())->findOrFail($id);

        if (! isset($this->sectionModels[$section])) {
            return response()->json(['success' => false], 404);
        }

        $relationMethods = [
            'experience'     => 'resumeExperiences',
            'education'      => 'resumeEducations',
            'skills'         => 'resumeSkills',
            'projects'       => 'resumeProjects',
            'certifications' => 'resumeCertifications',
            'languages'      => 'resumeLanguages',
            'awards'         => 'resumeAwards',
            'references'     => 'resumeReferences',
            'publications'   => 'resumePublications',
            'volunteering'   => 'resumeVolunteering',
            'hobbies'        => 'resumeHobbies',
        ];

        $relationMethod = $relationMethods[$section] ?? null;
        if (! $relationMethod) {
            return response()->json(['success' => false], 404);
        }

        $item = $resume->$relationMethod()->findOrFail($itemId);
        $item->delete();

        return response()->json(['success' => true]);
    }

    // Update sort order
    public function updateSortOrder(Request $request, $id, $section)
    {
        $resume = Resume::where('user_id', Auth::id())->findOrFail($id);

        if (! isset($this->sectionModels[$section])) {
            return response()->json(['success' => false], 404);
        }

        $request->validate([
            'order'              => 'required|array',
            'order.*.id'         => 'required|integer',
            'order.*.sort_order' => 'required|integer',
        ]);

        $relationMethods = [
            'experience'     => 'resumeExperiences',
            'education'      => 'resumeEducations',
            'skills'         => 'resumeSkills',
            'projects'       => 'resumeProjects',
            'certifications' => 'resumeCertifications',
            'languages'      => 'resumeLanguages',
            'awards'         => 'resumeAwards',
            'references'     => 'resumeReferences',
            'publications'   => 'resumePublications',
            'volunteering'   => 'resumeVolunteering',
            'hobbies'        => 'resumeHobbies',
        ];

        $relationMethod = $relationMethods[$section] ?? null;
        if (! $relationMethod) {
            return response()->json(['success' => false], 404);
        }

        foreach ($request->order as $item) {
            $resume->$relationMethod()->where('id', $item['id'])
                ->update(['sort_order' => $item['sort_order']]);
        }

        return response()->json(['success' => true]);
    }

    private function getValidationRules($section)
    {
        $rules = [
            'experience'     => [
                'job_title'       => 'required|string|max:255',
                'company_name'    => 'required|string|max:255',
                'location'        => 'nullable|string|max:255',
                'employment_type' => 'nullable|string|max:50',
                'start_date'      => 'required|date',
                'end_date'        => 'nullable|date|after:start_date',
                'is_current'      => 'boolean',
                'description'     => 'nullable|string',
            ],
            'education'      => [
                'institution'    => 'required|string|max:255',
                'degree'         => 'required|string|max:255',
                'field_of_study' => 'nullable|string|max:255',
                'start_date'     => 'required|date',
                'end_date'       => 'nullable|date|after:start_date',
                'is_current'     => 'boolean',
                'grade'          => 'nullable|string|max:50',
                'description'    => 'nullable|string',
                'location'       => 'nullable|string|max:255',
            ],
            'skills'         => [
                'name'             => 'required|string|max:255',
                'level'            => 'required|in:beginner,intermediate,advanced,expert',
                'category'         => 'nullable|string|max:50',
                'years_experience' => 'nullable|integer|min:0|max:50',
            ],
            'projects'       => [
                'title'          => 'required|string|max:255',
                'status'         => 'nullable|string|max:50',
                'start_date'     => 'nullable|date',
                'end_date'       => 'nullable|date|after:start_date',
                'is_current'     => 'boolean',
                'url'            => 'nullable|url',
                'repository_url' => 'nullable|url',
                'technologies'   => 'nullable|string',
                'description'    => 'required|string',
            ],
            'certifications' => [
                'name'                 => 'required|string|max:255',
                'issuing_organization' => 'required|string|max:255',
                'issue_date'           => 'nullable|date',
                'expiry_date'          => 'nullable|date|after:issue_date',
                'never_expires'        => 'boolean',
                'credential_id'        => 'nullable|string|max:255',
                'credential_url'       => 'nullable|url',
                'description'          => 'nullable|string',
            ],
            'languages'      => [
                'name'          => 'required|string|max:255',
                'proficiency'   => 'required|in:native,fluent,advanced,intermediate,beginner',
                'certification' => 'nullable|string|max:255',
            ],
            'awards'         => [
                'title'       => 'required|string|max:255',
                'issuer'      => 'required|string|max:255',
                'date'        => 'nullable|date',
                'description' => 'nullable|string',
            ],
            'references'     => [
                'name'         => 'required|string|max:255',
                'title'        => 'nullable|string|max:255',
                'company'      => 'nullable|string|max:255',
                'relationship' => 'nullable|string|max:50',
                'email'        => 'nullable|email',
                'phone'        => 'nullable|string|max:20',
                'notes'        => 'nullable|string',
            ],
            'publications'   => [
                'title'            => 'required|string|max:255',
                'publisher'        => 'nullable|string|max:255',
                'publication_date' => 'nullable|date',
                'url'              => 'nullable|url',
                'doi'              => 'nullable|string|max:255',
                'authors'          => 'nullable|string',
                'description'      => 'nullable|string',
            ],
            'volunteering'   => [
                'role'         => 'required|string|max:255',
                'organization' => 'required|string|max:255',
                'start_date'   => 'nullable|date',
                'end_date'     => 'nullable|date|after:start_date',
                'is_current'   => 'boolean',
                'location'     => 'nullable|string|max:255',
                'cause'        => 'nullable|string|max:50',
                'description'  => 'nullable|string',
            ],
            'hobbies'        => [
                'name'        => 'required|string|max:255',
                'category'    => 'nullable|string|max:50',
                'description' => 'nullable|string',
            ],
        ];

        return $rules[$section] ?? [];
    }

    public function preview($id, $templateId = null)
    {

        try {
            $resume = Resume::with([
                'resumeEducations',
                'resumeExperiences',
                'resumeSkills',
                'resumeProjects',
                'resumeCertifications',
                'resumeLanguages',
                'resumeAwards',
                'resumeReferences',
                'resumePublications',
                'resumeVolunteering',
                'resumeHobbies',
            ])->findOrFail($id);
        } catch (\Exception $e) {
            return redirect()->route('customer.resume.index')->with('error', 'Resume not found.');
        }

        $currentTemplateId = $templateId ?: $resume->template_id ?: 1;

        // Ensure template ID is within valid range
        if ($currentTemplateId < 1 || $currentTemplateId > 9) {
            $currentTemplateId = 1;
        }

        // Create template options with modern names
        $templateNames = [
            1 => 'Professional',
            2 => 'Modern',
            3 => 'Creative',
            4 => 'Executive',
            5 => 'Minimalist',
            6 => 'Corporate',
            7 => 'Designer',
            8 => 'Tech',
            9 => 'Classic',
        ];

        $templates = collect(range(1, 9))->map(function ($i) use ($templateNames) {
            return (object) [
                'id'   => $i,
                'name' => $templateNames[$i],
                'slug' => strtolower($templateNames[$i]),
            ];
        });

        return view('frontend.customer.resume.preview', compact('resume', 'currentTemplateId', 'templates'));
    }

    public function getTemplate($id, $templateId)
    {
        try {
            $resume = Resume::with([
                'resumeEducations',
                'resumeExperiences',
                'resumeSkills',
                'resumeProjects',
                'resumeCertifications',
                'resumeLanguages',
                'resumeAwards',
                'resumeReferences',
                'resumePublications',
                'resumeVolunteering',
                'resumeHobbies',
            ])->findOrFail($id);
        } catch (\Exception $e) {
            return response('<div class="text-center p-4 text-danger"><i class="fas fa-exclamation-triangle"></i><p class="mt-2">Resume not found</p></div>', 404);
        }

        // Ensure template ID is within valid range
        if ($templateId < 1 || $templateId > 9) {
            $templateId = 1;
        }

        return view('frontend.customer.resume.templates.' . $templateId, compact('resume'))->render();
    }

    public function share($token)
    {
        $resume = Resume::where('share_token', $token)
            ->where('is_public', true)
            ->with([
                'resumeEducations',
                'resumeExperiences',
                'resumeSkills',
                'resumeProjects',
                'resumeCertifications',
                'resumeLanguages',
                'resumeAwards',
                'resumeReferences',
                'resumePublications',
                'resumeVolunteering',
                'resumeHobbies',
            ])->firstOrFail();

        $resume->increment('view_count');

        return view('frontend.resume.public', compact('resume'));
    }

    public function delete($id)
    {
        $resume = Resume::where('user_id', Auth::id())->findOrFail($id);
        $resume->delete();
        return response()->json(['success' => true, 'message' => 'Resume deleted successfully']);
    }

    public function destroy($id)
    {

        $resume = Resume::where('user_id', Auth::id())->findOrFail($id);
        $resume->delete();
        return response()->json(['success' => true, 'message' => 'Resume deleted successfully']);
    }

    public function duplicate($id)
    {
        $originalResume = Resume::with([
            'resumeEducations',
            'resumeExperiences',
            'resumeSkills',
            'resumeProjects',
            'resumeCertifications',
            'resumeLanguages',
            'resumeAwards',
            'resumeReferences',
            'resumePublications',
            'resumeVolunteering',
            'resumeHobbies',
        ])->where('user_id', Auth::id())->findOrFail($id);

        $newResume              = $originalResume->replicate();
        $newResume->title       = $originalResume->title . ' (Copy)';
        $newResume->share_token = Str::random(32);
        $newResume->save();

        // Duplicate all related sections
        foreach (['resumeEducations', 'resumeExperiences', 'resumeSkills', 'resumeProjects', 'resumeCertifications', 'resumeLanguages', 'resumeAwards', 'resumeReferences', 'resumePublications', 'resumeVolunteering', 'resumeHobbies'] as $relation) {
            foreach ($originalResume->$relation as $item) {
                $newItem            = $item->replicate();
                $newItem->resume_id = $newResume->id;
                $newItem->save();
            }
        }

        return response()->json(['success' => true, 'message' => 'Resume duplicated successfully', 'resume_id' => $newResume->id]);
    }

    public function download($id, $format = 'pdf')
    {

        $resume = Resume::with([
            'resumeEducations',
            'resumeExperiences',
            'resumeSkills',
            'resumeProjects',
            'resumeCertifications',
            'resumeLanguages',
            'resumeAwards',
            'resumeReferences',
            'resumePublications',
            'resumeVolunteering',
            'resumeHobbies',
        ])->where('user_id', Auth::id())->findOrFail($id);

        $templateId = $resume->template_id ?: 1; // Default to 1 if not set

        if ($format === 'pdf') {
            // Note: This still returns HTML as per the original code's limitation.
            // A proper PDF library like DomPDF or Snappy is needed for true PDF generation.
            $html = view('frontend.customer.resume.templates.' . $templateId, compact('resume'))->render();

            return response($html)
                ->header('Content-Type', 'text/html')
                ->header('Content-Disposition', 'attachment; filename="' . Str::slug($resume->title) . '.html"');
        }

        return response()->json(['error' => 'Format not supported'], 400);
    }





    public function changeTemplate(Request $request, $id)
    {
        try {
            $resume = Resume::where('user_id', Auth::id())->findOrFail($id);

            $request->validate([
                'template_id' => 'required|integer|min:1|max:9',
            ]);

            $resume->update(['template_id' => $request->template_id]);

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            Log::error('Error changing template: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Resume not found or access denied'], 404);
        }
    }

    public function import(Request $request)
    {
        $request->validate([
            'resume_file' => 'required|file|mimes:pdf,doc,docx|max:5120',
            'title'       => 'nullable|string|max:255',
        ]);

        $file  = $request->file('resume_file');
        $title = $request->title ?: 'Imported Resume - ' . date('Y-m-d H:i:s');

        // Create resume record
        $resume = Resume::create([
            'user_id'     => Auth::id(),
            'title'       => $title,
            'status'      => 'draft',
            'share_token' => Str::random(32),
            'first_name'  => Auth::user()->profile->first_name ?? '',
            'last_name'   => Auth::user()->profile->last_name ?? '',
            'email'       => Auth::user()->email,
        ]);

        // Store file and extract content (placeholder for AI processing)
        $path = $file->store('resume_imports', 'private');

        return redirect()->route('customer.resume.edit', $resume->id)
            ->with('success', 'Resume imported successfully! Please review and edit the extracted content.');
    }

    public function exportAll()
    {
        $resumes = Resume::where('user_id', Auth::id())->get();

        $filename = 'resumes_export_' . date('Y-m-d') . '.zip';

        return response()->streamDownload(function () use ($resumes) {
            echo 'Export functionality - ZIP file with all resumes';
        }, $filename, ['Content-Type' => 'application/zip']);
    }

    public function apiIndex()
    {
        $resumes = Resume::where('user_id', Auth::id())
            ->select('id', 'title', 'created_at')
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($resumes);
    }
}
