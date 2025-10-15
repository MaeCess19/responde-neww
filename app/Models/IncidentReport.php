<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IncidentReport extends Model
{
    use HasFactory;

    // Use the "incidents" table
    protected $table = 'incidents';

    // Allow mass assignment for these columns
    protected $fillable = [
    'reference_code',
    'title',
    'description',
    'incident_type',
    'location',
    'status',
    'user_id',
];

    // Relationship: each report belongs to a user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Disable timestamps if your table already has date_reported
    public $timestamps = false;
}
