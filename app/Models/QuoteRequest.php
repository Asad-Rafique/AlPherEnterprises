<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuoteRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'company',
        'country',
        'phone',
        'jacket_type',
        'quantity',
        'message',
        'status',
    ];

    protected $casts = [
        'quantity' => 'integer',
    ];
}