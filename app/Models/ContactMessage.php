<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactMessage extends Model
{
    protected $fillable = [
        'name',
        'email',
        'subject',
        'message',
        'status',
        'ip_address',
        'reference_code',
    ];

    public function generateReference(): string
    {
        return 'MSG-' . strtoupper(substr(md5(uniqid()), 0, 9));
    }
}
