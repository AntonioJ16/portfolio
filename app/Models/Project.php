<?php

namespace App\Models;

use Database\Factories\ProjectFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    /** @use HasFactory<ProjectFactory> */
    use HasFactory;

    protected $fillable = [
        'slug', 'title', 'description', 'icon', 'tone', 'featured',
        'technologies', 'steps', 'repo_url', 'demo_url', 'position',
    ];

    protected function casts(): array
    {
        return [
            'featured' => 'boolean',
            'technologies' => 'array',
            'steps' => 'array',
        ];
    }

    /**
     * @param  Builder<self>  $query
     */
    public function scopeOrdered(Builder $query): void
    {
        $query->orderBy('position')->orderBy('id');
    }
}
