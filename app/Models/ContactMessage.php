<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ContactMessage extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'contact_message';

    protected $fillable = [
        'name',
        'email',
        'subject',
        'message',
        'status',
        'ip',
        'user_agent',
    ];
}
