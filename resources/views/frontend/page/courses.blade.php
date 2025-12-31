@extends('frontend.layout.app')

@push('styles')
    <style>
        .hero-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 80px 0;
            color: white;
        }

        .course-card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
            overflow: hidden;
        }

        .course-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.15);
        }

        .course-thumbnail {
            height: 200px;
            object-fit: cover;
            width: 100%;
        }

        .price-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            background: #28a745;
            color: white;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .level-badge {
            background: #007bff;
            color: white;
            padding: 3px 8px;
            border-radius: 12px;
            font-size: 0.75rem;
            text-transform: uppercase;
        }

        .rating-stars {
            color: #ffc107;
        }

        .filter-section {
            background: #f8f9fa;
            padding: 30px 0;
            border-bottom: 1px solid #e9ecef;
        }

        .search-box {
            border-radius: 25px;
            border: 2px solid #e9ecef;
            padding: 12px 20px;
        }

        .search-box:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }

        .filter-btn {
            border-radius: 20px;
            padding: 8px 16px;
            border: 1px solid #dee2e6;
            background: white;
            color: #6c757d;
            transition: all 0.3s ease;
        }

        .filter-btn:hover,
        .filter-btn.active {
            background: #667eea;
            color: white;
            border-color: #667eea;
        }

        .stats-section {
            background: white;
            padding: 20px 0;
            border-bottom: 1px solid #e9ecef;
        }

        .position-relative img {
            width: 100%;
            /* container-এর width পূর্ণ করে */
            height: 200px;
            /* fixed height, চাইলে adjust করো */
            object-fit: cover;
            /* cover = crop করে container পূর্ণ করবে */
            border-radius: 8px;
            /* optional, round corners */
        }
    </style>
@endpush

@section('content')
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <h1 class="display-4 fw-bold mb-3">Advance Your Career with Expert-Led Courses </h1>
                    <p class="lead mb-4">Discover thousands of courses from industry experts. Learn new skills, earn
                        certificates, and boost your career prospects.</p>
                    <div class="d-flex gap-3">
                        <span class="badge bg-light text-dark px-3 py-2"><i
                                class="fas fa-users me-2"></i>{{ number_format($courses->sum('enrollments')) }}+
                            Students</span>
                        <span class="badge bg-light text-dark px-3 py-2"><i class="fas fa-book me-2"></i>{{ $totalCourses }}
                            Courses</span>
                        <span class="badge bg-light text-dark px-3 py-2"><i class="fas fa-star me-2"></i>4.8 Average
                            Rating</span>
                    </div>
                </div>



            </div>
        </div>
    </section>

    <!-- Filter Section -->
    <section class="filter-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <form id="searchForm" class="search-container position-relative">
                        <input type="text" class="form-control search-box" placeholder="Search courses..."
                            id="courseSearch" name="search" value="{{ request('search') }}">
                        <i class="fas fa-search position-absolute"
                            style="right: 20px; top: 50%; transform: translateY(-50%); color: #6c757d;"></i>
                    </form>
                </div>
                <div class="col-lg-6">
                    <div class="d-flex gap-2 flex-wrap justify-content-lg-end mt-3 mt-lg-0">
                        <button class="btn filter-btn active" data-filter="all">All Courses</button>
                        <button class="btn filter-btn" data-filter="beginner">Beginner</button>
                        <button class="btn filter-btn" data-filter="intermediate">Intermediate</button>
                        <button class="btn filter-btn" data-filter="advanced">Advanced</button>
                        <div class="dropdown">
                            <button class="btn filter-btn dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                Categories
                            </button>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="#" data-category="">All Categories</a></li>
                                @foreach ($categories as $category)
                                    <li><a class="dropdown-item" href="#"
                                            data-category="{{ $category->id }}">{{ $category->name }}</a></li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats-section">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h5 class="mb-0">Showing <span id="courseCount">{{ $courses->count() }}</span> of {{ $totalCourses }}
                        courses</h5>
                </div>
                <div class="col-md-6 text-md-end">
                    <div class="d-flex gap-2 justify-content-md-end align-items-center">
                        <span class="text-muted">Sort by:</span>
                        <select class="form-select form-select-sm" style="width: auto;" id="sortBy">
                            <option value="newest">Newest First</option>
                            <option value="popular">Most Popular</option>
                            <option value="rating">Highest Rated</option>
                            <option value="price-low">Price: Low to High</option>
                            <option value="price-high">Price: High to Low</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Courses Grid -->
    <section class="py-5">
        <div class="container">
            <div class="row" id="coursesGrid">
                @forelse($courses as $course)
                    <div class="col-lg-4 col-md-6 mb-4 course-item" data-level="{{ strtolower($course->level) }}"
                        data-category="{{ $course->course_category_id }}"
                        data-price="{{ $course->discount_price ?? $course->price }}" data-rating="{{ $course->rating }}"
                        data-enrollments="{{ $course->enrollments }}">
                        <div class="card course-card h-100">
                            <div class="position-relative">
                                <img src="{{ asset($course->thumbnail) }}" alt="{{ $course->title }}"
                                    class="img-fluid rounded">

                                @if ($course->discount_price)
                                    <div class="price-badge">${{ number_format($course->discount_price, 2) }}</div>
                                @else
                                    <div class="price-badge">${{ number_format($course->price, 2) }}</div>
                                @endif
                            </div>
                            <div class="card-body d-flex flex-column">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <span class="level-badge">{{ $course->level }}</span>
                                    <div class="rating-stars">
                                        @for ($i = 1; $i <= 5; $i++)
                                            @if ($i <= floor($course->rating))
                                                <i class="fas fa-star"></i>
                                            @elseif($i - 0.5 <= $course->rating)
                                                <i class="fas fa-star-half-alt"></i>
                                            @else
                                                <i class="far fa-star"></i>
                                            @endif
                                        @endfor
                                        <span class="ms-1 text-muted">({{ $course->rating }})</span>
                                    </div>
                                </div>
                                <h5 class="card-title mb-2">{{ $course->title }}</h5>
                                <p class="card-text text-muted mb-3">{{ Str::limit($course->short_description, 100) }}</p>
                                <div class="mt-auto">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <div class="instructor-info">
                                            <small class="text-muted">By
                                                {{ $course->instructor->name ?? 'Unknown' }}</small>
                                        </div>
                                        <div class="course-stats">
                                            <small class="text-muted">
                                                <i class="fas fa-users me-1"></i>{{ number_format($course->enrollments) }}
                                            </small>
                                        </div>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center">
                                        @if ($course->discount_price)
                                            <div class="price-info">
                                                <span
                                                    class="h6 text-success mb-0">${{ number_format($course->discount_price, 2) }}</span>
                                                <small
                                                    class="text-muted text-decoration-line-through ms-2">${{ number_format($course->price, 2) }}</small>
                                            </div>
                                        @else
                                            <span
                                                class="h6 text-primary mb-0">${{ number_format($course->price, 2) }}</span>
                                        @endif
                                        <div class="course-actions">
                                            <a href="{{ route('courses.show', $course) }}"
                                                class="btn btn-outline-primary btn-sm me-2" title="View Details">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            @auth
                                                @if (auth()->user()->role === 'customer')
                                                    @php
                                                        $isEnrolled = auth()
                                                            ->user()
                                                            ->courseEnrollments()
                                                            ->where('course_id', $course->id)
                                                            ->exists();
                                                    @endphp
                                                    @if ($isEnrolled)
                                                        <a href="{{ route('customer.enrollments.index') }}"
                                                            class="btn btn-success btn-sm">
                                                            <i class="fas fa-check me-1"></i>Enrolled
                                                        </a>
                                                    @else
                                                        <form action="{{ route('courses.enroll', $course) }}" method="POST"
                                                            class="d-inline">
                                                            @csrf
                                                            <button type="submit" class="btn btn-primary btn-sm">Enroll
                                                                Now</button>
                                                        </form>
                                                    @endif
                                                @else
                                                    <span class="btn btn-secondary btn-sm disabled">Customer Only</span>
                                                @endif
                                            @else
                                                <a href="{{ route('login') }}" class="btn btn-primary btn-sm">Login to
                                                    Enroll</a>
                                            @endauth
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="text-center py-5">
                            <img src="https://placehold.co/300x200/f8f9fa/6c757d?text=No+Courses" alt="No Courses"
                                class="img-fluid mb-3">
                            <h4 class="text-muted">No Courses Available</h4>
                            <p class="text-muted">Check back later for new courses or adjust your search criteria.</p>
                        </div>
                    </div>
                @endforelse
            </div>

            @if ($courses->count() >= 12)
                <!-- Load More Button -->
                <div class="text-center mt-5">
                    <button class="btn btn-outline-primary btn-lg" id="loadMore" data-page="3">Load More
                        Courses</button>
                </div>
            @endif
        </div>
    </section>

    <!-- Newsletter Section -->
    <section class="bg-light py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 text-center">
                    <h3 class="mb-3">Stay Updated with New Courses</h3>
                    <p class="text-muted mb-4">Subscribe to our newsletter and be the first to know about new courses,
                        special offers, and career tips.</p>
                    <div class="row justify-content-center">
                        <div class="col-md-6">
                            <div class="input-group">
                                <input type="email" class="form-control" placeholder="Enter your email">
                                <button class="btn btn-primary" type="button">Subscribe</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
<!-- jQuery first -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<!-- DataTables -->
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
    <script>
        $(document).ready(function() {
            let currentFilters = {
                search: '{{ request('search') }}',
                level: '{{ request('level') }}',
                category: '{{ request('category') }}',
                sort: '{{ request('sort', 'newest') }}'
            };

            function updateCourses() {
                $.ajax({
                    url: '{{ route('courses.index') }}',
                    method: 'GET',
                    data: currentFilters,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    success: function(response) {
                        $('#coursesGrid').html('');
                        renderCourses(response.courses);
                        $('#courseCount').text(response.courses.length);

                        if (response.has_more) {
                            $('#loadMore').show().data('page', 3);
                        } else {
                            $('#loadMore').hide();
                        }
                    }
                });
            }

            function renderCourses(courses) {
                courses.forEach(function(course) {
                    const enrollButton = getEnrollButton(course);
                    const thumbnail = course.thumbnail ||
                        `https://placehold.co/350x200/667eea/ffffff?text=${encodeURIComponent(course.title.substring(0, 20))}`;

                    const courseHtml = `
                <div class="col-lg-4 col-md-6 mb-4 course-item"
                     data-level="${course.level.toLowerCase()}"
                     data-category="${course.category_id}"
                     data-price="${course.discount_price || course.price}"
                     data-rating="${course.rating}"
                     data-enrollments="${course.enrollments}">
                    <div class="card course-card h-100">
                        <div class="position-relative">
                            <img src="${thumbnail}"
                                 alt="${course.title}" class="course-thumbnail"
                                 onerror="this.src='https://placehold.co/350x200/667eea/ffffff?text=Course+Image'">
                            <div class="price-badge">$${parseFloat(course.discount_price || course.price).toFixed(2)}</div>
                        </div>
                        <div class="card-body d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <span class="level-badge">${course.level}</span>
                                <div class="rating-stars">
                                    ${generateStars(course.rating)}
                                    <span class="ms-1 text-muted">(${course.rating})</span>
                                </div>
                            </div>
                            <h5 class="card-title mb-2">${course.title}</h5>
                            <p class="card-text text-muted mb-3">${course.short_description.substring(0, 100)}...</p>
                            <div class="mt-auto">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <div class="instructor-info">
                                        <small class="text-muted">By ${course.instructor_name}</small>
                                    </div>
                                    <div class="course-stats">
                                        <small class="text-muted">
                                            <i class="fas fa-users me-1"></i>${course.enrollments.toLocaleString()}
                                        </small>
                                    </div>
                                </div>
                                <div class="d-flex justify-content-between align-items-center">
                                    ${course.discount_price ?
                                        `<div class="price-info">
                                                    <span class="h6 text-success mb-0">$${parseFloat(course.discount_price).toFixed(2)}</span>
                                                    <small class="text-muted text-decoration-line-through ms-2">$${parseFloat(course.price).toFixed(2)}</small>
                                                </div>` :
                                        `<span class="h6 text-primary mb-0">$${parseFloat(course.price).toFixed(2)}</span>`
                                    }
                                    <div class="course-actions">
                                        <a href="/courses/${course.id}" class="btn btn-outline-primary btn-sm me-2" title="View Details">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        ${enrollButton}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            `;
                    $('#coursesGrid').append(courseHtml);
                });
            }

            function getEnrollButton(course) {
                @auth
                @if (auth()->user()->role === 'customer')
                    if (course.is_enrolled) {
                        return '<a href="{{ route('customer.enrollments.index') }}" class="btn btn-success btn-sm"><i class="fas fa-check me-1"></i>Enrolled</a>';
                    } else {
                        return `<form action="/courses/${course.id}/enroll" method="POST" class="d-inline">@csrf<button type="submit" class="btn btn-primary btn-sm">Enroll Now</button></form>`;
                    }
                @else
                    return '<span class="btn btn-secondary btn-sm disabled">Customer Only</span>';
                @endif
            @else
                return '<a href="{{ route('login') }}" class="btn btn-primary btn-sm">Login to Enroll</a>';
            @endauth
        }

        function generateStars(rating) {
            let stars = '';
            for (let i = 1; i <= 5; i++) {
                if (i <= Math.floor(rating)) {
                    stars += '<i class="fas fa-star"></i>';
                } else if (i - 0.5 <= rating) {
                    stars += '<i class="fas fa-star-half-alt"></i>';
                } else {
                    stars += '<i class="far fa-star"></i>';
                }
            }
            return stars;
        }

        // Search functionality
        $('#courseSearch').on('keyup debounce', function() {
            currentFilters.search = $(this).val();
            updateCourses();
        });

        // Filter functionality
        $('.filter-btn').on('click', function() {
            $('.filter-btn').removeClass('active');
            $(this).addClass('active');
            currentFilters.level = $(this).data('filter');
            updateCourses();
        });

        // Category filter
        $('.dropdown-item').on('click', function(e) {
            e.preventDefault();
            currentFilters.category = $(this).data('category');
            updateCourses();
        });

        // Sort functionality
        $('#sortBy').on('change', function() {
            currentFilters.sort = $(this).val();
            updateCourses();
        });

        // Load more functionality
        $('#loadMore').on('click', function() {
            const $btn = $(this);
            const page = $btn.data('page');

            $btn.html('<i class="fas fa-spinner fa-spin me-2"></i>Loading...');

            $.ajax({
                url: '{{ route('courses.index') }}',
                method: 'GET',
                data: {
                    ...currentFilters,
                    page: page
                },
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                },
                success: function(response) {
                    renderCourses(response.courses);
                    $('#courseCount').text($('.course-item').length);

                    if (response.has_more) {
                        $btn.html('Load More Courses').data('page', page + 1);
                    } else {
                        $btn.hide();
                    }
                },
                error: function() {
                    $btn.html('Load More Courses');
                }
            });
        });

        // Debounce function for search
        let searchTimeout; $('#courseSearch').on('keyup', function() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                currentFilters.search = $(this).val();
                updateCourses();
            }, 500);
        });
        });
    </script>
@endpush
