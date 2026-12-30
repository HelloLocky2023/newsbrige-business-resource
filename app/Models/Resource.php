<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Resource extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'resource';

    protected $fillable = [
        'title',
        'slug',
        'summary',
        'content',
        'category_id',
        'positioning',
        'core_features',
        'suitable_users',
        'pros',
        'limitations',
        'pricing_info',
        'official_url',
        'last_verified_at',
        'status',
        'seo_title',
        'seo_description',
        'click_count',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'last_verified_at' => 'date',
            'click_count' => 'integer',
            'published_at' => 'datetime',
        ];
    }
}
