<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FactoryTourRequest extends Model
{
    protected $fillable = [
        'name','email','company','country','phone',
        'preferred_date','visit_type','message',
        'status','reference_code',
    ];

    protected $casts = [
        'preferred_date' => 'date',
    ];

    public function generateReference(): string
    {
        return 'TOUR-' . strtoupper(substr(md5(uniqid()), 0, 8));
    }

    public static function visitTypes(): array
    {
        return [
            'virtual'   => 'Virtual Tour (Live Video Call)',
            'in_person' => 'In-Person Visit (Sialkot Facility)',
        ];
    }
}
