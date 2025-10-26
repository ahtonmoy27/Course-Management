<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class ModuleContent extends Model
{
    use HasFactory;

    protected $fillable = [
        'module_id',
        'title',
        'description',
        'content_type',
        'content_data',
        'file_path',
        'file_type',
        'file_size',
        'original_filename',
        'external_url',
        'sort_order',
        'estimated_reading_time_minutes',
        'is_mandatory',
        'metadata'
    ];

    protected $casts = [
        'content_data' => 'array',
        'metadata' => 'array',
        'is_mandatory' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the module that owns the content.
     */
    public function module(): BelongsTo
    {
        return $this->belongsTo(CourseModule::class, 'module_id');
    }

    /**
     * Get the course through the module.
     */
    public function course()
    {
        return $this->module->course();
    }

    /**
     * Get the file URL if file exists.
     */
    public function getFileUrlAttribute(): ?string
    {
        return $this->file_path ? Storage::url($this->file_path) : null;
    }

    /**
     * Get content display based on type.
     */
    public function getContentDisplayAttribute(): string
    {
        switch ($this->content_type) {
            case 'text':
                return $this->content_data['text'] ?? '';
            case 'video':
                return $this->file_url ?? $this->external_url ?? '';
            case 'image':
                return $this->file_url ?? '';
            case 'document':
                return $this->file_url ?? '';
            case 'link':
                return $this->external_url ?? '';
            case 'quiz':
                return 'Quiz: ' . ($this->content_data['title'] ?? 'Untitled Quiz');
            case 'assignment':
                return 'Assignment: ' . ($this->content_data['title'] ?? 'Untitled Assignment');
            default:
                return '';
        }
    }

    /**
     * Check if content has file upload.
     */
    public function hasFileUpload(): bool
    {
        return in_array($this->content_type, ['video', 'image', 'document']);
    }

    /**
     * Check if content uses external URL.
     */
    public function usesExternalUrl(): bool
    {
        return in_array($this->content_type, ['link']) ||
               ($this->content_type === 'video' && !$this->file_path);
    }

    /**
     * Scope for filtering by content type.
     */
    public function scopeByType($query, $type)
    {
        return $query->where('content_type', $type);
    }

    /**
     * Scope for mandatory contents.
     */
    public function scopeMandatory($query)
    {
        return $query->where('is_mandatory', true);
    }

    /**
     * Get validation rules for content creation.
     */
    public static function validationRules(): array
    {
        return [
            'module_id' => 'required|exists:course_modules,id',
            'title' => 'required|string|max:255|min:3',
            'description' => 'nullable|string',
            'content_type' => 'required|in:text,video,image,document,link,quiz,assignment',
            'content_data' => 'nullable|array',
            'file_path' => 'nullable|string',
            'external_url' => 'nullable|url|max:2048',
            'sort_order' => 'nullable|integer|min:0',
            'estimated_reading_time_minutes' => 'nullable|integer|min:1|max:1440', // Max 24 hours
            'is_mandatory' => 'boolean',
            'metadata' => 'nullable|array',
        ];
    }

    /**
     * Get validation rules based on content type.
     */
    public static function getContentTypeRules($contentType): array
    {
        $baseRules = [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ];

        switch ($contentType) {
            case 'text':
                return array_merge($baseRules, [
                    'content_data.text' => 'required|string|min:10',
                ]);

            case 'video':
                return array_merge($baseRules, [
                    'file' => 'nullable|file|mimes:mp4,mov,avi,wmv|max:204800', // 200MB
                    'external_url' => 'nullable|url|required_without:file',
                ]);

            case 'image':
                return array_merge($baseRules, [
                    'file' => 'required|file|mimes:jpeg,png,jpg,gif,webp|max:10240', // 10MB
                ]);

            case 'document':
                return array_merge($baseRules, [
                    'file' => 'required|file|mimes:pdf,doc,docx,ppt,pptx,xls,xlsx|max:51200', // 50MB
                ]);

            case 'link':
                return array_merge($baseRules, [
                    'external_url' => 'required|url|max:2048',
                ]);

            case 'quiz':
                return array_merge($baseRules, [
                    'content_data.questions' => 'required|array|min:1',
                    'content_data.questions.*.question' => 'required|string',
                    'content_data.questions.*.options' => 'required|array|min:2',
                    'content_data.questions.*.correct_answer' => 'required|integer',
                ]);

            case 'assignment':
                return array_merge($baseRules, [
                    'content_data.instructions' => 'required|string|min:10',
                    'content_data.max_score' => 'nullable|integer|min:1|max:1000',
                    'content_data.due_date' => 'nullable|date|after:today',
                ]);

            default:
                return $baseRules;
        }
    }

    /**
     * Boot method to set default sort order.
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($content) {
            if (!$content->sort_order) {
                $maxOrder = static::where('module_id', $content->module_id)->max('sort_order');
                $content->sort_order = ($maxOrder ?? 0) + 1;
            }
        });
    }
}
