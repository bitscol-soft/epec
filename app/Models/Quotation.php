<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Quotation extends Model
{
    use HasFactory;

    protected $fillable = [
        'reference', 'name', 'company', 'email', 'phone', 'service',
        'project', 'location', 'size', 'message', 'attachment',
        'is_read', 'is_important',
    ];

    protected $casts = [
        'is_read' => 'boolean',
        'is_important' => 'boolean',
    ];
}
