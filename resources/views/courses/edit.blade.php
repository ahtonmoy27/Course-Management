{{-- @extends('layouts.main')

@section('title', 'Edit Course - ' . $course->title)

@section('content')
<div class="container">
    <!-- Header Section -->
    <div class="row mb-4">
        <div class="col-md-8">
            <h1 class="display-5 fw-bold text-primary mb-2">
                <i class="fas fa-edit me-3"></i>Edit Course
            </h1>
            <p class="lead text-muted">Update course information, modules, and content</p>
        </div>
        <div class="col-md-4 text-end">
            <a href="{{ route('courses.show', $course) }}" class="btn btn-outline-secondary me-2">
                <i class="fas fa-eye me-1"></i>View Course
            </a>
            <a href="{{ route('courses.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-2"></i>Back to Courses
            </a>
        </div>
    </div>

    <form id="courseEditForm" enctype="multipart/form-data" data-course-id="{{ $course->id }}">
        @csrf
        @method('PUT')

        <!-- Course Basic Information -->
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">
                    <i class="fas fa-info-circle me-2"></i>Course Information
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-8">
                        <div class="mb-3">
                            <label for="title" class="form-label">Course Title *</label>
                            <input type="text" class="form-control" id="title" name="title" value="{{ $course->title }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Course Description *</label>
                            <textarea class="form-control" id="description" name="description" rows="4" required>{{ $course->description }}</textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="category" class="form-label">Category *</label>
                                    <select class="form-select" id="category" name="category" required>
                                        @foreach($categories as $key => $value)
                                            <option value="{{ $key }}" {{ $course->category == $key ? 'selected' : '' }}>{{ $value }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="difficulty_level" class="form-label">Difficulty Level *</label>
                                    <select class="form-select" id="difficulty_level" name="difficulty_level" required>
                                        <option value="beginner" {{ $course->difficulty_level == 'beginner' ? 'selected' : '' }}>Beginner</option>
                                        <option value="intermediate" {{ $course->difficulty_level == 'intermediate' ? 'selected' : '' }}>Intermediate</option>
                                        <option value="advanced" {{ $course->difficulty_level == 'advanced' ? 'selected' : '' }}>Advanced</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="instructor_name" class="form-label">Instructor Name</label>
                                    <input type="text" class="form-control" id="instructor_name" name="instructor_name" value="{{ $course->instructor_name }}">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label for="price" class="form-label">Price ($)</label>
                                    <input type="number" class="form-control" id="price" name="price" min="0" step="0.01" value="{{ $course->price }}">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label for="duration_hours" class="form-label">Duration (Hours)</label>
                                    <input type="number" class="form-control" id="duration_hours" name="duration_hours" min="1" value="{{ $course->duration_hours }}">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- File Uploads -->
                    <div class="col-md-4">
                        <!-- Current Thumbnail -->
                        @if($course->thumbnail)
                            <div class="mb-3">
                                <label class="form-label">Current Thumbnail</label>
                                <div class="position-relative d-inline-block">
                                    <img src="{{ $course->thumbnail_url }}" class="img-thumbnail" style="max-width: 200px; max-height: 150px;">
                                    <button type="button" class="btn btn-danger btn-sm position-absolute top-0 end-0 m-1" onclick="removeThumbnail()">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                            </div>
                        @endif

                        <!-- Course Thumbnail -->
                        <div class="mb-3">
                            <label for="thumbnail" class="form-label">{{ $course->thumbnail ? 'Replace' : 'Add' }} Thumbnail</label>
                            <div class="file-upload-area" id="thumbnailUploadArea">
                                <i class="fas fa-image fa-2x text-muted mb-2"></i>
                                <p class="mb-2">Click or drag image here</p>
                                <small class="text-muted">Max size: 5MB (JPEG, PNG, JPG, GIF)</small>
                                <input type="file" class="d-none" id="thumbnail" name="thumbnail" accept="image/*">
                            </div>
                            <div id="thumbnailPreview" class="mt-2"></div>
                        </div>

                        <!-- Current Feature Video -->
                        @if($course->feature_video)
                            <div class="mb-3">
                                <label class="form-label">Current Feature Video</label>
                                <div class="d-flex align-items-center p-2 bg-light rounded">
                                    <i class="fas fa-video text-primary me-2"></i>
                                    <div class="flex-grow-1">
                                        <small class="d-block fw-bold">Feature Video</small>
                                        <small class="text-muted">Video uploaded</small>
                                    </div>
                                    <button type="button" class="btn btn-danger btn-sm" onclick="removeFeatureVideo()">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                            </div>
                        @endif

                        <!-- Feature Video -->
                        <div class="mb-3">
                            <label for="feature_video" class="form-label">{{ $course->feature_video ? 'Replace' : 'Add' }} Feature Video</label>
                            <div class="file-upload-area" id="videoUploadArea">
                                <i class="fas fa-video fa-2x text-muted mb-2"></i>
                                <p class="mb-2">Click or drag video here</p>
                                <small class="text-muted">Max size: 100MB (MP4, MOV, AVI, WMV)</small>
                                <input type="file" class="d-none" id="feature_video" name="feature_video" accept="video/*">
                            </div>
                            <div id="videoPreview" class="mt-2"></div>
                        </div>
                    </div>
                </div>

                <!-- Additional Fields -->
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="learning_objectives" class="form-label">Learning Objectives</label>
                            <textarea class="form-control" id="learning_objectives" name="learning_objectives" rows="3">{{ $course->learning_objectives }}</textarea>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="prerequisites" class="form-label">Prerequisites</label>
                            <textarea class="form-control" id="prerequisites" name="prerequisites" rows="3">{{ $course->prerequisites }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="is_published" name="is_published" value="1" {{ $course->is_published ? 'checked' : '' }}>
                    <label class="form-check-label" for="is_published">
                        Course is published
                    </label>
                </div>
            </div>
        </div>

        <!-- Course Modules Section -->
        <div class="card mb-4">
            <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-layer-group me-2"></i>Course Modules ({{ $course->modules->count() }})
                </h5>
                <button type="button" class="btn btn-light btn-sm" id="addModuleBtn">
                    <i class="fas fa-plus me-1"></i>Add Module
                </button>
            </div>
            <div class="card-body">
                <div id="modulesContainer">
                    @forelse($course->modules as $moduleIndex => $module)
                        <div class="module-card card mb-3" data-index="{{ $moduleIndex }}" data-module-id="{{ $module->id }}">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-grip-vertical text-muted me-2 drag-handle" style="cursor: move;"></i>
                                    <h6 class="mb-0 module-title">{{ $module->title }}</h6>
                                </div>
                                <div>
                                    <button type="button" class="btn btn-outline-primary btn-sm add-content-btn">
                                        <i class="fas fa-plus me-1"></i>Add Content
                                    </button>
                                    <button type="button" class="btn btn-outline-secondary btn-sm toggle-module">
                                        <i class="fas fa-chevron-up"></i>
                                    </button>
                                    <button type="button" class="btn btn-outline-danger btn-sm remove-module">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="card-body module-body">
                                <input type="hidden" name="modules[{{ $moduleIndex }}][id]" value="{{ $module->id }}">
                                <div class="row">
                                    <div class="col-md-8">
                                        <div class="mb-3">
                                            <label class="form-label">Module Title *</label>
                                            <input type="text" class="form-control module-title-input" name="modules[{{ $moduleIndex }}][title]" value="{{ $module->title }}" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Module Description</label>
                                            <textarea class="form-control" name="modules[{{ $moduleIndex }}][description]" rows="2">{{ $module->description }}</textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">Duration (Minutes)</label>
                                            <input type="number" class="form-control" name="modules[{{ $moduleIndex }}][estimated_duration_minutes]" min="1" value="{{ $module->estimated_duration_minutes }}">
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="modules[{{ $moduleIndex }}][is_free_preview]" value="1" {{ $module->is_free_preview ? 'checked' : '' }}>
                                            <label class="form-check-label">Free Preview</label>
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Learning Outcomes</label>
                                    <textarea class="form-control" name="modules[{{ $moduleIndex }}][learning_outcomes]" rows="2">{{ $module->learning_outcomes }}</textarea>
                                </div>

                                <!-- Module Contents -->
                                <div class="contents-section">
                                    <h6 class="text-muted mb-3">
                                        <i class="fas fa-file-alt me-1"></i>Module Contents ({{ $module->contents->count() }})
                                    </h6>
                                    <div class="contents-container">
                                        @forelse($module->contents as $contentIndex => $content)
                                            <div class="content-item card mb-2" data-content-id="{{ $content->id }}">
                                                <div class="card-body">
                                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                                        <div class="d-flex align-items-center">
                                                            <div class="content-type-icon content-type-{{ $content->content_type }}">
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
                                                                    @case('link')
                                                                        <i class="fas fa-link"></i>
                                                                        @break
                                                                    @default
                                                                        <i class="fas fa-file"></i>
                                                                @endswitch
                                                            </div>
                                                            <h6 class="mb-0 content-title">{{ $content->title }}</h6>
                                                        </div>
                                                        <div>
                                                            <button type="button" class="btn btn-outline-secondary btn-sm toggle-content">
                                                                <i class="fas fa-chevron-down"></i>
                                                            </button>
                                                            <button type="button" class="btn btn-outline-danger btn-sm remove-content">
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                        </div>
                                                    </div>
                                                    <div class="content-form" style="display: none;">
                                                        <input type="hidden" name="modules[{{ $moduleIndex }}][contents][{{ $contentIndex }}][id]" value="{{ $content->id }}">
                                                        <input type="hidden" name="modules[{{ $moduleIndex }}][contents][{{ $contentIndex }}][content_type]" value="{{ $content->content_type }}">

                                                        <div class="row">
                                                            <div class="col-md-6">
                                                                <div class="mb-3">
                                                                    <label class="form-label">Content Title *</label>
                                                                    <input type="text" class="form-control content-title-input" name="modules[{{ $moduleIndex }}][contents][{{ $contentIndex }}][title]" value="{{ $content->title }}" required>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="mb-3">
                                                                    <label class="form-label">Reading Time (Minutes)</label>
                                                                    <input type="number" class="form-control" name="modules[{{ $moduleIndex }}][contents][{{ $contentIndex }}][estimated_reading_time_minutes]" min="1" value="{{ $content->estimated_reading_time_minutes }}">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-2">
                                                                <div class="form-check mt-4">
                                                                    <input class="form-check-input" type="checkbox" name="modules[{{ $moduleIndex }}][contents][{{ $contentIndex }}][is_mandatory]" value="1" {{ $content->is_mandatory ? 'checked' : '' }}>
                                                                    <label class="form-check-label">Mandatory</label>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label">Description</label>
                                                            <input type="text" class="form-control" name="modules[{{ $moduleIndex }}][contents][{{ $contentIndex }}][description]" value="{{ $content->description }}">
                                                        </div>

                                                        @if($content->content_type === 'text')
                                                            <div class="mb-3">
                                                                <label class="form-label">Text Content *</label>
                                                                <textarea class="form-control" name="modules[{{ $moduleIndex }}][contents][{{ $contentIndex }}][text_content]" rows="5" required>{{ $content->content_data['text'] ?? '' }}</textarea>
                                                            </div>
                                                        @elseif($content->content_type === 'link')
                                                            <div class="mb-3">
                                                                <label class="form-label">External URL *</label>
                                                                <input type="url" class="form-control" name="modules[{{ $moduleIndex }}][contents][{{ $contentIndex }}][external_url]" value="{{ $content->external_url }}" required>
                                                            </div>
                                                        @elseif($content->content_type === 'video')
                                                            <div class="mb-3">
                                                                <label class="form-label">Video URL</label>
                                                                <input type="url" class="form-control" name="modules[{{ $moduleIndex }}][contents][{{ $contentIndex }}][external_url]" value="{{ $content->external_url }}">
                                                                <div class="form-text">External video URL or leave empty if file is uploaded</div>
                                                            </div>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        @empty
                                            <div class="text-center text-muted py-3 no-contents-message">
                                                <i class="fas fa-file-alt fa-2x mb-2"></i>
                                                <p>No content added yet. Click "Add Content" to get started.</p>
                                            </div>
                                        @endforelse
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center text-muted py-4" id="noModulesMessage">
                            <i class="fas fa-layer-group fa-3x mb-3"></i>
                            <h5>No Modules Added Yet</h5>
                            <p>Click "Add Module" to start building your course structure</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Submit Buttons -->
        <div class="card">
            <div class="card-body text-center">
                <button type="button" class="btn btn-secondary me-2" onclick="window.history.back()">
                    <i class="fas fa-times me-1"></i>Cancel
                </button>
                <button type="button" class="btn btn-outline-primary me-2" id="saveDraftBtn">
                    <i class="fas fa-save me-1"></i>Save as Draft
                </button>
                <button type="submit" class="btn btn-primary" id="updateBtn">
                    <i class="fas fa-check me-1"></i>Update Course
                </button>
            </div>
        </div>
    </form>
</div>

<!-- Include the same templates and modal from create view -->
<!-- Module Template -->
<template id="moduleTemplate">
    <!-- Same as create view... -->
</template>

<!-- Content Type Selection Modal -->
<div class="modal fade" id="contentTypeModal" tabindex="-1">
    <!-- Same as create view... -->
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Select Content Type</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <button type="button" class="btn btn-outline-primary w-100 h-100 content-type-btn" data-type="text">
                            <div class="content-type-icon content-type-text mb-2">
                                <i class="fas fa-align-left"></i>
                            </div>
                            <h6>Text Content</h6>
                            <small class="text-muted">Rich text, articles, instructions</small>
                        </button>
                    </div>
                    <div class="col-md-6 mb-3">
                        <button type="button" class="btn btn-outline-primary w-100 h-100 content-type-btn" data-type="video">
                            <div class="content-type-icon content-type-video mb-2">
                                <i class="fas fa-play"></i>
                            </div>
                            <h6>Video Content</h6>
                            <small class="text-muted">Upload videos or external links</small>
                        </button>
                    </div>
                    <div class="col-md-6 mb-3">
                        <button type="button" class="btn btn-outline-primary w-100 h-100 content-type-btn" data-type="image">
                            <div class="content-type-icon content-type-image mb-2">
                                <i class="fas fa-image"></i>
                            </div>
                            <h6>Image Content</h6>
                            <small class="text-muted">Photos, diagrams, infographics</small>
                        </button>
                    </div>
                    <div class="col-md-6 mb-3">
                        <button type="button" class="btn btn-outline-primary w-100 h-100 content-type-btn" data-type="link">
                            <div class="content-type-icon content-type-link mb-2">
                                <i class="fas fa-link"></i>
                            </div>
                            <h6>External Link</h6>
                            <small class="text-muted">Reference materials, websites</small>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
// Edit form specific JavaScript
$(document).ready(function() {
    // Wait for the global courseFormManager to be initialized
    setTimeout(function() {
        if (window.courseFormManager && window.courseFormManager.initializeEditMode) {
            window.courseFormManager.initializeEditMode();
        }
    }, 100);

    // Override submit to use PUT method
    $('#courseEditForm').on('submit', function(e) {
        e.preventDefault();

        const courseId = $(this).data('course-id');
        const formData = new FormData(this);
        formData.append('_method', 'PUT');

        showLoading();

        $.ajax({
            url: `/api/courses/${courseId}`,
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                hideLoading();
                if (response.success) {
                    showFlashMessage(response.message, 'success');
                    setTimeout(() => {
                        window.location.href = `/courses/${courseId}`;
                    }, 2000);
                }
            },
            error: function(xhr) {
                hideLoading();
            }
        });
    });
});

function removeThumbnail() {
    if (confirm('Are you sure you want to remove the current thumbnail?')) {
        // Add logic to remove thumbnail
        showFlashMessage('Thumbnail will be removed when you update the course.', 'info');
    }
}

function removeFeatureVideo() {
    if (confirm('Are you sure you want to remove the current feature video?')) {
        // Add logic to remove feature video
        showFlashMessage('Feature video will be removed when you update the course.', 'info');
    }
}
</script>
<script src="{{ asset('js/course-form.js') }}"></script>
@endpush --}}
@extends('layouts.main')

@section('title', 'Edit Course - ' . $course->title)

@section('content')
<div class="container py-5">

    <div class="card shadow border-0">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0"><i class="fas fa-edit me-2"></i>Edit Course</h4>
            <a href="{{ route('courses.index') }}" class="btn btn-light btn-sm">
                <i class="fas fa-arrow-left me-1"></i> Back
            </a>
        </div>

        <div class="card-body">
            <form id="courseEditForm" enctype="multipart/form-data" data-course-id="{{ $course->id }}">
                @csrf
                @method('PUT')

                <div class="row g-4">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Course Title</label>
                        <input type="text" name="title" class="form-control" value="{{ $course->title }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Category</label>
                        <select name="category" class="form-select">
                            <option value="programming" {{ $course->category == 'programming' ? 'selected' : '' }}>Programming</option>
                            <option value="design" {{ $course->category == 'design' ? 'selected' : '' }}>Design</option>
                            <option value="marketing" {{ $course->category == 'marketing' ? 'selected' : '' }}>Marketing</option>
                            <option value="data_science" {{ $course->category == 'data_science' ? 'selected' : '' }}>Data Science</option>
                        </select>
                    </div>

                    <div class="col-md-12">
                        <label class="form-label fw-bold">Description</label>
                        <textarea name="description" class="form-control" rows="4">{{ $course->description }}</textarea>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-bold">Difficulty Level</label>
                        <select name="difficulty_level" class="form-select">
                            <option value="beginner" {{ $course->difficulty_level == 'beginner' ? 'selected' : '' }}>Beginner</option>
                            <option value="intermediate" {{ $course->difficulty_level == 'intermediate' ? 'selected' : '' }}>Intermediate</option>
                            <option value="advanced" {{ $course->difficulty_level == 'advanced' ? 'selected' : '' }}>Advanced</option>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-bold">Duration (hours)</label>
                        <input type="number" name="duration" class="form-control" value="{{ $course->duration }}">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-bold">Price ($)</label>
                        <input type="number" name="price" class="form-control" value="{{ $course->price }}">
                    </div>
                </div>

                <hr class="my-4">

                {{-- Thumbnail Upload --}}
                <div class="mb-4">
                    <label class="form-label fw-bold">Course Thumbnail</label>
                    <div id="thumbnailPreview" class="mb-2">
                        @if ($course->thumbnail)
                            <img src="{{ asset('storage/' . $course->thumbnail) }}" class="img-fluid rounded shadow-sm" width="200">
                        @endif
                    </div>
                    <input type="file" class="d-none" id="thumbnail" name="thumbnail" accept="image/*">
                    <button type="button" class="btn btn-outline-primary btn-sm" id="chooseThumbnailBtn">
                        <i class="fas fa-folder-open me-1"></i>Choose Image File
                    </button>
                </div>

                {{-- Video Upload --}}
                <div class="mb-4">
                    <label class="form-label fw-bold">Feature Video</label>
                    <div id="videoPreview" class="mb-2">
                        @if ($course->feature_video)
                            <video width="250" controls class="rounded">
                                <source src="{{ asset('storage/' . $course->feature_video) }}">
                            </video>
                        @endif
                    </div>
                    <input type="file" class="d-none" id="feature_video" name="feature_video" accept="video/*">
                    <button type="button" class="btn btn-outline-primary btn-sm" id="chooseVideoBtn">
                        <i class="fas fa-folder-open me-1"></i>Choose Video File
                    </button>
                </div>

                <hr class="my-4">

                {{-- Modules Section --}}
                <h5 class="fw-bold mb-3"><i class="fas fa-layer-group me-2"></i>Course Modules</h5>
                <div id="modulesContainer">
                    @foreach ($course->modules as $moduleIndex => $module)
                        <div class="card mb-3 shadow-sm module-item" data-module-index="{{ $moduleIndex }}">
                            <div class="card-header bg-light d-flex justify-content-between align-items-center">
                                <strong>Module {{ $moduleIndex + 1 }}: {{ $module->title }}</strong>
                                <button type="button" class="btn btn-sm btn-danger remove-module-btn">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                            <div class="card-body">
                                <input type="text" name="modules[{{ $moduleIndex }}][title]" class="form-control mb-2"
                                       value="{{ $module->title }}" placeholder="Module Title" required>
                                <textarea name="modules[{{ $moduleIndex }}][description]" class="form-control"
                                          rows="2" placeholder="Module Description">{{ $module->description }}</textarea>

                                <div class="mt-3 content-container">
                                    @foreach ($module->contents as $contentIndex => $content)
                                        <div class="border rounded p-3 mb-2 content-item">
                                            <input type="text"
                                                   name="modules[{{ $moduleIndex }}][contents][{{ $contentIndex }}][title]"
                                                   class="form-control mb-2" value="{{ $content->title }}"
                                                   placeholder="Content Title">
                                            <select name="modules[{{ $moduleIndex }}][contents][{{ $contentIndex }}][type]"
                                                    class="form-select mb-2">
                                                <option value="text" {{ $content->type == 'text' ? 'selected' : '' }}>Text</option>
                                                <option value="video" {{ $content->type == 'video' ? 'selected' : '' }}>Video</option>
                                                <option value="image" {{ $content->type == 'image' ? 'selected' : '' }}>Image</option>
                                                <option value="link" {{ $content->type == 'link' ? 'selected' : '' }}>Link</option>
                                            </select>
                                            <textarea name="modules[{{ $moduleIndex }}][contents][{{ $contentIndex }}][body]"
                                                      class="form-control mb-2" rows="2"
                                                      placeholder="Content body">{{ $content->body }}</textarea>
                                        </div>
                                    @endforeach
                                </div>
                                <button type="button" class="btn btn-outline-success btn-sm add-content-btn mt-2">
                                    <i class="fas fa-plus-circle me-1"></i>Add Content
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="mt-3">
                    <button type="button" class="btn btn-outline-primary" id="addModuleBtn">
                        <i class="fas fa-plus"></i> Add Module
                    </button>
                </div>

                <hr class="my-4">
                <div class="d-flex justify-content-end">
                    <button type="button" class="btn btn-secondary me-3">Save as Draft</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i> Update Course
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('courses/js/course-form.js') }}"></script>
@endpush
