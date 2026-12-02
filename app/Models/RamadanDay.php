<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RamadanDay extends Model
{
    protected $table = 'ramadan_days';

    protected $fillable = ['day_label', 'fast_on', 'suhur_time', 'iftar_time', 'kept', 'qada', 'family_note'];

    protected $casts = ['fast_on' => 'date', 'kept' => 'boolean', 'qada' => 'boolean'];
}
