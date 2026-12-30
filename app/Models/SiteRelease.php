<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SiteRelease extends Model
{
    use HasFactory;

    protected $table = 'site_release';

    protected $fillable = [
        'version',
        'title',
        'content',
        'released_at',
    ];

    protected function casts(): array
    {
        return [
            'released_at' => 'date',
        ];
    }
}
