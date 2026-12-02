<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VratDay extends Model
{
    protected $table = 'vrat_days';

    protected $fillable = ['vrat_name', 'kept_on', 'allowed_food', 'kept', 'until_hour', 'vrata_type', 'note'];

    protected $casts = ['kept_on' => 'date', 'kept' => 'boolean'];
}
