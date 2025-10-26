<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CourseModule extends Model
{
    use HasFactory;

    protected $fillable = [
        'course_id',
        'title',
        'description',
        'sort_order',
        'estimated_duration_minutes',
        'is_free_preview',
        'learning_outcomes'
    ];

    protected $casts = [
        'is_free_preview' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the course that owns the module.
     */
    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    /**
     * Get the contents for the module.
     */
    public function contents(): HasMany
    {
        return $this->hasMany(ModuleContent::class, 'module_id')->orderBy('sort_order');
    }

    /**
     * Get the content count for this module.
     */
    public function getContentCountAttribute(): int
    {
        return $this->contents()->count();
    }

    /**
     * Get total duration of all contents in this module.
     */
    public function getTotalContentDurationAttribute(): int
    {
        return $this->contents->sum('estimated_reading_time_minutes');
    }

    /**
     * Scope for free preview modules.
     */
    public function scopeFreePreview($query)
    {
        return $query->where('is_free_preview', true);
    }

    /**
     * Get validation rules for module creation.
     */
    public static function validationRules(): array
    {
        return [
            'course_id' => 'required|exists:courses,id',
            'title' => 'required|string|max:255|min:3',
            'description' => 'nullable|string',
            'sort_order' => 'nullable|integer|min:0',
            'estimated_duration_minutes' => 'nullable|integer|min:1|max:10080', // Max 1 week
            'is_free_preview' => 'boolean',
            'learning_outcomes' => 'nullable|string',
        ];
    }

    /**
     * Boot method to set default sort order.
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($module) {
            if (!$module->sort_order) {
                $maxOrder = static::where('course_id', $module->course_id)->max('sort_order');
                $module->sort_order = ($maxOrder ?? 0) + 1;
            }
        });
    }
}
