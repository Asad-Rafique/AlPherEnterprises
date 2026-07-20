<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InnovationCollabRequest extends Model
{
    protected $fillable = [
        'name', 'email', 'company', 'country',
        'project_type', 'message', 'status', 'reference_code',
    ];

    public function generateReference(): string
    {
        return 'INV-' . strtoupper(substr(md5(uniqid()), 0, 9));
    }
}
