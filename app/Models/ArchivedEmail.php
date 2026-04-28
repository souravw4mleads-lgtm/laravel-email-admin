<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ArchivedEmail extends Model
{
    use HasFactory;

    protected $fillable = [
        'email',
        'has_email',
        'has_reddit',
        'archived_at',
    ];

    protected $casts = [
        'has_email' => 'boolean',
        'has_reddit' => 'boolean',
        'archived_at' => 'datetime',
    ];
}
