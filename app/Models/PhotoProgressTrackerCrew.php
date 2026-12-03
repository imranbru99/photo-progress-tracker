<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PhotoProgressTrackerCrew extends Model
{
    protected $table = 'b0244_crew';

    protected $fillable = ['role_title', 'phone_no', 'skill_name', 'badge_code', 'crew_note', 'emergency_name'];

    protected $casts = [];
}
