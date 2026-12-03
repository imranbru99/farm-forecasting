<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FarmForecastingDiary extends Model
{
    protected $table = 'b0541_diary';

    protected $fillable = ['entry_title', 'owner_name', 'location_name', 'severity', 'witness_name', 'cost_impact'];

    protected $casts = ['cost_impact' => 'decimal:2'];
}
