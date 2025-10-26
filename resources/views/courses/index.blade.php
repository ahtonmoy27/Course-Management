@extends('layouts.main')

@section('title', 'All Courses - Course Management System')

@section('content')
<div class="container">
    <!-- Header Section -->
    <div class="row mb-4">
        <div class="col-md-8">
            <h1 class="display-5 fw-bold text-primary mb-2">
                <i class="fas fa-graduation-cap me-3"></i>Course Library
            </h1>
            <p class="lead text-muted">Manage and organize your educational courses with ease</p>
        </div>
        <div class="col-md-4 text-end">
            <a href="{{ route('courses.create') }}" class="btn btn-primary btn-lg">
                <i class="fas fa-plus me-2"></i>Create New Course
            </a>
        </div>
    </div>

    <!-- Search and Filter Section -->
    <div class="card mb-4">
        <div class="card-body">
            <form id="filterForm" class="row g-3">
                <div class="col-md-4">
                    <label for="search" class="form-label">Search Courses</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-search"></i></span>
                        <input type="text" class="form-control" id="search" name="search" placeholder="Search by title, description, or instructor...">
                    </div>
                </div>
                <div class="col-md-3">
                    <label for="category" class="form-label">Category</label>
                    <select class="form-select" id="category" name="category">
                        <option value="">All Categories</option>
                        <option value="Technology">Technology</option>
                        <option value="Business">Business</option>
                        <option value="Design">Design</option>
                        <option value="Marketing">Marketing</option>
                        <option value="Photography">Photography</option>
                        <option value="Music">Music</option>
                        <option value="Health & Fitness">Health & Fitness</option>
                        <option value="Language">Language</option>
                        <option value="Lifestyle">Lifestyle</option>
                        <option value="Personal Development">Personal Development</option>
                        <option value="Teaching & Academics">Teaching & Academics</option>
                        <option value="Office Productivity">Office Productivity</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="published" class="form-label">Status</label>
                    <select class="form-select" id="published" name="published">
                        <option value="">All Courses</option>
                        <option value="1">Published</option>
                        <option value="0">Draft</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">&nbsp;</label>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-outline-primary">
                            <i class="fas fa-filter me-1"></i>Filter
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Courses Grid -->
    <div id="coursesContainer">
        <div class="row" id="coursesGrid">
            @forelse($courses as $course)
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card h-100 course-card" data-course-id="{{ $course->id }}">
                        <!-- Course Thumbnail -->
                        <div class="position-relative">
                            @if($course->thumbnail)
                                <img src="{{ $course->thumbnail_url }}" class="card-img-top" alt="{{ $course->title }}" style="height: 200px; object-fit: cover;">
                            @else
                                <div class="card-img-top d-flex align-items-center justify-content-center" style="height: 200px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                                    <i class="fas fa-graduation-cap text-white" style="font-size: 3rem;"></i>
                                </div>
                            @endif

                            <!-- Status Badge -->
                            <div class="position-absolute top-0 end-0 m-2">
                                @if($course->is_published)
                                    <span class="badge bg-success">
                                        <i class="fas fa-check me-1"></i>Published
                                    </span>
                                @else
                                    <span class="badge bg-warning">
                                        <i class="fas fa-draft2digital me-1"></i>Draft
                                    </span>
                                @endif
                            </div>

                            <!-- Category Badge -->
                            <div class="position-absolute top-0 start-0 m-2">
                                <span class="badge bg-primary">{{ $course->category }}</span>
                            </div>
                        </div>

                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title fw-bold">{{ $course->title }}</h5>
                            <p class="card-text text-muted flex-grow-1">
                                {{ Str::limit($course->description, 120) }}
                            </p>

                            <!-- Course Details -->
                            <div class="row text-center text-muted mb-3">
                                <div class="col-4">
                                    <i class="fas fa-clock"></i>
                                    <small class="d-block">{{ $course->total_duration ?: 'N/A' }}min</small>
                                </div>
                                <div class="col-4">
                                    <i class="fas fa-play-circle"></i>
                                    <small class="d-block">{{ $course->modules->count() }} modules</small>
                                </div>
                                <div class="col-4">
                                    <i class="fas fa-file-alt"></i>
                                    <small class="d-block">{{ $course->total_content_count }} contents</small>
                                </div>
                            </div>

                            @if($course->instructor_name)
                                <p class="text-muted mb-2">
                                    <i class="fas fa-user me-1"></i>
                                    <small>{{ $course->instructor_name }}</small>
                                </p>
                            @endif

                            @if($course->price)
                                <h5 class="text-primary mb-3">${{ number_format($course->price, 2) }}</h5>
                            @endif

                            <!-- Action Buttons -->
                            <div class="d-grid gap-2 d-md-block">
                                <a href="{{ route('courses.show', $course) }}" class="btn btn-outline-primary btn-sm">
                                    <i class="fas fa-eye me-1"></i>View
                                </a>
                                <a href="{{ route('courses.edit', $course) }}" class="btn btn-outline-success btn-sm">
                                    <i class="fas fa-edit me-1"></i>Edit
                                </a>
                                <button type="button" class="btn btn-outline-danger btn-sm delete-course" data-course-id="{{ $course->id }}" data-course-title="{{ $course->title }}">
                                    <i class="fas fa-trash me-1"></i>Delete
                                </button>
                            </div>
                        </div>

                        <div class="card-footer bg-transparent">
                            <small class="text-muted">
                                <i class="fas fa-calendar me-1"></i>
                                Created {{ $course->created_at->diffForHumans() }}
                            </small>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="text-center py-5">
                        <i class="fas fa-graduation-cap text-muted" style="font-size: 4rem;"></i>
                        <h3 class="text-muted mt-3">No Courses Found</h3>
                        <p class="text-muted">Start by creating your first course!</p>
                        <a href="{{ route('courses.create') }}" class="btn btn-primary btn-lg">
                            <i class="fas fa-plus me-2"></i>Create New Course
                        </a>
                    </div>
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        @if($courses->hasPages())
            <div class="d-flex justify-content-center mt-4">
                {{ $courses->links() }}
            </div>
        @endif
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteConfirmModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirm Deletion</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete the course <strong id="courseTitle"></strong>?</p>
                <p class="text-danger">
                    <i class="fas fa-exclamation-triangle me-1"></i>
                    This action cannot be undone. All modules and contents will be permanently deleted.
                </p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" id="confirmDeleteBtn">
                    <i class="fas fa-trash me-1"></i>Delete Course
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    let currentCourseId = null;

    // Filter form submission
    $('#filterForm').on('submit', function(e) {
        e.preventDefault();
        loadCourses();
    });

    // Real-time search
    let searchTimeout;
    $('#search').on('input', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
            loadCourses();
        }, 500);
    });

    // Category and status change
    $('#category, #published').on('change', function() {
        loadCourses();
    });

    // Load courses via AJAX
    function loadCourses() {
        showLoading();

        const formData = {
            search: $('#search').val(),
            category: $('#category').val(),
            published: $('#published').val(),
            _token: $('meta[name="csrf-token"]').attr('content')
        };

        $.get('{{ route("api.courses.index") }}', formData)
            .done(function(response) {
                if (response.success && response.data) {
                    updateCoursesGrid(response.data.data);
                    updatePagination(response.data);
                }
            })
            .always(function() {
                hideLoading();
            });
    }

    // Update courses grid
    function updateCoursesGrid(courses) {
        const container = $('#coursesGrid');
        container.empty();

        if (courses.length === 0) {
            container.html(`
                <div class="col-12">
                    <div class="text-center py-5">
                        <i class="fas fa-graduation-cap text-muted" style="font-size: 4rem;"></i>
                        <h3 class="text-muted mt-3">No Courses Found</h3>
                        <p class="text-muted">Try adjusting your search criteria or create a new course!</p>
                        <a href="{{ route('courses.create') }}" class="btn btn-primary btn-lg">
                            <i class="fas fa-plus me-2"></i>Create New Course
                        </a>
                    </div>
                </div>
            `);
            return;
        }

        courses.forEach(function(course) {
            const courseCard = createCourseCard(course);
            container.append(courseCard);
        });

        // Trigger animation
        container.find('.course-card').addClass('fade-in');
    }

    // Create course card HTML
    function createCourseCard(course) {
        const thumbnailHtml = course.thumbnail_url
            ? `<img src="${course.thumbnail_url}" class="card-img-top" alt="${course.title}" style="height: 200px; object-fit: cover;">`
            : `<div class="card-img-top d-flex align-items-center justify-content-center" style="height: 200px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                <i class="fas fa-graduation-cap text-white" style="font-size: 3rem;"></i>
            </div>`;

        const statusBadge = course.is_published
            ? `<span class="badge bg-success"><i class="fas fa-check me-1"></i>Published</span>`
            : `<span class="badge bg-warning"><i class="fas fa-draft2digital me-1"></i>Draft</span>`;

        const instructorHtml = course.instructor_name
            ? `<p class="text-muted mb-2"><i class="fas fa-user me-1"></i><small>${course.instructor_name}</small></p>`
            : '';

        const priceHtml = course.price
            ? `<h5 class="text-primary mb-3">$${parseFloat(course.price).toFixed(2)}</h5>`
            : '';

        return `
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card h-100 course-card" data-course-id="${course.id}">
                    <div class="position-relative">
                        ${thumbnailHtml}
                        <div class="position-absolute top-0 end-0 m-2">
                            ${statusBadge}
                        </div>
                        <div class="position-absolute top-0 start-0 m-2">
                            <span class="badge bg-primary">${course.category}</span>
                        </div>
                    </div>

                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title fw-bold">${course.title}</h5>
                        <p class="card-text text-muted flex-grow-1">
                            ${course.description.length > 120 ? course.description.substring(0, 120) + '...' : course.description}
                        </p>

                        <div class="row text-center text-muted mb-3">
                            <div class="col-4">
                                <i class="fas fa-clock"></i>
                                <small class="d-block">${course.total_duration || 'N/A'}min</small>
                            </div>
                            <div class="col-4">
                                <i class="fas fa-play-circle"></i>
                                <small class="d-block">${course.modules ? course.modules.length : 0} modules</small>
                            </div>
                            <div class="col-4">
                                <i class="fas fa-file-alt"></i>
                                <small class="d-block">${course.total_content_count || 0} contents</small>
                            </div>
                        </div>

                        ${instructorHtml}
                        ${priceHtml}

                        <div class="d-grid gap-2 d-md-block">
                            <a href="/courses/${course.id}" class="btn btn-outline-primary btn-sm">
                                <i class="fas fa-eye me-1"></i>View
                            </a>
                            <a href="/courses/${course.id}/edit" class="btn btn-outline-success btn-sm">
                                <i class="fas fa-edit me-1"></i>Edit
                            </a>
                            <button type="button" class="btn btn-outline-danger btn-sm delete-course" data-course-id="${course.id}" data-course-title="${course.title}">
                                <i class="fas fa-trash me-1"></i>Delete
                            </button>
                        </div>
                    </div>

                    <div class="card-footer bg-transparent">
                        <small class="text-muted">
                            <i class="fas fa-calendar me-1"></i>
                            Created ${new Date(course.created_at).toLocaleDateString()}
                        </small>
                    </div>
                </div>
            </div>
        `;
    }

    // Delete course functionality
    $(document).on('click', '.delete-course', function() {
        currentCourseId = $(this).data('course-id');
        const courseTitle = $(this).data('course-title');

        $('#courseTitle').text(courseTitle);
        $('#deleteConfirmModal').modal('show');
    });

    $('#confirmDeleteBtn').on('click', function() {
        if (!currentCourseId) return;

        showLoading();

        $.ajax({
            url: `/api/courses/${currentCourseId}`,
            type: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                hideLoading();
                $('#deleteConfirmModal').modal('hide');

                if (response.success) {
                    showFlashMessage(response.message, 'success');
                    $(`.course-card[data-course-id="${currentCourseId}"]`).closest('.col-lg-4').fadeOut(400, function() {
                        $(this).remove();

                        // Check if no courses left
                        if ($('#coursesGrid .course-card').length === 0) {
                            loadCourses();
                        }
                    });
                } else {
                    showFlashMessage(response.message || 'Failed to delete course', 'error');
                }

                currentCourseId = null;
            },
            error: function(xhr) {
                hideLoading();
                $('#deleteConfirmModal').modal('hide');
                currentCourseId = null;
            }
        });
    });

    // Update pagination (basic implementation)
    function updatePagination(paginationData) {
        // This would be implemented based on Laravel's pagination structure
        // For now, we'll skip the detailed pagination update
    }
});
</script>
@endpush
