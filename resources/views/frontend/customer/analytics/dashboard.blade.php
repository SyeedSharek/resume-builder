@extends('frontend.layout.app')
@section('title', 'Analytics Dashboard')
@section('content')
<div class="container py-4">
    <h1 class="mb-4">Analytics Dashboard</h1>
    <div class="row">
        <div class="col-md-4">
            <h5>Resume Stats</h5>
            <ul>
                <li>Total Resumes: {{ $resumeStats['total_resumes'] ?? 0 }}</li>
                <li>Total Views: {{ $resumeStats['total_views'] ?? 0 }}</li>
                <li>Total Downloads: {{ $resumeStats['total_downloads'] ?? 0 }}</li>
                <li>Avg ATS Score: {{ $resumeStats['avg_ats_score'] ?? 0 }}</li>
            </ul>
        </div>
        <div class="col-md-4">
            <h5>Job Stats</h5>
            <ul>
                <li>Total Applications: {{ $jobStats['total_applications'] ?? 0 }}</li>
                <li>Pending: {{ $jobStats['applications_pending'] ?? 0 }}</li>
                <li>Interviews: {{ $jobStats['interviews_scheduled'] ?? 0 }}</li>
                <li>Success Rate: {{ $jobStats['success_rate'] ?? 0 }}%</li>
            </ul>
        </div>
        <div class="col-md-4">
            <h5>Learning Stats</h5>
            <ul>
                <li>Courses Enrolled: {{ $learningStats['courses_enrolled'] ?? 0 }}</li>
                <li>Courses Completed: {{ $learningStats['courses_completed'] ?? 0 }}</li>
                <li>Avg Progress: {{ $learningStats['avg_progress'] ?? 0 }}%</li>
                <li>Certificates: {{ $learningStats['certificates_earned'] ?? 0 }}</li>
            </ul>
        </div>
    </div>
    <hr>
    <h4>Charts (Sample Data)</h4>
    <p>Integrate chart.js or similar for visualizations.</p>
</div>
@endsection
