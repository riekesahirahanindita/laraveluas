<?php

namespace App\Models;

use App\Models\Booth;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Exhibition extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'venue',
        'city',
        'start_date',
        'end_date',
        'description',
        'banner',
        'status',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    public function booths()
    {
        return $this->hasMany(Booth::class);
    }
}