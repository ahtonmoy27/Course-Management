/**
 * Course Creation Form JavaScript
 * Handles dynamic module and content creation, file uploads, and form validation
 */

class CourseFormManager {
    constructor() {
        this.moduleIndex = 0;
        this.contentIndex = 0;
        this.currentTargetModule = null;
        this.uploadedFiles = new Map();

        this.init();
    }

    init() {
        this.bindEvents();
        this.initializeFileUploads();
        this.initializeSortable();
    }

    bindEvents() {
        // Module management
        $('#addModuleBtn').on('click', () => this.addModule());
        $(document).on('click', '.remove-module', (e) => this.removeModule(e));
        $(document).on('click', '.toggle-module', (e) => this.toggleModule(e));
        $(document).on('input', '.module-title-input', (e) => this.updateModuleTitle(e));

        // Content management
        $(document).on('click', '.add-content-btn', (e) => this.showContentTypeModal(e));
        $(document).on('click', '.content-type-btn', (e) => this.addContent(e));
        $(document).on('click', '.remove-content', (e) => this.removeContent(e));
        $(document).on('click', '.toggle-content', (e) => this.toggleContent(e));
        $(document).on('input', '.content-title-input', (e) => this.updateContentTitle(e));

        // Form submission
        $('#courseForm').on('submit', (e) => this.submitForm(e));
        $('#saveDraftBtn').on('click', (e) => this.saveDraft(e));

        // File upload events
        $(document).on('change', '.video-file-input, .image-file-input', (e) => this.handleContentFileUpload(e));
        $(document).on('input', '.video-url-input', (e) => this.handleVideoUrlInput(e));

        // Content file upload area clicks (using event delegation)
        $(document).on('click', '.video-upload, .image-upload', (e) => {
            e.preventDefault();
            e.stopPropagation();
            const $uploadArea = $(e.currentTarget);
            const isVideo = $uploadArea.hasClass('video-upload');
            const inputClass = isVideo ? '.video-file-input' : '.image-file-input';
            const $input = $uploadArea.find(inputClass);
            console.log(`Global click handler: ${isVideo ? 'Video' : 'Image'} upload area clicked`);
            if ($input.length) {
                $input.click();
            }
        });

        // Choose file button clicks
        $(document).on('click', '.choose-video-file', (e) => {
            e.preventDefault();
            e.stopPropagation();
            const $contentItem = $(e.target).closest('.content-item');
            const $input = $contentItem.find('.video-file-input');
            console.log('Choose Video File button clicked');
            if ($input.length) {
                $input.click();
            }
        });

        $(document).on('click', '.choose-image-file', (e) => {
            e.preventDefault();
            e.stopPropagation();
            const $contentItem = $(e.target).closest('.content-item');
            const $input = $contentItem.find('.image-file-input');
            console.log('Choose Image File button clicked');
            if ($input.length) {
                $input.click();
            }
        });
    }

    initializeFileUploads() {
        // Course thumbnail upload
        this.setupFileUpload('#thumbnailUploadArea', '#thumbnail', 'image', (file, preview) => {
            this.showImagePreview(file, '#thumbnailPreview');
        });

        // Feature video upload
        this.setupFileUpload('#videoUploadArea', '#feature_video', 'video', (file, preview) => {
            this.showVideoPreview(file, '#videoPreview');
        });
    }

    setupFileUpload(areaSelector, inputSelector, type, callback) {
        const $area = $(areaSelector);
        const $input = $(inputSelector);

        // Click to select file
        $area.on('click', () => $input.click());

        // Drag and drop
        $area.on('dragover dragenter', (e) => {
            e.preventDefault();
            e.stopPropagation();
            $area.addClass('dragover');
        });

        $area.on('dragleave dragend', (e) => {
            e.preventDefault();
            e.stopPropagation();
            $area.removeClass('dragover');
        });

        $area.on('drop', (e) => {
            e.preventDefault();
            e.stopPropagation();
            $area.removeClass('dragover');

            const files = e.originalEvent.dataTransfer.files;
            if (files.length > 0) {
                $input[0].files = files;
                $input.trigger('change');
            }
        });

        // File selection
        $input.on('change', (e) => {
            const file = e.target.files[0];
            if (file) {
                if (this.validateFile(file, type)) {
                    callback(file, areaSelector + 'Preview');
                } else {
                    $input.val('');
                }
            }
        });
    }

    validateFile(file, type) {
        const maxSizes = {
            image: 5 * 1024 * 1024, // 5MB
            video: 200 * 1024 * 1024, // 200MB
            document: 50 * 1024 * 1024 // 50MB
        };

        const allowedTypes = {
            image: ['image/jpeg', 'image/png', 'image/jpg', 'image/gif', 'image/webp'],
            video: ['video/mp4', 'video/mov', 'video/avi', 'video/wmv'],
            document: ['application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document']
        };

        if (!allowedTypes[type].includes(file.type)) {
            showFlashMessage(`Invalid file type. Please select a valid ${type} file.`, 'error');
            return false;
        }

        if (file.size > maxSizes[type]) {
            showFlashMessage(`File size too large. Maximum size for ${type} is ${formatFileSize(maxSizes[type])}.`, 'error');
            return false;
        }

        return true;
    }

    showImagePreview(file, containerSelector) {
        const reader = new FileReader();
        reader.onload = (e) => {
            $(containerSelector).html(`
                <div class="position-relative d-inline-block">
                    <img src="${e.target.result}" class="img-thumbnail" style="max-width: 200px; max-height: 150px;">
                    <button type="button" class="btn btn-danger btn-sm position-absolute top-0 end-0 m-1 remove-preview">
                        <i class="fas fa-times"></i>
                    </button>
                    <div class="text-center mt-1">
                        <small class="text-muted">${file.name} (${formatFileSize(file.size)})</small>
                    </div>
                </div>
            `);
        };
        reader.readAsDataURL(file);

        // Remove preview event
        $(document).on('click', `${containerSelector} .remove-preview`, () => {
            $(containerSelector).empty();
            if (containerSelector === '#thumbnailPreview') {
                $('#thumbnail').val('');
            }
        });
    }

    showVideoPreview(file, containerSelector) {
        $(containerSelector).html(`
            <div class="d-flex align-items-center p-2 bg-light rounded">
                <i class="fas fa-video text-primary me-2"></i>
                <div class="flex-grow-1">
                    <small class="d-block fw-bold">${file.name}</small>
                    <small class="text-muted">${formatFileSize(file.size)}</small>
                </div>
                <button type="button" class="btn btn-danger btn-sm remove-preview">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        `);

        // Remove preview event
        $(document).on('click', `${containerSelector} .remove-preview`, () => {
            $(containerSelector).empty();
            $('#feature_video').val('');
        });
    }

    addModule() {
        const moduleHtml = this.getModuleTemplate(this.moduleIndex);
        $('#modulesContainer').append(moduleHtml);
        $('#noModulesMessage').hide();

        // Focus on title input
        $(`.module-card[data-index="${this.moduleIndex}"] .module-title-input`).focus();

        this.moduleIndex++;
        this.updateModuleIndices();
    }

    removeModule(e) {
        const $module = $(e.target).closest('.module-card');
        const moduleTitle = $module.find('.module-title-input').val() || 'Untitled Module';

        if (confirm(`Are you sure you want to remove "${moduleTitle}" and all its content?`)) {
            $module.fadeOut(300, function() {
                $(this).remove();
                if ($('.module-card').length === 0) {
                    $('#noModulesMessage').show();
                }
            });
        }
    }

    toggleModule(e) {
        const $btn = $(e.target).closest('.toggle-module');
        const $body = $btn.closest('.module-card').find('.module-body');
        const $icon = $btn.find('i');

        $body.slideToggle(300);
        $icon.toggleClass('fa-chevron-up fa-chevron-down');
    }

    updateModuleTitle(e) {
        const title = $(e.target).val() || 'Untitled Module';
        $(e.target).closest('.module-card').find('.module-title').text(title);
    }

    showContentTypeModal(e) {
        this.currentTargetModule = $(e.target).closest('.module-card');
        $('#contentTypeModal').modal('show');
    }

    addContent(e) {
        const contentType = $(e.target).closest('.content-type-btn').data('type');
        const moduleIndex = this.currentTargetModule.data('index');

        const contentHtml = this.getContentTemplate(contentType, moduleIndex, this.contentIndex);
        const $container = this.currentTargetModule.find('.contents-container');

        $container.find('.no-contents-message').hide();
        $container.append(contentHtml);

        // Initialize file uploads for content
        this.initializeContentFileUploads($container.find('.content-item').last());

        // Focus on title input
        $container.find('.content-item').last().find('.content-title-input').focus();

        $('#contentTypeModal').modal('hide');
        this.contentIndex++;
    }

    removeContent(e) {
        const $content = $(e.target).closest('.content-item');
        const contentTitle = $content.find('.content-title-input').val() || 'Untitled Content';

        if (confirm(`Are you sure you want to remove "${contentTitle}"?`)) {
            const $container = $content.closest('.contents-container');
            $content.fadeOut(300, function() {
                $(this).remove();
                if ($container.find('.content-item').length === 0) {
                    $container.find('.no-contents-message').show();
                }
            });
        }
    }

    toggleContent(e) {
        const $btn = $(e.target).closest('.toggle-content');
        const $form = $btn.closest('.content-item').find('.content-form');
        const $icon = $btn.find('i');

        $form.slideToggle(300);
        $icon.toggleClass('fa-chevron-up fa-chevron-down');
    }

    updateContentTitle(e) {
        const title = $(e.target).val() || 'Untitled Content';
        $(e.target).closest('.content-item').find('.content-title').text(title);
    }

    initializeContentFileUploads($contentItem) {
        const $videoUpload = $contentItem.find('.video-upload');
        const $imageUpload = $contentItem.find('.image-upload');

        if ($videoUpload.length) {
            this.setupContentFileUpload($videoUpload, 'video');
        }

        if ($imageUpload.length) {
            this.setupContentFileUpload($imageUpload, 'image');
        }
    }

    setupContentFileUpload($uploadArea, type) {
        const $input = $uploadArea.find(`.${type}-file-input`);

        // Click to select file with debugging
        $uploadArea.on('click', (e) => {
            e.preventDefault();
            e.stopPropagation();
            console.log(`Clicking ${type} upload area, triggering file input`);
            $input.click();
        });

        // Drag and drop
        $uploadArea.on('dragover dragenter', (e) => {
            e.preventDefault();
            e.stopPropagation();
            $uploadArea.addClass('dragover');
        });

        $uploadArea.on('dragleave dragend', (e) => {
            e.preventDefault();
            e.stopPropagation();
            $uploadArea.removeClass('dragover');
        });

        $uploadArea.on('drop', (e) => {
            e.preventDefault();
            e.stopPropagation();
            $uploadArea.removeClass('dragover');

            const files = e.originalEvent.dataTransfer.files;
            if (files.length > 0) {
                $input[0].files = files;
                $input.trigger('change');
            }
        });
    }

    handleContentFileUpload(e) {
        const file = e.target.files[0];
        if (!file) return;

        const $input = $(e.target);
        const $contentItem = $input.closest('.content-item');
        const $preview = $contentItem.find('.video-preview, .image-preview');

        const fileType = $input.hasClass('video-file-input') ? 'video' : 'image';

        if (this.validateFile(file, fileType)) {
            if (fileType === 'video') {
                this.showContentVideoPreview(file, $preview);
            } else {
                this.showContentImagePreview(file, $preview);
            }
        } else {
            $input.val('');
        }
    }

    showContentVideoPreview(file, $preview) {
        $preview.html(`
            <div class="d-flex align-items-center p-2 bg-light rounded">
                <i class="fas fa-video text-primary me-2"></i>
                <div class="flex-grow-1">
                    <small class="d-block fw-bold">${file.name}</small>
                    <small class="text-muted">${formatFileSize(file.size)}</small>
                </div>
                <button type="button" class="btn btn-danger btn-sm remove-content-preview">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        `);
    }

    showContentImagePreview(file, $preview) {
        const reader = new FileReader();
        reader.onload = (e) => {
            $preview.html(`
                <div class="position-relative d-inline-block">
                    <img src="${e.target.result}" class="img-thumbnail" style="max-width: 150px; max-height: 100px;">
                    <button type="button" class="btn btn-danger btn-sm position-absolute top-0 end-0 m-1 remove-content-preview">
                        <i class="fas fa-times"></i>
                    </button>
                    <div class="text-center mt-1">
                        <small class="text-muted">${file.name}</small>
                    </div>
                </div>
            `);
        };
        reader.readAsDataURL(file);
    }

    handleVideoUrlInput(e) {
        const url = $(e.target).val();
        const $contentItem = $(e.target).closest('.content-item');
        const $fileInput = $contentItem.find('.video-file-input');

        // Clear file input if URL is provided
        if (url.trim()) {
            $fileInput.val('');
            $contentItem.find('.video-preview').empty();
        }
    }

    updateModuleIndices() {
        $('.module-card').each((index, element) => {
            $(element).attr('data-index', index);
            $(element).find('input, textarea, select').each((i, input) => {
                const name = $(input).attr('name');
                if (name && name.includes('modules[')) {
                    const newName = name.replace(/modules\[\d+\]/, `modules[${index}]`);
                    $(input).attr('name', newName);
                }
            });
        });
    }

    initializeSortable() {
        // Module sorting
        if (typeof Sortable !== 'undefined') {
            Sortable.create(document.getElementById('modulesContainer'), {
                handle: '.drag-handle',
                animation: 150,
                onEnd: () => this.updateModuleIndices()
            });
        }
    }

    saveDraft(e) {
        e.preventDefault();
        $('#is_published').prop('checked', false);
        this.submitForm(e, true);
    }

    submitForm(e, isDraft = false) {
        e.preventDefault();

        if (!this.validateForm()) {
            return;
        }

        const formData = new FormData();
        const collectedData = this.collectFormData();

        // Add course basic data
        Object.keys(collectedData.course).forEach(key => {
            if (collectedData.course[key] !== null && collectedData.course[key] !== '') {
                formData.append(key, collectedData.course[key]);
            }
        });

        // Add file uploads
        const thumbnailFile = $('#thumbnail')[0].files[0];
        if (thumbnailFile) {
            formData.append('thumbnail', thumbnailFile);
        }

        const videoFile = $('#feature_video')[0].files[0];
        if (videoFile) {
            formData.append('feature_video', videoFile);
        }

        // Add modules data
        formData.append('modules', JSON.stringify(collectedData.modules));

        // Add content files
        let fileIndex = 0;
        $('.module-card').each((moduleIndex, moduleElement) => {
            const $module = $(moduleElement);

            $module.find('.content-item').each((contentIndex, contentElement) => {
                const $content = $(contentElement);

                // Handle video files
                const videoFile = $content.find('.video-file-input')[0];
                if (videoFile && videoFile.files[0]) {
                    console.log(`Adding video file for module ${moduleIndex}, content ${contentIndex}:`, videoFile.files[0].name);
                    formData.append(`content_files[${fileIndex}]`, videoFile.files[0]);
                    formData.append(`content_file_data[${fileIndex}][module_index]`, moduleIndex);
                    formData.append(`content_file_data[${fileIndex}][content_index]`, contentIndex);
                    formData.append(`content_file_data[${fileIndex}][type]`, 'video');
                    fileIndex++;
                }

                // Handle image files
                const imageFile = $content.find('.image-file-input')[0];
                if (imageFile && imageFile.files[0]) {
                    console.log(`Adding image file for module ${moduleIndex}, content ${contentIndex}:`, imageFile.files[0].name);
                    formData.append(`content_files[${fileIndex}]`, imageFile.files[0]);
                    formData.append(`content_file_data[${fileIndex}][module_index]`, moduleIndex);
                    formData.append(`content_file_data[${fileIndex}][content_index]`, contentIndex);
                    formData.append(`content_file_data[${fileIndex}][type]`, 'image');
                    fileIndex++;
                }
            });
        });

        console.log(`Total content files to upload: ${fileIndex}`);        // Submit via AJAX
        this.submitCourseData(formData);
    }

    validateForm() {
        const requiredFields = ['title', 'description', 'category', 'difficulty_level'];
        let isValid = true;

        requiredFields.forEach(field => {
            const $field = $(`#${field}`);
            if (!$field.val().trim()) {
                $field.addClass('is-invalid');
                isValid = false;
            } else {
                $field.removeClass('is-invalid');
            }
        });

        // Validate modules
        if ($('.module-card').length === 0) {
            showFlashMessage('Please add at least one module to your course.', 'warning');
            isValid = false;
        } else {
            $('.module-card').each((index, element) => {
                const $title = $(element).find('.module-title-input');
                if (!$title.val().trim()) {
                    $title.addClass('is-invalid');
                    isValid = false;
                } else {
                    $title.removeClass('is-invalid');
                }
            });
        }

        // Validate content
        $('.content-item').each((index, element) => {
            const $title = $(element).find('.content-title-input');
            if (!$title.val().trim()) {
                $title.addClass('is-invalid');
                isValid = false;
            } else {
                $title.removeClass('is-invalid');
            }
        });

        if (!isValid) {
            showFlashMessage('Please fill in all required fields.', 'error');
        }

        return isValid;
    }

    collectFormData() {
        const courseData = {
            title: $('#title').val(),
            description: $('#description').val(),
            category: $('#category').val(),
            difficulty_level: $('#difficulty_level').val(),
            instructor_name: $('#instructor_name').val(),
            price: $('#price').val() || null,
            duration_hours: $('#duration_hours').val() || null,
            learning_objectives: $('#learning_objectives').val(),
            prerequisites: $('#prerequisites').val(),
            is_published: $('#is_published').is(':checked') ? 1 : 0
        };

        const modules = [];
        $('.module-card').each((index, element) => {
            const $module = $(element);
            const moduleData = {
                title: $module.find('.module-title-input').val(),
                description: $module.find('textarea[name*="[description]"]').val(),
                estimated_duration_minutes: $module.find('input[name*="[estimated_duration_minutes]"]').val() || null,
                is_free_preview: $module.find('input[name*="[is_free_preview]"]').is(':checked') ? 1 : 0,
                learning_outcomes: $module.find('textarea[name*="[learning_outcomes]"]').val(),
                contents: []
            };

            // Collect content data
            $module.find('.content-item').each((contentIndex, contentElement) => {
                const $content = $(contentElement);
                const contentType = this.getContentType($content);

                const contentData = {
                    title: $content.find('.content-title-input').val(),
                    description: $content.find('.content-form input[type="text"]').eq(1).val(),
                    content_type: contentType,
                    estimated_reading_time_minutes: $content.find('input[type="number"]').val() || null,
                    is_mandatory: $content.find('input[type="checkbox"]').is(':checked') ? 1 : 0
                };

                // Add type-specific data
                switch (contentType) {
                    case 'text':
                        contentData.text_content = $content.find('textarea').val();
                        break;
                    case 'video':
                        contentData.external_url = $content.find('.video-url-input').val();
                        // File upload would be handled separately
                        break;
                    case 'link':
                        contentData.external_url = $content.find('input[type="url"]').val();
                        break;
                }

                moduleData.contents.push(contentData);
            });

            modules.push(moduleData);
        });

        return { course: courseData, modules };
    }

    getContentType($content) {
        if ($content.find('.content-type-text').length) return 'text';
        if ($content.find('.content-type-video').length) return 'video';
        if ($content.find('.content-type-image').length) return 'image';
        if ($content.find('.content-type-link').length) return 'link';
        return 'text';
    }

    submitCourseData(formData) {
        showLoading();

        $.ajax({
            url: '/api/courses',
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
                            window.location.href = '/courses';
                        }
                    }, 2000);
                }
            },
            error: (xhr) => {
                hideLoading();
                // Error handling is done globally
            }
        });
    }

    getModuleTemplate(index) {
        return `
            <div class="module-card card mb-3 fade-in" data-index="${index}">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-grip-vertical text-muted me-2 drag-handle" style="cursor: move;"></i>
                        <h6 class="mb-0 module-title">New Module</h6>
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
                                <input type="text" class="form-control module-title-input" name="modules[${index}][title]" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Module Description</label>
                                <textarea class="form-control" name="modules[${index}][description]" rows="2"></textarea>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">Duration (Minutes)</label>
                                <input type="number" class="form-control" name="modules[${index}][estimated_duration_minutes]" min="1">
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="modules[${index}][is_free_preview]" value="1">
                                <label class="form-check-label">Free Preview</label>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Learning Outcomes</label>
                        <textarea class="form-control" name="modules[${index}][learning_outcomes]" rows="2"></textarea>
                        <div class="form-text">What will students learn in this module?</div>
                    </div>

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
        `;
    }

    getContentTemplate(type, moduleIndex, contentIndex) {
        const templates = {
            text: this.getTextContentTemplate(moduleIndex, contentIndex),
            video: this.getVideoContentTemplate(moduleIndex, contentIndex),
            image: this.getImageContentTemplate(moduleIndex, contentIndex),
            link: this.getLinkContentTemplate(moduleIndex, contentIndex)
        };

        return templates[type] || templates.text;
    }

    getTextContentTemplate(moduleIndex, contentIndex) {
        return `
            <div class="content-item card mb-2 fade-in">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div class="d-flex align-items-center">
                            <div class="content-type-icon content-type-text">
                                <i class="fas fa-align-left"></i>
                            </div>
                            <h6 class="mb-0 content-title">New Text Content</h6>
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
                            <textarea class="form-control" rows="5" required placeholder="Enter your text content here..."></textarea>
                        </div>
                    </div>
                </div>
            </div>
        `;
    }

    getVideoContentTemplate(moduleIndex, contentIndex) {
        return `
            <div class="content-item card mb-2 fade-in">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div class="d-flex align-items-center">
                            <div class="content-type-icon content-type-video">
                                <i class="fas fa-play"></i>
                            </div>
                            <h6 class="mb-0 content-title">New Video Content</h6>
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
                                    <div class="mt-2">
                                        <button type="button" class="btn btn-outline-primary btn-sm choose-video-file">
                                            <i class="fas fa-folder-open me-1"></i>Choose Video File
                                        </button>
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
        `;
    }

    getImageContentTemplate(moduleIndex, contentIndex) {
        return `
            <div class="content-item card mb-2 fade-in">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div class="d-flex align-items-center">
                            <div class="content-type-icon content-type-image">
                                <i class="fas fa-image"></i>
                            </div>
                            <h6 class="mb-0 content-title">New Image Content</h6>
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
                            <div class="mt-2">
                                <button type="button" class="btn btn-outline-primary btn-sm choose-image-file">
                                    <i class="fas fa-folder-open me-1"></i>Choose Image File
                                </button>
                            </div>
                            <div class="image-preview mt-2"></div>
                        </div>
                    </div>
                </div>
            </div>
        `;
    }

    getLinkContentTemplate(moduleIndex, contentIndex) {
        return `
            <div class="content-item card mb-2 fade-in">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div class="d-flex align-items-center">
                            <div class="content-type-icon content-type-link">
                                <i class="fas fa-link"></i>
                            </div>
                            <h6 class="mb-0 content-title">New Link Content</h6>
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
        `;
    }
}

// Initialize when document is ready
$(document).ready(function() {
    // Only initialize if not already initialized
    if (!window.courseFormManager) {
        window.courseFormManager = new CourseFormManager();
    }

    // Remove content file preview event handler
    $(document).on('click', '.remove-content-preview', function() {
        const $contentItem = $(this).closest('.content-item');
        $contentItem.find('.video-file-input, .image-file-input').val('');
        $(this).closest('.video-preview, .image-preview').empty();
    });
});
