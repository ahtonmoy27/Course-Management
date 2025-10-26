$(document).ready(function () {

    // ✅ Thumbnail upload
    $('#chooseThumbnailBtn').on('click', function () {
        document.getElementById('thumbnail').click();
    });

    $('#thumbnail').on('change', function (e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function (ev) {
                $('#thumbnailPreview').html(`<img src="${ev.target.result}" class="img-fluid rounded shadow-sm" width="200">`);
            };
            reader.readAsDataURL(file);
        }
    });

    // ✅ Video upload
    $('#chooseVideoBtn').on('click', function () {
        document.getElementById('feature_video').click();
    });

    $('#feature_video').on('change', function (e) {
        const file = e.target.files[0];
        if (file) {
            const videoURL = URL.createObjectURL(file);
            $('#videoPreview').html(`<video controls width="250" class="rounded"><source src="${videoURL}"></video>`);
        }
    });

    // ✅ Add new module
    $('#addModuleBtn').on('click', function () {
        const moduleIndex = $('.module-item').length;
        const moduleHTML = `
            <div class="card mb-3 shadow-sm module-item" data-module-index="${moduleIndex}">
                <div class="card-header bg-light d-flex justify-content-between align-items-center">
                    <strong>Module ${moduleIndex + 1}</strong>
                    <button type="button" class="btn btn-sm btn-danger remove-module-btn"><i class="fas fa-trash"></i></button>
                </div>
                <div class="card-body">
                    <input type="text" name="modules[${moduleIndex}][title]" class="form-control mb-2" placeholder="Module Title" required>
                    <textarea name="modules[${moduleIndex}][description]" class="form-control" rows="2" placeholder="Module Description"></textarea>
                    <div class="mt-3 content-container"></div>
                    <button type="button" class="btn btn-outline-success btn-sm add-content-btn mt-2"><i class="fas fa-plus-circle me-1"></i>Add Content</button>
                </div>
            </div>`;
        $('#modulesContainer').append(moduleHTML);
    });

    // ✅ Remove module
    $(document).on('click', '.remove-module-btn', function () {
        $(this).closest('.module-item').remove();
    });

    // ✅ Add content
    $(document).on('click', '.add-content-btn', function () {
        const module = $(this).closest('.module-item');
        const moduleIndex = module.data('module-index');
        const contentIndex = module.find('.content-item').length;
        const contentHTML = `
            <div class="border rounded p-3 mb-2 content-item">
                <input type="text" name="modules[${moduleIndex}][contents][${contentIndex}][title]" class="form-control mb-2" placeholder="Content Title">
                <select name="modules[${moduleIndex}][contents][${contentIndex}][type]" class="form-select mb-2">
                    <option value="text">Text</option>
                    <option value="video">Video</option>
                    <option value="image">Image</option>
                    <option value="link">Link</option>
                </select>
                <textarea name="modules[${moduleIndex}][contents][${contentIndex}][body]" class="form-control mb-2" rows="2" placeholder="Content body"></textarea>
                <button type="button" class="btn btn-danger btn-sm remove-content-btn"><i class="fas fa-times"></i> Remove</button>
            </div>`;
        module.find('.content-container').append(contentHTML);
    });

    // ✅ Remove content
    $(document).on('click', '.remove-content-btn', function () {
        $(this).closest('.content-item').remove();
    });

    // ✅ Submit form (AJAX PUT)
    $('#courseEditForm').on('submit', function (e) {
        e.preventDefault();
        const form = $(this);
        const courseId = form.data('course-id');
        const formData = new FormData(this);
        formData.append('_method', 'PUT');

        $.ajax({
            url: `/api/courses/${courseId}`,
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: (response) => {
                alert('✅ Course updated successfully!');
                window.location.href = `/courses/${courseId}`;
            },
            error: (xhr) => {
                console.error(xhr.responseText);
                alert('❌ Error updating course.');
            }
        });
    });
});
