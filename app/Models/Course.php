<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Course extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'category',
        'feature_video',
        'price',
        'duration_hours',
        'difficulty_level',
        'instructor_name',
        'learning_objectives',
        'prerequisites',
        'thumbnail',
        'is_published'
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'is_published' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the modules for the course.
     */
    public function modules(): HasMany
    {
        return $this->hasMany(CourseModule::class)->orderBy('sort_order');
    }

    /**
     * Get all contents through modules.
     */
    public function contents()
    {
        return $this->hasManyThrough(
            ModuleContent::class,
            CourseModule::class,
            'course_id', // Foreign key on course_modules table
            'module_id', // Foreign key on module_contents table
            'id', // Local key on courses table
            'id'  // Local key on course_modules table
        );
    }

    /**
     * Get the feature video URL.
     */
    public function getFeatureVideoUrlAttribute(): ?string
    {
        // Use the public disk explicitly to ensure the URL points to the web-accessible /storage path
        return $this->feature_video ? Storage::disk('public')->url($this->feature_video) : null;
    }

    /**
     * Get the thumbnail URL.
     */
    public function getThumbnailUrlAttribute(): ?string
    {
        // Use the public disk explicitly to ensure the URL points to the web-accessible /storage path
        return $this->thumbnail ? Storage::disk('public')->url($this->thumbnail) : null;
    }

    /**
     * Get total content count.
     */
    public function getTotalContentCountAttribute(): int
    {
        return $this->contents()->count();
    }

    /**
     * Get total course duration in minutes.
     */
    public function getTotalDurationAttribute(): int
    {
        return $this->modules->sum('estimated_duration_minutes');
    }

    /**
     * Scope for published courses.
     */
    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }

    /**
     * Scope for filtering by category.
     */
    public function scopeByCategory($query, $category)
    {
        return $query->where('category', $category);
    }

    /**
     * Get validation rules for course creation.
     */
    public static function validationRules(): array
    {
        return [
            'title' => 'required|string|max:255|min:3',
            'description' => 'required|string|min:10',
            'category' => 'required|string|max:100',
            // allow up to 200MB (max is in kilobytes)
            'feature_video' => 'nullable|file|mimes:mp4,mov,avi,wmv|max:204800', // 200MB
            'price' => 'nullable|numeric|min:0|max:9999999.99',
            'duration_hours' => 'nullable|integer|min:1|max:1000',
            'difficulty_level' => 'required|in:beginner,intermediate,advanced',
            'instructor_name' => 'nullable|string|max:255',
            'learning_objectives' => 'nullable|string',
            'prerequisites' => 'nullable|string',
            'thumbnail' => 'nullable|file|mimes:jpeg,png,jpg,gif|max:5120', // 5MB
        ];
    }
}
