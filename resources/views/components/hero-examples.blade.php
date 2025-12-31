{{-- 
===========================================
HERO COMPONENT USAGE EXAMPLES
===========================================
--}}

{{-- Basic Hero --}}
<x-hero-section 
    title="Dashboard"
    subtitle="Welcome back! Here's what's happening with your account."
    icon="bi-speedometer2"
/>

{{-- Hero with Actions Only --}}
<x-hero-section 
    title="My Jobs"
    subtitle="Find and apply to your dream job opportunities"
    icon="bi-briefcase"
    :actions="[
        [
            'type' => 'button',
            'text' => 'Upload Resume',
            'icon' => 'bi-upload',
            'class' => 'btn-light btn-lg',
            'modal' => '#uploadModal'
        ],
        [
            'type' => 'link',
            'text' => 'Browse Jobs',
            'icon' => 'bi-search',
            'class' => 'btn-outline-light btn-lg',
            'url' => route('customer.jobs.index')
        ]
    ]"
/>

{{-- Hero with Search Only --}}
<x-hero-section 
    title="Course Library"
    subtitle="Expand your skills with our comprehensive course collection"
    icon="bi-book"
    :search-form="[
        'action' => route('customer.courses.index'),
        'search' => [
            'placeholder' => 'Search courses...'
        ],
        'filters' => [
            [
                'name' => 'category',
                'placeholder' => 'All Categories',
                'options' => [
                    'programming' => 'Programming',
                    'design' => 'Design',
                    'business' => 'Business'
                ]
            ],
            [
                'name' => 'level',
                'placeholder' => 'All Levels',
                'options' => [
                    'beginner' => 'Beginner',
                    'intermediate' => 'Intermediate',
                    'advanced' => 'Advanced'
                ]
            ]
        ]
    ]"
/>

{{-- Full Hero with Everything --}}
<x-hero-section 
    title="Analytics Dashboard"
    subtitle="Track your progress and performance across all activities"
    icon="bi-graph-up"
    gradient="bg-gradient-success"
    min-height="min-vh-60"
    :actions="[
        [
            'type' => 'button',
            'text' => 'Generate Report',
            'icon' => 'bi-file-earmark-pdf',
            'class' => 'btn-light btn-lg',
            'onclick' => 'generateReport()'
        ],
        [
            'type' => 'link',
            'text' => 'Export Data',
            'icon' => 'bi-download',
            'class' => 'btn-outline-light btn-lg',
            'url' => route('customer.analytics.export')
        ]
    ]"
    :search-form="[
        'action' => route('customer.analytics.index'),
        'search' => [
            'placeholder' => 'Search analytics...'
        ],
        'filters' => [
            [
                'name' => 'period',
                'placeholder' => 'Time Period',
                'options' => [
                    '7days' => 'Last 7 Days',
                    '30days' => 'Last 30 Days',
                    '90days' => 'Last 90 Days'
                ]
            ]
        ]
    ]"
/>

{{-- Different Gradient Options --}}
<x-hero-section 
    title="Settings"
    subtitle="Manage your account preferences and security settings"
    icon="bi-gear"
    gradient="bg-gradient-warning"
/>

<x-hero-section 
    title="Messages"
    subtitle="Stay connected with your network and opportunities"
    icon="bi-chat-dots"
    gradient="bg-gradient-danger"
/>