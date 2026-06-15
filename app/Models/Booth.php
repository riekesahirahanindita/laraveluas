<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booth extends Model
{
    use HasFactory;

    protected $fillable = [
        'exhibition_id',
        'booth_number',
        'booth_type',
        'size',
        'price',
        'location',
        'status',
    ];

    public function exhibition()
    {
        return $this->belongsTo(Exhibition::class);
    }
}
