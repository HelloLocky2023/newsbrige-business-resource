<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Template extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'template';

    protected $fillable = [
        'title',
        'slug',
        'summary',
        'content',
        'category_id',
        'status',
        'seo_title',
        'seo_description',
        'is_featured',
        'download_count',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
            'download_count' => 'integer',
            'published_at' => 'datetime',
        ];
    }
}
