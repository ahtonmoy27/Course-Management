<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\{DB, Storage, Validator};
use Illuminate\Support\Str;
use App\Http\Requests\StoreCourseRequest;
use App\Models\{Course, CourseModule, ModuleContent};

class CourseController extends Controller
{
    /**
     * Display a listing of courses.
     */
    public function index(Request $request)
    {
        $query = Course::with(['modules.contents']);

        // Filter by category if provided
        if ($request->has('category') && $request->category) {
            $query->byCategory($request->category);
        }

        // Filter by published status if provided
        if ($request->has('published') && $request->published !== '') {
            $query->where('is_published', $request->boolean('published'));
        }

        // Search functionality
        if ($request->has('search') && $request->search) {
            $searchTerm = $request->search;
            $query->where(function ($q) use ($searchTerm) {
                $q->where('title', 'like', "%{$searchTerm}%")
                  ->orWhere('description', 'like', "%{$searchTerm}%")
                  ->orWhere('instructor_name', 'like', "%{$searchTerm}%");
            });
        }

        $courses = $query->orderBy('created_at', 'desc')->paginate(12);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'data' => $courses
            ]);
        }

        return view('courses.index', compact('courses'));
    }

    /**
     * Show the form for creating a new course.
     */
    public function create()
    {
        $categories = $this->getCategories();
        return view('courses.create', compact('categories'));
    }

    /**
     * Store a newly created course in storage.
     */
    public function store(Request $request)
    {
        try {
            // Debug: Log the request data
            \Illuminate\Support\Facades\Log::info('Course creation request data:', [
                'title' => $request->title,
                'has_modules' => $request->has('modules'),
                'modules_type' => gettype($request->modules),
                'modules_sample' => is_string($request->modules) ? substr($request->modules, 0, 100) : 'not_string',
                'has_thumbnail' => $request->hasFile('thumbnail'),
                'has_feature_video' => $request->hasFile('feature_video'),
                'has_content_files' => $request->hasFile('content_files'),
                'content_files_count' => $request->hasFile('content_files') ? count($request->file('content_files')) : 0
            ]);

            // Extra debugging: log PHP's $_FILES and request file keys (helps when files are dropped by PHP due to size limits)
            try {
                \Illuminate\Support\Facades\Log::info('$_FILES snapshot', isset($_FILES) ? $_FILES : []);
                $fileKeys = array_keys($request->files->all());
                \Illuminate\Support\Facades\Log::info('Request file keys', ['keys' => $fileKeys]);
                foreach ($request->files->all() as $k => $f) {
                    if (is_array($f)) {
                        foreach ($f as $i => $fileItem) {
                            \Illuminate\Support\Facades\Log::info("File item [{$k}][{$i}]", [
                                'originalName' => $fileItem->getClientOriginalName() ?? null,
                                'size' => $fileItem->getSize() ?? null,
                                'mime' => $fileItem->getMimeType() ?? null,
                            ]);
                        }
                    } else {
                        \Illuminate\Support\Facades\Log::info("File item [{$k}]", [
                            'originalName' => $f->getClientOriginalName() ?? null,
                            'size' => $f->getSize() ?? null,
                            'mime' => $f->getMimeType() ?? null,
                        ]);
                    }
                }
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::warning('Failed to dump request files for debugging: ' . $e->getMessage());
            }

            DB::beginTransaction();

            // Basic validation
            $request->validate([
                'title' => 'required|string|max:255|min:3',
                'description' => 'required|string|min:10',
                'category' => 'required|string|max:100',
                'difficulty_level' => 'required|in:beginner,intermediate,advanced',
                // allow up to 200MB (max is in kilobytes for Laravel validator)
                'feature_video' => 'nullable|file|mimes:mp4,mov,avi,wmv|max:204800',
                'thumbnail' => 'nullable|file|mimes:jpeg,png,jpg,gif,webp|max:5120',
            ]);            // Create course
            $courseData = $request->only([
                'title', 'description', 'category', 'price', 'duration_hours',
                'difficulty_level', 'instructor_name', 'learning_objectives',
                'prerequisites', 'is_published'
            ]);

            // Handle feature video upload
            if ($request->hasFile('feature_video')) {
                $featureVideo = $request->file('feature_video');
                $featureVideoPath = $featureVideo->store('courses/videos', 'public');
                $courseData['feature_video'] = $featureVideoPath;
            }

            // Handle thumbnail upload
            if ($request->hasFile('thumbnail')) {
                $thumbnail = $request->file('thumbnail');
                $thumbnailPath = $thumbnail->store('courses/thumbnails', 'public');
                $courseData['thumbnail'] = $thumbnailPath;
            }

            $course = Course::create($courseData);

            // Handle modules and contents
            if ($request->has('modules')) {
                $modules = is_string($request->modules)
                    ? json_decode($request->modules, true)
                    : $request->modules;

                if (is_array($modules) && !empty($modules)) {
                    $this->storeModulesAndContents($course, $modules, $request);
                }
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Course created successfully!',
                'data' => $course->load(['modules.contents']),
                'redirect' => route('courses.show', $course)
            ]);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Failed to create course: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified course.
     */
    public function show(Course $course)
    {
        $course->load(['modules.contents']);

        return view('courses.show', compact('course'));
    }

    /**
     * Show the form for editing the specified course.
     */
    public function edit(Course $course)
    {
        $course->load(['modules.contents']);
        $categories = $this->getCategories();

        return view('courses.edit', compact('course', 'categories'));
    }

    /**
     * Update the specified course in storage.
     */
    public function update(Request $request, Course $course)
    {
        try {
            DB::beginTransaction();

            // Validate course data
            $validator = Validator::make($request->all(), Course::validationRules());

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }

            // Update course data
            $courseData = $request->only([
                'title', 'description', 'category', 'price', 'duration_hours',
                'difficulty_level', 'instructor_name', 'learning_objectives',
                'prerequisites', 'is_published'
            ]);

            // Handle feature video upload
            if ($request->hasFile('feature_video')) {
                // Delete old video if exists
                if ($course->feature_video) {
                    Storage::disk('public')->delete($course->feature_video);
                }

                $featureVideo = $request->file('feature_video');
                $featureVideoPath = $featureVideo->store('courses/videos', 'public');
                $courseData['feature_video'] = $featureVideoPath;
            }

            // Handle thumbnail upload
            if ($request->hasFile('thumbnail')) {
                // Delete old thumbnail if exists
                if ($course->thumbnail) {
                    Storage::disk('public')->delete($course->thumbnail);
                }

                $thumbnail = $request->file('thumbnail');
                $thumbnailPath = $thumbnail->store('courses/thumbnails', 'public');
                $courseData['thumbnail'] = $thumbnailPath;
            }

            $course->update($courseData);

            // Handle modules and contents update
            if ($request->has('modules') && is_array($request->modules)) {
                $this->updateModulesAndContents($course, $request->modules);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Course updated successfully!',
                'data' => $course->fresh(['modules.contents'])
            ]);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Failed to update course: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified course from storage.
     */
    public function destroy(Course $course)
    {
        try {
            DB::beginTransaction();

            // Delete associated files
            if ($course->feature_video) {
                Storage::disk('public')->delete($course->feature_video);
            }

            if ($course->thumbnail) {
                Storage::disk('public')->delete($course->thumbnail);
            }

            // Delete content files
            foreach ($course->contents as $content) {
                if ($content->file_path) {
                    Storage::disk('public')->delete($content->file_path);
                }
            }

            $course->delete();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Course deleted successfully!'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Failed to delete course: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Store modules and their contents for a course.
     */
    private function storeModulesAndContents(Course $course, array $modules, Request $request = null)
    {
        // Prepare content files mapping
        $contentFiles = [];
        if ($request && $request->hasFile('content_files')) {
            $files = $request->file('content_files');
            $fileData = $request->input('content_file_data', []);

            \Illuminate\Support\Facades\Log::info('Processing content files:', [
                'files_count' => count($files),
                'file_data' => $fileData
            ]);

            foreach ($files as $index => $file) {
                if (isset($fileData[$index])) {
                    $contentFiles[] = [
                        'file' => $file,
                        'module_index' => $fileData[$index]['module_index'],
                        'content_index' => $fileData[$index]['content_index'],
                        'type' => $fileData[$index]['type']
                    ];
                    \Illuminate\Support\Facades\Log::info("Added content file {$index}:", [
                        'filename' => $file->getClientOriginalName(),
                        'module_index' => $fileData[$index]['module_index'],
                        'content_index' => $fileData[$index]['content_index'],
                        'type' => $fileData[$index]['type']
                    ]);
                }
            }
        }        foreach ($modules as $moduleIndex => $moduleData) {
            // Basic validation for module data (without course_id requirement)
            $moduleValidator = Validator::make($moduleData, [
                'title' => 'required|string|max:255|min:3',
                'description' => 'nullable|string',
                'estimated_duration_minutes' => 'nullable|integer|min:1|max:10080',
                'is_free_preview' => 'boolean',
                'learning_outcomes' => 'nullable|string',
            ]);
            if ($moduleValidator->fails()) {
                throw new \Exception("Module validation failed: " . $moduleValidator->errors()->first());
            }

            // Create module
            $module = $course->modules()->create([
                'title' => $moduleData['title'],
                'description' => $moduleData['description'] ?? null,
                'sort_order' => $moduleIndex + 1,
                'estimated_duration_minutes' => $moduleData['estimated_duration_minutes'] ?? null,
                'is_free_preview' => $moduleData['is_free_preview'] ?? false,
                'learning_outcomes' => $moduleData['learning_outcomes'] ?? null,
            ]);

            // Handle contents for this module
            if (isset($moduleData['contents']) && is_array($moduleData['contents'])) {
                foreach ($moduleData['contents'] as $contentIndex => $contentData) {
                    // Find corresponding file for this content
                    $contentFile = null;
                    foreach ($contentFiles as $fileInfo) {
                        if ($fileInfo['module_index'] == $moduleIndex && $fileInfo['content_index'] == $contentIndex) {
                            $contentFile = $fileInfo;
                            break;
                        }
                    }

                    $this->storeModuleContent($module, $contentData, $contentIndex + 1, $contentFile);
                }
            }
        }
    }

    /**
     * Update modules and their contents for a course.
     */
    private function updateModulesAndContents(Course $course, array $modules)
    {
        $existingModuleIds = [];

        foreach ($modules as $moduleIndex => $moduleData) {
            if (isset($moduleData['id']) && $moduleData['id']) {
                // Update existing module
                $module = $course->modules()->find($moduleData['id']);
                if ($module) {
                    $module->update([
                        'title' => $moduleData['title'],
                        'description' => $moduleData['description'] ?? null,
                        'sort_order' => $moduleIndex + 1,
                        'estimated_duration_minutes' => $moduleData['estimated_duration_minutes'] ?? null,
                        'is_free_preview' => $moduleData['is_free_preview'] ?? false,
                        'learning_outcomes' => $moduleData['learning_outcomes'] ?? null,
                    ]);
                    $existingModuleIds[] = $module->id;
                }
            } else {
                // Create new module
                $module = $course->modules()->create([
                    'title' => $moduleData['title'],
                    'description' => $moduleData['description'] ?? null,
                    'sort_order' => $moduleIndex + 1,
                    'estimated_duration_minutes' => $moduleData['estimated_duration_minutes'] ?? null,
                    'is_free_preview' => $moduleData['is_free_preview'] ?? false,
                    'learning_outcomes' => $moduleData['learning_outcomes'] ?? null,
                ]);
                $existingModuleIds[] = $module->id;
            }

            // Handle contents for this module
            if (isset($moduleData['contents']) && is_array($moduleData['contents'])) {
                $this->updateModuleContents($module, $moduleData['contents']);
            }
        }

        // Delete modules that are no longer present
        $course->modules()->whereNotIn('id', $existingModuleIds)->delete();
    }

    /**
     * Store content for a module.
     */
    private function storeModuleContent(CourseModule $module, array $contentData, int $sortOrder, array $fileInfo = null)
    {
        $content = [
            'title' => $contentData['title'],
            'description' => $contentData['description'] ?? null,
            'content_type' => $contentData['content_type'],
            'sort_order' => $sortOrder,
            'estimated_reading_time_minutes' => $contentData['estimated_reading_time_minutes'] ?? null,
            'is_mandatory' => $contentData['is_mandatory'] ?? true,
        ];

        // Handle file upload if provided
        if ($fileInfo && isset($fileInfo['file'])) {
            $file = $fileInfo['file'];
            $type = $fileInfo['type'];

            if ($type === 'video') {
                $filePath = $file->store('courses/content/videos', 'public');
                $content['file_path'] = $filePath;
                $content['file_type'] = $file->getMimeType();
                $content['file_size'] = $file->getSize();
                $content['original_filename'] = $file->getClientOriginalName();
            } elseif ($type === 'image') {
                $filePath = $file->store('courses/content/images', 'public');
                $content['file_path'] = $filePath;
                $content['file_type'] = $file->getMimeType();
                $content['file_size'] = $file->getSize();
                $content['original_filename'] = $file->getClientOriginalName();
            }
        }

        // Handle different content types
        switch ($contentData['content_type']) {
            case 'text':
                $content['content_data'] = ['text' => $contentData['text_content'] ?? ''];
                break;

            case 'video':
                // Video content can have both file upload and external URL
                if (isset($contentData['external_url']) && $contentData['external_url']) {
                    $content['external_url'] = $contentData['external_url'];
                }
                break;

            case 'link':
                $content['external_url'] = $contentData['external_url'] ?? '';
                break;

            case 'quiz':
                $content['content_data'] = [
                    'questions' => $contentData['quiz_questions'] ?? [],
                    'title' => $contentData['title']
                ];
                break;

            case 'assignment':
                $content['content_data'] = [
                    'instructions' => $contentData['assignment_instructions'] ?? '',
                    'max_score' => $contentData['max_score'] ?? null,
                    'due_date' => $contentData['due_date'] ?? null,
                    'title' => $contentData['title']
                ];
                break;
        }

        $module->contents()->create($content);
    }

    /**
     * Update contents for a module.
     */
    private function updateModuleContents(CourseModule $module, array $contents)
    {
        $existingContentIds = [];

        foreach ($contents as $contentIndex => $contentData) {
            if (isset($contentData['id']) && $contentData['id']) {
                // Update existing content
                $content = $module->contents()->find($contentData['id']);
                if ($content) {
                    $this->updateContent($content, $contentData, $contentIndex + 1);
                    $existingContentIds[] = $content->id;
                }
            } else {
                // Create new content
                $this->storeModuleContent($module, $contentData, $contentIndex + 1, null);
            }
        }

        // Delete contents that are no longer present
        $module->contents()->whereNotIn('id', $existingContentIds)->delete();
    }

    /**
     * Update a single content item.
     */
    private function updateContent(ModuleContent $content, array $contentData, int $sortOrder)
    {
        $updateData = [
            'title' => $contentData['title'],
            'description' => $contentData['description'] ?? null,
            'content_type' => $contentData['content_type'],
            'sort_order' => $sortOrder,
            'estimated_reading_time_minutes' => $contentData['estimated_reading_time_minutes'] ?? null,
            'is_mandatory' => $contentData['is_mandatory'] ?? true,
        ];

        // Handle different content types
        switch ($contentData['content_type']) {
            case 'text':
                $updateData['content_data'] = ['text' => $contentData['text_content'] ?? ''];
                break;

            case 'link':
                $updateData['external_url'] = $contentData['external_url'] ?? '';
                break;

            case 'quiz':
                $updateData['content_data'] = [
                    'questions' => $contentData['quiz_questions'] ?? [],
                    'title' => $contentData['title']
                ];
                break;

            case 'assignment':
                $updateData['content_data'] = [
                    'instructions' => $contentData['assignment_instructions'] ?? '',
                    'max_score' => $contentData['max_score'] ?? null,
                    'due_date' => $contentData['due_date'] ?? null,
                    'title' => $contentData['title']
                ];
                break;
        }

        $content->update($updateData);
    }

    /**
     * Get available course categories.
     */
    private function getCategories(): array
    {
        return [
            'Technology' => 'Technology',
            'Business' => 'Business',
            'Design' => 'Design',
            'Marketing' => 'Marketing',
            'Photography' => 'Photography',
            'Music' => 'Music',
            'Health & Fitness' => 'Health & Fitness',
            'Language' => 'Language',
            'Lifestyle' => 'Lifestyle',
            'Personal Development' => 'Personal Development',
            'Teaching & Academics' => 'Teaching & Academics',
            'Office Productivity' => 'Office Productivity',
        ];
    }

    /**
     * Upload files for content.
     */
    public function uploadContentFile(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'file' => 'required|file|max:204800', // 200MB
                'content_type' => 'required|in:video,image,document',
                'content_id' => 'nullable|exists:module_contents,id'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }

            $file = $request->file('file');
            $contentType = $request->content_type;

            // Validate file type based on content type
            $allowedMimes = $this->getAllowedMimes($contentType);
            if (!in_array($file->getClientOriginalExtension(), $allowedMimes)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid file type for ' . $contentType . ' content.'
                ], 422);
            }

            // Store file
            $directory = 'courses/' . $contentType . 's';
            $filePath = $file->store($directory, 'public');

            // If content_id is provided, update the content
            if ($request->content_id) {
                $content = ModuleContent::find($request->content_id);
                if ($content) {
                    // Delete old file if exists
                    if ($content->file_path) {
                        Storage::disk('public')->delete($content->file_path);
                    }

                    $content->update(['file_path' => $filePath]);
                }
            }

            return response()->json([
                'success' => true,
                'message' => 'File uploaded successfully!',
                'data' => [
                    'file_path' => $filePath,
                    'file_url' => Storage::url($filePath),
                    'original_name' => $file->getClientOriginalName(),
                    'size' => $file->getSize()
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to upload file: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get allowed file extensions for content type.
     */
    private function getAllowedMimes(string $contentType): array
    {
        switch ($contentType) {
            case 'video':
                return ['mp4', 'mov', 'avi', 'wmv'];
            case 'image':
                return ['jpeg', 'jpg', 'png', 'gif', 'webp'];
            case 'document':
                return ['pdf', 'doc', 'docx', 'ppt', 'pptx', 'xls', 'xlsx'];
            default:
                return [];
        }
    }
}
