<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ResourceCategory extends Model
{
    use HasFactory;

    protected $table = 'resource_category';

    protected $fillable = [
        'name',
        'slug',
        'type',
        'module',
        'parent_id',
        'description',
        'sort_order',
        'seo_title',
        'seo_description',
    ];
}
