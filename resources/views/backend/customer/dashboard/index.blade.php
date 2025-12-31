@extends('backend.customer.layouts.app')
@section('title', 'Customer Dashboard')

@push('styles')
    @once
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
        <style>
            .kpi-card {
                min-height: 110px;
            }

            .cv-strength {
                width: 120px;
                height: 120px;
            }

            .kanban-column {
                min-height: 200px;
            }

            .badge-score {
                font-size: .9rem;
            }
        </style>
    @endonce
@endpush

@section('content')
    <div class="container-fluid p-4">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <div>
                <h1 class="h4 mb-0">Career Command Center</h1>
                <div class="small text-muted">Personalized career management & upskilling</div>
            </div>
            <div>
                <a href="#" class="btn btn-outline-secondary btn-sm">Settings</a>
            </div>
        </div>

        <!-- Top KPIs -->
        <section class="row g-3 mb-4" aria-label="Personal metrics">
            <div class="col-12 col-md-4">
                <x-kpi-card id="kpi-interviews" title="Interviews Scheduled" value="2"
                    subtitle="Next: Oct 26 · 10:00 AM" btn-text="View Calendar" btn-href="#calendar" />
            </div>

            <div class="col-12 col-md-4">
                <x-kpi-card id="kpi-certificates" title="Certificates Earned" value="3"
                    subtitle="View your certificates" btn-text="View" btn-href="#certificates" />
            </div>

            <div class="col-12 col-md-4">
                <x-kpi-card id="kpi-earnings" title="Earnings" value="$1,250" subtitle="Last 30 days" btn-text="Payouts"
                    btn-href="#payouts" />
            </div>
        </section>

        <div class="row g-3">
            <main class="col-lg-8">
                <!-- Profile Completion & CV Strength -->
                <section class="card mb-3 shadow-sm" aria-labelledby="cv-strength-heading">
                    <div class="card-body d-flex flex-column flex-md-row gap-3 align-items-center">
                        <div class="text-center">
                            <div id="cv-strength-heading" class="h6 mb-1">CV Strength</div>
                            <div class="cv-strength d-inline-block" role="img" aria-label="CV strength 85 percent">
                                <svg viewBox="0 0 36 36" class="w-100 h-100" aria-hidden="true">
                                    <path d="M18 2.0845
                      a 15.9155 15.9155 0 0 1 0 31.831
                      a 15.9155 15.9155 0 0 1 0 -31.831" fill="none" stroke="#e9ecef" stroke-width="3.5" />
                                    <path id="cv-strength-arc" d="M18 2.0845
                      a 15.9155 15.9155 0 0 1 0 31.831" fill="none" stroke="#0d6efd" stroke-width="3.5"
                                        stroke-dasharray="85,100" stroke-linecap="round" />
                                </svg>
                            </div>
                            <div class="mt-2"><strong>85%</strong></div>
                            <div class="small text-muted">CV Strength Score</div>
                        </div>

                        <div class="flex-fill">
                            <h3 class="h6">Improve your profile</h3>
                            <ul class="list-unstyled mb-0">
                                <li>• Add 2 more skills</li>
                                <li>• Expand your summary to 50+ words</li>
                                <li>• Add a portfolio link to increase visibility</li>
                            </ul>
                            <div class="mt-3">
                                <a href="#" class="btn btn-sm btn-primary">Start Improvement Wizard</a>
                                <a href="#" class="btn btn-sm btn-outline-secondary">Preview CV</a>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- AI-Powered Recommendations -->
                <section class="card mb-3 shadow-sm" aria-labelledby="recommendations-heading">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h3 id="recommendations-heading" class="h6 mb-0">AI-Powered Recommendations</h3>
                            <small class="text-muted">Based on your profile</small>
                        </div>

                        <div class="mb-2">
                            <div class="row g-2">
                                <div class="col-12 col-md-6">
                                    <div class="card h-100">
                                        <div class="card-body">
                                            <div class="d-flex justify-content-between">
                                                <div>
                                                    <h5 class="mb-1">Senior Python Developer · Match 92%</h5>
                                                    <div class="small text-muted">Based on skills: Python, Django</div>
                                                </div>
                                                <div class="text-end">
                                                    <div class="badge bg-success badge-score">92%</div>
                                                </div>
                                            </div>
                                            <div class="mt-3 d-flex gap-2">
                                                <button class="btn btn-sm btn-primary">Apply Now</button>
                                                <button class="btn btn-sm btn-outline-secondary" aria-pressed="false">Not
                                                    Interested</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12 col-md-6">
                                    <div class="card h-100">
                                        <div class="card-body">
                                            <h5 class="mb-1">Cloud Security · Course Recommended</h5>
                                            <div class="small text-muted">Fills skill gap in Cloud Security · ~8 hours</div>
                                            <div class="mt-3 d-flex gap-2">
                                                <button class="btn btn-sm btn-primary">Enroll</button>
                                                <button class="btn btn-sm btn-outline-secondary">Save</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Job Application Tracker (Kanban placeholder) -->
                <section class="card mb-3 shadow-sm" aria-labelledby="applications-heading">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h3 id="applications-heading" class="h6 mb-0">Job Application Tracker</h3>
                            <small class="text-muted">Drag & drop to update status</small>
                        </div>

                        <div class="row gx-2">
                            <div class="col-6 col-md-3">
                                <div class="card kanban-column p-2" aria-labelledby="col-applied">
                                    <h6 id="col-applied" class="small">Applied</h6>
                                    @foreach ($applied as $item)
                                        <div class="mt-2">
                                            <div class="card mb-2">
                                                <div class="card-body p-2">
                                                    <strong>{{ $item->jobListing->jobCategory->name}}</strong>
                                                    <div class="small text-muted">{{$item->jobListing->title  }} · {{$item->created_at->format('M Y')}}</div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach

                                </div>
                            </div>

                            <div class="col-6 col-md-3">
                                <div class="card kanban-column p-2" aria-labelledby="col-interview">
                                    <h6 id="col-interview" class="small">Interview</h6>
                                     @foreach ($interview as $item)
                                        <div class="mt-2">
                                            <div class="card mb-2">
                                                <div class="card-body p-2">
                                                    <strong>{{ $item->jobListing->jobCategory->name}}</strong>
                                                    <div class="small text-muted">{{$item->jobListing->title  }} · {{$item->created_at->format('M Y')}}</div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            <div class="col-6 col-md-3">
                                <div class="card kanban-column p-2" aria-labelledby="col-offer">
                                    <h6 id="col-offer" class="small">Offer</h6>
                                    @foreach ($offer as $item)
                                        <div class="mt-2">
                                            <div class="card mb-2">
                                                <div class="card-body p-2">
                                                    <strong>{{ $item->jobListing->jobCategory->name}}</strong>
                                                    <div class="small text-muted">{{$item->jobListing->title  }} · {{$item->created_at->format('M Y')}}</div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            <div class="col-6 col-md-3">
                                <div class="card kanban-column p-2" aria-labelledby="col-rejected">
                                    <h6 id="col-rejected" class="small">Rejected</h6>
                                     @foreach ($rejected as $item)
                                        <div class="mt-2">
                                            <div class="card mb-2">
                                                <div class="card-body p-2">
                                                    <strong>{{ $item->jobListing->jobCategory->name}}</strong>
                                                    <div class="small text-muted">{{$item->jobListing->title  }} · {{$item->created_at->format('M Y')}}</div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </main>

            <aside class="col-lg-4">
                <!-- Learning Progress -->
                <section class="card mb-3 shadow-sm" aria-labelledby="learning-heading">
                    <div class="card-body">
                        <h3 id="learning-heading" class="h6">Learning Progress</h3>
                        <div class="mt-2">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <div class="fw-semibold">Advanced React</div>
                                    <div class="small text-muted">Next Module: Hooks Deep Dive</div>
                                </div>
                                <div class="text-end">
                                    <div class="h5 fw-bold">70%</div>
                                    <div class="small text-muted">~3 hours left</div>
                                </div>
                            </div>
                            <div class="progress mt-2" role="progressbar" aria-valuenow="70" aria-valuemin="0"
                                aria-valuemax="100">
                                <div class="progress-bar" style="width:70%"></div>
                            </div>
                            <div class="mt-3">
                                <a href="#" class="btn btn-sm btn-primary">Continue Course</a>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Saved Jobs & Salary Insights -->
                <section class="card mb-3 shadow-sm" aria-labelledby="saved-jobs-heading">
                    <div class="card-body">
                        <h3 id="saved-jobs-heading" class="h6">Saved Jobs & Alerts</h3>
                        <ul class="list-unstyled mb-0">
                            <li class="py-2">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <strong>Full-Stack Engineer</strong>
                                        <div class="small text-muted">Remote · Acme</div>
                                    </div>
                                    <div class="text-end">
                                        <div class="small text-muted">Your: $85,000</div>
                                        <div class="small text-success">Market: $92,000</div>
                                    </div>
                                </div>
                            </li>
                        </ul>
                    </div>
                </section>

                <!-- Gamification -->
                <section class="card shadow-sm" aria-labelledby="gamification-heading">
                    <div class="card-body">
                        <h3 id="gamification-heading" class="h6">Career Arcade</h3>
                        <div class="mb-2 small text-muted">Earn badges & redeem rewards</div>
                        <div class="d-flex gap-2 flex-wrap">
                            <div class="badge bg-primary">Fast Responder</div>
                            <div class="badge bg-success">Skill Ninja</div>
                            <div class="badge bg-warning text-dark">Interview Champion</div>
                        </div>
                        <div class="mt-3">
                            <a href="#" class="btn btn-sm btn-outline-primary">View Rewards</a>
                        </div>
                    </div>
                </section>
            </aside>
        </div>
    </div>
@endsection

@push('scripts')
    @once
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // Small interactive behaviors (mock)
                document.querySelectorAll('[aria-pressed]').forEach(btn => {
                    btn.addEventListener('click', () => {
                        btn.setAttribute('aria-pressed', btn.getAttribute('aria-pressed') === 'true' ?
                            'false' : 'true');
                    });
                });
            });
        </script>
    @endonce
@endpush
