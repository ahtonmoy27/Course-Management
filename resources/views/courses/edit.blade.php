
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
