<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Incident extends Model
{
    use HasFactory;

    protected $fillable = [
        'reference_code',
        'title',
        'description',
        'incident_type',
        'location',
        'status',
        'user_id',
    ];

    public function user()
{
    return $this->belongsTo(User::class);
}

}
