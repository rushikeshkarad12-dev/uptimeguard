<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PingCheck extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'monitor_id',
        'status_code',
        'response_time_ms',
        'is_up'
    ];

    protected $casts = [
        'status_code' => 'integer',
        'response_time_ms' => 'integer',
        'is_up' => 'boolean'
    ];

    public function monitor():BelongsTo
    {
        return $this->belongsTo(Monitor::class);
    }
}
