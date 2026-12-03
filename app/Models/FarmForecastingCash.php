<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FarmForecastingCash extends Model
{
    protected $table = 'b0541_cash';

    protected $fillable = ['money_title', 'issued_on', 'tax_amount', 'method_name', 'reference_code', 'money_note'];

    protected $casts = ['issued_on' => 'date', 'tax_amount' => 'decimal:2'];
}
