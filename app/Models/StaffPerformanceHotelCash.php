<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StaffPerformanceHotelCash extends Model
{
    protected $table = 'b0576_cash';

    protected $fillable = ['money_title', 'due_on', 'paid_amount', 'money_state', 'reference_code', 'chase_on'];

    protected $casts = ['due_on' => 'date', 'paid_amount' => 'decimal:2', 'chase_on' => 'date'];
}
