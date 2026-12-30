<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ResourceTag extends Model
{
    use HasFactory;

    protected $table = 'resource_tag';

    protected $fillable = [
        'name',
        'slug',
    ];
}
