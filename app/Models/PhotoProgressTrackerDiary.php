<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PhotoProgressTrackerDiary extends Model
{
    protected $table = 'b0244_diary';

    protected $fillable = ['witness_name', 'public_flag', 'next_step', 'happened_on', 'closed_flag', 'entry_body'];

    protected $casts = ['public_flag' => 'boolean', 'happened_on' => 'date', 'closed_flag' => 'boolean'];
}
