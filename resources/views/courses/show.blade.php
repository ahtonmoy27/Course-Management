@extends('layouts.main')

@section('title', $course->title . ' - Course Details')

@section('content')
<div class="container">
    <!-- Course Header -->
    <div class="row mb-4">
        <div class="col-md-8">
            <div class="d-flex align-items-center mb-3">
                <a href="{{ route('courses.index') }}" class="btn btn-outline-secondary me-3">
                    <i class="fas fa-arrow-left"></i>
                </a>
                <div>
                    <h1 class="display-6 fw-bold text-primary mb-1">{{ $course->title }}</h1>
                    <div class="d-flex align-items-center">
                        <span class="badge bg-primary me-2">{{ $course->category }}</span>
                        <span class="badge bg-{{ $course->is_published ? 'success' : 'warning' }}">
                            {{ $course->is_published ? 'Published' : 'Draft' }}
                        </span>
                        <span class="badge bg-info ms-2">{{ ucfirst($course->difficulty_level) }}</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4 text-end">
            <a href="{{ route('courses.edit', $course) }}" class="btn btn-success me-2">
                <i class="fas fa-edit me-1"></i>Edit Course
            </a>
            <button type="button" class="btn btn-danger delete-course" data-course-id="{{ $course->id }}" data-course-title="{{ $course->title }}">
                <i class="fas fa-trash me-1"></i>Delete
            </button>
        </div>
    </div>

    <div class="row">
        <!-- Course Content -->
        <div class="col-lg-8">
            <!-- Course Media -->
            @if($course->feature_video || $course->thumbnail)
                <div class="card mb-4">
                    <div class="card-body">
                        @if($course->feature_video)
                            <h5 class="card-title">
                                <i class="fas fa-video me-2"></i>Feature Video
                            </h5>
                            <div class="ratio ratio-16x9 mb-3">
                                <video controls class="rounded">
                                    <source src="{{ $course->feature_video_url }}" type="video/mp4">
                                    Your browser does not support the video tag.
                                </video>
                            </div>
                        @endif

                        @if($course->thumbnail && !$course->feature_video)
                            <h5 class="card-title">
                                <i class="fas fa-image me-2"></i>Course Thumbnail
                            </h5>
                            <img src="{{ $course->thumbnail_url }}" class="img-fluid rounded" alt="{{ $course->title }}">
                        @endif
                    </div>
                </div>
            @endif

            <!-- Course Description -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-info-circle me-2"></i>Course Description
                    </h5>
                </div>
                <div class="card-body">
                    <p class="card-text">{{ $course->description }}</p>

                    @if($course->learning_objectives)
                        <h6 class="mt-4 mb-2">Learning Objectives</h6>
                        <p class="text-muted">{{ $course->learning_objectives }}</p>
                    @endif

                    @if($course->prerequisites)
                        <h6 class="mt-4 mb-2">Prerequisites</h6>
                        <p class="text-muted">{{ $course->prerequisites }}</p>
                    @endif
                </div>
            </div>

            <!-- Course Modules -->
            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-layer-group me-2"></i>Course Modules
                        <span class="badge bg-secondary ms-2">{{ $course->modules->count() }}</span>
                    </h5>
                </div>
                <div class="card-body">
                    @forelse($course->modules as $index => $module)
                        <div class="module-item border rounded p-3 mb-3">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <h6 class="fw-bold text-primary mb-0">
                                    <span class="badge bg-primary me-2">{{ $index + 1 }}</span>
                                    {{ $module->title }}
                                    @if($module->is_free_preview)
                                        <span class="badge bg-success ms-2">Free Preview</span>
                                    @endif
                                </h6>
                                @if($module->estimated_duration_minutes)
                                    <small class="text-muted">
                                        <i class="fas fa-clock me-1"></i>{{ $module->estimated_duration_minutes }} min
                                    </small>
                                @endif
                            </div>

                            @if($module->description)
                                <p class="text-muted mb-3">{{ $module->description }}</p>
                            @endif

                            @if($module->learning_outcomes)
                                <div class="mb-3">
                                    <small class="fw-bold text-muted">Learning Outcomes:</small>
                                    <p class="mb-0 mt-1"><small>{{ $module->learning_outcomes }}</small></p>
                                </div>
                            @endif

                            <!-- Module Contents -->
                            @if($module->contents->count() > 0)
                                <div class="module-contents">
                                    <h6 class="text-muted mb-2">
                                        Contents ({{ $module->contents->count() }})
                                    </h6>
                                    @foreach($module->contents as $contentIndex => $content)
                                        <div class="content-item d-flex align-items-center p-2 mb-2 bg-light rounded">
                                            <div class="content-type-icon content-type-{{ $content->content_type }} me-3">
                                                @switch($content->content_type)
                                                    @case('text')
                                                        <i class="fas fa-align-left"></i>
                                                        @break
                                                    @case('video')
                                                        <i class="fas fa-play"></i>
                                                        @break
                                                    @case('image')
                                                        <i class="fas fa-image"></i>
                                                        @break
                                                    @case('document')
                                                        <i class="fas fa-file-alt"></i>
                                                        @break
                                                    @case('link')
                                                        <i class="fas fa-link"></i>
                                                        @break
                                                    @case('quiz')
                                                        <i class="fas fa-question-circle"></i>
                                                        @break
                                                    @case('assignment')
                                                        <i class="fas fa-tasks"></i>
                                                        @break
                                                    @default
                                                        <i class="fas fa-file"></i>
                                                @endswitch
                                            </div>
                                            <div class="flex-grow-1">
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <h6 class="mb-0">{{ $content->title }}</h6>
                                                    <div class="d-flex align-items-center">
                                                        @if($content->estimated_reading_time_minutes)
                                                            <small class="text-muted me-2">
                                                                <i class="fas fa-clock me-1"></i>{{ $content->estimated_reading_time_minutes }} min
                                                            </small>
                                                        @endif
                                                        @if($content->is_mandatory)
                                                            <span class="badge bg-warning">Required</span>
                                                        @else
                                                            <span class="badge bg-secondary">Optional</span>
                                                        @endif
                                                    </div>
                                                </div>
                                                @if($content->description)
                                                    <p class="mb-0 mt-1"><small class="text-muted">{{ $content->description }}</small></p>
                                                @endif

                                                <!-- Content Preview -->
                                                @if($content->content_type === 'text' && $content->content_data)
                                                    <div class="mt-2">
                                                        <small class="text-muted">
                                                            {{ Str::limit($content->content_data['text'] ?? '', 100) }}
                                                        </small>
                                                    </div>
                                                @elseif($content->external_url)
                                                    <div class="mt-2">
                                                        <small class="text-primary">
                                                            <i class="fas fa-external-link-alt me-1"></i>
                                                            {{ Str::limit($content->external_url, 50) }}
                                                        </small>
                                                    </div>
                                                @elseif($content->file_url)
                                                    <div class="mt-2">
                                                        <small class="text-success">
                                                            <i class="fas fa-file me-1"></i>
                                                            File attached
                                                        </small>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="text-center text-muted py-3">
                                    <i class="fas fa-file-alt fa-2x mb-2"></i>
                                    <p class="mb-0">No content added to this module yet</p>
                                </div>
                            @endif
                        </div>
                    @empty
                        <div class="text-center text-muted py-5">
                            <i class="fas fa-layer-group fa-3x mb-3"></i>
                            <h5>No Modules Created</h5>
                            <p>This course doesn't have any modules yet.</p>
                            <a href="{{ route('courses.edit', $course) }}" class="btn btn-primary">
                                <i class="fas fa-plus me-1"></i>Add Modules
                            </a>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Course Sidebar -->
        <div class="col-lg-4">
            <!-- Course Stats -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-chart-bar me-2"></i>Course Statistics
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-6 mb-3">
                            <div class="border-end">
                                <h4 class="text-primary mb-0">{{ $course->modules->count() }}</h4>
                                <small class="text-muted">Modules</small>
                            </div>
                        </div>
                        <div class="col-6 mb-3">
                            <h4 class="text-success mb-0">{{ $course->total_content_count }}</h4>
                            <small class="text-muted">Contents</small>
                        </div>
                        <div class="col-6">
                            <div class="border-end">
                                <h4 class="text-info mb-0">{{ $course->total_duration ?: 'N/A' }}</h4>
                                <small class="text-muted">Minutes</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <h4 class="text-warning mb-0">{{ $course->modules->where('is_free_preview', true)->count() }}</h4>
                            <small class="text-muted">Free Preview</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Course Details -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-info me-2"></i>Course Details
                    </h5>
                </div>
                <div class="card-body">
                    @if($course->instructor_name)
                        <div class="mb-3">
                            <strong>Instructor:</strong>
                            <p class="mb-0 text-muted">{{ $course->instructor_name }}</p>
                        </div>
                    @endif

                    <div class="mb-3">
                        <strong>Difficulty Level:</strong>
                        <p class="mb-0">
                            <span class="badge bg-info">{{ ucfirst($course->difficulty_level) }}</span>
                        </p>
                    </div>

                    @if($course->price)
                        <div class="mb-3">
                            <strong>Price:</strong>
                            <p class="mb-0 text-success fs-5">${{ number_format($course->price, 2) }}</p>
                        </div>
                    @endif

                    @if($course->duration_hours)
                        <div class="mb-3">
                            <strong>Estimated Duration:</strong>
                            <p class="mb-0 text-muted">{{ $course->duration_hours }} hours</p>
                        </div>
                    @endif

                    <div class="mb-3">
                        <strong>Status:</strong>
                        <p class="mb-0">
                            @if($course->is_published)
                                <span class="badge bg-success">
                                    <i class="fas fa-check me-1"></i>Published
                                </span>
                            @else
                                <span class="badge bg-warning">
                                    <i class="fas fa-draft2digital me-1"></i>Draft
                                </span>
                            @endif
                        </p>
                    </div>

                    <div class="mb-0">
                        <strong>Created:</strong>
                        <p class="mb-0 text-muted">{{ $course->created_at->format('M d, Y') }}</p>
                        <small class="text-muted">{{ $course->created_at->diffForHumans() }}</small>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-bolt me-2"></i>Quick Actions
                    </h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('courses.edit', $course) }}" class="btn btn-success">
                            <i class="fas fa-edit me-1"></i>Edit Course
                        </a>

                        @if(!$course->is_published)
                            <button type="button" class="btn btn-primary publish-course" data-course-id="{{ $course->id }}">
                                <i class="fas fa-rocket me-1"></i>Publish Course
                            </button>
                        @else
                            <button type="button" class="btn btn-warning unpublish-course" data-course-id="{{ $course->id }}">
                                <i class="fas fa-eye-slash me-1"></i>Unpublish Course
                            </button>
                        @endif

                        <button type="button" class="btn btn-info duplicate-course" data-course-id="{{ $course->id }}">
                            <i class="fas fa-copy me-1"></i>Duplicate Course
                        </button>

                        <hr>

                        <button type="button" class="btn btn-danger delete-course" data-course-id="{{ $course->id }}" data-course-title="{{ $course->title }}">
                            <i class="fas fa-trash me-1"></i>Delete Course
                        </button>
                    </div>
                </div>
            </div>
        </div>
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
    let currentCourseId = {{ $course->id }};

    // Delete course functionality
    $('.delete-course').on('click', function() {
        const courseTitle = $(this).data('course-title');
        $('#courseTitle').text(courseTitle);
        $('#deleteConfirmModal').modal('show');
    });

    $('#confirmDeleteBtn').on('click', function() {
        showLoading();

        $.ajax({
            url: `/api/courses/${currentCourseId}`,
            type: 'DELETE',
            success: function(response) {
                hideLoading();
                $('#deleteConfirmModal').modal('hide');

                if (response.success) {
                    showFlashMessage(response.message, 'success');
                    setTimeout(() => {
                        window.location.href = '{{ route("courses.index") }}';
                    }, 2000);
                }
            },
            error: function(xhr) {
                hideLoading();
                $('#deleteConfirmModal').modal('hide');
            }
        });
    });

    // Publish/Unpublish course
    $('.publish-course, .unpublish-course').on('click', function() {
        const isPublishing = $(this).hasClass('publish-course');
        const action = isPublishing ? 'publish' : 'unpublish';

        showLoading();

        $.ajax({
            url: `/api/courses/${currentCourseId}`,
            type: 'PUT',
            data: {
                is_published: isPublishing ? 1 : 0,
                _token: $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                hideLoading();
                if (response.success) {
                    showFlashMessage(`Course ${action}ed successfully!`, 'success');
                    setTimeout(() => {
                        location.reload();
                    }, 1500);
                }
            },
            error: function(xhr) {
                hideLoading();
            }
        });
    });
});
</script>
@endpush
