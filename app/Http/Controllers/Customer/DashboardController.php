<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\CalendarEvent;
use App\Models\Enrollment;
use App\Models\Experience;
use App\Models\JobApplication;
use App\Models\Profile;
use App\Models\Project;
use App\Models\Resume;
use App\Models\Todo;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Throwable;

class DashboardController extends Controller
{
    public function index()
    {
        $user    = Auth::user();
        $profile = Profile::where('user_id', $user->id)->first();

        // Dashboard Statistics
        $stats = [
            'resumes'         => Resume::where('user_id', $user->id)->count(),
            'applications'    => JobApplication::where('user_id', $user->id)->count(),
            'courses'         => Enrollment::where('user_id', $user->id)->count(),
            'experiences'     => Experience::where('user_id', $user->id)->count(),
            'projects'        => Project::where('user_id', $user->id)->count(),
            'todos_pending'   => Todo::where('user_id', $user->id)->pending()->count(),
            'todos_completed' => Todo::where('user_id', $user->id)->completed()->count(),
            'events_today'    => CalendarEvent::where('user_id', $user->id)->today()->count(),
            'events_upcoming' => CalendarEvent::where('user_id', $user->id)->upcoming()->count(),
        ];

        // Recent Activity Data
        $recentResumes = Resume::where('user_id', $user->id)
            ->orderBy('updated_at', 'desc')
            ->limit(5)
            ->get();


        $recentTodos = Todo::where('user_id', $user->id)
            ->pending()
            ->orderBy('due_date', 'asc')
            ->limit(5)
            ->get();

        // $upcomingEvents = CalendarEvent::where('user_id', $user->id)
        //     ->upcoming()
        //     ->orderBy('start_date', 'asc')
        //     ->limit(5)
        //     ->get();


        $upcomingEvents = CalendarEvent::where('user_id', $user->id)
            ->upcoming()
            ->orderBy('start_date', 'asc')
            ->get();

        // Chart Data - Resume creation over time
        $resumeChartData = Resume::where('user_id', $user->id)
            ->select(DB::raw('DATE(created_at) as date'), DB::raw('count(*) as count'))
            ->where('created_at', '>=', now()->subDays(30))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Progress Data
        $profileCompletion = $this->calculateProfileCompletion($user, $profile);

        // Recent Activity
        $recentActivity = $this->getRecentActivity($user->id);

        return view('frontend.customer.dashboard.index', compact(
            'user',
            'profile',
            'stats',
            'recentResumes',
            'recentTodos',
            'upcomingEvents',
            'resumeChartData',
            'profileCompletion',
            'recentActivity'
        ));
    }

    private function calculateProfileCompletion($user, $profile)
    {
        $completion  = 0;
        $totalFields = 8;

        if ($profile) {
            if ($profile->first_name) {
                $completion++;
            }

            if ($profile->last_name) {
                $completion++;
            }

            if ($profile->email) {
                $completion++;
            }

            if ($profile->phone) {
                $completion++;
            }

            if ($profile->address) {
                $completion++;
            }

            if ($profile->bio) {
                $completion++;
            }
        }

        if (Experience::where('user_id', $user->id)->exists()) {
            $completion++;
        }

        if (Resume::where('user_id', $user->id)->exists()) {
            $completion++;
        }

        return round(($completion / $totalFields) * 100);
    }

    public function experience()
    {
        $experiences = Experience::where('user_id', Auth::id())->orderBy('start_date', 'desc')->get();
        return view('frontend.customer.dashboard.experience', compact('experiences'));
    }

    /**
     * Store a new experience (AJAX).
     *
     * Returns JSON:
     * - 200 => success { message, experience }
     * - 422 => validation errors { errors }
     * - 401 => unauthorized
     * - 500 => server error { message }
     */
    public function storeExperience(Request $request)
    {
        if (! Auth::check()) {
            return response()->json(['message' => 'Unauthorized. Please log in and try again.'], 401);
        }

        $userId = Auth::id();

        $rules = [
            'job_title'         => 'required|string|max:255',
            'company'           => 'required|string|max:255',
            'location'          => 'nullable|string|max:255',
            'start_date'        => ['required', 'date_format:Y-m'],
            'end_date'          => ['nullable', 'date_format:Y-m'],
            'currently_working' => 'nullable|in:1',
            'employment_type'   => 'nullable|string|max:120',
            'summary'           => 'required|string',
            'company_logo'      => 'nullable|image|max:2048',
            'technologies'      => 'nullable|string|max:255',
            'job_url'           => 'nullable|url|max:255',
            'industry'          => 'nullable|string|max:255',
            'salary'            => 'nullable|string|max:100',
            'achievements'      => 'nullable|array',
            'achievements.*'    => 'nullable|string|max:1000',
        ];

        $validated = $request->validate($rules);

        try {
            // Normalize dates (convert Y-m to full date)
            $startDate = Carbon::createFromFormat('Y-m', $validated['start_date'])->startOfMonth()->toDateString();
            $endDate   = null;
            if (! empty($validated['end_date']) && ! $request->has('currently_working')) {
                $endDate = Carbon::createFromFormat('Y-m', $validated['end_date'])->endOfMonth()->toDateString();
            }

            $isCurrent = $request->has('currently_working') && $request->input('currently_working') == '1';

            // Build a safe description from summary + achievements + other optional fields
            $descriptionParts   = [];
            $descriptionParts[] = trim($validated['summary']);

            if (! empty($validated['achievements']) && is_array($validated['achievements'])) {
                $filtered = array_filter(array_map('trim', $validated['achievements']));
                if (! empty($filtered)) {
                    $descriptionParts[] = "Achievements:\n- " . implode("\n- ", $filtered);
                }
            }

            if (! empty($validated['technologies'])) {
                $descriptionParts[] = "Technologies: " . trim($validated['technologies']);
            }

            if (! empty($validated['industry'])) {
                $descriptionParts[] = "Industry: " . trim($validated['industry']);
            }

            if (! empty($validated['salary'])) {
                $descriptionParts[] = "Salary: " . trim($validated['salary']);
            }

            if (! empty($validated['job_url'])) {
                $descriptionParts[] = "Job URL: " . trim($validated['job_url']);
            }

            // Handle optional company logo upload (store in public disk)
            if ($request->hasFile('company_logo')) {
                $file = $request->file('company_logo');
                $path = $file->store('public/companies/logos');
                // make accessible URL
                $url                = Storage::url($path);
                $descriptionParts[] = "Company Logo: " . $url;
            }

            $experience = Experience::create([
                'user_id'         => $userId,
                'job_title'       => $validated['job_title'],
                'company_name'    => $validated['company'],
                'location'        => $validated['location'] ?? null,
                'start_date'      => $startDate,
                'end_date'        => $isCurrent ? null : $endDate,
                'is_current'      => $isCurrent,
                'description'     => implode("\n\n", $descriptionParts),
                'employment_type' => $validated['employment_type'] ?? null,
            ]);

            return response()->json([
                'message'    => 'Experience saved successfully.',
                'experience' => $experience,
            ], 200);
        } catch (\Throwable $e) {
            Log::error('Store experience failed', [
                'user_id' => $userId,
                'error'   => $e->getMessage(),
            ]);

            return response()->json([
                'message' => 'Failed to save experience. Please try again later.',
            ], 500);
        }
    }

    public function project()
    {
        return view('frontend.customer.dashboard.project');
    }

    public function storeProject(Request $request)
    {
        if (! Auth::check()) {
            return response()->json(['message' => 'Unauthorized. Please log in and try again.'], 401);
        }

        $userId = Auth::id();

        $rules = [
            'project_title'     => 'required|string|max:255',
            'role'              => 'required|string|max:255',
            'start_date'        => ['required', 'date_format:Y-m'],
            'end_date'          => ['nullable', 'date_format:Y-m'],
            'currently_working' => 'nullable|in:1',
            'project_url'       => 'nullable|url|max:255',
            'technologies'      => 'nullable|string|max:255',
            'description'       => 'required|string',
            'project_image'     => 'nullable|image|max:2048',
            'visible'           => 'nullable|string|max:255',
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $validated = $validator->validated();

        try {
            $userId  = Auth::id();
            $user    = Auth::user();
            $profile = $user->profile;

            $firstName = 'Default';
            $lastName  = 'User';

            if ($profile) {
                $firstName = $profile->first_name;
                $lastName  = $profile->last_name;
            } else {
                $nameParts = explode(' ', $user->name);
                $firstName = $nameParts[0];
                $lastName  = count($nameParts) > 1 ? implode(' ', array_slice($nameParts, 1)) : '';
            }

            $resume = Resume::firstOrCreate(
                ['user_id' => $userId],
                [
                    'title'      => 'Default Resume',
                    'first_name' => $firstName,
                    'last_name'  => $lastName,
                ]
            );

            // Normalize dates (convert Y-m to full date)
            $startDate = Carbon::createFromFormat('Y-m', $validated['start_date'])->startOfMonth()->toDateString();
            $endDate   = null;
            if (! empty($validated['end_date']) && ! $request->has('currently_working')) {
                $endDate = Carbon::createFromFormat('Y-m', $validated['end_date'])->endOfMonth()->toDateString();
            }

            $isCurrent = $request->has('currently_working') && $request->input('currently_working') == '1';

            if ($request->hasFile('project_image')) {
                $file = $request->file('project_image');
                $path = $file->store('public/project/logos');
                $url  = Storage::url($path);
            }

            $technologies = ! empty($validated['technologies']) ? json_encode(array_map('trim', explode(',', $validated['technologies']))) : null;

            $project = Project::create([
                'user_id'      => $userId,
                'resume_id'    => $resume->id,
                'title'        => $validated['project_title'],
                'role'         => $validated['role'],
                'start_date'   => $startDate,
                'end_date'     => $isCurrent ? null : $endDate,
                'link'         => $validated['project_url'] ?? null,
                'technologies' => $technologies,
                'description'  => $validated['description'],
                'cover_image'  => $url ?? null,
                'is_public'    => $request->has('visible'),
                'status'       => 'completed',
            ]);

            return response()->json([
                'message' => 'Project saved successfully.',
                'project' => $project,
            ], 200);
        } catch (Throwable $e) {
            Log::error('Store project failed', [
                'user_id' => $userId,
                'error'   => $e->getMessage(),
                'trace'   => $e->getTraceAsString(),
            ]);

            return response()->json([
                'message' => 'Failed to save project. Please try again later.',
            ], 500);
        }
    }

    public function dashboardEducation()
    {
        return view('frontend.customer.dashboard.education');
    }

    // Todo Management
    public function storeTodo(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'priority'    => 'required|in:low,medium,high',
            'due_date'    => 'nullable|date',
        ]);

        Todo::create([
            'user_id'     => Auth::id(),
            'title'       => $request->title,
            'description' => $request->description,
            'priority'    => $request->priority,
            'due_date'    => $request->due_date,
        ]);

        return response()->json(['success' => true, 'message' => 'Todo created successfully']);
    }

    public function toggleTodo($id)
    {
        $todo = Todo::where('user_id', Auth::id())->findOrFail($id);
        $todo->update([
            'is_completed' => ! $todo->is_completed,
            'completed_at' => ! $todo->is_completed ? now() : null,
        ]);

        return response()->json(['success' => true]);
    }

    public function deleteTodo($id)
    {
        Todo::where('user_id', Auth::id())->findOrFail($id)->delete();
        return response()->json(['success' => true]);
    }

    // Calendar Management
    // public function storeEvent(Request $request)
    // {

    //     $request->validate([
    //         'title'       => 'required|string|max:255',
    //         'description' => 'nullable|string',
    //         'start_date'  => 'required|date',
    //         'end_date'    => 'nullable|date|after:start_date',
    //         'all_day'     => 'boolean',
    //         'color'       => 'nullable|string|max:7',
    //         'type'        => 'required|in:reminder,interview,deadline,meeting,other',
    //     ]);

    //     CalendarEvent::create([
    //         'user_id'     => Auth::id(),
    //         'title'       => $request->title,
    //         'description' => $request->description,
    //         'start_date'  => $request->start_date,
    //         'end_date'    => $request->end_date,
    //         'all_day'     => $request->boolean('all_day'),
    //         'color'       => $request->color ?? '#3788d8',
    //         'type'        => $request->type,
    //     ]);

    //     return response()->json(['success' => true, 'message' => 'Event created successfully']);
    // }

    public function storeEvent(Request $request)
{
    $request->validate([
        'title'       => 'required|string|max:255',
        'description' => 'nullable|string',
        'start_date'  => 'required|date',
        'end_date'    => 'nullable|date|after:start_date',
        'all_day'     => 'boolean',
        'color'       => 'nullable|string|max:7',
        'type'        => 'required|in:reminder,interview,deadline,meeting,other',
    ]);

    CalendarEvent::create([
        'user_id'     => Auth::id(),
        'title'       => $request->title,
        'description' => $request->description,
        'start_date'  => str_replace('T', ' ', $request->start_date), // fix format
        'end_date'    => $request->end_date ? str_replace('T', ' ', $request->end_date) : null,
        'all_day'     => $request->boolean('all_day'),
        'color'       => $request->color ?? '#3788d8',
        'type'        => $request->type,
    ]);

    return response()->json(['success' => true, 'message' => 'Event created successfully']);
}


    public function getCalendarEvents()
    {
        $events = CalendarEvent::where('user_id', Auth::id())
            ->get()
            ->map(function ($event) {
                return [
                    'id'              => $event->id,
                    'title'           => $event->title,
                    'start'           => $event->start_date->toISOString(),
                    'end'             => $event->end_date ? $event->end_date->toISOString() : null,
                    'allDay'          => $event->all_day,
                    'backgroundColor' => $event->color,
                    'borderColor'     => $event->color,
                    'extendedProps'   => [
                        'description' => $event->description,
                        'type'        => $event->type,
                    ],
                ];
            });

        return response()->json($events);
    }

    public function deleteEvent($id)
    {
        CalendarEvent::where('user_id', Auth::id())->findOrFail($id)->delete();
        return response()->json(['success' => true]);
    }

    public function getTodos()
    {
        $todos = Todo::where('user_id', Auth::id())
            ->orderBy('due_date', 'asc')
            ->orderBy('priority', 'desc')
            ->get();

        return response()->json($todos);
    }

    private function getRecentActivity($userId)
    {
        $activities = [];

        // Recent resumes
        $recentResumes = Resume::where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->limit(2)
            ->get();

        foreach ($recentResumes as $resume) {
            $activities[] = [
                'type'       => 'primary',
                'icon'       => 'file-earmark-plus',
                'text'       => 'Created resume "' . $resume->title . '"',
                'time'       => $resume->created_at->diffForHumans(),
                'created_at' => $resume->created_at,
            ];
        }

        // Recent applications
        $recentApplications = JobApplication::where('user_id', $userId)
            ->with('job')
            ->orderBy('created_at', 'desc')
            ->limit(2)
            ->get();

        foreach ($recentApplications as $application) {
            $activities[] = [
                'type'       => 'success',
                'icon'       => 'send',
                'text'       => 'Applied to ' . ($application->job->title ?? 'job position'),
                'time'       => $application->created_at->diffForHumans(),
                'created_at' => $application->created_at,
            ];
        }

        // Recent profile updates
        if ($profile = Profile::where('user_id', $userId)->first()) {
            if ($profile->updated_at->diffInDays() <= 7) {
                $activities[] = [
                    'type'       => 'info',
                    'icon'       => 'person-gear',
                    'text'       => 'Updated profile information',
                    'time'       => $profile->updated_at->diffForHumans(),
                    'created_at' => $profile->updated_at,
                ];
            }
        }

        // Sort by creation date and limit
        usort($activities, function ($a, $b) {
            return $b['created_at'] <=> $a['created_at'];
        });

        return array_slice($activities, 0, 4);
    }
}
