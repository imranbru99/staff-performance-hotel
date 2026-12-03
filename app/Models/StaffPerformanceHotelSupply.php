<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StaffPerformanceHotelSupply extends Model
{
    protected $table = 'b0576_supply';

    protected $fillable = ['supplier_name', 'last_cost', 'lead_days', 'contact_name', 'warehouse_name', 'tax_number'];

    protected $casts = ['last_cost' => 'decimal:2'];
}
