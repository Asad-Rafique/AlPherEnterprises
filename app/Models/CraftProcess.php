<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class CraftProcess extends Model {
    protected $fillable = ['step_number', 'title', 'description', 'icon', 'sort_order'];
}
