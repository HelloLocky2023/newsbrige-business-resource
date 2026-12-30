<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Article extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'article';

    protected $fillable = [
        'title',
        'slug',
        'summary',
        'content',
        'category_id',
        'module',
        'content_type',
        'status',
        'seo_title',
        'seo_description',
        'is_featured',
        'view_count',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
            'view_count' => 'integer',
            'published_at' => 'datetime',
        ];
    }
}
