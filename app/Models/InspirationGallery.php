<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InspirationGallery extends Model
{
    protected $table = 'inspiration_gallery';

    protected $fillable = [
        'image',
        'title',
        'description',
    ];
}