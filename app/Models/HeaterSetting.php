<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HeaterSetting extends Model
{
    protected $fillable = [
        'machine_id',
        'target_temperature',
        'minimum_temperature',
        'maximum_temperature',
        'heater_status',
    ];

    protected $casts = [
        'target_temperature' => 'float',
        'minimum_temperature' => 'float',
        'maximum_temperature' => 'float',
        'heater_status' => 'boolean',
    ];

    public function machine(): BelongsTo
    {
        return $this->belongsTo(Machine::class);
    }
}
