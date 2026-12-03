<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PhotoProgressTrackerSupply extends Model
{
    protected $table = 'b0244_supply';

    protected $fillable = ['item_name', 'lead_days', 'preferred', 'min_order', 'quality_ok', 'tax_number'];

    protected $casts = ['preferred' => 'boolean', 'quality_ok' => 'boolean'];
}
