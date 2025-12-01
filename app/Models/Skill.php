<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Skill extends Model
{
    /** @use HasFactory<\Database\Factories\SkillFactory> */
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'category',
        'proficiency_level',
        'is_active',
        'description',
        'attachments',
        'tags',
        'notes',
        'archived_at',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'attachments' => 'array',
            'tags' => 'array',
            'archived_at' => 'datetime',
        ];
    }

    /**
     * Scope query to only include active skills.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope query to only include inactive skills.
     */
    public function scopeInactive($query)
    {
        return $query->where('is_active', false);
    }

    /**
     * Scope query to filter by category.
     */
    public function scopeByCategory($query, string $category)
    {
        return $query->where('category', $category);
    }

    /**
     * Scope query to filter by minimum proficiency level.
     */
    public function scopeMinimumProficiency($query, int $level)
    {
        return $query->where('proficiency_level', '>=', $level);
    }

    /**
     * Check if the skill is archived.
     */
    public function isArchived(): bool
    {
        return !is_null($this->archived_at);
    }

    /**
     * Archive the skill.
     */
    public function archive(): void
    {
        $this->update([
            'is_active' => false,
            'archived_at' => now(),
        ]);
    }

    /**
     * Get formatted proficiency level.
     */
    protected function proficiencyLevelLabel(): Attribute
    {
        return Attribute::make(
            get: fn () => match($this->proficiency_level) {
                1 => 'Beginner',
                2 => 'Elementary',
                3 => 'Intermediate',
                4 => 'Advanced',
                5 => 'Expert',
                default => 'N/A',
            }
        );
    }
}
