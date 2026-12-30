<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ResourceClick extends Model
{
    use HasFactory;

    protected $table = 'resource_click';

    protected $fillable = [
        'resource_id',
        'click_date',
        'clicks',
    ];

    protected function casts(): array
    {
        return [
            'click_date' => 'date',
            'clicks' => 'integer',
        ];
    }
}
