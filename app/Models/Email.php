<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Email extends Model
{
    use HasFactory;

    protected $fillable = [
        'email',
        'has_email',
        'has_reddit',
    ];

    protected $casts = [
        'has_email' => 'boolean',
        'has_reddit' => 'boolean',
    ];
}
