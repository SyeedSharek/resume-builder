<header class="bg-gradient-to-r from-slate-50 to-blue-50 shadow-lg border-bottom border-primary border-opacity-10">
    <nav class="navbar navbar-expand-lg px-4 py-3">
        <div class="container-fluid">
            <!-- Mobile Menu Toggle -->
            <button class="btn btn-outline-primary d-lg-none me-3 rounded-3" type="button" data-bs-toggle="collapse"
                data-bs-target="#sidebarMenu">
                <i class="bi bi-list"></i>
            </button>

            <!-- Premium Brand -->
            <div class="navbar-brand mb-0 d-flex align-items-center d-none d-lg-flex">
                <div class="bg-gradient-primary text-white rounded-3 p-2 me-3">
                    <i class="bi bi-briefcase-fill"></i>
                </div>
                <div>
                    <h5 class="mb-0 fw-bold text-dark">TalentHub Pro</h5>
                    <small class="text-muted">Recruiter Dashboard</small>
                </div>
            </div>

            <!-- Advanced Search -->
            <div class="d-flex flex-grow-1 mx-4">
                <div class="input-group shadow-sm" style="max-width: 450px; min-width: 260px;">
                    <button class="btn btn-outline-secondary dropdown-toggle border-end-0" type="button"
                        data-bs-toggle="dropdown" style="border-top-right-radius: 0; border-bottom-right-radius: 0;">
                        <i class="bi bi-funnel me-1"></i>
                    </button>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="#"><i class="bi bi-people me-2"></i>Candidates</a></li>
                        <li><a class="dropdown-item" href="#"><i class="bi bi-briefcase me-2"></i>Jobs</a></li>
                        <li><a class="dropdown-item" href="#"><i class="bi bi-file-text me-2"></i>Applications</a>
                        </li>
                        <li><a class="dropdown-item" href="#"><i
                                    class="bi bi-calendar-event me-2"></i>Interviews</a>
                        </li>
                    </ul>
                    <input type="text" class="form-control border-start-0 border-end-0"
                        placeholder="Search candidates, jobs, applications..." id="globalSearch">
                    <button class="btn btn-primary" type="button">
                        <i class="bi bi-search"></i>
                    </button>
                </div>
            </div>

            <!-- Premium Action Bar -->
            <ul class="navbar-nav align-items-center" style="margin: 2px auto; display: flex">
                <!-- Quick Actions Dropdown -->
                <li class="nav-item dropdown me-2">
                    <button class="btn btn-primary dropdown-toggle rounded-3 shadow-sm" type="button"
                        data-bs-toggle="dropdown">
                        <i class="bi bi-plus-circle me-1"></i>
                        <span class="d-none d-md-inline">Quick Actions</span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0" style="min-width: 220px;">
                        <li class="dropdown-header text-primary fw-bold">Create New</li>
                        <li><a class="dropdown-item py-2" href="{{ route('vendor.jobs.create') }}"><i
                                    class="bi bi-briefcase text-primary me-2"></i>Post New Job</a></li>
                        <li><a class="dropdown-item py-2" href="{{ route('vendor.interviews.create') }}"><i
                                    class="bi bi-calendar-plus text-success me-2"></i>Schedule Interview</a></li>
                        <li><a class="dropdown-item py-2" href="{{ route('vendor.offers.create') }}"><i
                                    class="bi bi-envelope-heart text-warning me-2"></i>Send Job Offer</a></li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li class="dropdown-header text-primary fw-bold">Import</li>
                        <li><a class="dropdown-item py-2" href="#" onclick="showImportModal('candidates')"><i
                                    class="bi bi-upload text-info me-2"></i>Import Candidates</a></li>
                        <li><a class="dropdown-item py-2" href="#" onclick="showImportModal('jobs')"><i
                                    class="bi bi-file-earmark-csv text-secondary me-2"></i>Bulk Upload Jobs</a></li>
                    </ul>
                </li>

                <!-- AI Assistant -->
                <li class="nav-item me-2">
                    <button class="btn btn-outline-success rounded-3 position-relative" data-bs-toggle="modal"
                        data-bs-target="#aiAssistantModal">
                        <i class="bi bi-robot"></i>
                        <span class="d-none d-lg-inline ms-1">AI Assistant</span>
                        <span
                            class="position-absolute top-0 start-100 translate-middle p-1 bg-success border border-light rounded-circle">
                            <span class="visually-hidden">AI Online</span>
                        </span>
                    </button>
                </li>

                <!-- Calendar/Schedule -->
                <li class="nav-item me-2">
                    <a class="btn btn-outline-info rounded-3" href="{{ route('vendor.interviews.index') }}"
                        data-bs-toggle="tooltip" title="Today's Schedule">
                        <i class="bi bi-calendar-week"></i>
                        <span class="d-none d-lg-inline ms-1">Schedule</span>
                        <span class="badge bg-info rounded-pill ms-1">5</span>
                    </a>
                </li>

                <!-- Advanced Notifications -->
                <li class="nav-item dropdown me-2">
                    <a class="nav-link position-relative p-2 rounded-3 hover-bg-light" href="#"
                        id="notificationDropdown" role="button" data-bs-toggle="dropdown">
                        <i class="bi bi-bell-fill fs-5 text-primary"></i>
                        <span
                            class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger animate-pulse">7</span>
                    </a>
                    <div class="dropdown-menu dropdown-menu-end shadow-lg border-0 rounded-4" style="width: 380px;">
                        <div class="dropdown-header bg-primary text-white rounded-top-4 mx-n3 px-4 py-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <h6 class="mb-0 text-white">Notifications</h6>
                                <div>
                                    <span class="badge bg-white text-primary me-2">7 new</span>
                                    <button class="btn btn-sm btn-outline-light rounded-pill"
                                        onclick="markAllNotificationsRead()">Mark all read</button>
                                </div>
                            </div>
                        </div>
                        <div class="px-3 py-2">
                            <div class="d-flex align-items-center py-2 border-bottom">
                                <div class="bg-success rounded-circle p-2 me-3">
                                    <i class="bi bi-person-plus text-white"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <div class="fw-semibold small">New Application</div>
                                    <div class="text-muted small">Sarah Johnson applied for UI/UX Designer</div>
                                    <small class="text-primary">2 min ago</small>
                                </div>
                                <div class="badge bg-success">New</div>
                            </div>
                            <div class="d-flex align-items-center py-2 border-bottom">
                                <div class="bg-warning rounded-circle p-2 me-3">
                                    <i class="bi bi-calendar-event text-white"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <div class="fw-semibold small">Interview Reminder</div>
                                    <div class="text-muted small">Interview with Mike Chen in 30 minutes</div>
                                    <small class="text-warning">30 min</small>
                                </div>
                            </div>
                            <div class="d-flex align-items-center py-2">
                                <div class="bg-info rounded-circle p-2 me-3">
                                    <i class="bi bi-star-fill text-white"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <div class="fw-semibold small">Job Performance</div>
                                    <div class="text-muted small">Senior Developer job got 15 new views</div>
                                    <small class="text-info">1 hour ago</small>
                                </div>
                            </div>
                        </div>
                        <div class="dropdown-footer border-top p-3">
                            <a class="btn btn-primary w-100 rounded-3"
                                href="{{ route('vendor.applications.index') }}">View All Notifications</a>
                        </div>
                    </div>
                </li>

                <!-- Messages Center -->
                <li class="nav-item dropdown me-3">
                    <a class="nav-link position-relative p-2 rounded-3 hover-bg-light" href="#"
                        data-bs-toggle="dropdown">
                        <i class="bi bi-chat-dots-fill fs-5 text-success"></i>
                        <span
                            class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-success">3</span>
                    </a>
                    <div class="dropdown-menu dropdown-menu-end shadow-lg border-0 rounded-4" style="width: 320px;">
                        <div class="dropdown-header bg-success text-white rounded-top-4 mx-n3 px-4 py-3">
                            <h6 class="mb-0 text-white">Messages</h6>
                        </div>
                        <div class="px-3 py-2">
                            <div class="d-flex align-items-center py-2 border-bottom">
                                <img src="{{ asset('img/proflie/p-01.png') }}" class="rounded-circle me-3"
                                    width="40" height="40">
                                <div class="flex-grow-1">
                                    <div class="fw-semibold small">Alex Thompson</div>
                                    <div class="text-muted small">Thanks for the interview opportunity...</div>
                                    <small class="text-success">5 min ago</small>
                                </div>
                                <span class="badge bg-success rounded-pill">2</span>
                            </div>
                        </div>
                        <div class="dropdown-footer border-top p-3">
                            <a class="btn btn-success w-100 rounded-3"
                                href="{{ route('vendor.candidates.index') }}">View All Messages</a>
                        </div>
                    </div>
                </li>

                <!-- Premium User Profile -->
                @if (auth()->check())
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle d-flex align-items-center bg-white rounded-4 shadow-sm px-3 py-2"
                            href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">

                            <div class="position-relative me-2">
                                @php
                                    $profilePhoto = auth()->user()->profile->profile_photo ?? null;
                                    $avatar = $profilePhoto ? asset($profilePhoto) : asset('assets/images/avatar/default-avatar.webp');
                                @endphp

                                <img src="{{ $avatar }}" alt="{{ auth()->user()->name }}"
                                    class="rounded-circle" width="40" height="40">

                                <span
                                    class="position-absolute bottom-0 end-0 bg-success border border-white rounded-circle"
                                    style="width: 12px; height: 12px;"></span>
                            </div>





                            <div class="d-none d-md-block text-start">
                                <div class="fw-bold small text-dark">{{ auth()->user()->name }}</div>
                                <div class="text-muted small">Senior Recruiter</div>
                            </div>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 rounded-4"
                            style="min-width: 280px;">
                            <li class="dropdown-header bg-gradient-primary text-white rounded-top-4 mx-n3 px-4 py-3">
                                <div class="text-center">
                                    <div class="position-relative me-2">
                                        @php
                                            $profilePhoto = auth()->user()->profile->profile_photo ?? null;
                                            $avatar = $profilePhoto ? asset($profilePhoto) : asset('assets/images/avatar/default-avatar.webp');
                                        @endphp

                                        <img src="{{ $avatar }}" alt="{{ auth()->user()->name }}"
                                            class="rounded-circle" width="40" height="40">

                                        <span
                                            class="position-absolute bottom-0 end-0 bg-success border border-white rounded-circle"
                                            style="width: 12px; height: 12px;"></span>
                                    </div>
                                    <div class="fw-bold text-white">{{ auth()->user()->name }}</div>
                                    <small class="text-white-50">{{ auth()->user()->email }}</small>
                                    <div class="mt-2">
                                        <span class="badge bg-white text-primary">Pro Plan</span>
                                    </div>
                                </div>
                            </li>
                            <li class="px-3 py-2">
                                <div class="row text-center">
                                    <div class="col-4">
                                        <div class="fw-bold text-primary">24</div>
                                        <small class="text-muted">Active Jobs</small>
                                    </div>
                                    <div class="col-4">
                                        <div class="fw-bold text-success">156</div>
                                        <small class="text-muted">Applications</small>
                                    </div>
                                    <div class="col-4">
                                        <div class="fw-bold text-warning">12</div>
                                        <small class="text-muted">Hired</small>
                                    </div>
                                </div>
                            </li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li><a class="dropdown-item py-2" href="{{ route('vendor.company.index') }}"><i
                                        class="bi bi-person-circle text-primary me-2"></i>My Profile</a></li>
                            <li><a class="dropdown-item py-2" href="{{ route('vendor.company.index') }}"><i
                                        class="bi bi-building text-info me-2"></i>Company Settings</a></li>
                            <li><a class="dropdown-item py-2" href="{{ route('vendor.analytics.index') }}"><i
                                        class="bi bi-graph-up text-success me-2"></i>Analytics Dashboard</a></li>
                            <li><a class="dropdown-item py-2" href="{{ route('vendor.employees.index') }}"><i
                                        class="bi bi-people text-warning me-2"></i>Team Management</a></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li><a class="dropdown-item py-2" href="{{ route('vendor.preferences') }}"><i
                                        class="bi bi-gear text-secondary me-2"></i>Preferences</a></li>
                            <li><a class="dropdown-item py-2" href="{{ route('vendor.security') }}"><i
                                        class="bi bi-shield-check text-success me-2"></i>Security</a></li>
                            <li><a class="dropdown-item py-2" href="{{ route('vendor.help') }}"><i
                                        class="bi bi-question-circle text-info me-2"></i>Help & Support</a></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}" class="m-0">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger py-2">
                                        <i class="bi bi-box-arrow-right me-2"></i>Sign Out
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </li>
                @endif
            </ul>
        </div>
    </nav>
</header>

<!-- AI Assistant Modal -->
<div class="modal fade" id="aiAssistantModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-gradient-primary text-white">
                <h5 class="modal-title"><i class="bi bi-robot me-2"></i>AI Assistant</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="aiChat" class="mb-3"
                    style="height: 300px; overflow-y: auto; border: 1px solid #dee2e6; border-radius: 0.375rem; padding: 1rem;">
                    <div class="text-center text-muted">
                        <i class="bi bi-robot fs-1 mb-2"></i>
                        <p>Hello! I'm your AI recruiting assistant. How can I help you today?</p>
                    </div>
                </div>
                <div class="input-group">
                    <input type="text" class="form-control" id="aiQuery"
                        placeholder="Ask me about candidates, interviews, or job performance...">
                    <button class="btn btn-primary" type="button" onclick="sendAIQuery()">Send</button>
                </div>
                <div class="mt-3">
                    <small class="text-muted">Quick suggestions:</small>
                    <div class="mt-1">
                        <button class="btn btn-sm btn-outline-primary me-1 mb-1"
                            onclick="sendQuickQuery('candidates')">Show top candidates</button>
                        <button class="btn btn-sm btn-outline-primary me-1 mb-1"
                            onclick="sendQuickQuery('interview')">Schedule interviews</button>
                        <button class="btn btn-sm btn-outline-primary me-1 mb-1"
                            onclick="sendQuickQuery('performance')">Job performance</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .hover-bg-light:hover {
        background-color: rgba(0, 0, 0, 0.05) !important;
    }

    .animate-pulse {
        animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
    }

    @keyframes pulse {

        0%,
        100% {
            opacity: 1;
        }

        50% {
            opacity: .5;
        }
    }

    .bg-gradient-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }

    .bg-gradient-to-r {
        background: linear-gradient(to right, #f8fafc, #eff6ff);
    }
</style>






<script>
    //Global Search Functionality
    $('#globalSearch').on('keyup', debounce(function() {
        const query = $(this).val();
        if (query.length > 2) {
            performGlobalSearch(query);
        }
    }, 300));






    function performGlobalSearch(query) {
        $.post('{{ route('vendor.search.global') }}', {
            query: query,
            _token: '{{ csrf_token() }}'
        }, function(data) {
            // Handle search results
            console.log('Search results:', data);
        });
    }

    // Notifications
    function loadNotifications() {
        $.get('{{ route('vendor.notifications.index') }}', function(data) {
            // Update notification dropdown
            console.log('Notifications:', data);
        });
    }

    function markAllNotificationsRead() {
        $.post('{{ route('vendor.notifications.mark-all-read') }}', {
            _token: '{{ csrf_token() }}'
        }, function(response) {
            if (response.success) {
                toastr.success(response.message);
                loadNotifications();
            }
        });
    }

    // Messages
    function loadMessages() {
        $.get('{{ route('vendor.messages.index') }}', function(data) {
            // Update messages dropdown
            console.log('Messages:', data);
        });
    }

    // AI Assistant
    function sendAIQuery() {
        const query = $('#aiQuery').val();
        if (!query.trim()) return;

        addChatMessage('user', query);
        $('#aiQuery').val('');

        $.post('{{ route('vendor.ai.query') }}', {
            query: query,
            _token: '{{ csrf_token() }}'
        }, function(response) {
            addChatMessage('ai', response.response);
        });
    }

    function sendQuickQuery(type) {
        sendAIQuery();
        $('#aiQuery').val(type);
        sendAIQuery();
    }

    function addChatMessage(sender, message) {
        const chatDiv = $('#aiChat');
        const messageClass = sender === 'user' ? 'text-end' : 'text-start';
        const bgClass = sender === 'user' ? 'bg-primary text-white' : 'bg-light';
        const icon = sender === 'user' ? 'bi-person-fill' : 'bi-robot';

        const messageHtml = `
        <div class="${messageClass} mb-2">
            <div class="d-inline-block ${bgClass} rounded-3 px-3 py-2 max-width-75">
                <i class="${icon} me-1"></i>
                ${message}
            </div>
        </div>
    `;

        chatDiv.append(messageHtml);
        chatDiv.scrollTop(chatDiv[0].scrollHeight);
    }

    // Import functionality
    function showImportModal(type) {
        const modalHtml = `
        <div class="modal fade" id="importModal" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Import ${type.charAt(0).toUpperCase() + type.slice(1)}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <form id="importForm" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label class="form-label">Select File</label>
                                <input type="file" class="form-control" name="file" accept=".csv,.xlsx" required>
                            </div>
                            <div class="mb-3">
                                <a href="{{ url('vendor/export/template') }}/${type}" class="btn btn-outline-primary btn-sm">
                                    <i class="bi bi-download me-1"></i>Download Template
                                </a>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="button" class="btn btn-primary" onclick="submitImport('${type}')">Import</button>
                    </div>
                </div>
            </div>
        </div>
    `;

        $('body').append(modalHtml);
        $('#importModal').modal('show');
        $('#importModal').on('hidden.bs.modal', function() {
            $(this).remove();
        });
    }

    function submitImport(type) {
        const formData = new FormData($('#importForm')[0]);

        $.ajax({
            url: `{{ url('vendor/import') }}/${type}`,
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            success: function(response) {
                $('#importModal').modal('hide');
                toastr.success(response.message);
            },
            error: function(xhr) {
                toastr.error('Import failed. Please try again.');
            }
        });
    }

    // Utility function
    function debounce(func, wait) {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    }

    // Initialize tooltips
    $(document).ready(function() {
        $('[data-bs-toggle="tooltip"]').tooltip();

        // Load initial data
        loadNotifications();
        loadMessages();

        // AI Query on Enter
        $('#aiQuery').on('keypress', function(e) {
            if (e.which === 13) {
                sendAIQuery();
            }
        });
    });
</script>
