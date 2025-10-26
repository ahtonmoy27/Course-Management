@extends('layouts.main')

@section('title', 'Create Course - Course Management System')

@section('content')
<div class="container">
    <!-- Header Section -->
    <div class="row mb-4">
        <div class="col-md-8">
            <h1 class="display-5 fw-bold text-primary mb-2">
                <i class="fas fa-plus-circle me-3"></i>Create New Course
            </h1>
            <p class="lead text-muted">Build an engaging course with multiple modules and content types</p>
        </div>
        <div class="col-md-4 text-end">
            <a href="{{ route('courses.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-2"></i>Back to Courses
            </a>
        </div>
    </div>

    <form id="courseForm" enctype="multipart/form-data">
        @csrf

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
                            <input type="text" class="form-control" id="title" name="title" required>
                            <div class="form-text">Enter a compelling title for your course</div>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Course Description *</label>
                            <textarea class="form-control" id="description" name="description" rows="4" required></textarea>
                            <div class="form-text">Provide a detailed description of what students will learn</div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="category" class="form-label">Category *</label>
                                    <select class="form-select" id="category" name="category" required>
                                        <option value="">Select Category</option>
                                        @foreach($categories as $key => $value)
                                            <option value="{{ $key }}">{{ $value }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="difficulty_level" class="form-label">Difficulty Level *</label>
                                    <select class="form-select" id="difficulty_level" name="difficulty_level" required>
                                        <option value="">Select Level</option>
                                        <option value="beginner">Beginner</option>
                                        <option value="intermediate">Intermediate</option>
                                        <option value="advanced">Advanced</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="instructor_name" class="form-label">Instructor Name</label>
                                    <input type="text" class="form-control" id="instructor_name" name="instructor_name">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label for="price" class="form-label">Price ($)</label>
                                    <input type="number" class="form-control" id="price" name="price" min="0" step="0.01">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label for="duration_hours" class="form-label">Duration (Hours)</label>
                                    <input type="number" class="form-control" id="duration_hours" name="duration_hours" min="1">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- File Uploads -->
                    <div class="col-md-4">
                        <!-- Course Thumbnail -->
                        <div class="mb-3">
                            <label for="thumbnail" class="form-label">Course Thumbnail</label>
                            <div class="file-upload-area" id="thumbnailUploadArea">
                                <i class="fas fa-image fa-2x text-muted mb-2"></i>
                                <p class="mb-2">Click or drag image here</p>
                                <small class="text-muted">Max size: 5MB (JPEG, PNG, JPG, GIF)</small>
                                <input type="file" class="d-none" id="thumbnail" name="thumbnail" accept="image/*">
                            </div>
                            <div class="mt-2">
                                <button type="button" class="btn btn-outline-primary btn-sm" id="chooseThumbnailBtn">
                                    <i class="fas fa-folder-open me-1"></i>Choose Image File
                                </button>
                            </div>
                            <div id="thumbnailPreview" class="mt-2"></div>
                        </div>

                        <!-- Feature Video -->
                        <div class="mb-3">
                            <label for="feature_video" class="form-label">Feature Video</label>
                            <div class="file-upload-area" id="videoUploadArea">
                                <i class="fas fa-video fa-2x text-muted mb-2"></i>
                                <p class="mb-2">Click or drag video here</p>
                                <small class="text-muted">Max size: 100MB (MP4, MOV, AVI, WMV)</small>
                                <input type="file" class="d-none" id="feature_video" name="feature_video" accept="video/*">
                            </div>
                            <div class="mt-2">
                                <button type="button" class="btn btn-outline-primary btn-sm" id="chooseVideoBtn">
                                    <i class="fas fa-folder-open me-1"></i>Choose Video File
                                </button>
                            </div>
                            <div id="videoPreview" class="mt-2"></div>
                            <div class="progress mt-2 d-none" id="videoUploadProgress">
                                <div class="progress-bar" role="progressbar" style="width: 0%"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Additional Fields -->
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="learning_objectives" class="form-label">Learning Objectives</label>
                            <textarea class="form-control" id="learning_objectives" name="learning_objectives" rows="3"></textarea>
                            <div class="form-text">What will students achieve after completing this course?</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="prerequisites" class="form-label">Prerequisites</label>
                            <textarea class="form-control" id="prerequisites" name="prerequisites" rows="3"></textarea>
                            <div class="form-text">What should students know before taking this course?</div>
                        </div>
                    </div>
                </div>

                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="is_published" name="is_published" value="1">
                    <label class="form-check-label" for="is_published">
                        Publish course immediately
                    </label>
                </div>
            </div>
        </div>

        <!-- Course Modules Section -->
        <div class="card mb-4">
            <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-layer-group me-2"></i>Course Modules
                </h5>
                <button type="button" class="btn btn-light btn-sm" id="addModuleBtn">
                    <i class="fas fa-plus me-1"></i>Add Module
                </button>
            </div>
            <div class="card-body">
                <div id="modulesContainer">
                    <div class="text-center text-muted py-4" id="noModulesMessage">
                        <i class="fas fa-layer-group fa-3x mb-3"></i>
                        <h5>No Modules Added Yet</h5>
                        <p>Click "Add Module" to start building your course structure</p>
                    </div>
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
                <button type="submit" class="btn btn-primary" id="publishBtn">
                    <i class="fas fa-rocket me-1"></i>Create & Publish Course
                </button>
            </div>
        </div>
    </form>
</div>

<!-- Module Template -->
<template id="moduleTemplate">
    <div class="module-card card mb-3">
        <div class="card-header d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center">
                <i class="fas fa-grip-vertical text-muted me-2 drag-handle" style="cursor: move;"></i>
                <h6 class="mb-0 module-title">Module Title</h6>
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
            <div class="row">
                <div class="col-md-8">
                    <div class="mb-3">
                        <label class="form-label">Module Title *</label>
                        <input type="text" class="form-control module-title-input" name="modules[INDEX][title]" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Module Description</label>
                        <textarea class="form-control" name="modules[INDEX][description]" rows="2"></textarea>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label class="form-label">Duration (Minutes)</label>
                        <input type="number" class="form-control" name="modules[INDEX][estimated_duration_minutes]" min="1">
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="modules[INDEX][is_free_preview]" value="1">
                        <label class="form-check-label">Free Preview</label>
                    </div>
                </div>
            </div>

            <!-- Learning Outcomes -->
            <div class="mb-3">
                <label class="form-label">Learning Outcomes</label>
                <textarea class="form-control" name="modules[INDEX][learning_outcomes]" rows="2"></textarea>
                <div class="form-text">What will students learn in this module?</div>
            </div>

            <!-- Module Contents -->
            <div class="contents-section">
                <h6 class="text-muted mb-3">
                    <i class="fas fa-file-alt me-1"></i>Module Contents
                </h6>
                <div class="contents-container">
                    <div class="text-center text-muted py-3 no-contents-message">
                        <i class="fas fa-file-alt fa-2x mb-2"></i>
                        <p>No content added yet. Click "Add Content" to get started.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<!-- Content Item Templates -->
<template id="textContentTemplate">
    <div class="content-item card mb-2">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <div class="d-flex align-items-center">
                    <div class="content-type-icon content-type-text">
                        <i class="fas fa-align-left"></i>
                    </div>
                    <h6 class="mb-0 content-title">Text Content</h6>
                </div>
                <div>
                    <button type="button" class="btn btn-outline-secondary btn-sm toggle-content">
                        <i class="fas fa-chevron-up"></i>
                    </button>
                    <button type="button" class="btn btn-outline-danger btn-sm remove-content">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </div>
            <div class="content-form">
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Content Title *</label>
                            <input type="text" class="form-control content-title-input" required>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label class="form-label">Reading Time (Minutes)</label>
                            <input type="number" class="form-control" min="1">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-check mt-4">
                            <input class="form-check-input" type="checkbox" checked>
                            <label class="form-check-label">Mandatory</label>
                        </div>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <input type="text" class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label">Text Content *</label>
                    <textarea class="form-control" rows="5" required></textarea>
                </div>
            </div>
        </div>
    </div>
</template>

<template id="videoContentTemplate">
    <div class="content-item card mb-2">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <div class="d-flex align-items-center">
                    <div class="content-type-icon content-type-video">
                        <i class="fas fa-play"></i>
                    </div>
                    <h6 class="mb-0 content-title">Video Content</h6>
                </div>
                <div>
                    <button type="button" class="btn btn-outline-secondary btn-sm toggle-content">
                        <i class="fas fa-chevron-up"></i>
                    </button>
                    <button type="button" class="btn btn-outline-danger btn-sm remove-content">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </div>
            <div class="content-form">
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Video Title *</label>
                            <input type="text" class="form-control content-title-input" required>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label class="form-label">Duration (Minutes)</label>
                            <input type="number" class="form-control" min="1">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-check mt-4">
                            <input class="form-check-input" type="checkbox" checked>
                            <label class="form-check-label">Mandatory</label>
                        </div>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <input type="text" class="form-control">
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Upload Video File</label>
                            <div class="file-upload-area video-upload">
                                <i class="fas fa-video fa-2x text-muted mb-2"></i>
                                <p class="mb-1">Click or drag video here</p>
                                <small class="text-muted">Max: 200MB (MP4, MOV, AVI, WMV)</small>
                                <input type="file" class="d-none video-file-input" accept="video/*">
                            </div>
                            <div class="video-preview mt-2"></div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Or Video URL</label>
                            <input type="url" class="form-control video-url-input" placeholder="https://example.com/video.mp4">
                            <div class="form-text">External video URL (YouTube, Vimeo, etc.)</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<template id="imageContentTemplate">
    <div class="content-item card mb-2">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <div class="d-flex align-items-center">
                    <div class="content-type-icon content-type-image">
                        <i class="fas fa-image"></i>
                    </div>
                    <h6 class="mb-0 content-title">Image Content</h6>
                </div>
                <div>
                    <button type="button" class="btn btn-outline-secondary btn-sm toggle-content">
                        <i class="fas fa-chevron-up"></i>
                    </button>
                    <button type="button" class="btn btn-outline-danger btn-sm remove-content">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </div>
            <div class="content-form">
                <div class="row">
                    <div class="col-md-8">
                        <div class="mb-3">
                            <label class="form-label">Image Title *</label>
                            <input type="text" class="form-control content-title-input" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <input type="text" class="form-control">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-check mt-4">
                            <input class="form-check-input" type="checkbox" checked>
                            <label class="form-check-label">Mandatory</label>
                        </div>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Upload Image *</label>
                    <div class="file-upload-area image-upload">
                        <i class="fas fa-image fa-2x text-muted mb-2"></i>
                        <p class="mb-1">Click or drag image here</p>
                        <small class="text-muted">Max: 10MB (JPEG, PNG, JPG, GIF, WebP)</small>
                        <input type="file" class="d-none image-file-input" accept="image/*" required>
                    </div>
                    <div class="image-preview mt-2"></div>
                </div>
            </div>
        </div>
    </div>
</template>

<template id="linkContentTemplate">
    <div class="content-item card mb-2">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <div class="d-flex align-items-center">
                    <div class="content-type-icon content-type-link">
                        <i class="fas fa-link"></i>
                    </div>
                    <h6 class="mb-0 content-title">Link Content</h6>
                </div>
                <div>
                    <button type="button" class="btn btn-outline-secondary btn-sm toggle-content">
                        <i class="fas fa-chevron-up"></i>
                    </button>
                    <button type="button" class="btn btn-outline-danger btn-sm remove-content">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </div>
            <div class="content-form">
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Link Title *</label>
                            <input type="text" class="form-control content-title-input" required>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label class="form-label">Reading Time (Minutes)</label>
                            <input type="number" class="form-control" min="1">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-check mt-4">
                            <input class="form-check-input" type="checkbox" checked>
                            <label class="form-check-label">Mandatory</label>
                        </div>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <input type="text" class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label">External URL *</label>
                    <input type="url" class="form-control" placeholder="https://example.com" required>
                    <div class="form-text">Enter the complete URL including http:// or https://</div>
                </div>
            </div>
        </div>
    </div>
</template>

<!-- Content Type Selection Modal -->
<div class="modal fade" id="contentTypeModal" tabindex="-1">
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
{{-- 
@push('scripts')
<script>
// Course creation form JavaScript with proper URLs
const COURSE_STORE_URL = '{{ route("api.courses.store") }}';
const COURSE_INDEX_URL = '{{ route("courses.index") }}';

$(document).ready(function() {
    // Add event handlers for choose file buttons
    $('#chooseThumbnailBtn').on('click', function(e) {
        e.preventDefault();
        console.log('Choose Thumbnail button clicked');
        $('#thumbnail').click();
    });

    $('#chooseVideoBtn').on('click', function(e) {
        e.preventDefault();
        console.log('Choose Video button clicked');
        $('#feature_video').click();
    });

    // Add file change handlers to show selected file info
    $('#thumbnail').on('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            console.log('Thumbnail file selected:', file.name);
            $('#chooseThumbnailBtn').removeClass('btn-outline-primary').addClass('btn-success');
            $('#chooseThumbnailBtn').html('<i class="fas fa-check me-1"></i>Image Selected: ' + file.name);
        } else {
            $('#chooseThumbnailBtn').removeClass('btn-success').addClass('btn-outline-primary');
            $('#chooseThumbnailBtn').html('<i class="fas fa-folder-open me-1"></i>Choose Image File');
        }
    });

    $('#feature_video').on('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            console.log('Video file selected:', file.name);
            $('#chooseVideoBtn').removeClass('btn-outline-primary').addClass('btn-success');
            $('#chooseVideoBtn').html('<i class="fas fa-check me-1"></i>Video Selected: ' + file.name);
        } else {
            $('#chooseVideoBtn').removeClass('btn-success').addClass('btn-outline-primary');
            $('#chooseVideoBtn').html('<i class="fas fa-folder-open me-1"></i>Choose Video File');
        }
    });

    // Override the submitCourseData function to use correct URLs
    if (typeof CourseFormManager !== 'undefined') {
        CourseFormManager.prototype.submitCourseData = function(formData) {
            showLoading();

            $.ajax({
                url: COURSE_STORE_URL,
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: (response) => {
                    hideLoading();
                    if (response.success) {
                        showFlashMessage(response.message, 'success');

                        // Redirect after delay
                        setTimeout(() => {
                            if (response.redirect) {
                                window.location.href = response.redirect;
                            } else {
                                window.location.href = COURSE_INDEX_URL;
                            }
                        }, 2000);
                    }
                },
                error: function(xhr) {
                    hideLoading();
                    // Error handling is done globally
                }
            });
        };
    }
});
</script>
<script src="{{ asset('js/course-form.js') }}"></script>
@endpush --}}


@push('scripts')
<script>
$(document).ready(function () {

    // ✅ Thumbnail upload trigger
    $('#chooseThumbnailBtn').on('click', function (e) {
        e.preventDefault();
        console.log('Thumbnail choose clicked');
        // Direct trigger for file input
        document.getElementById('thumbnail').click();
    });

    // ✅ Video upload trigger
    $('#chooseVideoBtn').on('click', function (e) {
        e.preventDefault();
        console.log('Video choose clicked');
        document.getElementById('feature_video').click();
    });

    // ✅ Preview for selected thumbnail
    $('#thumbnail').on('change', function (e) {
        const file = e.target.files[0];
        if (file) {
            console.log('Thumbnail selected:', file.name);
            $('#chooseThumbnailBtn')
                .removeClass('btn-outline-primary')
                .addClass('btn-success')
                .html('<i class="fas fa-check me-1"></i>Selected: ' + file.name);

            // Optional image preview
            const reader = new FileReader();
            reader.onload = function (ev) {
                $('#thumbnailPreview').html(`<img src="${ev.target.result}" class="img-fluid rounded shadow-sm mt-2" width="100%">`);
            };
            reader.readAsDataURL(file);
        } else {
            $('#chooseThumbnailBtn')
                .removeClass('btn-success')
                .addClass('btn-outline-primary')
                .html('<i class="fas fa-folder-open me-1"></i>Choose Image File');
            $('#thumbnailPreview').html('');
        }
    });

    // ✅ Preview for selected video
    $('#feature_video').on('change', function (e) {
        const file = e.target.files[0];
        if (file) {
            console.log('Video selected:', file.name);
            $('#chooseVideoBtn')
                .removeClass('btn-outline-primary')
                .addClass('btn-success')
                .html('<i class="fas fa-check me-1"></i>Selected: ' + file.name);

            const videoURL = URL.createObjectURL(file);
            $('#videoPreview').html(`<video controls width="100%" class="rounded mt-2"><source src="${videoURL}"></video>`);
        } else {
            $('#chooseVideoBtn')
                .removeClass('btn-success')
                .addClass('btn-outline-primary')
                .html('<i class="fas fa-folder-open me-1"></i>Choose Video File');
            $('#videoPreview').html('');
        }
    });

    // ✅ Submit function (unchanged logic)
    const COURSE_STORE_URL = '{{ route("api.courses.store") }}';
    const COURSE_INDEX_URL = '{{ route("courses.index") }}';

    if (typeof CourseFormManager !== 'undefined') {
        CourseFormManager.prototype.submitCourseData = function (formData) {
            showLoading();
            $.ajax({
                url: COURSE_STORE_URL,
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: (response) => {
                    hideLoading();
                    if (response.success) {
                        showFlashMessage(response.message, 'success');
                        setTimeout(() => {
                            if (response.redirect) {
                                window.location.href = response.redirect;
                            } else {
                                window.location.href = COURSE_INDEX_URL;
                            }
                        }, 2000);
                    }
                },
                error: function (xhr) {
                    hideLoading();
                    console.error(xhr.responseText);
                }
            });
        };
    }

});
</script>
<script src="{{ asset('js/course-form.js') }}"></script>
@endpush
