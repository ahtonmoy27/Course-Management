<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCourseRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            // Course basic information
            'title' => 'required|string|max:255|min:3',
            'description' => 'required|string|min:10|max:5000',
            'category' => 'required|string|max:100',
            'difficulty_level' => 'required|in:beginner,intermediate,advanced',
            'instructor_name' => 'nullable|string|max:255',
            'price' => 'nullable|numeric|min:0|max:9999999.99',
            'duration_hours' => 'nullable|integer|min:1|max:1000',
            'learning_objectives' => 'nullable|string|max:2000',
            'prerequisites' => 'nullable|string|max:2000',
            'is_published' => 'boolean',

            // File uploads
            'feature_video' => 'nullable|file|mimes:mp4,mov,avi,wmv|max:102400', // 100MB
            'thumbnail' => 'nullable|file|mimes:jpeg,png,jpg,gif,webp|max:5120', // 5MB

            // Content files
            'content_files.*' => 'nullable|file|max:204800', // 200MB max for any content file
            'content_file_data.*.module_index' => 'required_with:content_files.*|integer|min:0',
            'content_file_data.*.content_index' => 'required_with:content_files.*|integer|min:0',
            'content_file_data.*.type' => 'required_with:content_files.*|in:video,image',

            // Modules validation
            'modules' => 'required|array|min:1',
            'modules.*.title' => 'required|string|max:255|min:3',
            'modules.*.description' => 'nullable|string|max:1000',
            'modules.*.estimated_duration_minutes' => 'nullable|integer|min:1|max:10080',
            'modules.*.is_free_preview' => 'boolean',
            'modules.*.learning_outcomes' => 'nullable|string|max:1000',

            // Contents validation
            'modules.*.contents' => 'nullable|array',
            'modules.*.contents.*.title' => 'required|string|max:255|min:3',
            'modules.*.contents.*.description' => 'nullable|string|max:500',
            'modules.*.contents.*.content_type' => 'required|in:text,video,image,document,link,quiz,assignment',
            'modules.*.contents.*.estimated_reading_time_minutes' => 'nullable|integer|min:1|max:1440',
            'modules.*.contents.*.is_mandatory' => 'boolean',

            // Content type specific validation
            'modules.*.contents.*.text_content' => 'required_if:modules.*.contents.*.content_type,text|string|min:10',
            'modules.*.contents.*.external_url' => 'required_if:modules.*.contents.*.content_type,link|nullable|url|max:2048',
            'modules.*.contents.*.quiz_questions' => 'required_if:modules.*.contents.*.content_type,quiz|array|min:1',
            'modules.*.contents.*.assignment_instructions' => 'required_if:modules.*.contents.*.content_type,assignment|string|min:10',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Course title is required.',
            'title.min' => 'Course title must be at least 3 characters.',
            'description.required' => 'Course description is required.',
            'description.min' => 'Course description must be at least 10 characters.',
            'category.required' => 'Please select a course category.',
            'difficulty_level.required' => 'Please select a difficulty level.',
            'feature_video.max' => 'Feature video file size cannot exceed 100MB.',
            'feature_video.mimes' => 'Feature video must be a video file (MP4, MOV, AVI, WMV).',
            'thumbnail.max' => 'Thumbnail file size cannot exceed 5MB.',
            'thumbnail.mimes' => 'Thumbnail must be an image file (JPEG, PNG, JPG, GIF, WebP).',
            'modules.required' => 'At least one module is required.',
            'modules.min' => 'Course must have at least one module.',
            'modules.*.title.required' => 'Module title is required.',
            'modules.*.title.min' => 'Module title must be at least 3 characters.',
            'modules.*.contents.*.title.required' => 'Content title is required.',
            'modules.*.contents.*.content_type.required' => 'Content type is required.',
            'modules.*.contents.*.text_content.required_if' => 'Text content is required for text type content.',
            'modules.*.contents.*.external_url.required_if' => 'External URL is required for link type content.',
            'modules.*.contents.*.external_url.url' => 'External URL must be a valid URL.',
            'modules.*.contents.*.quiz_questions.required_if' => 'At least one quiz question is required.',
            'modules.*.contents.*.assignment_instructions.required_if' => 'Assignment instructions are required.',
        ];
    }

    /**
     * Get custom attributes for validator errors.
     */
    public function attributes(): array
    {
        return [
            'title' => 'course title',
            'description' => 'course description',
            'category' => 'category',
            'difficulty_level' => 'difficulty level',
            'instructor_name' => 'instructor name',
            'feature_video' => 'feature video',
            'thumbnail' => 'thumbnail image',
            'modules.*.title' => 'module title',
            'modules.*.description' => 'module description',
            'modules.*.contents.*.title' => 'content title',
            'modules.*.contents.*.description' => 'content description',
        ];
    }

    /**
     * Configure the validator instance.
     */
    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            // Custom validation for modules data when it's JSON string
            if ($this->has('modules') && is_string($this->modules)) {
                $modules = json_decode($this->modules, true);

                if (json_last_error() !== JSON_ERROR_NONE) {
                    $validator->errors()->add('modules', 'Invalid modules data format.');
                    return;
                }

                if (empty($modules)) {
                    $validator->errors()->add('modules', 'At least one module is required.');
                    return;
                }

                // Validate each module
                foreach ($modules as $moduleIndex => $module) {
                    if (empty($module['title'])) {
                        $validator->errors()->add("modules.{$moduleIndex}.title", 'Module title is required.');
                    }

                    // Validate contents if present
                    if (isset($module['contents']) && is_array($module['contents'])) {
                        foreach ($module['contents'] as $contentIndex => $content) {
                            if (empty($content['title'])) {
                                $validator->errors()->add(
                                    "modules.{$moduleIndex}.contents.{$contentIndex}.title",
                                    'Content title is required.'
                                );
                            }

                            // Validate content type specific requirements
                            $contentType = $content['content_type'] ?? '';

                            switch ($contentType) {
                                case 'text':
                                    if (empty($content['text_content'])) {
                                        $validator->errors()->add(
                                            "modules.{$moduleIndex}.contents.{$contentIndex}.text_content",
                                            'Text content is required.'
                                        );
                                    }
                                    break;

                                case 'link':
                                    if (empty($content['external_url'])) {
                                        $validator->errors()->add(
                                            "modules.{$moduleIndex}.contents.{$contentIndex}.external_url",
                                            'External URL is required for link content.'
                                        );
                                    } elseif (!filter_var($content['external_url'], FILTER_VALIDATE_URL)) {
                                        $validator->errors()->add(
                                            "modules.{$moduleIndex}.contents.{$contentIndex}.external_url",
                                            'External URL must be a valid URL.'
                                        );
                                    }
                                    break;

                                case 'quiz':
                                    if (empty($content['quiz_questions']) || !is_array($content['quiz_questions'])) {
                                        $validator->errors()->add(
                                            "modules.{$moduleIndex}.contents.{$contentIndex}.quiz_questions",
                                            'At least one quiz question is required.'
                                        );
                                    }
                                    break;

                                case 'assignment':
                                    if (empty($content['assignment_instructions'])) {
                                        $validator->errors()->add(
                                            "modules.{$moduleIndex}.contents.{$contentIndex}.assignment_instructions",
                                            'Assignment instructions are required.'
                                        );
                                    }
                                    break;
                            }
                        }
                    }
                }
            }
        });
    }
}
