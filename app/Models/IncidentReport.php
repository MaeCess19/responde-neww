<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IncidentReport extends Model
{
    use HasFactory;

    protected $table = 'incidents';

    protected $fillable = [
        'reference_code',
        'title',
        'description',
        'incident_type',
        'location',
        'status',
        'user_id',
        'landmark_photos',
        'proof_photos',
    ];

    // ✅ Enable timestamps
    public $timestamps = true;

    // Relationship: each report belongs to a user
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
