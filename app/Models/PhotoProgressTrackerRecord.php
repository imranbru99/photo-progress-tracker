<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PhotoProgressTrackerRecord extends Model
{
    protected $table = 'b0244_record';

    protected $fillable = ['job_code', 'site_name', 'percent_done', 'money_amount', 'tax_amount', 'balance_due'];

    protected $casts = ['money_amount' => 'decimal:2', 'tax_amount' => 'decimal:2', 'balance_due' => 'decimal:2'];
}
