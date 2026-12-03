<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PhotoProgressTrackerCash extends Model
{
    protected $table = 'b0244_cash';

    protected $fillable = ['payer_name', 'net_amount', 'paid_amount', 'reference_code', 'currency_code', 'money_note'];

    protected $casts = ['net_amount' => 'decimal:2', 'paid_amount' => 'decimal:2'];
}
