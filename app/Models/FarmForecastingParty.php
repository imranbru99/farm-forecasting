<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FarmForecastingParty extends Model
{
    protected $table = 'b0541_party';

    protected $fillable = ['account_name', 'contact_name', 'account_note', 'opened_on', 'priority_band', 'window_end'];

    protected $casts = ['opened_on' => 'date', 'window_end' => 'datetime'];
}
