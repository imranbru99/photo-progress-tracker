<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PhotoProgressTrackerParty extends Model
{
    protected $table = 'b0244_party';

    protected $fillable = ['account_name', 'contact_name', 'city_name', 'window_end', 'condition_note', 'renewal_on'];

    protected $casts = ['window_end' => 'datetime', 'renewal_on' => 'date'];
}
