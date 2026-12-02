<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DanaGift extends Model
{
    protected $table = 'dana_gifts';

    protected $fillable = ['donor_name', 'given_on', 'amount', 'purpose', 'center_name', 'receipt', 'note'];

    protected $casts = ['given_on' => 'date', 'amount' => 'decimal:2', 'receipt' => 'boolean'];
}
