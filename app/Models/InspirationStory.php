<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class InspirationStory extends Model {
    protected $fillable = ['title', 'short_description', 'description', 'image'];
}
